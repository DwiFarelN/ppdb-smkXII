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

    // 1. Pintu Utama (WAJIB PALING ATAS)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 2. JALUR ADMIN
    Route::get('/admin/statistik', [DashboardController::class, 'adminIndex'])->name('admin.statistik');
    Route::get('/admin/manajemen', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/admin/export', [AdminController::class, 'export'])->name('admin.export');
    Route::get('/admin/siswa/{id}', [AdminController::class, 'show'])->name('admin.show');
    Route::get('/admin/pembayaran', [AdminController::class, 'pembayaranIndex'])->name('admin.pembayaran');
    Route::post('/admin/pembayaran/{id}/set-target', [AdminController::class, 'setPaymentTarget'])->name('admin.pembayaran.set');
    Route::post('/admin/verifikasi/{id}/{status}', [AdminController::class, 'verifikasi'])->name('admin.verifikasi');
    Route::get('/admin/jurusan', [AdminController::class, 'jurusanIndex'])->name('admin.jurusan');
    Route::get('/admin/jurusan/{id}/edit', [AdminController::class, 'editJurusan'])->name('admin.jurusan.edit');
    Route::put('/admin/jurusan/{id}', [AdminController::class, 'updateJurusan'])->name('admin.jurusan.update');
    // Gelombang management
    Route::get('/admin/gelombang', [AdminController::class, 'gelombangIndex'])->name('admin.gelombang');
    Route::get('/admin/gelombang/create', [AdminController::class, 'createGelombang'])->name('admin.gelombang.create');
    Route::post('/admin/gelombang', [AdminController::class, 'storeGelombang'])->name('admin.gelombang.store');
    Route::get('/admin/gelombang/{id}/edit', [AdminController::class, 'editGelombang'])->name('admin.gelombang.edit');
    Route::put('/admin/gelombang/{id}', [AdminController::class, 'updateGelombang'])->name('admin.gelombang.update');
    Route::post('/admin/gelombang/{id}/toggle', [AdminController::class, 'toggleGelombang'])->name('admin.gelombang.toggle');

    // Promo management
    Route::get('/admin/promo', [AdminController::class, 'promoIndex'])->name('admin.promo');
    Route::get('/admin/promo/create', [AdminController::class, 'createPromo'])->name('admin.promo.create');
    Route::post('/admin/promo', [AdminController::class, 'storePromo'])->name('admin.promo.store');
    Route::get('/admin/promo/{id}/edit', [AdminController::class, 'editPromo'])->name('admin.promo.edit');
    Route::put('/admin/promo/{id}', [AdminController::class, 'updatePromo'])->name('admin.promo.update');
    Route::post('/admin/promo/{id}/toggle', [AdminController::class, 'togglePromo'])->name('admin.promo.toggle');

    // Admin pengumuman
    Route::get('/admin/pengumuman', [\App\Http\Controllers\AdminAnnouncementController::class, 'index'])->name('admin.pengumuman.index');
    Route::get('/admin/pengumuman/create', [\App\Http\Controllers\AdminAnnouncementController::class, 'create'])->name('admin.pengumuman.create');
    Route::post('/admin/pengumuman', [\App\Http\Controllers\AdminAnnouncementController::class, 'store'])->name('admin.pengumuman.store');
    Route::get('/admin/pengumuman/{id}/edit', [\App\Http\Controllers\AdminAnnouncementController::class, 'edit'])->name('admin.pengumuman.edit');
    Route::put('/admin/pengumuman/{id}', [\App\Http\Controllers\AdminAnnouncementController::class, 'update'])->name('admin.pengumuman.update');
    Route::delete('/admin/pengumuman/{id}', [\App\Http\Controllers\AdminAnnouncementController::class, 'destroy'])->name('admin.pengumuman.destroy');

    // 3. JALUR SISWA
    Route::get('/siswa/dashboard', [DashboardController::class, 'siswaIndex'])->name('siswa.dashboard');
    Route::get('/pembayaran', [PendaftaranController::class, 'showPembayaran'])->name('pembayaran');

    // Pengumuman untuk siswa
    Route::get('/pengumuman', [LandingController::class, 'pengumuman'])->name('pengumuman');
    Route::post('/pendaftaran', [PendaftaranController::class, 'store'])->name('pendaftaran.store');
    Route::get('/pendaftaran/cetak', [PendaftaranController::class, 'printPreview'])->name('pendaftaran.cetak');
    Route::get('/pendaftaran/progress', [PendaftaranController::class, 'progress'])->name('pendaftaran.progress');
    Route::get('/pendaftaran/edit', [PendaftaranController::class, 'edit'])->name('pendaftaran.edit');
    Route::put('/pendaftaran/{id}', [PendaftaranController::class, 'update'])->name('pendaftaran.update');
    Route::post('/pendaftaran/bayar', [PendaftaranController::class, 'bayar'])->name('pendaftaran.bayar');

    // 4. PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
require __DIR__.'/auth.php';