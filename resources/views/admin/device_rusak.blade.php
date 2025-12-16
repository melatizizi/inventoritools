@extends('layouts.app')

@section('content')
<div class="mb-4 text-center">
    <h1 class="display-5 fw-bold text-danger mb-2">Kelola Device Rusak</h1>
    <p class="lead mb-4">Daftar device yang berstatus rusak. Anda dapat menandai, memperbaiki, atau menghapus entri di sini.</p>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-danger text-white fw-bold d-flex justify-content-between align-items-center">
        <span>Daftar Device Rusak</span>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.device-rusak.tambah') }}" class="btn btn-light btn-sm">+ Tambah Device Rusak</a>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light btn-sm">Kembali ke Dashboard</a>
        </div>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-center mb-3">
            <div class="col-auto">
                <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control" placeholder="Cari nama device...">
            </div>
            <div class="col-auto">
                <select name="returned" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="0" @if(null !== request('returned') && request('returned') == '0') selected @endif>Belum Dikembalikan</option>
                    <option value="1" @if(null !== request('returned') && request('returned') == '1') selected @endif>Sudah Dikembalikan</option>
                </select>
            </div>
            <div class="col-auto">
                <select name="condition" class="form-select">
                    <option value="">Semua Kondisi</option>
                    <option value="rusak ringan" @if(null !== request('condition') && request('condition') == 'rusak ringan') selected @endif>Rusak Ringan</option>
                    <option value="rusak berat" @if(null !== request('condition') && request('condition') == 'rusak berat') selected @endif>Rusak Berat</option>
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-danger">Cari/Filter</button>
            </div>
        </form>
        @if($items->isEmpty())
            <div class="text-center py-4 text-muted">
                <i class="bi bi-exclamation-triangle display-4 mb-3"></i>
                <div>Tidak ada device rusak saat ini.</div>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-danger">
                        <tr>
                            <th>Nama Barang</th>
                            <th>Kondisi</th>
                            <th>Status</th>
                            <th>Nama Pemilik</th>
                            <th>No Tiket</th>
                            <th>Departemen/Unit</th>
                            <th>Tanggal Masuk</th>
                            <th>Tanggal Keluar</th>
                            <th>Foto</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $item)
                        <tr>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->condition ?? '-' }}</td>
                            <td>{{ $item->returned ? 'Dikembalikan' : 'Belum' }}</td>
                            <td>{{ $item->owner_name ?? '-' }}</td>
                            <td>{{ $item->ticket_no ?? '-' }}</td>
                            <td>{{ $item->department ?? '-' }}</td>
                            <td>{{ $item->received_at ? \Carbon\Carbon::parse($item->received_at)->format('Y-m-d') : '-' }}</td>
                            <td>{{ $item->exit_date ? \Carbon\Carbon::parse($item->exit_date)->format('Y-m-d') : '-' }}</td>
                            <td>
                                @if($item->photo_path)
                                    <div class="d-flex align-items-center gap-2">
                                        <a href="{{ Storage::url($item->photo_path) }}" target="_blank" title="Lihat Foto">
                                            <img src="{{ Storage::url($item->photo_path) }}" alt="Foto" style="width:48px;height:48px;object-fit:cover;border-radius:6px;">
                                        </a>
                                        <form action="{{ route('admin.device-rusak.photo.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus foto untuk {{ $item->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus Foto</button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-muted">Belum ada foto</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.device-rusak.show', $item->id) }}" class="btn btn-sm btn-info">Detail</a>
                                <a href="{{ route('admin.device-rusak.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.device-rusak.destroy', $item->id) }}" method="POST" class="d-inline-block" data-confirm-delete data-item-name="{{ $item->name }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
