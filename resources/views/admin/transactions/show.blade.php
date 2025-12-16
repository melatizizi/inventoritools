@extends('layouts.app')

@section('content')
<div class="mb-4 text-center">
    <h1 class="display-5 fw-bold text-primary mb-2">Detail Peminjaman</h1>
    <p class="lead mb-4">Detail lengkap transaksi peminjaman.</p>
</div>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-4">Nama Peminjam</dt>
                    <dd class="col-sm-8">{{ $txn->borrower_name ?? '-' }}</dd>

                    <dt class="col-sm-4">Departemen/Divisi</dt>
                    <dd class="col-sm-8">{{ $txn->department ?? '-' }}</dd>

                    <dt class="col-sm-4">Barang</dt>
                    <dd class="col-sm-8">{{ $txn->item->name ?? '-' }}</dd>

                    <dt class="col-sm-4">Jumlah</dt>
                    <dd class="col-sm-8">{{ $txn->quantity }}</dd>

                    <dt class="col-sm-4">Tanggal Pinjam</dt>
                    <dd class="col-sm-8">{{ $txn->borrowed_at ? \Carbon\Carbon::parse($txn->borrowed_at)->format('Y-m-d') : '-' }}</dd>

                    <dt class="col-sm-4">Estimasi Kembali</dt>
                    <dd class="col-sm-8">{{ $txn->expected_return_at ? \Carbon\Carbon::parse($txn->expected_return_at)->format('Y-m-d') : '-' }}</dd>

                    <dt class="col-sm-4">Keterangan</dt>
                    <dd class="col-sm-8">{{ $txn->notes ?? '-' }}</dd>

                    <dt class="col-sm-4">Status</dt>
                    <dd class="col-sm-8">{{ ucfirst($txn->status) }}</dd>

                    <dt class="col-sm-4">Kondisi Kelengkapan</dt>
                    <dd class="col-sm-8">
                        @if($txn->completeness_on_borrow)
                            Lengkap
                        @else
                            Tidak Lengkap
                            @if($txn->completeness_notes_on_borrow)
                                <br><small>{{ $txn->completeness_notes_on_borrow }}</small>
                            @endif
                        @endif
                    </dd>
                </dl>
                @php
                    $backUrl = route('admin.transactions.index');
                    if ($returnTo == 'return_page') {
                        $backUrl = route('admin.transactions.return.create') . (request('tab') ? '#'.request('tab') : '');
                    }
                @endphp
                <a href="{{ $backUrl }}" class="btn btn-secondary">Kembali</a>
                <a href="{{ route('admin.transactions.edit', $txn->id) }}" class="btn btn-warning ms-2">Edit</a>
                <form action="{{ route('admin.transactions.destroy', $txn->id) }}" method="POST" class="d-inline-block ms-2" onsubmit="return confirm('Apakah anda yakin menghapus transaksi ini?');">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
