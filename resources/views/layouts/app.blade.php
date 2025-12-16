<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Inventory Tools') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/css/site.css">
    <style>
        /* Theme helpers used by dashboard cards */
        .bg-gradient { background-image: linear-gradient(135deg, rgba(255,255,255,0.03), rgba(255,255,255,0)); }
        .bg-purple-custom {
            background: linear-gradient(135deg,#6f42c1,#8a4de8);
            color: #fff !important;
        }
        .dashboard-menu-card { border-radius: 12px; }
        .hover-shadow:hover { box-shadow: 0 8px 24px rgba(20,20,60,0.12) !important; transform: translateY(-2px); }
    </style>
</head>
<body class="bg-light min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
        <div class="container d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <img src="https://images.seeklogo.com/logo-png/39/1/pindad-logo-png_seeklogo-397093.png" alt="Logo" width="56" height="56" class="me-2">
                <span class="navbar-brand fw-bold text-primary fs-4 mb-0">PT. Pindad</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                @auth
                    <div class="dropdown">
                        <button class="btn btn-outline-primary dropdown-toggle" type="button" id="adminMenu" data-bs-toggle="dropdown" aria-expanded="false">
                            Admin
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="adminMenu">
                            <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.settings.profile') }}">Profil</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.settings.change_password_form') }}">Ubah Password</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item text-danger" type="submit">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="/login" class="btn btn-outline-primary">Login Admin</a>
                @endauth
            </div>
        </div>
    </nav>
    <main class="container mb-5">
        @yield('content')
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/js/site.js"></script>
        <!-- Confirm delete modal -->
        <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="confirmDeleteModalLabel">Konfirmasi Hapus</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Apakah anda yakin menghapus <strong class="item-name"></strong> ?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tidak</button>
                        <button type="button" id="confirmDeleteBtn" class="btn btn-danger">Ya, Hapus</button>
                    </div>
                </div>
            </div>
        </div>
@yield('scripts')
</body>
</html>
