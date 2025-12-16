@extends('layouts.app')

@section('content')
<div class="mb-4 text-center">
    <h1 class="display-6 fw-bold text-warning mb-2">Laporan Device Rusak</h1>
    <p class="lead mb-1">
        Periode: <strong>{{ $period }}</strong>
        <span class="badge bg-dark ms-2">
            Scope: {{ $scope === 'year' ? 'Tahun' : ($scope === 'month' ? 'Bulan' : 'Hari') }}
        </span>
        <span class="badge bg-secondary ms-2">Total Data: {{ $items->count() }}</span>
    </p>
    <p class="text-muted mb-0">Data diambil dari Kelola Device Rusak.</p>
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="btn-group">
        <a
            href="{{ route('admin.laporan.device-rusak', [
                'scope' => $scope,
                'date' => $date,
                'month' => $month,
                'year' => $year
            ]) }}"
            class="btn btn-outline-dark btn-sm"
            title="Kembali ke Ringkasan"
        >
            &larr; Kembali ke Ringkasan
        </a>
    </div>
    <div class="text-muted small">
        Dibuat: {{ now()->format('Y-m-d H:i') }}
    </div>
</div>

<div class="d-flex gap-2 justify-content-end mb-3">
    <a href="{{ route('admin.laporan.device-rusak.export', [
        'scope' => $scope,
        'date' => $date,
        'month' => $month,
        'year' => $year,
        'search' => request('search', $search ?? null),
        'condition' => request('condition', $condition ?? null),
        'returned' => request('returned', $returned ?? null),
        'type' => request('type', $type ?? null),
        'department' => request('department', $department ?? null),
    ]) }}" class="btn btn-outline-dark btn-sm">
        Export CSV
    </a>
    <a href="{{ route('admin.laporan.device-rusak.pdf', [
        'scope' => $scope,
        'date' => $date,
        'month' => $month,
        'year' => $year,
        'search' => request('search', $search ?? null),
        'condition' => request('condition', $condition ?? null),
        'returned' => request('returned', $returned ?? null),
        'type' => request('type', $type ?? null),
        'department' => request('department', $department ?? null),
    ]) }}" class="btn btn-outline-dark btn-sm">
        Download PDF
    </a>
    <a href="{{ route('admin.laporan.device-rusak.print', [
        'scope' => $scope,
        'date' => $date,
        'month' => $month,
        'year' => $year,
        'search' => request('search', $search ?? null),
        'condition' => request('condition', $condition ?? null),
        'returned' => request('returned', $returned ?? null),
        'type' => request('type', $type ?? null),
        'department' => request('department', $department ?? null),
    ]) }}" target="_blank" class="btn btn-outline-dark btn-sm">
        Print
    </a>
