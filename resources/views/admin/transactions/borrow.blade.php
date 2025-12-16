@extends('layouts.app')

@section('content')
<div class="mb-4 text-center">
    <h1 class="display-5 fw-bold text-primary mb-2">Catat Peminjaman</h1>
    <p class="lead mb-4">Pilih barang dan masukkan jumlah yang dipinjam.</p>
</div>
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.transactions.borrow.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nama Peminjam</label>
                        <input type="text" name="borrower" class="form-control" placeholder="Nama lengkap" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Departemen / Divisi</label>
                        <input type="text" name="department" class="form-control" placeholder="Contoh: IT / Produksi">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori Barang</label>
                        <select name="category" id="category-select" class="form-select" required>
                            <option value="">Pilih kategori...</option>
                            @foreach($categories as $category)
                                <option value="{{ $category }}">{{ ucfirst($category) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Barang</label>
                        <select name="item_id" id="item-select" class="form-select" required disabled>
                            <option value="">Pilih barang...</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah</label>
                        <input type="number" name="quantity" class="form-control" min="1" value="1" required>
                    </div>
                    <div class="mb-3 row">
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Pinjam</label>
                            <input type="datetime-local" name="borrowed_at" class="form-control" value="{{ now()->format('Y-m-d\TH:i') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Estimasi Kembali</label>
                            <input type="date" name="expected_return_at" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kondisi Kelengkapan</label>
                        <div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="completeness_on_borrow" id="complete" value="1" checked>
                                <label class="form-check-label" for="complete">
                                    Lengkap
                                </label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="completeness_on_borrow" id="incomplete" value="0">
                                <label class="form-check-label" for="incomplete">
                                    Tidak Lengkap
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3" id="completeness-notes-container" style="display: none;">
                        <label class="form-label">Keterangan Kelengkapan</label>
                        <textarea name="completeness_notes_on_borrow" class="form-control" rows="3" placeholder="Jelaskan apa saja yang tidak lengkap..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea name="notes" class="form-control" rows="3"></textarea>
                    </div>
                    <button class="btn btn-primary">Simpan Peminjaman</button>
                    <a href="{{ route('admin.transactions.index') }}" class="btn btn-secondary ms-2">Batal</a>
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

    function filterItems() {
        const selectedCategory = categorySelect.value;
        itemSelect.innerHTML = '<option value="">Pilih barang...</option>'; // Clear existing options
        itemSelect.disabled = true; // Disable until items are loaded

        if (selectedCategory) {
            // Filter items from the allItems array
            const filteredItems = allItems.filter(item => item.category === selectedCategory && (item.total - item.borrowed) > 0);

            if (filteredItems.length > 0) {
                filteredItems.forEach(item => {
                    const option = document.createElement('option');
                    option.value = item.id;
                    option.textContent = `${item.name} — Tersedia: ${item.total - item.borrowed}`;
                    itemSelect.appendChild(option);
                });
                itemSelect.disabled = false;
            } else {
                itemSelect.innerHTML = '<option value="">Tidak ada barang tersedia di kategori ini</option>';
            }
        }
    }

    categorySelect.addEventListener('change', filterItems);

    // Initial call to set the correct state of the item dropdown
    filterItems();
});
</script>
@endsection
