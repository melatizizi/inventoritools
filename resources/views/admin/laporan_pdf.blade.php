<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Laporan Perubahan</title>
    <style>
        /* Page margins for PDF */
        @page { margin: 20mm 15mm; }
        body { font-family: 'DejaVu Sans', Arial, Helvetica, sans-serif; font-size:12px; color:#222; }
        .report-header { text-align: left; border-bottom: 2px solid #5b21b6; padding-bottom:8px; margin-bottom:12px; }
        .report-title { color:#4c1d95; font-size:18px; margin:0; }
        .report-meta { font-size:11px; color:#555; margin-top:4px; }
        table { width:100%; border-collapse:collapse; margin-top:8px; }
        th, td { border:1px solid #ddd; padding:8px; vertical-align:middle; }
        th { background:#f4f4f4; text-align:left; }
        .text-right { text-align:right; }
        .small { font-size:11px; }
        footer { position: fixed; bottom: 0; left: 0; right:0; font-size:10px; color:#666; text-align:center; }
    </style>
</head>
<body>
    <div class="report-header">
        <h2 class="report-title">Laporan Peminjaman dan Pengembalian</h2>
        <div class="report-meta">Periode: <strong>{{ $period ?? ($month ?? $year) }}</strong> &nbsp;|&nbsp; Dibuat: {{ now()->format('Y-m-d H:i') }}</div>
    </div>
    @if($transactions->isEmpty())
        <p>Tidak ada data untuk periode ini.</p>
    @else
        <table>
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
                @foreach($transactions as $txn)
                    <tr>
                        <td>{{ $txn->borrowed_at ? $txn->borrowed_at->format('Y-m-d') : '-' }}</td>
                        <td>{{ $txn->returned_at ? $txn->returned_at->format('Y-m-d') : '-' }}</td>
                        <td>{{ $txn->borrower_name ?? '-' }}</td>
                        <td>{{ $txn->department ?? '-' }}</td>
                        <td>{{ $txn->item->name ?? '-' }}</td>
                        <td>{{ $txn->quantity }}</td>
                        <td>{{ $txn->condition ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
    <footer>InventoryTools - Generated on {{ now()->format('Y-m-d H:i') }}</footer>
</body>
</html>
