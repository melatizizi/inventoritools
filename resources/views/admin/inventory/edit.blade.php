@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm mt-4">
            <div class="card-header bg-primary text-white fw-bold">Edit Barang</div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.inventory.update', $item->id) }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Barang</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $item->name) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="type" class="form-label">Spesifikasi Barang</label>
                        <input type="text" class="form-control" id="type" name="type" value="{{ old('type', $item->type) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="description" name="description">{{ old('description', $item->description) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="category" class="form-label">Kategori</label>
                        <select class="form-select" id="category" name="category" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}" @if(old('category', $item->category) == $cat) selected @endif>{{ ucfirst($cat) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="condition" class="form-label">Kondisi</label>
                        <select class="form-select" id="condition" name="condition" required>
                            <option value="baru" @if(old('condition', $item->condition ?? 'baru') == 'baru') selected @endif>Baru</option>
                            <option value="bekas" @if(old('condition', $item->condition ?? 'baru') == 'bekas') selected @endif>Bekas</option>
                            <option value="rusak" @if(old('condition', $item->condition ?? 'baru') == 'rusak') selected @endif>Rusak</option>
                            <option value="hilang" @if(old('condition', $item->condition ?? 'baru') == 'hilang') selected @endif>Hilang</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="total" class="form-label">Total</label>
                        <input type="number" class="form-control" id="total" name="total" value="{{ old('total', $item->total) }}" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label for="borrowed" class="form-label">Dipinjam</label>
                        <input type="number" class="form-control" id="borrowed" name="borrowed" value="{{ old('borrowed', $item->borrowed) }}" min="0" required>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="completeness" name="completeness" value="1" {{ old('completeness', $item->completeness ?? false) ? 'checked' : '' }}>
                        <label class="form-check-label" for="completeness">Lengkap</label>
                    </div>

                    <div class="mb-3" id="completeness_notes_field" style="{{ old('completeness', $item->completeness ?? false) ? 'display: none;' : '' }}">
                        <label for="completeness_notes" class="form-label">Keterangan Kelengkapan</label>
                        <textarea class="form-control" id="completeness_notes" name="completeness_notes">{{ old('completeness_notes', $item->completeness_notes) }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary ms-2">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const completenessCheckbox = document.getElementById('completeness');
        const completenessNotesField = document.getElementById('completeness_notes_field');

        completenessCheckbox.addEventListener('change', function () {
            if (this.checked) {
                completenessNotesField.style.display = 'none';
            } else {
                completenessNotesField.style.display = 'block';
            }
        });

        // Initial check on page load
        if (completenessCheckbox.checked) {
            completenessNotesField.style.display = 'none';
        } else {
            completenessNotesField.style.display = 'block';
        }
    });
</script>
@endpush
