@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Ubah Password</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.settings.change_password') }}">
        @csrf
        <div class="mb-3 position-relative">
            <label for="current_password" class="form-label">Password Lama</label>
            <div class="input-group">
                <input type="password" name="current_password" id="current_password" class="form-control" required minlength="8" />
                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="togglePasswordVisibility('current_password')">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
        </div>
        <div class="mb-3 position-relative">
            <label for="new_password" class="form-label">Password Baru</label>
            <div class="input-group">
                <input type="password" name="new_password" id="new_password" class="form-control" required minlength="8" />
                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="togglePasswordVisibility('new_password')">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
        </div>
        <div class="mb-3 position-relative">
            <label for="new_password_confirmation" class="form-label">Konfirmasi Password Baru</label>
            <div class="input-group">
                <input type="password" name="new_password_confirmation" id="new_password_confirmation" class="form-control" required minlength="8" />
                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="togglePasswordVisibility('new_password_confirmation')">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Ubah Password</button>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary ms-2">Batal</a>
    </form>
</div>
@endsection
