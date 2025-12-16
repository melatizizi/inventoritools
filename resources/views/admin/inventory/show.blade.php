@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 fw-bold text-primary">Detail Inventaris: {{ $item->name }}</h1>
        <a href="{{ route('admin.inventory.index') }}" class="btn btn-secondary btn-sm">Kembali ke Daftar Inventaris</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white fw-bold">Informasi Barang</div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4"><strong>Nama Barang:</strong></div>
                <div class="col-md-8">{{ $item->name }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Spesifikasi Barang:</strong></div>
                <div class="col-md-8">{{ $item->type }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Deskripsi:</strong></div>
                <div class="col-md-8">{{ $item->description ?? '-' }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Kategori:</strong></div>
                <div class="col-md-8">{{ ucfirst($item->category) }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Kondisi:</strong></div>
                <div class="col-md-8">{{ ucfirst($item->condition ?? 'baru') }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Total:</strong></div>
                <div class="col-md-8">{{ $item->total }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Dipinjam:</strong></div>
                <div class="col-md-8">{{ $item->borrowed }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Rusak:</strong></div>
                <div class="col-md-8">{{ $item->broken }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Hilang:</strong></div>
                <div class="col-md-8">{{ $item->lost }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Tersedia:</strong></div>
                <div class="col-md-8">{{ $item->available }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Kelengkapan:</strong></div>
                <div class="col-md-8">
                    @if($item->completeness)
                        <span class="badge bg-success">Lengkap</span>
                    @else
                        <span class="badge bg-danger">Tidak Lengkap</span>
                    @endif
                </div>
            </div>
            @if(!$item->completeness && $item->completeness_notes)
            <div class="row mb-3">
                <div class="col-md-4"><strong>Keterangan Kelengkapan:</strong></div>
                <div class="col-md-8">{{ $item->completeness_notes }}</div>
            </div>
            @endif
            @if($item->owner_name)
            <div class="row mb-3">
                <div class="col-md-4"><strong>Nama Pemilik:</strong></div>
                <div class="col-md-8">{{ $item->owner_name }}</div>
            </div>
            @endif
            @if($item->ticket_no)
            <div class="row mb-3">
                <div class="col-md-4"><strong>Nomor Tiket:</strong></div>
                <div class="col-md-8">{{ $item->ticket_no }}</div>
            </div>
            @endif
            @if($item->department)
            <div class="row mb-3">
                <div class="col-md-4"><strong>Departemen:</strong></div>
                <div class="col-md-8">{{ $item->department }}</div>
            </div>
            @endif
            @if($item->received_at)
            <div class="row mb-3">
                <div class="col-md-4"><strong>Tanggal Diterima:</strong></div>
                <div class="col-md-8">{{ $item->received_at->format('d M Y') }}</div>
            </div>
            @endif
            @if($item->photo_path)
            <div class="row mb-3">
                <div class="col-md-4"><strong>Foto:</strong></div>
                <div class="col-md-8">
                    <img src="{{ asset('storage/' . $item->photo_path) }}" alt="Foto Barang" class="img-fluid" style="max-width: 300px;">
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
