@extends('layouts.app')

@section('content')
<div class="container py-4">
    <style>
        /* Page-local styles for Laporan Perubahan Inventaris */
        .inventory-report .report-header {
            background: linear-gradient(135deg,#6f42c1,#8a4de8);
            color: #fff;
            padding: 1.25rem 1.5rem;
            border-top-left-radius: .5rem;
            border-top-right-radius: .5rem;
        }
        .inventory-report .report-header .lead-small { color: rgba(255,255,255,0.85); font-size:0.95rem; }
        .inventory-report .report-body { padding: 1.25rem 1.5rem; background:#fff; border-bottom-left-radius:.5rem; border-bottom-right-radius:.5rem; }
        .inventory-report .list-group-item {
            display:flex; align-items:center; justify-content:space-between;
            padding:.7rem 1rem; border-radius:.45rem; margin-bottom:.5rem; border:1px solid rgba(0,0,0,0.04);
            transition:transform .08s ease, box-shadow .08s ease;
        }
        .inventory-report .list-group-item:hover{ transform:translateY(-3px); box-shadow:0 6px 18px rgba(99,102,241,0.08); }
        .inventory-report .list-group-item .date { font-weight:600; color:#333; }
        .inventory-report .list-group-item .meta { display:flex; gap:.6rem; align-items:center; }
        .inventory-report .badge-gradient {
            background: linear-gradient(90deg,#ffb86b,#ff7a59); color:#222; padding:.45rem .7rem; border-radius:999px; font-weight:700;
        }
        .inventory-report .empty-state { color:#6c757d; }
        @media (max-width:575px){ .inventory-report .report-header { text-align:center } .inventory-report .report-header .actions { margin-top:.6rem; }}
    </style>
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow animate__animated animate__fadeIn inventory-report">
                <div class="card-body p-0">
                    <div class="report-header d-flex justify-content-between align-items-center">
                        <div>
                            <i class="bi bi-journal-text display-6 text-white me-2"></i>
                            <span class="h5 fw-bold align-middle">Laporan Peminjaman dan Pengembalian</span>
                            <div class="lead-small">Data gabungan peminjaman dan pengembalian barang inventaris.</div>
                        </div>
                        <div class="actions">
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light btn-sm">Dashboard</a>
                        </div>
                    </div>
                    <div class="report-body">
                        <form method="GET" class="row g-2 align-items-end mb-3">
                            <div class="col-auto">
                                <label for="scopeFilter" class="form-label mb-1">Periode</label>
                                <select id="scopeFilter" name="scope" class="form-select form-select-sm" onchange="this.form.submit()">
                                    <option value="day" {{ ($scope ?? 'day') == 'day' ? 'selected' : '' }}>Harian</option>
                                    <option value="month" {{ ($scope ?? 'day') == 'month' ? 'selected' : '' }}>Bulanan</option>
                                    <option value="year" {{ ($scope ?? 'day') == 'year' ? 'selected' : '' }}>Tahunan</option>
                                </select>
                            </div>
                            <div class="col-auto">
                                <label for="dateInput" class="form-label mb-1">Tanggal</label>
                                @php
                                    $currentDate = $date ?? now()->toDateString();
                                    $currentMonth = $month ?? now()->format('Y-m');
                                    $currentYear = $year ?? now()->year;
                                @endphp
                                <input type="date" id="dateInput" name="date" value="{{ $currentDate }}" class="form-control form-control-sm {{ ($scope ?? 'day') == 'day' ? '' : 'd-none' }}">
                                <input type="month" id="monthInput" name="month" value="{{ $currentMonth }}" class="form-control form-control-sm {{ ($scope ?? 'day') == 'month' ? '' : 'd-none' }}">
                                <input type="number" id="yearInput" name="year" value="{{ $currentYear }}" class="form-control form-control-sm {{ ($scope ?? 'day') == 'year' ? '' : 'd-none' }}" min="2000" max="{{ now()->year }}">
                            </div>
                            <div class="col-auto">
                                <button class="btn btn-primary btn-sm">Filter</button>
                            </div>
                            <div class="col-auto ms-auto d-flex gap-2">
                                @php
                                    $exportParams = ['scope' => $scope ?? 'day'];
                                    if (($scope ?? 'day') == 'day') $exportParams['date'] = $currentDate;
                                    elseif (($scope ?? 'day') == 'month') $exportParams['month'] = $currentMonth;
                                    else $exportParams['year'] = $currentYear;
                                @endphp
                                <a href="{{ route('admin.laporan.export', $exportParams) }}" class="btn btn-outline-dark btn-sm">Export CSV</a>
                                <a href="{{ route('admin.laporan.pdf', $exportParams) }}" class="btn btn-outline-dark btn-sm">Download PDF</a>
                                <a href="{{ route('admin.laporan.print', $exportParams) }}" target="_blank" class="btn btn-outline-dark btn-sm">Print</a>
                            </div>
                        </form>
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                const scopeFilter = document.getElementById('scopeFilter');
                                const dateInput = document.getElementById('dateInput');
                                const monthInput = document.getElementById('monthInput');
                                const yearInput = document.getElementById('yearInput');

                                function toggleDateInputs() {
                                    const selectedScope = scopeFilter.value;
                                    dateInput.classList.add('d-none');
                                    monthInput.classList.add('d-none');
                                    yearInput.classList.add('d-none');

                                    if (selectedScope === 'day') {
                                        dateInput.classList.remove('d-none');
                                    } else if (selectedScope === 'month') {
                                        monthInput.classList.remove('d-none');
                                    } else if (selectedScope === 'year') {
                                        yearInput.classList.remove('d-none');
                                    }
                                }

                                scopeFilter.addEventListener('change', toggleDateInputs);
                                toggleDateInputs(); // Initial call to set correct input visibility
                            });
                        </script>

                        <div class="table-responsive">
                            <table class="table table-hover table-bordered">
                                <thead>
                                    <tr>
                                        <th>Tanggal Peminjaman</th>
                                        <th>Tanggal Pengembalian</th>
                                        <th>Nama Peminjam/Pengembali</th>
                                        <th>Dept/Div</th>
                                        <th>Barang</th>
                                        <th>Jumlah</th>
                                        <th>Kondisi Barang Saat Kembali</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($transactions as $txn)
                                        <tr>
                                            <td>{{ $txn->borrowed_at ? $txn->borrowed_at->format('Y-m-d') : '-' }}</td>
                                            <td>{{ $txn->returned_at ? $txn->returned_at->format('Y-m-d') : '-' }}</td>
                                            <td>{{ $txn->borrower_name ?? '-' }}</td>
                                            <td>{{ $txn->department ?? '-' }}</td>
                                            <td>{{ $txn->item->name ?? '-' }}</td>
                                            <td>{{ $txn->quantity }}</td>
                                            <td>{{ $txn->condition ?? '-' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center">Tidak ada data laporan untuk periode ini.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
