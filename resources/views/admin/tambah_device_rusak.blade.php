@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="mb-4 text-center">
        <h2 class="fw-bold text-danger">Tambah Device Rusak</h2>
        <p class="text-muted">Isi form berikut untuk menambah device rusak ke inventaris.</p>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form method="POST" action="" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Device</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="type" class="form-label">Tipe Device</label>
                            <input type="text" class="form-control @error('type') is-invalid @enderror" id="type" name="type" value="{{ old('type') }}" list="type-list" required>
                            <datalist id="type-list">
                                @foreach($types as $t)
                                    <option value="{{ $t }}">
                                @endforeach
                            </datalist>
                            @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi (opsional)</label>
                            <textarea class="form-control" id="description" name="description" rows="2">{{ old('description') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label for="total" class="form-label">Jumlah Rusak</label>
                            <input type="number" class="form-control @error('total') is-invalid @enderror" id="total" name="total" min="1" value="{{ old('total', 1) }}" required>
                            @error('total')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="condition" class="form-label">Kondisi</label>
                            <select class="form-select @error('condition') is-invalid @enderror" id="condition" name="condition" required>
                                <option value="">Pilih Kondisi</option>
                                <option value="rusak ringan" @if(old('condition')=='rusak ringan') selected @endif>Rusak Ringan</option>
                                <option value="rusak berat" @if(old('condition')=='rusak berat') selected @endif>Rusak Berat</option>
                            </select>
                            @error('condition')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="returned" class="form-label">Status Pengembalian</label>
                            <select class="form-select @error('returned') is-invalid @enderror" id="returned" name="returned" required>
                                <option value="">Pilih Status</option>
                                <option value="0" @if(old('returned')=='0') selected @endif>Belum Dikembalikan</option>
                                <option value="1" @if(old('returned')=='1') selected @endif>Sudah Dikembalikan</option>
                            </select>
                            @error('returned')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="owner_name" class="form-label">Nama Pemilik</label>
                            <input type="text" class="form-control @error('owner_name') is-invalid @enderror" id="owner_name" name="owner_name" value="{{ old('owner_name') }}">
                            @error('owner_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="ticket_no" class="form-label">No Tiket</label>
                            <input type="text" class="form-control @error('ticket_no') is-invalid @enderror" id="ticket_no" name="ticket_no" value="{{ old('ticket_no') }}">
                            @error('ticket_no')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="department" class="form-label">Departemen/Unit</label>
                            <input type="text" class="form-control @error('department') is-invalid @enderror" id="department" name="department" value="{{ old('department') }}">
                            @error('department')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="received_at" class="form-label">Tanggal Masuk</label>
                                    <input type="date" class="form-control @error('received_at') is-invalid @enderror" id="received_at" name="received_at" value="{{ old('received_at') }}">
                                    @error('received_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="exit_date" class="form-label">Tanggal Keluar (opsional)</label>
                                    <input type="date" class="form-control @error('exit_date') is-invalid @enderror" id="exit_date" name="exit_date" value="{{ old('exit_date') }}">
                                    @error('exit_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="photo" class="form-label">Foto (opsional)</label>
                            <input type="file" class="form-control @error('photo') is-invalid @enderror" id="photo" name="photo" accept="image/png, image/jpeg, image/jpg, image/gif">
                            @error('photo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <a href="{{ route('admin.device-rusak.index') }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-danger">Tambah Device Rusak</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
