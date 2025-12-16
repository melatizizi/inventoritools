@extends('layouts.app')

@section('content')
<div class="mb-4 text-center">
    <h1 class="display-5 fw-bold text-primary mb-2">Admin Dashboard</h1>
    <p class="lead mb-4">Selamat datang, admin! Kelola inventaris dan pantau laporan perubahan dengan mudah.</p>
</div>
<div id="dashboardMenu" class="d-flex flex-column align-items-center my-5">
    <!-- Baris 1: Inventaris & Laporan Perubahan -->
    <div class="d-flex flex-row dashboard-menu-flex mb-4" style="gap:0.5rem;">
        <div class="dashboard-menu-col">
            <div class="card border-0 shadow h-100 hover-shadow bg-gradient bg-info bg-opacity-75 text-white dashboard-menu-card" style="cursor:pointer;transition:box-shadow .2s;" onclick="window.location.href='{{ route('admin.inventory.index') }}'">
                <div class="card-body text-center py-5">
                    <i class="bi bi-box-seam display-3 text-white mb-3"></i>
                    <h4 class="fw-bold mb-2">Kelola Inventaris</h4>
                    <p class="mb-0">Lihat, cari, dan edit data inventaris dengan mudah.</p>
                </div>
            </div>
        </div>
        <div class="dashboard-menu-col">
            <div class="card border-0 shadow h-100 hover-shadow text-white dashboard-menu-card bg-purple-custom" style="cursor:pointer;transition:box-shadow .2s;" onclick="window.location.href='{{ route('admin.laporan.index') }}'">
                <div class="card-body text-center py-5">
                    <i class="bi bi-clipboard-data display-3 text-white mb-3"></i>
                    <h4 class="fw-bold mb-2">Laporan Perubahan</h4>
                    <p class="mb-0">Pantau laporan harian, bulanan, dan tahunan inventaris.</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Baris 2: Device Rusak -->
    <div class="d-flex flex-row dashboard-menu-flex mt-3" style="gap:0.5rem;">
        <div class="dashboard-menu-col">
            <div class="card border-0 shadow h-100 hover-shadow bg-gradient bg-success bg-opacity-75 text-white dashboard-menu-card dashboard-menu-card-large" style="cursor:pointer;transition:box-shadow .2s;min-height:140px;" onclick="window.location.href='{{ route('admin.transactions.index') }}'">
                <div class="card-body text-center py-5" style="font-size:1.15rem;">
                    <i class="bi bi-arrow-right-square display-3 text-white mb-3"></i>
                    <h4 class="fw-bold mb-2 text-white">Catat Peminjaman</h4>
                    <p class="mb-0">Cepat catat barang yang dipinjam oleh pegawai.</p>
                </div>
            </div>
        </div>
        <div class="dashboard-menu-col">
            <div class="card border-0 shadow h-100 hover-shadow bg-gradient bg-secondary bg-opacity-80 text-white dashboard-menu-card dashboard-menu-card-large" style="cursor:pointer;transition:box-shadow .2s;min-height:140px;" onclick="window.location.href='{{ route('admin.transactions.return.create') }}'">
                <div class="card-body text-center py-5" style="font-size:1.15rem;">
                    <i class="bi bi-arrow-left-square display-3 text-white mb-3"></i>
                    <h4 class="fw-bold mb-2 text-white">Catat Pengembalian</h4>
                    <p class="mb-0">Catat barang yang dikembalikan dengan cepat.</p>
                </div>
            </div>
        </div>
        <div class="dashboard-menu-col">
            <div class="card border-0 shadow h-100 hover-shadow bg-gradient bg-danger bg-opacity-75 text-white dashboard-menu-card dashboard-menu-card-large" style="cursor:pointer;transition:box-shadow .2s;min-height:140px;" onclick="window.location.href='{{ route('admin.device-rusak.index') }}'">
                <div class="card-body text-center py-5" style="font-size:1.15rem;">
                    <i class="bi bi-tools display-3 text-white mb-3"></i>
                    <h4 class="fw-bold mb-2 text-white">Kelola Device Rusak</h4>
                    <p class="mb-0 text-white">Kelola data device rusak secara otomatis.</p>
                </div>
            </div>
        </div>
        <div class="dashboard-menu-col">
            <div class="card border-0 shadow h-100 hover-shadow bg-gradient bg-warning bg-opacity-75 text-white dashboard-menu-card dashboard-menu-card-large" style="cursor:pointer;transition:box-shadow .2s;min-height:140px;" onclick="window.location.href='{{ route('admin.laporan.device-rusak') }}'">
                <div class="card-body text-center py-5" style="font-size:1.15rem;">
                    <i class="bi bi-exclamation-triangle display-3 text-white mb-3"></i>
                    <h4 class="fw-bold mb-2 text-white">Laporan Device Rusak</h4>
                    <p class="mb-0 text-white">Lihat laporan device rusak secara berkala.</p>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="inventarisSection" style="display:none;">
    <div class="card shadow-sm mb-4 animate__animated animate__fadeIn bg-light bg-gradient">
        <div class="card-header bg-primary text-white fw-bold d-flex justify-content-between align-items-center">
            <span>Kelola Inventaris</span>
            <button class="btn btn-outline-light btn-sm" onclick="backToMenu()">Kembali ke Menu</button>
        </div>
        <div class="card-body">
            <form method="GET" class="row mb-3 g-2 align-items-center">
                <div class="col-auto">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama barang...">
                </div>
                <div class="col-auto">
                    <select name="category" class="form-select" onchange="this.form.submit()">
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
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-primary">
                        <tr>
                            <th>Nama Barang</th>
                            <th>Tipe</th>
                            <th>Kategori</th>
                            <th class="text-center">Total</th>
                            <th class="text-center">Dipinjam</th>
                            <th class="text-center">Tersedia</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $item)
                        <tr>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->type }}</td>
                            <td>{{ ucfirst($item->category) }}</td>
                            <td class="text-center">{{ $item->total }}</td>
                            <td class="text-center">{{ $item->borrowed }}</td>
                            <td class="text-center">{{ $item->available }}</td>
                            <td class="text-center">
                                <a href="{{ route('admin.inventory.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<div id="laporanSection" style="display:none;">
    <div class="card shadow-sm mb-4 animate__animated animate__fadeIn bg-light bg-gradient">
        <div class="card-header bg-success text-white fw-bold d-flex justify-content-between align-items-center">
            <span>Laporan Perubahan Inventaris</span>
            <button class="btn btn-outline-light btn-sm" onclick="backToMenu()">Kembali ke Menu</button>
        </div>
        <div class="card-body">
            <h6 class="fw-bold">Laporan Per Hari ({{ $today }})</h6>
            <ul class="list-group mb-3">
                @foreach($logs->where('date', $today) as $log)
                    <li class="list-group-item">{{ $log->date }}: {{ $log->total }} perubahan</li>
                @endforeach
                @if($logs->where('date', $today)->isEmpty())
                    <li class="list-group-item text-muted">Tidak ada perubahan hari ini.</li>
                @endif
            </ul>
            <h6 class="fw-bold">Laporan Bulanan ({{ $month }})</h6>
            <ul class="list-group mb-3">
                @foreach($logs->filter(fn($l) => str_starts_with($l->date, $month)) as $log)
                    <li class="list-group-item">{{ $log->date }}: {{ $log->total }} perubahan</li>
                @endforeach
                @if($logs->filter(fn($l) => str_starts_with($l->date, $month))->isEmpty())
                    <li class="list-group-item text-muted">Tidak ada perubahan bulan ini.</li>
                @endif
            </ul>
            <h6 class="fw-bold">Laporan Tahunan ({{ $year }})</h6>
            <ul class="list-group">
                @foreach($logs as $log)
                    <li class="list-group-item">{{ $log->date }}: {{ $log->total }} perubahan</li>
                @endforeach
                @if($logs->isEmpty())
                    <li class="list-group-item text-muted">Tidak ada perubahan tahun ini.</li>
                @endif
            </ul>
        </div>
    </div>
</div>
<div id="rusakSection" style="display:none;">
    <div class="mb-4">
        <h3 class="fw-bold text-danger text-center mb-4" style="letter-spacing:1px;">Manajemen Device Rusak</h3>
        <p class="text-center text-muted">Halaman manajemen device rusak tersedia di menu "Kelola Device Rusak".</p>
    </div>
</div>
@endsection