</div>
<div class="card border-0 shadow">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end mb-3">
            <input type="hidden" name="scope" value="{{ $scope }}">
            <input type="hidden" name="date" value="{{ $date }}">
            <input type="hidden" name="month" value="{{ $month }}">
            <input type="hidden" name="year" value="{{ $year }}">

            <div class="col-md-3">
                <label class="form-label form-label-sm">Pencarian</label>
                <input type="text" name="search" value="{{ request('search', $search ?? '') }}" class="form-control form-control-sm" placeholder="Nama/tipe/pemilik/ticket/departemen/deskripsi">
            </div>
            <div class="col-md-2">
                <label class="form-label form-label-sm">Kondisi</label>
                <select name="condition" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    <option value="rusak berat" {{ (request('condition', $condition ?? '') === 'rusak berat') ? 'selected' : '' }}>Rusak Berat</option>
                    <option value="rusak ringan" {{ (request('condition', $condition ?? '') === 'rusak ringan') ? 'selected' : '' }}>Rusak Ringan</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label form-label-sm">Status</label>
                <select name="returned" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    <option value="1" {{ (request('returned', (string)($returned ?? '')) === '1') ? 'selected' : '' }}>Sudah</option>
                    <option value="0" {{ (request('returned', (string)($returned ?? '')) === '0') ? 'selected' : '' }}>Belum</option>
                </select>
            </div>
            <div class="col-md-1 d-grid">
                <button class="btn btn-primary btn-sm">Filter</button>
            </div>
            <div class="col-md-1 d-grid">
                <a class="btn btn-outline-secondary btn-sm" href="{{ route('admin.laporan.device-rusak.detail', ['scope' => $scope, 'date' => $date, 'month' => $month, 'year' => $year]) }}">Reset</a>
            </div>
        </form>
        @if($items->isEmpty())
            <div class="d-flex flex-column align-items-center justify-content-center py-4">
                <i class="bi bi-exclamation-triangle display-1 text-secondary mb-3"></i>
                <h5 class="text-secondary mb-2">Tidak ada data perangkat rusak pada periode ini.</h5>
                <p class="text-muted mb-0">Silakan kembali ke ringkasan untuk memilih periode lain.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-striped table-bordered align-middle">
                    <thead class="table-warning">
                        <tr>
                            <th class="text-center" style="width:60px;">#</th>
                            <th class="text-start">Tanggal Masuk</th>
                            <th class="text-start">Tanggal Keluar</th>
                            <th class="text-start">Nama</th>
                            <th class="text-start">Spek</th>
                            <th class="text-center">Total</th>
                            <th class="text-center">Kondisi</th>
                            <th class="text-center">Status</th>
                            <th class="text-start">Pemilik</th>
                            <th class="text-start">Ticket</th>
                            <th class="text-start">Departemen</th>
                            <th class="text-start">Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $idx => $item)
                            <tr>
                                <td class="text-center">{{ $idx + 1 }}</td>
                                <td>{{ optional($item->created_at)->format('Y-m-d') }}</td>
                                <td>{{ optional($item->exit_date)->format('Y-m-d') ?? '-' }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->type }}</td>
                                <td class="text-center">{{ $item->total }}</td>
                                <td class="text-center">
                                    @if($item->condition === 'rusak berat')
                                        <span class="badge bg-danger">Rusak Berat</span>
                                    @elseif($item->condition === 'rusak ringan')
                                        <span class="badge bg-warning text-dark">Rusak Ringan</span>
                                    @else
                                        <span class="badge bg-secondary">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($item->returned)
                                        <span class="badge bg-success">Sudah Dikembalikan</span>
                                    @else
                                        <span class="badge bg-secondary">Belum</span>
                                    @endif
                                </td>
                                <td>{{ $item->owner_name ?? '-' }}</td>
                                <td>{{ $item->ticket_no ?? '-' }}</td>
                                <td>{{ $item->department ?? '-' }}</td>
                                <td>
                                    @php $desc = $item->description; @endphp
                                    @if(!empty($desc))
                                        <div class="small" title="{{ $desc }}">
                                            <span id="short-{{ $item->id }}">{{ \Illuminate\Support\Str::limit($desc, 200) }}</span>
                                            @if(\Illuminate\Support\Str::length($desc) > 200)
                                                <span id="full-{{ $item->id }}" class="d-none">{{ $desc }}</span>
                                                <button type="button" class="btn btn-link btn-sm p-0" onclick="toggleDesc('{{ $item->id }}', this)">Lihat selengkapnya</button>
                                            @endif
                                        </div>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
<style>
    .table-warning th {
        vertical-align: middle;
        padding: 0.5rem 0.75rem; /* Adjust padding to control height */
        border: 1px solid #dee2e6; /* Ensure borders are visible */
    }
    .table-bordered th,
    .table-bordered td {
        border: 1px solid #dee2e6;
    }
</style>
<script>
function toggleDesc(id, btn){
    var shortEl = document.getElementById('short-' + id);
    var fullEl  = document.getElementById('full-' + id);
    if (!shortEl || !fullEl) return;
    if (fullEl.classList.contains('d-none')) {
        fullEl.classList.remove('d-none');
        shortEl.classList.add('d-none');
        if (btn) btn.textContent = 'Sembunyikan';
    } else {
        fullEl.classList.add('d-none');
        shortEl.classList.remove('d-none');
        if (btn) btn.textContent = 'Lihat selengkapnya';
    }
}
</script>
@endsection
