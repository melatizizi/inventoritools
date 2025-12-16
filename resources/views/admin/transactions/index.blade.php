@extends('layouts.app')

@section('content')
@php
$statusMap = [
    'borrowed' => 'Dipinjam',
    'returned' => 'Dikembalikan',
    'cancelled' => 'Dibatalkan',
];
@endphp
<div class="mb-4 d-flex justify-content-between align-items-center">
    <h1 class="h3 fw-bold text-primary">Daftar Transaksi</h1>
    <div>
        <a href="{{ route('admin.transactions.borrow.create') }}" class="btn btn-success btn-sm">Catat Peminjaman</a>
        <a href="{{ route('admin.transactions.return.create') }}" class="btn btn-secondary btn-sm ms-2">Catat Pengembalian</a>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-info btn-sm ms-2">Kembali ke Dashboard</a>
    </div>
</div>
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.transactions.index') }}" class="row g-3">
            <div class="col-md-4">
                <label for="status" class="form-label">Filter Status</label>
                <select name="status" id="status" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="borrowed" {{ $status == 'borrowed' ? 'selected' : '' }}>Dipinjam</option>
                    <option value="returned" {{ $status == 'returned' ? 'selected' : '' }}>Dikembalikan</option>
                    <option value="cancelled" {{ $status == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>
            <div class="col-md-4">
                <label for="search" class="form-label">Pencarian</label>
                <input type="text" name="search" id="search" class="form-control" value="{{ $search }}" placeholder="Cari nama peminjam atau barang">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">Filter</button>
                <a href="{{ route('admin.transactions.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>
<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nama Peminjam</th>
                        <th>Barang</th>
                        <th>Jumlah</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Kelengkapan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($txns as $txn)
                    <tr>
                        <td>{{ $txn->id }}</td>
                        <td>{{ $txn->borrower_name ?? '-' }}</td>
                        <td>{{ $txn->item->name ?? '-' }}</td>
                        <td>{{ $txn->quantity }}</td>
                        <td>{{ $txn->created_at->format('Y-m-d') }}</td>
                        <td>{{ $statusMap[$txn->status] ?? ucfirst($txn->status) }}</td>
                        <td>
                            @if($txn->completeness_on_borrow)
                                Lengkap
                            @else
                                Tidak Lengkap
                                @if($txn->completeness_notes_on_borrow)
                                    <br><small>{{ $txn->completeness_notes_on_borrow }}</small>
                                @endif
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.transactions.show', $txn->id) }}" class="btn btn-sm btn-primary">Detail</a>
                            <a href="{{ route('admin.transactions.edit', $txn->id) }}" class="btn btn-sm btn-warning ms-1">Edit</a>
                            <form action="{{ route('admin.transactions.destroy', $txn->id) }}" method="POST" class="d-inline-block ms-1" onsubmit="return confirm('Hapus transaksi?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
