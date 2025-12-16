@extends('layouts.app')

@section('content')
<div class="mb-4 text-center">
    <h1 class="display-5 fw-bold text-primary mb-2">Edit Transaksi</h1>
    <p class="lead mb-4">Ubah detail transaksi peminjaman.</p>
</div>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form method="POST" action="{{ route('admin.transactions.update', $txn->id) }}">
                    @csrf
                    @method('PUT')
                    <table>
                        <tr>
                            <td><label class="form-label">Nama Peminjam</label></td>
                            <td><input type="text" name="borrower_name" class="form-control" value="{{ old('borrower_name', $txn->borrower_name) }}" required></td>
                        </tr>
                        <tr>
                            <td><label class="form-label">Departemen / Divisi</label></td>
                            <td><input type="text" name="department" class="form-control" value="{{ old('department', $txn->department) }}"></td>
                        </tr>
                        <tr>
                            <td><label class="form-label">Kategori Barang</label></td>
                            <td>
                                <select name="category" id="category-select" class="form-select" required>
                                    <option value="">Pilih kategori...</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category }}" @if(old('category', optional($txn->item)->category) == $category) selected @endif>{{ ucfirst($category) }}</option>
                                    @endforeach
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td><label class="form-label">Barang</label></td>
                            <td>
                                <select name="item_id" id="item-select" class="form-select" required disabled>
                                    <option value="">Pilih barang...</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td><label class="form-label">Jumlah</label></td>
                            <td><input type="number" name="quantity" class="form-control" min="1" value="{{ old('quantity', $txn->quantity) }}" required></td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="form-label">Tanggal Pinjam</label>
                                        <input type="datetime-local" name="borrowed_at" class="form-control" value="{{ old('borrowed_at', optional($txn->borrowed_at)->format('Y-m-d\TH:i')) }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Estimasi Kembali</label>
                                        <input type="date" name="expected_return_at" class="form-control" value="{{ old('expected_return_at', optional($txn->expected_return_at)->format('Y-m-d')) }}">
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td><label class="form-label">Keterangan</label></td>
                            <td><textarea name="notes" class="form-control" rows="3">{{ old('notes', $txn->notes) }}</textarea></td>
                        </tr>
                        <tr>
                            <td><label class="form-label">Kondisi Kelengkapan</label></td>
                            <td>
                                <div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="completeness_on_borrow" id="complete" value="1" {{ old('completeness_on_borrow', $txn->completeness_on_borrow) == 1 ? 'checked' : '' }}>
                                        <label class="form-check-label" for="complete">
                                            Lengkap
                                        </label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="completeness_on_borrow" id="incomplete" value="0" {{ old('completeness_on_borrow', $txn->completeness_on_borrow) == 0 ? 'checked' : '' }}>
                                        <label class="form-check-label" for="incomplete">
                                            Tidak Lengkap
                                        </label>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr id="completeness-notes-container" style="display: {{ old('completeness_on_borrow', $txn->completeness_on_borrow) == 1 ? 'none' : 'block' }};">
                            <td><label class="form-label">Keterangan Kelengkapan</label></td>
                            <td><textarea name="completeness_notes_on_borrow" class="form-control" rows="3" placeholder="Jelaskan apa saja yang tidak lengkap...">{{ old('completeness_notes_on_borrow', $txn->completeness_notes_on_borrow) }}</textarea></td>
                        </tr>
                        <tr>
                            <td><label class="form-label">Status</label></td>
                            <td>
                                <select name="status" class="form-select">
                                    <option value="borrowed" @if($txn->status=='borrowed') selected @endif>Dipinjam</option>
                                    <option value="returned" @if($txn->status=='returned') selected @endif>Dikembalikan</option>
                                    <option value="cancelled" @if($txn->status=='cancelled') selected @endif>Dibatalkan</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" align="right">
                                <button class="btn btn-primary">Simpan Perubahan</button>
                                <a href="{{ route('admin.transactions.index') }}" class="btn btn-secondary ms-2">Batal</a>
                            </td>
                        </tr>
                    </table>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const completenessRadios = document.querySelectorAll('input[name="completeness_on_borrow"]');
    const notesContainer = document.getElementById('completeness-notes-container');
    const notesTextarea = document.querySelector('textarea[name="completeness_notes_on_borrow"]');

    function toggleNotes() {
        const isIncomplete = document.querySelector('input[name="completeness_on_borrow"]:checked').value === '0';
        if (isIncomplete) {
            notesContainer.style.display = 'block';
            notesTextarea.setAttribute('required', 'required');
        } else {
            notesContainer.style.display = 'none';
            notesTextarea.removeAttribute('required');
            notesTextarea.value = '';
        }
    }

    completenessRadios.forEach(radio => {
        radio.addEventListener('change', toggleNotes);
    });

    // Initial check for completeness notes
    toggleNotes();

    // Category and Item filtering logic
    const categorySelect = document.getElementById('category-select');
    const itemSelect = document.getElementById('item-select');
    const allItems = @json($items); // All items passed from the controller
    const currentItemId = {{ old('item_id', $txn->item_id) }};
    const currentItemCategory = "{{ old('category', optional($txn->item)->category) }}";

    function filterItems(initialLoad = false) {
        const selectedCategory = categorySelect.value;
        itemSelect.innerHTML = '<option value="">Pilih barang...</option>'; // Clear existing options
        itemSelect.disabled = true; // Disable until items are loaded

        if (selectedCategory) {
            const filteredItems = allItems.filter(item => item.category === selectedCategory && (item.total - item.borrowed) > 0);

            if (filteredItems.length > 0) {
                filteredItems.forEach(item => {
                    const option = document.createElement('option');
                    option.value = item.id;
                    option.textContent = `${item.name} — Tersedia: ${item.total - item.borrowed}`;
                    if (initialLoad && item.id == currentItemId) {
                        option.selected = true;
                    }
                    itemSelect.appendChild(option);
                });
                itemSelect.disabled = false;
            } else {
                itemSelect.innerHTML = '<option value="">Tidak ada barang tersedia di kategori ini</option>';
            }
        }
    }

    categorySelect.addEventListener('change', () => filterItems(false));

    // Initial call to set the correct state of the item dropdown on page load
    if (currentItemCategory) {
        categorySelect.value = currentItemCategory;
        filterItems(true); // Pass true for initial load to pre-select the item
    } else {
        filterItems(false);
    }
});
</script>
@endsection
