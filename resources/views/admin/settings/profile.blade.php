@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Profil Admin</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Informasi Akun</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Email:</div>
                        <div class="col-sm-8">{{ $user->email }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Password:</div>
                        <div class="col-sm-8">
                            <span class="text-muted">{{ $user->password_hint ?? '********' }}</span>
                            <small class="text-muted ms-2">(Hint password untuk mengingat)</small>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Bergabung Sejak:</div>
                        <div class="col-sm-8">{{ $user->created_at->format('d M Y, H:i') }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Terakhir Login:</div>
                        <div class="col-sm-8">
                            @if($user->last_login_at)
                                {{ $user->last_login_at->format('d M Y, H:i') }}
                            @else
                                <span class="text-muted">Belum pernah login</span>
                            @endif
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-sm-4 fw-bold">Status Akun:</div>
                        <div class="col-sm-8">
                            <span class="badge bg-success">Aktif</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Aksi Cepat</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.settings.change_password_form') }}" class="btn btn-outline-primary">
                            <i class="bi bi-key"></i> Ubah Password
                        </a>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-house"></i> Kembali ke Dashboard
                        </a>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm mt-3">
                <div class="card-header bg-warning text-dark">
                    <h6 class="mb-0">Tips Keamanan</h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled small mb-0">
                        <li><i class="bi bi-check-circle text-success"></i> Gunakan password yang kuat</li>
                        <li><i class="bi bi-check-circle text-success"></i> Jangan bagikan kredensial login</li>
                        <li><i class="bi bi-check-circle text-success"></i> Logout setelah selesai menggunakan sistem</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
