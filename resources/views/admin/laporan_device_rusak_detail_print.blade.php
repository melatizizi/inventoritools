@extends('layouts.app')

@section('content')
<style>
@page { size: A4 portrait; margin: 12mm; }
/* Samakan tampilan preview (layar) dengan hasil cetak (WYSIWYG) */
html, body { background: #fff !important; }
.container, .card { box-shadow: none !important; border: none !important; }

/* Lebarkan area konten agar preview sama seperti hasil cetak */
main.container { max-width: 100% !important; width: 100% !important; padding-left: 0 !important; padding-right: 0 !important; }
.card-body { padding: 0 !important; }
.navbar, header, footer.app-footer, .sidebar { display: none !important; }

/* Ukuran font dan padding yang enak dibaca */
body { font-size: 10px; line-height: 1.2; color: #111; }
.table { font-size: 10px; table-layout: fixed; width: 100%; border-collapse: collapse; }
.table th, .table td { padding: 4px 3px; vertical-align: top; word-wrap: break-word; border: 1px solid #ddd; }
.badge { font-size: 8px; padding: 2px 4px; }
h2.fw-bold { font-size: 16px; margin-bottom: 0.5rem; }

/* Tata letak untuk area cetak */
@media print {
  html, body { background: #fff !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; overflow-x: hidden; }
  main.container { max-width: 100% !important; width: 100% !important; padding: 0 !important; margin: 0 !important; }
  .table { font-size: 9px; width: 100%; table-layout: auto; border-collapse: collapse; }
  .table th, .table td { padding: 3px 2px; font-size: 9px; border: 1px solid #ddd; width: auto !important; }
  .badge { font-size: 7px; padding: 1px 3px; }
  h2.fw-bold { font-size: 14px; margin-bottom: 0.5rem; }
  .table-responsive { overflow-x: hidden; }
  table { page-break-inside: avoid; width: 100% !important; }
  tr { page-break-inside: avoid; page-break-after: auto; }
  th { width: auto !important; }
}
</style>
<div class="text-center mb-4">
    <h2 class="fw-bold">Laporan Device Rusak ({{ $period }})</h2>
    <div class="text-muted">
        Scope: {{ $scope === 'year' ? 'Tahun' : ($scope === 'month' ? 'Bulan' : 'Hari') }} &nbsp;|&nbsp; Dibuat: {{ now()->format('Y-m-d H:i') }}
    </div>
</div>

<div class="card">
    <div class="card-body">
        @php
            $totalItems = $items->count();
            $sumTotal = $items->sum('total');
        @endphp
        <div class="d-flex justify-content-between align-items-center mb-2">
            <div class="small text-muted">
                Total Baris: {{ $totalItems }} &nbsp;|&nbsp; Total Qty: {{ $sumTotal }}
            </div>
            <div class="small">
                <a href="{{ route('admin.laporan.device-rusak.detail', [
                    'scope' => $scope,
                    'date' => $date,
                    'month' => $month,
                    'year' => $year
                ]) }}" class="btn btn-outline-secondary btn-sm" id="btn-kembali-detail">Kembali ke Detail</a>

                <script>
                    // Hide the button when printing or generating PDF
                    window.addEventListener('beforeprint', function() {
                        var btn = document.getElementById('btn-kembali-detail');
                        if (btn) btn.style.display = 'none';
                    });
                    window.addEventListener('afterprint', function() {
                        var btn = document.getElementById('btn-kembali-detail');
                        if (btn) btn.style.display = 'inline-block';
                    });
                </script>
            </div>
        </div>

        @if($items->isEmpty())
            <p class="text-muted">Tidak ada data untuk periode ini.</p>
        @else
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead class="table-warning">
                        <tr>
                            <th style="width:50px;">#</th>
                            <th style="width:100px;">Tanggal Masuk</th>
                            <th style="width:100px;">Tanggal Keluar</th>
                            <th style="width:120px;">Nama</th>
                            <th style="width:100px;">Spek</th>
                            <th style="width:60px;">Total</th>
                            <th style="width:80px;">Kondisi</th>
                            <th style="width:80px;">Status</th>
                            <th style="width:100px;">Pemilik</th>
                            <th style="width:80px;">Ticket</th>
                            <th style="width:100px;">Departemen</th>
                            <th>Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $idx => $item)
                            <tr>
                                <td>{{ $idx + 1 }}</td>
                                <td>{{ optional($item->created_at)->format('Y-m-d') }}</td>
                                <td>{{ optional($item->exit_date)->format('Y-m-d') ?? '-' }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->type }}</td>
                                <td>{{ $item->total }}</td>
                                <td>
                                    @if($item->condition === 'rusak berat')
                                        <span class="badge bg-danger">Rusak Berat</span>
                                    @elseif($item->condition === 'rusak ringan')
                                        <span class="badge bg-warning text-dark">Rusak Ringan</span>
                                    @else
                                        <span class="badge bg-secondary">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($item->returned)
                                        <span class="badge bg-success">Sudah</span>
                                    @else
                                        <span class="badge bg-secondary">Belum</span>
                                    @endif
                                </td>
                                <td>{{ $item->owner_name ?: '-' }}</td>
                                <td>{{ $item->ticket_no ?: '-' }}</td>
                                <td>{{ $item->department ?: '-' }}</td>
                                <td style="white-space: pre-wrap;">{{ (string) $item->description ?: '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

<script>
    window.onload = function() {
        window.print();
    }
</script>
@endsection
