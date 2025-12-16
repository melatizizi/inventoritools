@extends('layouts.app')

@section('content')
<div class="text-center mb-4">
    <h2 class="fw-bold">Laporan Device Rusak - {{ $period ?? ($month ?? $year) }}</h2>
    <p class="text-muted">Cetak ringkasan kejadian device rusak</p>
</div>
<div class="card">
    <div class="card-body">
        @if($logs->isEmpty())
            <p class="text-muted">Tidak ada data untuk periode ini.</p>
        @else
            <table class="table">
                <thead>
                    <tr>
                        <th>{{ ($scope ?? 'month') === 'year' ? 'Bulan' : 'Tanggal' }}</th>
                        <th class="text-end">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logs as $log)
                        <tr>
                            <td>{{ $log->date }}</td>
                            <td class="text-end">{{ $log->total }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
<script>
    window.onload = function() {
        window.print();
    }
</script>
@endsection
