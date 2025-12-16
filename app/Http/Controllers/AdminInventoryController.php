<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\Transaction;
use Carbon\Carbon;
use App\Models\InventoryItem;

class AdminInventoryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $category = $request->get('category');
        $condition = $request->get('condition');
        $query = InventoryItem::query();
        if ($category) {
            $query->where('category', $category);
        }
        if ($condition) {
            $query->where('condition', $condition);
        }
        if ($search) {
            $query->where('name', 'like', "%$search%");
        }
        $items = $query->get();
        $categories = ['perkakas', 'bahan baku', 'device', 'device rusak'];
        return view('admin.inventory.index', compact('items', 'categories', 'category', 'search', 'condition'));
    }

    public function edit($id)
    {
        $item = InventoryItem::findOrFail($id);
        $categories = ['perkakas', 'bahan baku', 'device', 'device rusak'];
        return view('admin.inventory.edit', compact('item', 'categories'));
    }

    public function create()
    {
        $categories = ['perkakas', 'bahan baku', 'device', 'device rusak'];
        return view('admin.inventory.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|string',
            'condition' => 'required|string|in:baru,bekas,rusak,hilang',
            'total' => 'required|integer|min:0',
            'borrowed' => 'required|integer|min:0',
            'completeness' => 'boolean',
            'completeness_notes' => 'nullable|string|required_if:completeness,0',
        ]);

        // Set completeness_notes to null if completeness is true
        if ($request->input('completeness')) {
            $data['completeness_notes'] = null;
        }

        $item = InventoryItem::create($data);




        return redirect()->route('admin.inventory.index')->with('success', 'Barang baru berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $item = InventoryItem::findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|string',
            'total' => 'required|integer|min:0',
            'borrowed' => 'required|integer|min:0',
            'completeness' => 'boolean',
            'completeness_notes' => 'nullable|string|required_if:completeness,0',
        ]);

        // Set completeness_notes to null if completeness is true
        if ($request->input('completeness')) {
            $data['completeness_notes'] = null;
        }

        // Logging changes (simple log, can be improved)
        $changes = [];
        foreach ($data as $key => $value) {
            if ($item->$key != $value) {
                $changes[$key] = ['old' => $item->$key, 'new' => $value];
            }
        }
        if (!empty($changes)) {
            Log::info('Inventory item updated', [
                'item_id' => $item->id,
                'admin_id' => auth()->id(),
                'changes' => $changes,
            ]);
        }

        $item->update($data);
        return redirect()->route('admin.inventory.index')->with('success', 'Data barang berhasil diupdate.');
    }

    public function destroy($id)
    {
        $item = InventoryItem::findOrFail($id);
        $item->delete();
        return redirect()->route('admin.inventory.index')->with('success', 'Barang berhasil dihapus.');
    }

    public function show($id)
    {
        $item = InventoryItem::findOrFail($id);
        return view('admin.inventory.show', compact('item'));
    }

    // Show borrow form
    public function showBorrowForm()
    {
        $categories = ['perkakas', 'bahan baku', 'device'];
        // exclude items marked as 'device rusak' and only show those with available stock
        $items = InventoryItem::where('category', '!=', 'device rusak')
            ->whereRaw('(total - borrowed) > 0')
            ->get();

        return view('admin.transactions.borrow', compact('items', 'categories'));
    }

    // Process borrow
    public function storeBorrow(Request $request)
    {
        $data = $request->validate([
            'category' => 'required|string|in:perkakas,bahan baku,device',
            'item_id' => 'required|exists:inventory_items,id',
            'quantity' => 'required|integer|min:1',
            'borrower' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'borrowed_at' => 'nullable|date',
            'expected_return_at' => 'nullable|date',
            'notes' => 'nullable|string',
            'completeness_on_borrow' => 'required|boolean',
            'completeness_notes_on_borrow' => 'nullable|string|required_if:completeness_on_borrow,0',
        ]);

        $item = InventoryItem::findOrFail($data['item_id']);
        if ($item->available < $data['quantity']) {
            return back()->withErrors(['quantity' => 'Jumlah yang dipinjam melebihi stok tersedia.'])->withInput();
        }

        $item->borrowed += $data['quantity'];
        $item->save();

        // create transaction record
        $txn = Transaction::create([
            'item_id' => $item->id,
            'admin_id' => auth()->id(),
            'borrower_name' => $data['borrower'] ?? null,
            'department' => $data['department'] ?? null,
            'quantity' => $data['quantity'],
            'borrowed_at' => $data['borrowed_at'] ?? now(),
            'expected_return_at' => $data['expected_return_at'] ?? null,
            'notes' => $data['notes'] ?? null,
            'status' => 'dipinjam',
            'completeness_on_borrow' => $data['completeness_on_borrow'],
            'completeness_notes_on_borrow' => $data['completeness_notes_on_borrow'] ?? null,
        ]);

        DB::table('logs')->insert([
            'item_id' => $item->id,
            'admin_id' => auth()->id(),
            'action' => 'borrow',
            'changes' => json_encode(['quantity' => $data['quantity'], 'borrower' => $data['borrower'] ?? null]),
            'category' => $item->category,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.transactions.show', $txn->id)->with('success', 'Peminjaman dicatat.');
    }

    // Show return form
    public function showReturnForm()
    {
        // exclude items marked as 'device rusak' from the return selector as well
        $items = InventoryItem::where('category', '!=', 'device rusak')
            ->where('borrowed', '>', 0)
            ->get();

        // filter & search for returned
        $returnedQuery = Transaction::with('item')
            ->where('status', 'returned')
            ->whereHas('item', function($q) { $q->where('category', '!=', 'device rusak'); });
        if ($search = request('search_returned')) {
            $returnedQuery->where(function($q) use ($search) {
                $q->whereHas('item', function($q2) use ($search) {
                    $q2->where('name', 'like', "%$search%");
                })
                ->orWhere('borrower_name', 'like', "%$search%")
                ->orWhere('department', 'like', "%$search%") ;
            });
        }
        if ($date = request('date_returned')) {
            $returnedQuery->whereDate('returned_at', $date);
        }
        $conditionReturned = request('condition_returned');
        Log::info('Condition filter applied', ['condition' => $conditionReturned]);
        if (!empty($conditionReturned)) {
            $returnedQuery->whereRaw('LOWER(transactions.condition) = ?', [strtolower($conditionReturned)]);
        }
        $returnedTxns = $returnedQuery->orderBy('returned_at', 'desc')->get();

        // filter & search for borrowed
        $borrowedQuery = Transaction::with('item')
            ->where('status', 'dipinjam')
            ->whereHas('item', function($q) { $q->where('category', '!=', 'device rusak'); });
        if ($search = request('search_borrowed')) {
            $borrowedQuery->where(function($q) use ($search) {
                $q->whereHas('item', function($q2) use ($search) {
                    $q2->where('name', 'like', "%$search%");
                })
                ->orWhere('borrower_name', 'like', "%$search%")
                ->orWhere('department', 'like', "%$search%") ;
            });
        }
        if ($date = request('date_borrowed')) {
            $borrowedQuery->whereDate('borrowed_at', $date);
        }
        $txns = $borrowedQuery->orderBy('borrowed_at', 'desc')->get();

        return view('admin.transactions.return', compact('items', 'txns', 'returnedTxns'));
    }

    // Process return
    public function storeReturn(Request $request)
    {
        $data = $request->validate([
            'item_id' => 'required|exists:inventory_items,id',
            'quantity' => 'required|integer|min:1',
            'returner' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'returned_at' => 'nullable|date',
            'condition' => 'nullable|string|in:lengkap,tidak_lengkap',
            'notes' => 'nullable|string',
            'transaction_id' => 'nullable|exists:transactions,id',
        ]);

        $item = InventoryItem::findOrFail($data['item_id']);
        if ($item->borrowed < $data['quantity']) {
            return back()->withErrors(['quantity' => 'Jumlah pengembalian melebihi jumlah yang dipinjam.'])->withInput();
        }

        // Decrease borrowed count
        $item->borrowed -= $data['quantity'];
        if ($item->borrowed < 0) $item->borrowed = 0;
        $item->save();

        // Update or create transaction record
        $txn = null;
        if (!empty($data['transaction_id'])) {
            $txn = Transaction::find($data['transaction_id']);
            if ($txn) {
                // if a borrowed_at value was supplied (edited), persist it back to the original transaction
                if (!empty($data['borrowed_at'])) {
                    $txn->borrowed_at = $data['borrowed_at'];
                }

                $txn->returned_at = $data['returned_at'] ?? now();
                $txn->status = 'dikembalikan';
                $txn->condition = $data['condition'] ?? $txn->condition;
                $txn->notes = trim(($txn->notes ?? '') . "\nReturn notes: " . ($data['notes'] ?? ''));
                $txn->save();
            }
        }

        if (!$txn) {
            $txn = Transaction::create([
                'item_id' => $item->id,
                'admin_id' => auth()->id(),
                'borrower_name' => $data['returner'] ?? ($data['borrower_name'] ?? null),
                'department' => $data['department'] ?? null,
                'quantity' => $data['quantity'],
                'returned_at' => $data['returned_at'] ?? now(),
                'condition' => $data['condition'] ?? null,
                'status' => 'dikembalikan',
                'notes' => $data['notes'] ?? null,
            ]);
        }

        DB::table('logs')->insert([
            'item_id' => $item->id,
            'admin_id' => auth()->id(),
            'action' => 'return',
            'changes' => json_encode(['quantity' => $data['quantity'], 'returner' => $data['returner'] ?? null, 'condition' => $data['condition'] ?? null]),
            'category' => $item->category,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // If the form was submitted from the return page, redirect back there and show the new record briefly
        if ($request->has('from_return_page')) {
            session()->flash('recent_txn', [
                'id' => $txn->id,
                'item_name' => optional($txn->item)->name,
                'quantity' => $txn->quantity,
                'borrowed_at' => $txn->borrowed_at ? $txn->borrowed_at->format('Y-m-d H:i') : null,
                'returned_at' => $txn->returned_at ? $txn->returned_at->format('Y-m-d H:i') : now()->format('Y-m-d H:i'),
                'returner' => $data['returner'] ?? $txn->borrower_name ?? null,
                'department' => $data['department'] ?? $txn->department ?? null,
                'condition' => $data['condition'] ?? $txn->condition ?? null,
                'notes' => $data['notes'] ?? $txn->notes ?? null,
            ]);
            return redirect()->route('admin.transactions.return.create');
        }

        return redirect()->route('admin.transactions.show', $txn->id)->with('success', 'Pengembalian dicatat.');
    }

    // List transactions
    public function transactionsIndex(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');
        $query = Transaction::with('item');
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('borrower_name', 'like', "%$search%")
                  ->orWhereHas('item', function($q2) use ($search) {
                      $q2->where('name', 'like', "%$search%");
                  });
            });
        }
        if ($status) {
            $query->where('status', $status);
        }
        $txns = $query->orderBy('created_at', 'desc')->get();
        return view('admin.transactions.index', compact('txns', 'search', 'status'));
    }

    // Show transaction detail
    public function transactionsShow(Request $request, $id)
    {
        $txn = Transaction::with('item')->findOrFail($id);
        $returnTo = $request->query('return_to'); // Get the return_to parameter
        return view('admin.transactions.show', compact('txn', 'returnTo'));
    }

    // Edit transaction
    public function transactionsEdit($id)
    {
        $txn = Transaction::findOrFail($id);
        $categories = ['perkakas', 'bahan baku', 'device'];
        $items = InventoryItem::where('category', '!=', 'device rusak')
            ->whereRaw('(total - borrowed) > 0')
            ->get();
        return view('admin.transactions.edit', compact('txn', 'items', 'categories'));
    }

    // Update transaction
    public function transactionsUpdate(Request $request, $id)
    {
        $txn = Transaction::findOrFail($id);
        $data = $request->validate([
            'borrower_name' => 'required|string|max:255',
            'department' => 'nullable|string|max:255',
            'category' => 'required|string|in:perkakas,bahan baku,device',
            'item_id' => 'required|exists:inventory_items,id',
            'quantity' => 'required|integer|min:1',
            'borrowed_at' => 'nullable|date',
            'expected_return_at' => 'nullable|date',
            'notes' => 'nullable|string',
            'status' => 'nullable|string',
            'completeness_on_borrow' => 'required|boolean',
            'completeness_notes_on_borrow' => 'nullable|string|required_if:completeness_on_borrow,0',
        ]);

        // Set completeness_notes_on_borrow to null if completeness_on_borrow is true
        if ($request->input('completeness_on_borrow')) {
            $data['completeness_notes_on_borrow'] = null;
        }

        // adjust inventory borrowed counts if item changed or quantity changed
        if ($txn->status == 'borrowed') {
            // revert old borrowed count
            if ($txn->item_id == $data['item_id']) {
                $delta = $data['quantity'] - $txn->quantity;
                $item = InventoryItem::findOrFail($data['item_id']);
                $item->borrowed += $delta;
                $item->save();
            } else {
                // move borrowed quantity to new item
                $oldItem = InventoryItem::findOrFail($txn->item_id);
                $oldItem->borrowed -= $txn->quantity;
                $oldItem->save();

                $newItem = InventoryItem::findOrFail($data['item_id']);
                $newItem->borrowed += $data['quantity'];
                $newItem->save();
            }
        }

        $txn->update([
            'borrower_name' => $data['borrower_name'],
            'department' => $data['department'] ?? null,
            'item_id' => $data['item_id'],
            'quantity' => $data['quantity'],
            'borrowed_at' => $data['borrowed_at'] ?? $txn->borrowed_at,
            'expected_return_at' => $data['expected_return_at'] ?? $txn->expected_return_at,
            'notes' => $data['notes'] ?? $txn->notes,
            'status' => $data['status'] ?? $txn->status,
            'completeness_on_borrow' => $data['completeness_on_borrow'],
            'completeness_notes_on_borrow' => $data['completeness_notes_on_borrow'] ?? null,
        ]);

        return redirect()->route('admin.transactions.show', $txn->id)->with('success', 'Transaksi diperbarui.');
    }

    // Destroy transaction
    public function transactionsDestroy($id)
    {
        $txn = Transaction::findOrFail($id);
        // if still borrowed, revert borrowed count
        if ($txn->status == 'borrowed') {
            $item = InventoryItem::find($txn->item_id);
            if ($item) {
                $item->borrowed -= $txn->quantity;
                if ($item->borrowed < 0) $item->borrowed = 0;
                $item->save();
            }
        }
        $txn->delete();
        return redirect()->route('admin.transactions.index')->with('success', 'Transaksi dihapus.');
    }

    // API to get inventory items by category
    public function getInventoryItemsByCategory(Request $request)
    {
        $category = $request->query('category');

        $items = InventoryItem::where('category', $category)
            ->where('category', '!=', 'device rusak')
            ->whereRaw('(total - borrowed) > 0')
            ->get(['id', 'name', 'total', 'borrowed']); // Select only necessary fields

        return response()->json($items);
    }
}
