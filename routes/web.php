<?php

use App\Http\Controllers\AutentikasiController;
use App\Http\Controllers\DashboardAdminController;
use App\Http\Controllers\DashboardMahasiswaController;
use App\Http\Controllers\FavoritController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\ProfilController;
use App\Http\Middleware\PastikanAdminLembaga;
use Illuminate\Support\Facades\Route;

// Katalog dan detail terbuka tanpa login (SKF-F-02).
Route::get('/', fn () => redirect()->route('katalog.index'));

Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog.index');
Route::get('/katalog/{id}', [KatalogController::class, 'index'])
    ->whereNumber('id')
    ->name('katalog.show');

// Autentikasi.
Route::get('/login', [AutentikasiController::class, 'tampilkanLogin'])->name('login');
Route::post('/login', [AutentikasiController::class, 'prosesLogin'])->middleware('throttle:login');
Route::post('/logout', [AutentikasiController::class, 'logout'])->middleware('auth')->name('logout');

// Fitur pengguna yang login (mahasiswa maupun admin).
Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
});

// Fitur mahasiswa.
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardMahasiswaController::class, 'index'])->name('dashboard');

    Route::get('/katalog/{id}/daftar', [PendaftaranController::class, 'buka'])
        ->whereNumber('id')
        ->name('pendaftaran.buka');

    Route::get('/favorit', [FavoritController::class, 'index'])->name('favorit.index');
    Route::post('/katalog/{id}/favorit', [FavoritController::class, 'store'])
        ->whereNumber('id')
        ->name('favorit.store');
    Route::delete('/katalog/{id}/favorit', [FavoritController::class, 'destroy'])
        ->whereNumber('id')
        ->name('favorit.destroy');
});

// Fitur admin lembaga.
Route::middleware(['auth', PastikanAdminLembaga::class])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardAdminController::class, 'index'])->name('admin.dashboard');

    Route::get('/kegiatan', [KegiatanController::class, 'index'])->name('kegiatan.index');
    Route::get('/kegiatan/tambah', [KegiatanController::class, 'create'])->name('kegiatan.create');
    Route::post('/kegiatan', [KegiatanController::class, 'store'])->name('kegiatan.store');

    Route::get('/riwayat-kegiatan', [KegiatanController::class, 'riwayat'])->name('kegiatan.riwayat');

    Route::get('/kegiatan/{id}/edit', [KegiatanController::class, 'edit'])->whereNumber('id')->name('kegiatan.edit');
    Route::put('/kegiatan/{id}', [KegiatanController::class, 'update'])->whereNumber('id')->name('kegiatan.update');
    Route::patch('/kegiatan/{id}/terbitkan', [KegiatanController::class, 'terbitkan'])->whereNumber('id')->name('kegiatan.terbitkan');
    Route::patch('/kegiatan/{id}/nonaktifkan', [KegiatanController::class, 'nonaktifkan'])->whereNumber('id')->name('kegiatan.nonaktifkan');
    Route::get('/kegiatan/{id}/log-akses', [PendaftaranController::class, 'riwayat'])->whereNumber('id')->name('kegiatan.log-akses');
});
