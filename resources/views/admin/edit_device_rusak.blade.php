@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="fw-bold text-danger mb-4">Edit Device Rusak</h2>
    <form method="POST" action="{{ route('admin.device-rusak.update', $item->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="name" class="form-label">Nama Device</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $item->name) }}" required>
        </div>
        <div class="mb-3">
            <label for="type" class="form-label">Tipe Device</label>
            <input type="text" class="form-control" id="type" name="type" value="{{ old('type', $item->type) }}" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Deskripsi</label>
            <textarea class="form-control" id="description" name="description">{{ old('description', $item->description) }}</textarea>
        </div>
        <div class="mb-3">
            <label for="total" class="form-label">Jumlah Rusak</label>
            <input type="number" class="form-control" id="total" name="total" value="{{ old('total', $item->total) }}" min="1" required>
        </div>
        <div class="mb-3">
            <label for="condition" class="form-label">Kondisi</label>
            <select class="form-select" id="condition" name="condition" required>
                <option value="">Pilih Kondisi</option>
                <option value="rusak ringan" @if(old('condition', $item->condition)=='rusak ringan') selected @endif>Rusak Ringan</option>
                <option value="rusak berat" @if(old('condition', $item->condition)=='rusak berat') selected @endif>Rusak Berat</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="returned" class="form-label">Status Pengembalian</label>
            <select class="form-select" id="returned" name="returned" required>
                <option value="">Pilih Status</option>
                <option value="0" @if(old('returned', $item->returned)==0) selected @endif>Belum Dikembalikan</option>
                <option value="1" @if(old('returned', $item->returned)==1) selected @endif>Sudah Dikembalikan</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="owner_name" class="form-label">Nama Pemilik</label>
            <input type="text" class="form-control" id="owner_name" name="owner_name" value="{{ old('owner_name', $item->owner_name) }}">
        </div>
        <div class="mb-3">
            <label for="ticket_no" class="form-label">No Tiket</label>
            <input type="text" class="form-control" id="ticket_no" name="ticket_no" value="{{ old('ticket_no', $item->ticket_no) }}">
        </div>
        <div class="mb-3">
            <label for="department" class="form-label">Departemen/Unit</label>
            <input type="text" class="form-control" id="department" name="department" value="{{ old('department', $item->department) }}">
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="received_at" class="form-label">Tanggal Masuk</label>
                    <input type="date" class="form-control @error('received_at') is-invalid @enderror" id="received_at" name="received_at" value="{{ old('received_at', optional($item->received_at)->format('Y-m-d')) }}">
                    @error('received_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="exit_date" class="form-label">Tanggal Keluar (opsional)</label>
                    <input type="date" class="form-control @error('exit_date') is-invalid @enderror" id="exit_date" name="exit_date" value="{{ old('exit_date', optional($item->exit_date)->format('Y-m-d')) }}">
                    @error('exit_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
        <div class="mb-2">
            <label class="form-label">Foto Saat Ini</label>
            <div>
                @if($item->photo_path)
                    <a href="{{ asset('storage/'.$item->photo_path) }}" target="_blank" title="Lihat Foto">
                        <img src="{{ asset('storage/'.$item->photo_path) }}" alt="Foto" style="width:72px;height:72px;object-fit:cover;border-radius:6px;">
                    </a>
                @else
                    <span class="text-muted">Belum ada foto</span>
                @endif
            </div>
        </div>
        <div class="mb-3">
            <label for="photo" class="form-label">Ganti/Upload Foto</label>
            <input type="file" class="form-control @error('photo') is-invalid @enderror" id="photo" name="photo" accept="image/png, image/jpeg, image/jpg, image/gif">
            @error('photo')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <div class="form-text">Maksimal 2MB. Format gambar (jpg, png, dll).</div>
        </div>

        <a href="{{ route('admin.device-rusak.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-danger">Simpan Perubahan</button>
    </form>
</div>
@endsection
