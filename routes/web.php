<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\AdminController;

// 1. Guest Route (Halaman Depan)
Route::get('/', [LandingController::class, 'index'])->name('landing');

// 2. Authenticated Routes (Harus Login)
Route::middleware(['auth', 'verified'])->group(function () {

    /**
     * DASHBOARD REDIRECTOR
     * Satu URL untuk semua, tapi isinya dibedakan di Controller
     */
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // --- JALUR KHUSUS SISWA ---
    Route::middleware(['role:siswa'])->group(function () {
        // Tampilan Dashboard khusus siswa (Formulir)
        Route::get('/siswa/dashboard', [DashboardController::class, 'siswaIndex'])->name('siswa.dashboard');
        
        Route::post('/pendaftaran', [PendaftaranController::class, 'store'])->name('pendaftaran.store');
        Route::get('/pendaftaran/cetak', [PendaftaranController::class, 'printPreview'])->name('pendaftaran.cetak');
        Route::post('/pendaftaran/bayar', [PendaftaranController::class, 'bayar'])->name('pendaftaran.bayar');
    });

    // --- JALUR KHUSUS ADMIN ---
   Route::middleware(['auth'])->group(function () {
    Route::get('/admin/statistik', [DashboardController::class, 'adminIndex'])->name('admin.statistik');
    
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/admin/siswa/{id}', [AdminController::class, 'show'])->name('admin.show');
    Route::post('/admin/verifikasi/{id}/{status}', [AdminController::class, 'verifikasi'])->name('admin.verifikasi');
    Route::get('/admin/jurusan', [AdminController::class, 'jurusanIndex'])->name('admin.jurusan');
});

    // --- PROFILE GLOBAL ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';