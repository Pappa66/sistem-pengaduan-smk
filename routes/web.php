<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaAuthController;
use App\Http\Controllers\PengaduanController;

// Pintu masuk utama (Unified Login)
Route::get('/', [SiswaAuthController::class, 'index'])->name('login');
Route::post('/login-proses', [SiswaAuthController::class, 'unifiedLogin']);

// Dashboard Siswa (Diproteksi Session)
Route::middleware(['checkSiswa'])->group(function () {
    Route::get('/dashboard-siswa', [PengaduanController::class, 'index'])->name('siswa.dashboard');
    Route::post('/kirim-pengaduan', [PengaduanController::class, 'store']);
});

Route::get('/logout', [SiswaAuthController::class, 'logout']);