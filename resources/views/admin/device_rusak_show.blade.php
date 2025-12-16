@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="mb-4 text-center">
        <h2 class="fw-bold text-danger mb-2">Detail Device Rusak</h2>
        <p class="text-muted">Informasi lengkap mengenai device rusak: {{ $item->name }}</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-danger text-white fw-bold">
                    Detail Device
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Nama Device:</strong></div>
                        <div class="col-md-8">{{ $item->name }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Tipe Device:</strong></div>
                        <div class="col-md-8">{{ $item->type }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Deskripsi:</strong></div>
                        <div class="col-md-8">{{ $item->description ?? '-' }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Jumlah Rusak:</strong></div>
                        <div class="col-md-8">{{ $item->total }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Kondisi:</strong></div>
                        <div class="col-md-8">{{ $item->condition ?? '-' }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Status Pengembalian:</strong></div>
                        <div class="col-md-8">{{ $item->returned ? 'Sudah Dikembalikan' : 'Belum Dikembalikan' }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Nama Pemilik:</strong></div>
                        <div class="col-md-8">{{ $item->owner_name ?? '-' }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>No Tiket:</strong></div>
                        <div class="col-md-8">{{ $item->ticket_no ?? '-' }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Departemen/Unit:</strong></div>
                        <div class="col-md-8">{{ $item->department ?? '-' }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Tanggal Masuk:</strong></div>
                        <div class="col-md-8">{{ $item->received_at ? \Carbon\Carbon::parse($item->received_at)->format('Y-m-d') : '-' }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Tanggal Keluar:</strong></div>
                        <div class="col-md-8">{{ $item->exit_date ? \Carbon\Carbon::parse($item->exit_date)->format('Y-m-d') : '-' }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Foto:</strong></div>
                        <div class="col-md-8">
                            @if($item->photo_path)
                                <a href="{{ Storage::url($item->photo_path) }}" target="_blank">
                                    <img src="{{ Storage::url($item->photo_path) }}" alt="Foto Device" class="img-fluid rounded" style="max-width: 200px;">
                                </a>
                            @else
                                <span class="text-muted">Tidak ada foto</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-between">
                <a href="{{ route('admin.device-rusak.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
                <a href="{{ route('admin.device-rusak.edit', $item->id) }}" class="btn btn-warning">Edit Device</a>
            </div>
        </div>
    </div>
</div>
@endsection
