<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Device Rusak - Detail</title>
    <style>
        @page { margin: 15mm 12mm; }
        body { font-family: 'DejaVu Sans', Arial, Helvetica, sans-serif; font-size:13px; color:#222; }
        .report-header { text-align: left; border-bottom: 2px solid #d97706; padding-bottom:10px; margin-bottom:12px; }
        .report-title { color:#92400e; font-size:20px; margin:0; }
        .report-meta { font-size:12px; color:#555; margin-top:6px; }
        table { width:100%; border-collapse:collapse; margin-top:10px; table-layout: fixed; }
        th, td { border:1px solid #ddd; padding:9px; vertical-align:top; }
        th { background:#fff3cd; text-align:left; }
        .text-center { text-align:center; }
        .text-right { text-align:right; }
        .badge { display:inline-block; padding:3px 8px; border-radius:4px; font-size:11px; }
        .badge-danger { background:#dc2626; color:#fff; }
        .badge-warning { background:#f59e0b; color:#111; }
        .badge-secondary { background:#6b7280; color:#fff; }
        .badge-success { background:#16a34a; color:#fff; }
        .cell-wrap { white-space: pre-wrap; word-wrap: break-word; }
        .small { font-size: 11px; color:#555; }
        footer { position: fixed; bottom: 0; left: 0; right:0; font-size:11px; color:#666; text-align:center; }
        .w-60 { width:60px; }
        .w-105 { width:105px; }
        .w-120 { width:120px; }
        .w-140 { width:140px; }
        .w-160 { width:160px; }
    </style>
</head>
<body>
    <div class="report-header">
        <h2 class="report-title">Laporan Device Rusak - Detail</h2>
        <div class="report-meta">
            Periode: <strong>{{ $period }}</strong>
            &nbsp;|&nbsp; Scope: {{ $scope === 'year' ? 'Tahun' : ($scope === 'month' ? 'Bulan' : 'Hari') }}
            &nbsp;|&nbsp; Dibuat: {{ now()->format('Y-m-d H:i') }}
        </div>
    </div>

    @php
        $totalItems = $items->count();
        $sumTotal = $items->sum('total');
    @endphp
    <div class="small">
        Total Baris: {{ $totalItems }} &nbsp;|&nbsp; Total Qty: {{ $sumTotal }}
    </div>

    @if($items->isEmpty())
        <p>Tidak ada data untuk periode ini.</p>
    @else
        <table>
            <thead>
            <tr>
                <th class="w-50">#</th>
                <th class="w-100">Tanggal Masuk</th>
                <th class="w-100">Tanggal Keluar</th>
                <th class="w-120">Nama</th>
                <th class="w-100">Spek</th>
                <th class="w-50">Total</th>
                <th class="w-80">Kondisi</th>
                <th class="w-80">Status</th>
                <th class="w-100">Pemilik</th>
                <th class="w-80">Ticket</th>
                <th class="w-100">Departemen</th>
                <th class="w-100">Deskripsi</th>
            </tr>
            </thead>
            <tbody>
            @foreach($items as $i => $it)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ optional($it->created_at)->format('Y-m-d') }}</td>

                    <td>{{ optional($it->exit_date)->format('Y-m-d') ?? '-' }}</td>

                    <td>{{ $it->name }}</td>
                    <td>{{ $it->type }}</td>
                    <td class="text-right">{{ $it->total }}</td>
                    <td>
                        @if($it->condition === 'rusak berat')
                            <span class="badge badge-danger">Rusak Berat</span>
                        @elseif($it->condition === 'rusak ringan')
                            <span class="badge badge-warning">Rusak Ringan</span>
                        @else
                            <span class="badge badge-secondary">-</span>
                        @endif
                    </td>
                    <td>
                        @if($it->returned)
                            <span class="badge badge-success">Sudah</span>
                        @else
                            <span class="badge badge-secondary">Belum</span>
                        @endif
                    </td>
                    <td>{{ $it->owner_name ?: '-' }}</td>
                    <td>{{ $it->ticket_no ?: '-' }}</td>
                    <td>{{ $it->department ?: '-' }}</td>
                    <td class="cell-wrap">{{ (string) $it->description ?: '-' }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif

    <footer>InventoryTools - Generated on {{ now()->format('Y-m-d H:i') }}</footer>
</body>
</html>
