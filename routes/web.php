<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PengajuanSuratController;
use App\Http\Controllers\AdminDashboardController;

// Halaman Publik (Mahasiswa langsung akses tanpa login)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/ajukan-surat', [PengajuanSuratController::class, 'create'])->name('surat.create');
Route::post('/ajukan-surat', [PengajuanSuratController::class, 'store'])->name('surat.store');
Route::get('/cek-status', [PengajuanSuratController::class, 'cekStatus'])->name('surat.cek');
Route::get('/surat/{id}/cetak', [PengajuanSuratController::class, 'cetak'])->name('surat.cetak');

// Autentikasi Khusus Admin
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard Admin Akademik
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::patch('/surat/{id}/status', [AdminDashboardController::class, 'updateStatus'])->name('surat.status');
});
