@extends('layouts.app')

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-center">
    <h1 class="h3 fw-bold text-primary">Kelola Inventaris</h1>
    <div class="d-flex align-items-center">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-sm me-3">Kembali ke Dashboard</a>
        <a href="{{ route('admin.inventory.create') }}" class="btn btn-success btn-sm me-3">Tambah Barang</a>
        @if(session('success'))
            <div class="alert alert-success mb-0">{{ session('success') }}</div>
        @endif
    </div>
</div>
<form method="GET" class="row mb-3 g-2 align-items-center">
    <div class="col-auto">
        <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama barang...">
    </div>
    <div class="col-auto">
        <select name="category" class="form-select" onchange="this.form.submit()">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                @if($cat !== 'device rusak')
                    <option value="{{ $cat }}" @if($category == $cat) selected @endif>{{ ucfirst($cat) }}</option>
                @endif
            @endforeach
        </select>
    </div>
    <div class="col-auto">
        <select name="condition" class="form-select" onchange="this.form.submit()">
            <option value="">Semua Kondisi</option>
            <option value="baru" @if(request('condition') == 'baru') selected @endif>Baru</option>
            <option value="bekas" @if(request('condition') == 'bekas') selected @endif>Bekas</option>
            <option value="rusak" @if(request('condition') == 'rusak') selected @endif>Rusak</option>
            <option value="hilang" @if(request('condition') == 'hilang') selected @endif>Hilang</option>
        </select>
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-primary">Cari</button>
    </div>
</form>
<div class="table-responsive bg-white rounded shadow-sm">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-primary">
            <tr>
                <th>Nama Barang</th>
                <th>Spesifikasi Barang</th>
                <th>Kategori</th>
                <th>Kondisi</th>
                <th class="text-center">Total</th>
                <th class="text-center">Dipinjam</th>
                <th class="text-center">Rusak</th>
                <th class="text-center">Hilang</th>
                <th class="text-center">Kelengkapan</th>
                <th class="text-center">Tersedia</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $item)
                @if($item->category !== 'device rusak')
                <tr>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->type }}</td>
                    <td>{{ ucfirst($item->category) }}</td>
                    <td>{{ ucfirst($item->condition ?? 'baru') }}</td>
                    <td class="text-center">{{ $item->total }}</td>
                    <td class="text-center">{{ $item->borrowed }}</td>
                    <td class="text-center">{{ $item->broken }}</td>
                    <td class="text-center">{{ $item->lost }}</td>
                    <td class="text-center">
                        @if($item->completeness)
                            <span class="badge bg-success">Lengkap</span>
                        @else
                            <span class="badge bg-danger">Tidak Lengkap</span>
                        @endif
                    </td>
                    <td class="text-center">{{ $item->available }}</td>
                    <td class="text-center">
                        <a href="{{ route('admin.inventory.show', $item->id) }}" class="btn btn-sm btn-info text-white">Detail</a>
                        <a href="{{ route('admin.inventory.edit', $item->id) }}" class="btn btn-sm btn-warning ms-1">Edit</a>
                        <form action="{{ route('admin.inventory.destroy', $item->id) }}" method="POST" class="d-inline-block ms-1" data-confirm-delete data-item-name="{{ $item->name }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endif
            @endforeach
        </tbody>
    </table>
</div>
@endsection
