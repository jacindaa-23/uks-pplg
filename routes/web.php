<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\SiswaController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

// Hanya untuk tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Harus login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/', [DashboardController::class, 'index']);

    // Admin dan user: kelola kunjungan, lihat daftar siswa & obat
    Route::resource('kunjungan', KunjunganController::class)->except('show');
    Route::get('siswa', [SiswaController::class, 'index'])->name('siswa.index');
    Route::get('obat', [ObatController::class, 'index'])->name('obat.index');

    // Khusus admin: tambah, ubah, hapus siswa & obat
    Route::middleware(AdminOnly::class)->group(function () {
        Route::resource('siswa', SiswaController::class)->except(['show', 'index']);
        Route::resource('obat', ObatController::class)->except(['show', 'index']);
    });
});