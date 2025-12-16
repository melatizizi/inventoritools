<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InventoryItem;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Support\Facades\Storage;

class AdminDashboardController extends Controller
{
    // Hapus device rusak
    public function destroyDeviceRusak($id)
    {
        $item = InventoryItem::where('category', 'device rusak')->findOrFail($id);
        $item->delete();
        return redirect()->route('admin.device-rusak.index')->with('success', 'Device rusak berhasil dihapus!');
    }
    // Edit device rusak
    public function editDeviceRusak($id)
    {
        $item = InventoryItem::where('category', 'device rusak')->findOrFail($id);
        return view('admin.edit_device_rusak', compact('item'));
    }

    // Update device rusak
    public function updateDeviceRusak(Request $request, $id)
    {
        $item = InventoryItem::where('category', 'device rusak')->findOrFail($id);
        // Gunakan 'sometimes' agar form unggah cepat (hanya foto) tidak gagal validasi
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'type' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|nullable|string',
            'total' => 'sometimes|required|integer|min:1',
            'condition' => 'sometimes|in:rusak berat,rusak ringan',
            'returned' => 'sometimes|in:0,1',
            'owner_name' => 'sometimes|nullable|string|max:255',
            'ticket_no' => 'sometimes|nullable|string|max:255',
            'department' => 'sometimes|nullable|string|max:255',
            'received_at' => 'sometimes|nullable|date',
            'exit_date' => 'sometimes|nullable|date', // New field
            'photo' => 'sometimes|nullable|mimes:jpg,jpeg,png,gif|max:2048', // Updated validation
        ]);
        // Normalisasi nilai boolean
        if ($request->has('returned')) {
            $validated['returned'] = (bool) $request->input('returned');
        }

        // handle photo upload (replace old if new provided)
        if ($request->hasFile('photo')) {
            if ($item->photo_path && Storage::disk('public')->exists($item->photo_path)) {
                Storage::disk('public')->delete($item->photo_path);
            }
            $path = $request->file('photo')->store('device_rusak', 'public');
            $validated['photo_path'] = $path;
        }

        $item->update($validated);

        return redirect()->route('admin.device-rusak.index')->with('success', 'Data device rusak berhasil diperbarui!');
    }
    public function index(Request $request)
    {
        // Data inventaris
        $search = $request->get('search');
        $category = $request->get('category');
        $query = InventoryItem::query();
        if ($category) {
            $query->where('category', $category);
        }
        if ($search) {
            $query->where('name', 'like', "%$search%");
        }
        // Jangan tampilkan device rusak di kelola inventaris
        $query->where('category', '!=', 'device rusak');
        $items = $query->get();
        $categories = ['perkakas', 'bahan baku', 'device'];

        // Data laporan
        $today = now()->toDateString();
        $month = now()->format('Y-m');
        $year = now()->year;
        $logs = DB::table('logs')
            ->select(DB::raw('DATE(created_at) as date, COUNT(*) as total'))
            ->whereYear('created_at', $year)
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date', 'desc')
            ->get();

        return view('admin.dashboard', compact('items', 'categories', 'category', 'search', 'logs', 'today', 'month', 'year'));
    }
    // Tampilkan halaman laporan perubahan inventaris
    public function laporan(Request $request)
    {
        $scope = $request->get('scope', 'month'); // day|month|year
        $date = $request->get('date'); // YYYY-MM-DD
        $month = $request->get('month'); // YYYY-MM
        $year = $request->get('year') ?: now()->year;

        $query = \App\Models\Transaction::with('item');

        if ($scope === 'year') {
            $query->where(function($q) use ($year) {
                $q->whereYear('borrowed_at', $year)
                  ->orWhereYear('returned_at', $year);
            });
            $period = (string) $year;
        } elseif ($scope === 'month' && $month) {
            $query->where(function($q) use ($month) {
                $q->whereRaw("DATE_FORMAT(borrowed_at, '%Y-%m') = ?", [$month])
                  ->orWhereRaw("DATE_FORMAT(returned_at, '%Y-%m') = ?", [$month]);
            });
            $period = $month;
        } else { // Default to day if no scope or date provided
            if (!$date) {
                $date = now()->toDateString();
            }
            $query->where(function($q) use ($date) {
                $q->whereDate('borrowed_at', $date)
                  ->orWhereDate('returned_at', $date);
            });
            $period = $date;
            $scope = 'day';
        }

        $transactions = $query->orderBy('borrowed_at', 'desc')
                              ->orderBy('returned_at', 'desc')
                              ->get();

        return view('admin.laporan', compact('transactions', 'month', 'year', 'scope', 'date', 'period'));
    }

    // Export CSV untuk laporan peminjaman dan pengembalian
    public function exportLaporan(Request $request)
    {
        $scope = $request->get('scope', 'month'); // day|month|year
        $date = $request->get('date'); // YYYY-MM-DD
        $month = $request->get('month'); // YYYY-MM
        $year = $request->get('year') ?: now()->year;

        $query = \App\Models\Transaction::with('item');

        if ($scope === 'year') {
            $query->where(function($q) use ($year) {
                $q->whereYear('borrowed_at', $year)
                  ->orWhereYear('returned_at', $year);
            });
            $period = (string) $year;
        } elseif ($scope === 'month' && $month) {
            $query->where(function($q) use ($month) {
                $q->whereRaw("DATE_FORMAT(borrowed_at, '%Y-%m') = ?", [$month])
                  ->orWhereRaw("DATE_FORMAT(returned_at, '%Y-%m') = ?", [$month]);
            });
            $period = $month;
        } else { // Default to day if no scope or date provided
            if (!$date) {
                $date = now()->toDateString();
            }
            $query->where(function($q) use ($date) {
                $q->whereDate('borrowed_at', $date)
                  ->orWhereDate('returned_at', $date);
            });
            $period = $date;
            $scope = 'day';
        }

        $transactions = $query->orderBy('borrowed_at', 'desc')
                              ->orderBy('returned_at', 'desc')
                              ->get();

        $filename = 'laporan_peminjaman_pengembalian_' . $period . '.csv';
        $header = ['Tanggal Peminjaman', 'Tanggal Pengembalian', 'Nama Peminjam/Pengembali', 'Dept/Div', 'Barang', 'Jumlah', 'Kondisi Barang Saat Kembali'];

        ob_start();
        $handle = fopen('php://output', 'w');
        fputcsv($handle, $header);
        foreach ($transactions as $txn) {
            $row = [
                $txn->borrowed_at ? $txn->borrowed_at->format('Y-m-d H:i') : '-',
                $txn->returned_at ? $txn->returned_at->format('Y-m-d H:i') : '-',
                $txn->borrower_name ?? '-',
                $txn->department ?? '-',
                $txn->item->name ?? '-',
                $txn->quantity,
                $txn->condition ?? '-',
            ];
            fputcsv($handle, $row);
        }
        $csv = ob_get_clean();

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ]);
    }

    // Print view untuk laporan peminjaman dan pengembalian
    public function printLaporan(Request $request)
    {
        $scope = $request->get('scope', 'month'); // day|month|year
        $date = $request->get('date'); // YYYY-MM-DD
        $month = $request->get('month'); // YYYY-MM
        $year = $request->get('year') ?: now()->year;

        $query = \App\Models\Transaction::with('item');

        if ($scope === 'year') {
            $query->where(function($q) use ($year) {
                $q->whereYear('borrowed_at', $year)
                  ->orWhereYear('returned_at', $year);
            });
            $period = (string) $year;
        } elseif ($scope === 'month' && $month) {
            $query->where(function($q) use ($month) {
                $q->whereRaw("DATE_FORMAT(borrowed_at, '%Y-%m') = ?", [$month])
                  ->orWhereRaw("DATE_FORMAT(returned_at, '%Y-%m') = ?", [$month]);
            });
            $period = $month;
        } else { // Default to day if no scope or date provided
            if (!$date) {
                $date = now()->toDateString();
            }
            $query->where(function($q) use ($date) {
                $q->whereDate('borrowed_at', $date)
                  ->orWhereDate('returned_at', $date);
            });
            $period = $date;
            $scope = 'day';
        }

        $transactions = $query->orderBy('borrowed_at', 'desc')
                              ->orderBy('returned_at', 'desc')
                              ->get();

        return view('admin.laporan_print', compact('transactions', 'year', 'month', 'scope', 'date', 'period'));
    }

    // PDF export for laporan peminjaman dan pengembalian
    public function pdfLaporan(Request $request)
    {
        $scope = $request->get('scope', 'month'); // day|month|year
        $date = $request->get('date'); // YYYY-MM-DD
        $month = $request->get('month'); // YYYY-MM
        $year = $request->get('year') ?: now()->year;

        $query = \App\Models\Transaction::with('item');

        if ($scope === 'year') {
            $query->where(function($q) use ($year) {
                $q->whereYear('borrowed_at', $year)
                  ->orWhereYear('returned_at', $year);
            });
            $period = (string) $year;
        } elseif ($scope === 'month' && $month) {
            $query->where(function($q) use ($month) {
                $q->whereRaw("DATE_FORMAT(borrowed_at, '%Y-%m') = ?", [$month])
                  ->orWhereRaw("DATE_FORMAT(returned_at, '%Y-%m') = ?", [$month]);
            });
            $period = $month;
        } else { // Default to day if no scope or date provided
            if (!$date) {
                $date = now()->toDateString();
            }
            $query->where(function($q) use ($date) {
                $q->whereDate('borrowed_at', $date)
                  ->orWhereDate('returned_at', $date);
            });
            $period = $date;
            $scope = 'day';
        }

        $transactions = $query->orderBy('borrowed_at', 'desc')
                              ->orderBy('returned_at', 'desc')
                              ->get();

        $pdf = PDF::loadView('admin.laporan_pdf', compact('transactions', 'year', 'month', 'scope', 'date', 'period'))
            ->setPaper('a4', 'portrait')
            ->setOptions(['isRemoteEnabled' => true, 'dpi' => 150]);
        $filename = 'laporan_peminjaman_pengembalian_' . $period . '.pdf';
        return $pdf->download($filename);
    }

    // PDF export laporan device rusak (detail data sesuai periode & filter)
    public function pdfLaporanDeviceRusak(Request $request)
    {
        $scope = $request->get('scope', 'month'); // day|month|year
        $date = $request->get('date'); // YYYY-MM-DD
        $month = $request->get('month'); // YYYY-MM
        $year = $request->get('year') ?: now()->year;

        // Optional filters (sinkron dengan halaman detail)
        $search = $request->get('search');
        $condition = $request->get('condition');
        $returned = $request->get('returned');
        $type = $request->get('type');
        $department = $request->get('department');

        $query = InventoryItem::query()->where('category', 'device rusak');

        // Periode
        if ($scope === 'year') {
            $query->whereYear('created_at', $year);
            $period = (string) $year;
        } elseif ($scope === 'month' && $month) {
            $query->whereRaw("DATE_FORMAT(created_at, '%Y-%m') = ?", [$month]);
            $period = $month;
        } else {
            if (!$date) {
                $date = now()->toDateString();
            }
            $query->whereDate('created_at', $date);
            $period = $date;
            $scope = 'day';
        }

        // Filter
        if (!empty($search)) {
            $like = '%' . $search . '%';
            $query->where(function($q) use ($like) {
                $q->where('name', 'like', $like)
                  ->orWhere('type', 'like', $like)
                  ->orWhere('owner_name', 'like', $like)
                  ->orWhere('ticket_no', 'like', $like)
                  ->orWhere('department', 'like', $like)
                  ->orWhere('description', 'like', $like);
            });
        }
        if (!empty($condition) && in_array($condition, ['rusak berat', 'rusak ringan'])) {
            $query->where('condition', $condition);
        }
        if ($returned !== null && $returned !== '') {
            $query->where('returned', (bool) $returned);
        }
        if (!empty($type)) {
            $query->where('type', $type);
        }
        if (!empty($department)) {
            $query->where('department', 'like', '%' . $department . '%');
        }

        $items = $query->orderBy('created_at', 'desc')->get();

        $pdf = PDF::loadView(
                'admin.laporan_device_rusak_detail_pdf',
                compact('items', 'scope', 'date', 'month', 'year', 'period')
            )
            ->setPaper('a4', 'portrait') // Default to portrait
            ->setOptions(['isRemoteEnabled' => true, 'dpi' => 150]);

        return $pdf->download('laporan_device_rusak_' . $period . '.pdf');
    }

    // Print view laporan device rusak (detail data sesuai periode & filter)
    public function printLaporanDeviceRusak(Request $request)
    {
        $scope = $request->get('scope', 'month'); // day|month|year
        $date = $request->get('date'); // YYYY-MM-DD
        $month = $request->get('month'); // YYYY-MM
        $year = $request->get('year') ?: now()->year;

        // Optional filters (sinkron dengan halaman detail)
        $search = $request->get('search');
        $condition = $request->get('condition');
        $returned = $request->get('returned');
        $type = $request->get('type');
        $department = $request->get('department');

        $query = InventoryItem::query()->where('category', 'device rusak');

        // Periode
        if ($scope === 'year') {
            $query->whereYear('created_at', $year);
            $period = (string) $year;
        } elseif ($scope === 'month' && $month) {
            $query->whereRaw("DATE_FORMAT(created_at, '%Y-%m') = ?", [$month]);
            $period = $month;
        } else {
            if (!$date) {
                $date = now()->toDateString();
            }
            $query->whereDate('created_at', $date);
            $period = $date;
            $scope = 'day';
        }

        // Filter
        if (!empty($search)) {
            $like = '%' . $search . '%';
            $query->where(function($q) use ($like) {
                $q->where('name', 'like', $like)
                  ->orWhere('type', 'like', $like)
                  ->orWhere('owner_name', 'like', $like)
                  ->orWhere('ticket_no', 'like', $like)
                  ->orWhere('department', 'like', $like)
                  ->orWhere('description', 'like', $like);
            });
        }
        if (!empty($condition) && in_array($condition, ['rusak berat', 'rusak ringan'])) {
            $query->where('condition', $condition);
        }
        if ($returned !== null && $returned !== '') {
            $query->where('returned', (bool) $returned);
        }
        if (!empty($type)) {
            $query->where('type', $type);
        }
        if (!empty($department)) {
            $query->where('department', 'like', '%' . $department . '%');
        }

        $items = $query->orderBy('created_at', 'desc')->get();

        return view('admin.laporan_device_rusak_detail_print', compact('items', 'scope', 'date', 'month', 'year', 'period'));
    }
    // Tampilkan halaman laporan device rusak (berdasarkan data kelola device rusak)
    public function laporanDeviceRusak(Request $request)
    {
        $scope = $request->get('scope', 'month'); // day|month|year
        $date = $request->get('date'); // YYYY-MM-DD
        $month = $request->get('month'); // YYYY-MM
        $year = $request->get('year') ?: now()->year;

        $base = InventoryItem::query()->where('category', 'device rusak');
        $period = '';

        if ($scope === 'day') {
            if (!$date) {
                $date = now()->toDateString();
            }
            $base->whereDate('created_at', $date);
            $logs = $base->select(DB::raw('DATE(created_at) as date, COUNT(*) as total'))
                ->groupBy(DB::raw('DATE(created_at)'))
                ->orderBy('date', 'desc')
                ->get();
            $period = $date;
        } elseif ($scope === 'year') {
            $base->whereYear('created_at', $year);
            $logs = $base->select(DB::raw("DATE_FORMAT(created_at, '%Y-%m') as date, COUNT(*) as total"))
                ->groupBy(DB::raw("DATE_FORMAT(created_at, '%Y-%m')"))
                ->orderBy('date', 'desc')
                ->get();
            $period = (string) $year;
        } else { // Default to month
            if (!$month) {
                $month = now()->format('Y-m');
            }
            $base->whereRaw("DATE_FORMAT(created_at, '%Y-%m') = ?", [$month]);
            $logs = $base->select(DB::raw('DATE(created_at) as date, COUNT(*) as total'))
                ->groupBy(DB::raw('DATE(created_at)'))
                ->orderBy('date', 'desc')
                ->get();
            $period = $month;
        }

        return view('admin.laporan_device_rusak', compact('logs', 'year', 'month', 'scope', 'date', 'period'));
    }

    // Export CSV untuk laporan device rusak (harian/bulanan/tahunan)
    public function exportLaporanDeviceRusak(Request $request)
    {
        $scope = $request->get('scope', 'month'); // day|month|year
        $date = $request->get('date'); // YYYY-MM-DD
        $month = $request->get('month'); // YYYY-MM
        $year = $request->get('year') ?: now()->year;

        // Optional filters (ikut halaman detail jika dikirim)
        $search = $request->get('search');
        $condition = $request->get('condition'); // 'rusak berat'|'rusak ringan'
        $returned = $request->get('returned');   // '1'|'0'|null
        $type = $request->get('type');
        $department = $request->get('department');

        $query = InventoryItem::query()->where('category', 'device rusak');

        // Scope/Periode
        if ($scope === 'year') {
            $query->whereYear('created_at', $year);
            $period = (string) $year;
        } elseif ($scope === 'month' && $month) {
            $query->whereRaw("DATE_FORMAT(created_at, '%Y-%m') = ?", [$month]);
            $period = $month;
        } else {
            if (!$date) {
                $date = now()->toDateString();
            }
            $query->whereDate('created_at', $date);
            $period = $date;
            $scope = 'day';
        }

        // Apply filters
        if (!empty($search)) {
            $like = '%' . $search . '%';
            $query->where(function($q) use ($like) {
                $q->where('name', 'like', $like)
                  ->orWhere('type', 'like', $like)
                  ->orWhere('owner_name', 'like', $like)
                  ->orWhere('ticket_no', 'like', $like)
                  ->orWhere('department', 'like', $like)
                  ->orWhere('description', 'like', $like);
            });
        }
        if (!empty($condition) && in_array($condition, ['rusak berat', 'rusak ringan'])) {
            $query->where('condition', $condition);
        }
        if ($returned !== null && $returned !== '') {
            $query->where('returned', (bool) $returned);
        }
        if (!empty($type)) {
            $query->where('type', $type);
        }
        if (!empty($department)) {
            $query->where('department', 'like', '%' . $department . '%');
        }

        $items = $query->orderBy('created_at', 'desc')->get();

        $filename = 'laporan_device_rusak_' . $period . '.csv';

        ob_start();
        $handle = fopen('php://output', 'w');
        fputcsv($handle, ['Tanggal Input', 'Nama', 'Tipe', 'Total', 'Kondisi', 'Returned', 'Pemilik', 'Ticket', 'Departemen', 'Deskripsi']);
        foreach ($items as $it) {
            fputcsv($handle, [
                optional($it->created_at)->format('Y-m-d H:i'),
                $it->name,
                $it->type,
                $it->total,
                $it->condition ?: '-',
                $it->returned ? 'Sudah' : 'Belum',
                $it->owner_name ?: '-',
                $it->ticket_no ?: '-',
                $it->department ?: '-',
                preg_replace("/\r\n|\r|\n/", ' ', (string) $it->description),
            ]);
        }
        $csv = ob_get_clean();

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ]);
    }

    // Detail data untuk laporan device rusak (klik per tanggal/bulan/tahun)
    public function laporanDeviceRusakDetail(Request $request)
    {
        $scope = $request->get('scope', 'day'); // day|month|year
        $date = $request->get('date'); // YYYY-MM-DD
        $month = $request->get('month'); // YYYY-MM
        $year = $request->get('year') ?: now()->year;

        // Filters
        $search = $request->get('search');
        $condition = $request->get('condition'); // 'rusak berat'|'rusak ringan'
        $returned = $request->get('returned');   // '1'|'0'|null
        $type = $request->get('type');
        $department = $request->get('department');

        $query = InventoryItem::query()->where('category', 'device rusak');

        // Scope/Periode
        if ($scope === 'year') {
            $query->whereYear('created_at', $year);
            $period = (string) $year;
        } elseif ($scope === 'month' && $month) {
            $query->whereRaw("DATE_FORMAT(created_at, '%Y-%m') = ?", [$month]);
            $period = $month;
        } else {
            if (!$date) {
                $date = now()->toDateString();
            }
            $query->whereDate('created_at', $date);
            $period = $date;
            $scope = 'day';
        }

        // Apply filters
        if (!empty($search)) {
            $like = '%' . $search . '%';
            $query->where(function($q) use ($like) {
                $q->where('name', 'like', $like)
                  ->orWhere('type', 'like', $like)
                  ->orWhere('owner_name', 'like', $like)
                  ->orWhere('ticket_no', 'like', $like)
                  ->orWhere('department', 'like', $like)
                  ->orWhere('description', 'like', $like);
            });
        }
        if (!empty($condition) && in_array($condition, ['rusak berat', 'rusak ringan'])) {
            $query->where('condition', $condition);
        }
        if ($returned !== null && $returned !== '') {
            $query->where('returned', (bool) $returned);
        }
        if (!empty($type)) {
            $query->where('type', $type);
        }
        if (!empty($department)) {
            $query->where('department', 'like', '%' . $department . '%');
        }

        $items = $query->orderBy('created_at', 'desc')->get();

        // Options for dropdowns
        $types = InventoryItem::where('category', 'device rusak')->distinct()->pluck('type');
        $departments = InventoryItem::where('category', 'device rusak')
            ->whereNotNull('department')
            ->distinct()
            ->pluck('department');

        return view('admin.laporan_device_rusak_detail', compact(
            'items', 'scope', 'date', 'month', 'year', 'period',
            'search', 'condition', 'returned', 'type', 'department', 'types', 'departments'
        ));
    }

    // Tampilkan halaman kelola device rusak
    public function deviceRusak(Request $request)
    {
        $search = $request->get('search');
        $returned = $request->get('returned');
        $condition = $request->get('condition');

        // For debugging: inspect request parameters
        // dd($request->all());

        $query = InventoryItem::where('category', 'device rusak');

        if ($search) {
            $query->where('name', 'like', "%$search%");
        }

        if ($returned !== null && $returned !== '') {
            // Convert '0' or '1' string to boolean for database comparison
            $query->where('returned', (bool) $returned);
        }

        if (!empty($condition)) {
            $query->where('condition', $condition);
        }

        // For debugging: inspect the generated query
        // dd($query->toSql(), $query->getBindings());

        $items = $query->get();
        return view('admin.device_rusak', compact('items', 'search', 'returned', 'condition'));
    }

    public function tambahDeviceRusak(Request $request)
    {
        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'type' => 'required|string|max:255',
                'description' => 'nullable|string',
                'total' => 'required|integer|min:1',
                'condition' => 'nullable|in:rusak berat,rusak ringan',
                'returned' => 'nullable|in:0,1',
                'owner_name' => 'nullable|string|max:255',
                'ticket_no' => 'nullable|string|max:255',
                'department' => 'nullable|string|max:255',
                'received_at' => 'nullable|date',
                'photo' => 'nullable|image|max:2048',
            ]);

            $photoPath = null;
            if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('device_rusak', 'public');
            }

            InventoryItem::create([
                'name' => $validated['name'],
                'type' => $validated['type'],
                'description' => $validated['description'] ?? null,
                'category' => 'device rusak',
                'total' => $validated['total'],
                'borrowed' => 0,
                'condition' => $validated['condition'] ?? null,
                'returned' => (null !== $validated['returned']) ? (bool) $validated['returned'] : false,
                'owner_name' => $validated['owner_name'] ?? null,
                'ticket_no' => $validated['ticket_no'] ?? null,
                'department' => $validated['department'] ?? null,
                'received_at' => $validated['received_at'] ?? null,
                'exit_date' => $validated['exit_date'] ?? null, // New field
                'photo_path' => $photoPath,
            ]);

            return redirect()->route('admin.device-rusak.index')->with('success', 'Device rusak berhasil ditambahkan!');
        }
        $types = InventoryItem::where('category', 'device rusak')->distinct()->pluck('type');
        return view('admin.tambah_device_rusak', compact('types'));
    }

    // Tampilkan detail device rusak
    public function showDeviceRusak($id)
    {
        $item = InventoryItem::where('category', 'device rusak')->findOrFail($id);
        return view('admin.device_rusak_show', compact('item'));
    }

    // Hapus foto untuk device rusak (hanya foto, item tetap ada)
    public function destroyDeviceRusakPhoto($id)
    {
        $item = InventoryItem::where('category', 'device rusak')->findOrFail($id);

        if ($item->photo_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($item->photo_path)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($item->photo_path);
        }

        $item->photo_path = null;
        $item->save();

        return back()->with('success', 'Foto device rusak berhasil dihapus.');
    }

    // Show change password form
    public function showChangePasswordForm()
    {
        return view('admin.settings.change_password');
    }

    // Handle change password
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        $user = auth()->user();

        // Check if current password is correct
        if (!\Illuminate\Support\Facades\Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password lama tidak sesuai.']);
        }

        // Update password and password hint
        $user->password = \Illuminate\Support\Facades\Hash::make($request->new_password);
        $user->password_hint = \App\Models\User::generatePasswordHint($request->new_password);
        $user->save();

        return back()->with('success', 'Password berhasil diubah.');
    }

    // Show profile page
    public function showProfile()
    {
        $user = auth()->user();

        return view('admin.settings.profile', compact('user'));
    }
}
