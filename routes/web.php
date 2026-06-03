<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PeminjamController;
use Illuminate\Support\Facades\Route;

// Authentication Routes (Guest Only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Barang Routes
    Route::resource('barang', BarangController::class);

    // Peminjaman Routes
    Route::resource('peminjaman', PeminjamanController::class);
    Route::patch('peminjaman/{peminjaman}/status', [PeminjamanController::class, 'updateStatus'])->name('peminjaman.updateStatus');

    // Notifikasi Stok
    Route::get('/notifikasi/stok', [BarangController::class, 'notifikasiStok'])->name('notifikasi.stok');

    // Admin Only Routes
    Route::middleware('role:admin')->group(function () {
        Route::resource('peminjam', PeminjamController::class);
    });
});

require __DIR__.'/settings.php';
