@extends('layouts.app')

@section('content')
<div class="mb-4 text-center">
    <h1 class="display-5 fw-bold text-warning mb-2">Laporan Device Rusak</h1>
    <p class="lead mb-4">Ringkasan berdasarkan periode (per hari, per bulan, per tahun). Periode aktif: {{ $period ?? ($month ?? $year) }}</p>
</div>

<div class="card border-0 shadow mb-4">
    <div class="card-body p-0">
        <div class="p-4 bg-warning text-dark rounded-top d-flex justify-content-between align-items-center">
            <div>
                <i class="bi bi-exclamation-triangle display-4 text-dark me-2"></i>
                <span class="h4 fw-bold align-middle">Laporan Device Rusak</span>
                <div class="text-dark-50">Sumber data diambil dari Kelola Device Rusak.</div>
            </div>
            <div>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-dark btn-sm">Kembali ke Dashboard</a>
            </div>
        </div>
        <div class="p-4 bg-white rounded-bottom">
            <form method="GET" class="row g-2 align-items-center mb-3" id="filterForm">
                <div class="col-auto">
                    <select name="scope" id="scope" class="form-select form-select-sm">
                        <option value="day" {{ ($scope ?? request('scope','month')) === 'day' ? 'selected' : '' }}>Per Hari</option>
                        <option value="month" {{ ($scope ?? request('scope','month')) === 'month' ? 'selected' : '' }}>Per Bulan</option>
                        <option value="year" {{ ($scope ?? request('scope','month')) === 'year' ? 'selected' : '' }}>Per Tahun</option>
                    </select>
                </div>
                <div class="col-auto" id="group-day">
                    <input type="date" name="date" value="{{ $date ?? request('date') }}" class="form-control form-control-sm">
                </div>
                <div class="col-auto" id="group-month">
                    <input type="month" name="month" value="{{ $month ?? request('month') }}" class="form-control form-control-sm">
                </div>
                <div class="col-auto" id="group-year">
                    <input type="number" name="year" min="2000" max="{{ now()->year + 1 }}" value="{{ $year ?? request('year', now()->year) }}" class="form-control form-control-sm" placeholder="YYYY">
                </div>
                <div class="col-auto">
                    <button class="btn btn-primary btn-sm">Terapkan</button>
                </div>

                <div class="col-auto ms-auto d-flex gap-2">
                    <a href="{{ route('admin.laporan.device-rusak.export', ['scope' => $scope ?? request('scope','month'), 'date' => $date ?? request('date'), 'month' => $month ?? request('month'), 'year' => $year ?? request('year')]) }}" class="btn btn-outline-dark btn-sm">Export CSV</a>
                    <a href="{{ route('admin.laporan.device-rusak.pdf', ['scope' => $scope ?? request('scope','month'), 'date' => $date ?? request('date'), 'month' => $month ?? request('month'), 'year' => $year ?? request('year')]) }}" class="btn btn-outline-dark btn-sm">Download PDF</a>
                    <a href="{{ route('admin.laporan.device-rusak.print', ['scope' => $scope ?? request('scope','month'), 'date' => $date ?? request('date'), 'month' => $month ?? request('month'), 'year' => $year ?? request('year')]) }}" target="_blank" class="btn btn-outline-dark btn-sm">Print</a>
                </div>
            </form>

            @php $effectiveScope = $scope ?? request('scope', 'month'); @endphp

            @if($logs->isEmpty())
                <div class="d-flex flex-column align-items-center justify-content-center py-4">
                    <i class="bi bi-exclamation-triangle display-1 text-secondary mb-3"></i>
                    <h5 class="text-secondary mb-2">Belum ada data untuk periode {{ $period ?? ($month ?? $year) }}</h5>
                    <p class="text-muted mb-0">Data diambil dari menu Kelola Device Rusak.</p>
                </div>
            @else
                <h6 class="fw-bold">
                    @if($effectiveScope === 'day')
                        Ringkasan per Hari
                    @elseif($effectiveScope === 'month')
                        Ringkasan per Bulan
                    @else
                        Ringkasan per Tahun
                    @endif
                </h6>
                <ul class="list-group mb-3">
                    @foreach($logs as $log)
                        @php
                            $params = ($effectiveScope === 'year')
                                ? ['scope' => 'month', 'month' => $log->date]
                                : ['scope' => 'day', 'date' => $log->date];
                        @endphp
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <a href="{{ route('admin.laporan.device-rusak.detail', $params) }}" class="text-decoration-none">
                                {{ $log->date }}
                            </a>
                            <span class="badge bg-warning text-dark rounded-pill">{{ $log->total }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</div>

<script>
(function() {
    const scopeEl = document.getElementById('scope');
    const gDay = document.getElementById('group-day');
    const gMonth = document.getElementById('group-month');
    const gYear = document.getElementById('group-year');

    function sync() {
        const v = scopeEl.value || '{{ $effectiveScope ?? 'month' }}';
        gDay.style.display = (v === 'day') ? '' : 'none';
        gMonth.style.display = (v === 'month') ? '' : 'none';
        gYear.style.display = (v === 'year') ? '' : 'none';
    }
    scopeEl.addEventListener('change', sync);
    sync();
})();
</script>
@endsection
