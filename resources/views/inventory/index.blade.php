@extends('layouts.app')

@section('content')
<div class="py-4">
    <h1 class="display-5 fw-bold mb-2 text-primary">Inventory Tools</h1>
    <p class="mb-4 text-secondary">Pantau ketersediaan alat, bahan, dan device secara real-time dengan tampilan modern dan informatif.</p>

    <div class="row mb-4 g-3">
        <div class="col-md-4">
            <div class="card border-primary shadow-sm">
                <div class="card-body text-center">
                    <div class="fs-2 fw-bold text-primary">{{ $items->count() }}</div>
                    <div class="text-secondary">Total Barang</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-success shadow-sm">
                <div class="card-body text-center">
                    <div class="fs-2 fw-bold text-success">{{ $items->sum('available') }}</div>
                    <div class="text-secondary">Total Tersedia</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-warning shadow-sm">
                <div class="card-body text-center">
                    <div class="fs-2 fw-bold text-warning">{{ $items->sum('borrowed') }}</div>
                    <div class="text-secondary">Total Dipinjam</div>
                </div>
            </div>
        </div>
    </div>

    <form method="GET" class="row mb-4 g-2 align-items-center justify-content-end">
        <div class="col-auto">
            <label for="search" class="form-label mb-0">Cari Barang:</label>
        </div>
        <div class="col-auto">
            <input type="text" id="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama barang di semua kategori..." autocomplete="off">
        </div>
        <div class="col-auto">
            <label class="form-label mb-0">Kategori:</label>
        </div>
        <div class="col-auto">
            <select name="category" onchange="this.form.submit()" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" @if($category == $cat) selected @endif>{{ ucfirst($cat) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">Cari</button>
        </div>
    </form>

    <div class="table-responsive rounded shadow-sm bg-white">
        @php
            $rusak = $items->where('category', 'device rusak');
            $lain = $items->where('category', '!=', 'device rusak');
        @endphp
        @if($lain->count())
        <table class="table table-hover align-middle mb-4">
            <thead class="table-primary">
                <tr>
                    <th>Nama Barang</th>
                    <th>Tipe</th>
                    <th>Deskripsi</th>
                    <th>Kategori</th>
                    <th class="text-center">Total Awal</th>
                    <th class="text-center">Dipinjam</th>
                    <th class="text-center">Tersedia</th>
                </tr>
            </thead>
            <tbody>
                @forelse($lain as $item)
                <tr>
                    <td class="fw-semibold text-dark">{{ $item->name }}</td>
                    <td>{{ $item->type }}</td>
                    <td class="text-secondary">{{ $item->description }}</td>
                    <td>
                        <span class="badge
                            @if($item->category=='perkakas') bg-primary
                            @elseif($item->category=='bahan baku') bg-warning text-dark
                            @elseif($item->category=='device') bg-info text-dark
                            @else bg-danger @endif">
                            {{ ucfirst($item->category) }}
                        </span>
                    </td>
                    <td class="text-center">{{ $item->total }}</td>
                    <td class="text-center">
                        @if($item->borrowed > 0)
                            <span class="badge bg-warning text-dark">{{ $item->borrowed }}</span>
                        @else
                            <span class="badge bg-light text-secondary">0</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($item->available > 0)
                            <span class="badge bg-success">{{ $item->available }}</span>
                        @else
                            <span class="badge bg-danger">0</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="py-4 text-center text-secondary">Tidak ada data inventaris.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        @endif
        @if($rusak->count())
        <h5 class="mt-4 mb-2 text-danger">Device Rusak</h5>
        <table class="table table-bordered align-middle mb-0">
            <thead class="table-danger">
                <tr>
                    <th>Nama Barang</th>
                    <th>Tipe</th>
                    <th>Deskripsi</th>
                    <th>Kategori</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rusak as $item)
                <tr>
                    <td class="fw-bold text-dark">{{ $item->name }}</td>
                    <td>{{ $item->type }}</td>
                    <td class="text-secondary">{{ $item->description }}</td>
                    <td><span class="badge bg-danger">Device Rusak</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
</div>
@endsection
