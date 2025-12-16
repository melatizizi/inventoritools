@extends('layouts.app')

@section('content')
<div class="mb-4 text-center">
    <h1 class="display-5 fw-bold text-primary mb-2">Catat Pengembalian</h1>
    <p class="lead mb-4">Daftar peminjaman yang belum dikembalikan; pilih baris untuk mencatat pengembalian.</p>
</div>

<div class="mb-3">
    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Kembali ke Dashboard Admin</a>
</div>

<div class="row">
    @if(session('recent_txn'))
        @php $r = session('recent_txn'); @endphp
        <div class="col-12 mb-3">
            <div class="alert alert-success">
                Pengembalian berhasil dicatat. ID Transaksi:
                @if(!empty($r['id']))
                    <a href="{{ route('admin.transactions.show', $r['id']) }}">{{ $r['id'] }}</a>
                @else
                    <span class="text-danger">ID tidak ditemukan</span>
                @endif
                <div class="mt-2">
                    <strong>Barang:</strong> {{ $r['item_name'] ?? '-' }}<br>
                    <strong>Jumlah:</strong> {{ $r['quantity'] ?? '-' }}<br>
                    <strong>Tanggal Peminjaman:</strong> {{ $r['borrowed_at'] ?? '-' }}<br>
                    <strong>Tanggal Kembali:</strong> {{ $r['returned_at'] ?? '-' }}<br>
                    @if(!empty($r['returner']) || !empty($r['borrower_name']))<strong>Nama Pengembali:</strong> {{ $r['returner'] ?? $r['borrower_name'] }}<br>@endif
                    @if(!empty($r['department']))<strong>Departemen:</strong> {{ $r['department'] }}<br>@endif
                    @if(!empty($r['condition']))<strong>Kondisi:</strong> {{ $r['condition'] }}<br>@endif
                    @if(!empty($r['notes']))<strong>Keterangan:</strong> {{ $r['notes'] }}<br>@endif
                </div>
            </div>
        </div>
    @endif
    <div class="col-12 mb-4">
        <div class="card shadow-sm">
            <div class="card-body">
                                <ul class="nav nav-tabs mb-3" id="returnTabs" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="returned-tab" data-bs-toggle="tab" data-bs-target="#returned" type="button" role="tab">Data Pengembalian</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="borrowed-tab" data-bs-toggle="tab" data-bs-target="#borrowed" type="button" role="tab">Peminjaman Aktif</button>
                                    </li>
                                </ul>
                                <div class="tab-content">
                                                        <div class="tab-pane fade show active" id="returned" role="tabpanel">
                                                            <form method="GET" class="row g-2 mb-3 align-items-end">
                                                                <input type="hidden" name="tab" value="returned">
                                                                <div class="col-md-3">
                                                                    <label class="form-label mb-1">Cari Barang / Pengembali</label>
                                                                    <input type="text" name="search_returned" value="{{ request('search_returned') }}" class="form-control" placeholder="Nama barang/pengembali">
                                                                </div>
                                                                <div class="col-md-2">
                                                                    <label class="form-label mb-1">Tanggal Kembali</label>
                                                                    <input type="date" name="date_returned" value="{{ request('date_returned') }}" class="form-control">
                                                                </div>
                                                                <div class="col-md-2">
                                                                    <label class="form-label mb-1">Kondisi</label>
                                                                    <select name="condition_returned" class="form-select" onchange="this.form.submit()">
                                                                        <option value="">Semua</option>
                                                                        <option value="lengkap" @if(request('condition_returned')=='lengkap') selected @endif>Lengkap</option>
                                                                        <option value="tidak_lengkap" @if(request('condition_returned')=='tidak_lengkap') selected @endif>Tidak Lengkap</option>
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-2">
                                                                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                                                                </div>
                                                            </form>
                                        <div class="table-responsive">
                                            <table class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Barang</th>
                                                        <th>Nama Pengembali</th>
                                                        <th>Departemen</th>
                                                        <th>Jumlah</th>
                                                        <th>Tgl Pinjam</th>
                                                        <th>Tgl Kembali</th>
                                                        <th>Kondisi</th>
                                                        <th>Keterangan</th>
                                                        <th>Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($returnedTxns as $t)
                                                    <tr>
                                                        <td>{{ $t->item->name ?? '-' }}</td>
                                                        <td>{{ $t->borrower_name ?? '-' }}</td>
                                                        <td>{{ $t->department ?? '-' }}</td>
                                                        <td>{{ $t->quantity }}</td>
                                                        <td>{{ $t->borrowed_at ? $t->borrowed_at->format('Y-m-d') : '-' }}</td>
                                                        <td>{{ $t->returned_at ? $t->returned_at->format('Y-m-d') : '-' }}</td>
                                                        <td>
                                                            @if($t->condition == 'lengkap')
                                                                Lengkap
                                                            @elseif($t->condition == 'tidak_lengkap')
                                                                Tidak Lengkap
                                                            @else
                                                                -
                                                            @endif
                                                        </td>
                                                        <td>{{ $t->notes ?? '-' }}</td>
                                                        <td class="text-end d-flex gap-1 justify-content-end">
                                                            <a href="{{ route('admin.transactions.show', $t->id) }}" class="btn btn-sm btn-info">Detail</a>
                                                            <a href="{{ route('admin.transactions.edit', $t->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                                            <form method="POST" action="{{ route('admin.transactions.destroy', $t->id) }}" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus transaksi ini?');">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                    @empty
                                                    <tr><td colspan="9" class="text-center">Belum ada data pengembalian.</td></tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                                        <div class="tab-pane fade" id="borrowed" role="tabpanel">
                                                            <form method="GET" class="row g-2 mb-3 align-items-end">
                                                                <div class="col-md-3">
                                                                    <label class="form-label mb-1">Cari Barang / Peminjam</label>
                                                                    <input type="text" name="search_borrowed" value="{{ request('search_borrowed') }}" class="form-control" placeholder="Nama barang/peminjam">
                                                                </div>
                                                                <div class="col-md-2">
                                                                    <label class="form-label mb-1">Tanggal Pinjam</label>
                                                                    <input type="date" name="date_borrowed" value="{{ request('date_borrowed') }}" class="form-control">
                                                                </div>
                                                                <div class="col-md-2">
                                                                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                                                                </div>
                                                            </form>
                                        <div class="table-responsive">
                                            <table class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Barang</th>
                                                        <th>Peminjam</th>
                                                        <th>Departemen/Divisi</th>
                                                        <th>Tanggal Peminjaman</th>
                                                        <th>Jumlah</th>
                                                        <th>Keterangan</th>
                                                        <th></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($txns as $t)
                                                    <tr>
                                                        <td>{{ $t->item->name }}</td>
                                                        <td>{{ $t->borrower_name }}</td>
                                                        <td>{{ $t->department ?? '-' }}</td>
                                                        <td>{{ $t->borrowed_at ? $t->borrowed_at->format('Y-m-d') : '-' }}</td>
                                                        <td>{{ $t->quantity }}</td>
                                                        <td>{{ \Illuminate\Support\Str::limit($t->notes, 80) }}</td>
                                                        <td class="text-end d-flex gap-1 justify-content-end">
                                                            <a href="{{ route('admin.transactions.show', ['id' => $t->id, 'return_to' => 'return_page', 'tab' => 'borrowed']) }}" class="btn btn-sm btn-info">Detail</a>
                                                            <button type="button" class="btn btn-sm btn-outline-primary open-return"
                                                                data-txid="{{ $t->id }}"
                                                                data-item_id="{{ $t->item_id }}"
                                                                data-borrowed_at="{{ $t->borrowed_at ? $t->borrowed_at->format('Y-m-d\\TH:i') : '' }}"
                                                                data-notes="{{ e($t->notes) }}"
                                                                data-quantity="{{ $t->quantity }}">Catat Pengembalian</button>
                                                            <a href="{{ route('admin.transactions.edit', $t->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                                            <form method="POST" action="{{ route('admin.transactions.destroy', $t->id) }}" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus transaksi ini?');">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                        <button type="button" id="manualBtn" class="btn btn-sm btn-outline-secondary manualBtn">Catat Pengembalian Manual</button>
                                    </div>
                                </div>
            </div>
        </div>
    </div>

    <div id="returnFormWrap" class="col-12" style="display:none;">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Form Pengembalian</h5>
                <form method="POST" action="{{ route('admin.transactions.return.store') }}">
                    @csrf
                    <input type="hidden" name="from_return_page" value="1">
                    <input type="hidden" name="transaction_id" id="transaction_id_field" value="">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Nama Pengembali</label>
                                <input type="text" name="returner" id="returner" class="form-control" placeholder="Nama lengkap" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Departemen / Divisi</label>
                                <input type="text" name="department" id="department" class="form-control" placeholder="Contoh: IT / Produksi">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Barang</label>
                                <select id="item_id" name="item_id" class="form-select" required>
                                    <option value="">Pilih barang yang sedang dipinjam...</option>
                                    @foreach($items as $item)
                                        <option value="{{ $item->id }}">{{ $item->name }} — Dipinjam: {{ $item->borrowed }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Jumlah</label>
                                <input type="number" name="quantity" id="quantity" class="form-control" min="1" value="1" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tanggal Peminjaman</label>
                                <input id="borrowed_at_field" name="borrowed_at" type="datetime-local" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tanggal Kembali</label>
                                <input id="returned_at" name="returned_at" type="datetime-local" class="form-control" value="{{ now()->format('Y-m-d\TH:i') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Kondisi Barang</label>
                                <select name="condition" id="condition" class="form-select">
                                    <option value="lengkap">Lengkap</option>
                                    <option value="tidak_lengkap">Tidak Lengkap</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Keterangan (opsional)</label>
                        <textarea id="notes" name="notes" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">Simpan Pengembalian</button>
                        <button type="button" id="cancelBtn" class="btn btn-secondary ms-2">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function(){
    const formWrap = document.getElementById('returnFormWrap');
    const txField = document.getElementById('transaction_id_field');
    const borrowedField = document.getElementById('borrowed_at_field');
    const notesField = document.getElementById('notes');
    const itemSelect = document.getElementById('item_id');
    const quantityField = document.getElementById('quantity');
    const cancelBtn = document.getElementById('cancelBtn');

    function openFormWith(data) {
        formWrap.style.display = 'block';
        if (data.txid) txField.value = data.txid;
        else txField.value = '';
        if (data.item_id && itemSelect) itemSelect.value = data.item_id;
        if (data.borrowed_at && borrowedField) borrowedField.value = data.borrowed_at;
        if (data.notes && notesField) notesField.value = data.notes;
        if (data.quantity && quantityField) quantityField.value = data.quantity;
        const ret = document.getElementById('returner'); if (ret) ret.focus();
        window.scrollTo({ top: formWrap.offsetTop - 20, behavior: 'smooth' });
    }

    // Delegate clicks for .open-return buttons so dynamically-added rows still work
    document.body.addEventListener('click', function(e){
        const btn = e.target.closest('.open-return');
        if (!btn) return;
        e.preventDefault();
        const data = {
            txid: btn.dataset.txid,
            item_id: btn.dataset.item_id,
            borrowed_at: btn.dataset.borrowed_at,
            notes: btn.dataset.notes,
            quantity: btn.dataset.quantity
        };
        openFormWith(data);
    });

    // Attach to any manual buttons (there may be multiple)
    document.querySelectorAll('.manualBtn').forEach(function(b){
        b.addEventListener('click', function(e){
            e.preventDefault();
            txField.value = '';
            borrowedField.value = '';
            notesField.value = '';
            if (itemSelect) itemSelect.selectedIndex = 0;
            if (quantityField) quantityField.value = 1;
            openFormWith({});
        });
    });

    if (cancelBtn) {
        cancelBtn.addEventListener('click', function(){
            formWrap.style.display = 'none';
            txField.value = '';
        });
    }

    // Activate tab based on URL parameter
    const urlParams = new URLSearchParams(window.location.search);
    const activeTab = urlParams.get('tab');
    if (activeTab) {
        const tabButton = document.getElementById(`${activeTab}-tab`);
        if (tabButton) {
            const bsTab = new bootstrap.Tab(tabButton);
            bsTab.show();
        }
    }
});
</script>
@endsection
