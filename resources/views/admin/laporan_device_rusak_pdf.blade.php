<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Laporan Device Rusak</title>
    <style>
        @page { margin: 20mm 15mm; }
        body { font-family: 'DejaVu Sans', Arial, Helvetica, sans-serif; font-size:12px; color:#222; }
        .report-header { text-align: left; border-bottom: 2px solid #d97706; padding-bottom:8px; margin-bottom:12px; }
        .report-title { color:#92400e; font-size:18px; margin:0; }
        .report-meta { font-size:11px; color:#555; margin-top:4px; }
        table { width:100%; border-collapse:collapse; margin-top:8px; }
        th, td { border:1px solid #ddd; padding:8px; vertical-align:middle; }
        th { background:#fff3cd; text-align:left; }
        .text-right { text-align:right; }
        footer { position: fixed; bottom: 0; left: 0; right:0; font-size:10px; color:#666; text-align:center; }
    </style>
</head>
<body>
    <div class="report-header">
        <h2 class="report-title">Laporan Device Rusak</h2>
        <div class="report-meta">Periode: <strong>{{ $period ?? ($month ?? $year) }}</strong> &nbsp;|&nbsp; Dibuat: {{ now()->format('Y-m-d H:i') }}</div>
    </div>
    @if($logs->isEmpty())
        <p>Tidak ada data untuk periode ini.</p>
    @else
        <table>
            <thead>
                <tr><th>{{ ($scope ?? 'month') === 'year' ? 'Bulan' : 'Tanggal' }}</th><th class="text-right">Jumlah</th></tr>
            </thead>
            <tbody>
                @foreach($logs as $log)
                    <tr>
                        <td>{{ $log->date }}</td>
                        <td class="text-right">{{ $log->total }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
    <footer>InventoryTools - Generated on {{ now()->format('Y-m-d H:i') }}</footer>
</body>
</html>
