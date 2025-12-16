@extends('layouts.app')

@section('content')
<style>
    @media print {
        @page {
            size: A4 portrait;
            margin: 10mm; /* Reduce margins for more space */
        }
        body {
            font-size: 10px; /* Smaller font size for print */
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 4px; /* Smaller padding */
            border: 1px solid #ccc;
            word-wrap: break-word; /* Ensure long words break */
        }
        .table-responsive {
            overflow-x: visible !important; /* Prevent horizontal scrollbar in print */
        }
        /* Hide navbar and related elements */
        .navbar { /* Target the navbar */
            display: none !important;
        }
        main.container.mb-5 {
            margin-top: 0 !important;
            padding-top: 0 !important;
        }
        /* Ensure the report header is visible */
        .text-center.mb-4 {
            display: block !important;
        }
    }
</style>
<div class="text-center mb-4">
    <h2 class="fw-bold">Laporan Peminjaman dan Pengembalian - {{ $period ?? ($month ?? $year) }}</h2>
</div>
<div class="card">
    <div class="card-body">
        @if($transactions->isEmpty())
            <p class="text-muted">Tidak ada data untuk periode ini.</p>
        @else
            <div class="table-responsive">
                <table class="table table-bordered table-sm">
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
