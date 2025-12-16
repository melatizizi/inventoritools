<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\AdminInventoryController;
use App\Http\Controllers\AdminDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->only('email', 'password');
    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->intended('/admin');
    }
    return back()->withErrors([
        'email' => 'Email atau password salah.',
    ])->withInput();
});

// Password reset routes
Route::get('password/reset', function () {
    return view('auth.passwords.email');
})->name('password.request');

Route::post('password/email', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|confirmed|min:8',
    ]);
    $user = \App\Models\User::where('email', $request->email)->first();
    if ($user) {
        $user->password = bcrypt($request->password);
        $user->save();
        return redirect('/login')->with('status', 'Password berhasil direset.');
    }
    return back()->withErrors(['email' => 'Email tidak ditemukan.']);
})->name('password.email');

Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
Route::get('/', function () {
    return view('welcome');
});

// Route group untuk admin inventory CRUD
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('inventory', [AdminInventoryController::class, 'index'])->name('inventory.index');
    Route::get('inventory/{id}/edit', [AdminInventoryController::class, 'edit'])->name('inventory.edit');
    Route::put('inventory/{id}', [AdminInventoryController::class, 'update'])->name('inventory.update');
    Route::get('inventory/create', [AdminInventoryController::class, 'create'])->name('inventory.create');
    Route::post('inventory', [AdminInventoryController::class, 'store'])->name('inventory.store');
    Route::delete('inventory/{id}', [AdminInventoryController::class, 'destroy'])->name('inventory.destroy');
    Route::get('inventory/{id}', [AdminInventoryController::class, 'show'])->name('inventory.show');
    // Laporan routes
    Route::get('laporan', [AdminDashboardController::class, 'laporan'])->name('laporan.index');
    Route::get('laporan/export', [AdminDashboardController::class, 'exportLaporan'])->name('laporan.export');
    Route::get('laporan/print', [AdminDashboardController::class, 'printLaporan'])->name('laporan.print');
    Route::get('laporan/pdf', [AdminDashboardController::class, 'pdfLaporan'])->name('laporan.pdf');
    Route::get('laporan/device-rusak', [AdminDashboardController::class, 'laporanDeviceRusak'])->name('laporan.device-rusak');
    // export & print for device rusak laporan
    Route::get('laporan/device-rusak/export', [AdminDashboardController::class, 'exportLaporanDeviceRusak'])->name('laporan.device-rusak.export');
    Route::get('laporan/device-rusak/print', [AdminDashboardController::class, 'printLaporanDeviceRusak'])->name('laporan.device-rusak.print');
    Route::get('laporan/device-rusak/pdf', [AdminDashboardController::class, 'pdfLaporanDeviceRusak'])->name('laporan.device-rusak.pdf');
    // detail per tanggal/bulan/tahun
    Route::get('laporan/device-rusak/detail', [AdminDashboardController::class, 'laporanDeviceRusakDetail'])->name('laporan.device-rusak.detail');
    // Device rusak route
    Route::get('device-rusak', [AdminDashboardController::class, 'deviceRusak'])->name('device-rusak.index');
    Route::match(['get', 'post'], 'device-rusak/tambah', [AdminDashboardController::class, 'tambahDeviceRusak'])->name('device-rusak.tambah');
    Route::get('device-rusak/{id}', [AdminDashboardController::class, 'showDeviceRusak'])->name('device-rusak.show'); // New route
    Route::get('device-rusak/{id}/edit', [AdminDashboardController::class, 'editDeviceRusak'])->name('device-rusak.edit');
    Route::put('device-rusak/{id}', [AdminDashboardController::class, 'updateDeviceRusak'])->name('device-rusak.update');
    Route::delete('device-rusak/{id}', [AdminDashboardController::class, 'destroyDeviceRusak'])->name('device-rusak.destroy');
    // Hapus foto device rusak
    Route::delete('device-rusak/{id}/photo', [AdminDashboardController::class, 'destroyDeviceRusakPhoto'])->name('device-rusak.photo.destroy');
    // Transactions: peminjaman & pengembalian
    Route::get('transactions/borrow', [AdminInventoryController::class, 'showBorrowForm'])->name('transactions.borrow.create');
    Route::post('transactions/borrow', [AdminInventoryController::class, 'storeBorrow'])->name('transactions.borrow.store');
    Route::get('transactions/return', [AdminInventoryController::class, 'showReturnForm'])->name('transactions.return.create');
    Route::post('transactions/return', [AdminInventoryController::class, 'storeReturn'])->name('transactions.return.store');
    Route::get('transactions', [AdminInventoryController::class, 'transactionsIndex'])->name('transactions.index');
    Route::get('transactions/{id}', [AdminInventoryController::class, 'transactionsShow'])->name('transactions.show');
    Route::get('transactions/{id}/edit', [AdminInventoryController::class, 'transactionsEdit'])->name('transactions.edit');
    Route::put('transactions/{id}', [AdminInventoryController::class, 'transactionsUpdate'])->name('transactions.update');
    Route::delete('transactions/{id}', [AdminInventoryController::class, 'transactionsDestroy'])->name('transactions.destroy');

    // API route for fetching inventory items by category
    Route::get('inventory-items-by-category', [AdminInventoryController::class, 'getInventoryItemsByCategory'])->name('inventory.items_by_category');

    // Settings routes
    Route::get('settings/change-password', [AdminDashboardController::class, 'showChangePasswordForm'])->name('settings.change_password_form');
    Route::post('settings/change-password', [AdminDashboardController::class, 'changePassword'])->name('settings.change_password');
    Route::get('settings/profile', [AdminDashboardController::class, 'showProfile'])->name('settings.profile');
});

// Logout route
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/inventory'); // Kembali ke halaman inventaris publik
})->name('logout');
