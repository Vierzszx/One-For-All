<?php

use App\Http\Controllers\DashboardAdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AutentikasiController;
use App\Http\Controllers\KegiatanController;
use App\Http\Middleware\PastikanAdminLembaga;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\DashboardMahasiswaController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AutentikasiController::class, 'tampilkanLogin'])->name('login');

Route::post('/login', [AutentikasiController::class, 'prosesLogin']);

Route::get('/dashboard', [DashboardMahasiswaController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

Route::post('/logout', [AutentikasiController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/admin/kegiatan', [KegiatanController::class, 'index'])
    ->middleware(['auth', PastikanAdminLembaga::class])
    ->name('kegiatan.index');

Route::get('/admin/dashboard', [DashboardAdminController::class, 'index'])
    ->middleware(['auth', PastikanAdminLembaga::class])
    ->name('admin.dashboard');

Route::get('/admin/kegiatan/tambah', [KegiatanController::class, 'create'])
    ->middleware(['auth', PastikanAdminLembaga::class])
    ->name('kegiatan.create');

Route::post('/admin/kegiatan', [KegiatanController::class, 'store'])
    ->middleware(['auth', PastikanAdminLembaga::class])
    ->name('kegiatan.store');

Route::get('/admin/kegiatan/{id}/edit', [KegiatanController::class, 'edit'])
    ->middleware(['auth', PastikanAdminLembaga::class])
    ->whereNumber('id')
    ->name('kegiatan.edit');

Route::put('/admin/kegiatan/{id}', [KegiatanController::class, 'update'])
    ->middleware(['auth', PastikanAdminLembaga::class])
    ->whereNumber('id')
    ->name('kegiatan.update');

Route::patch('/admin/kegiatan/{id}/terbitkan', [KegiatanController::class, 'terbitkan'])
    ->middleware(['auth', PastikanAdminLembaga::class])
    ->whereNumber('id')
    ->name('kegiatan.terbitkan');

Route::get('/katalog', [KatalogController::class, 'index'])
    ->name('katalog.index');

Route::post('/katalog/{id}/favorit', [KatalogController::class, 'simpanFavorit'])
    ->middleware('auth')
    ->whereNumber('id')
    ->name('katalog.favorit.simpan');

Route::delete('/katalog/{id}/favorit', [KatalogController::class, 'hapusFavorit'])
    ->middleware('auth')
    ->whereNumber('id')
    ->name('katalog.favorit.hapus');

Route::get('/katalog/{id}/daftar', [PendaftaranController::class, 'buka'])
    ->middleware('auth')
    ->whereNumber('id')
    ->name('pendaftaran.buka');

Route::patch('/admin/kegiatan/{id}/nonaktifkan', [KegiatanController::class, 'nonaktifkan'])
    ->middleware(['auth', PastikanAdminLembaga::class])
    ->whereNumber('id')
    ->name('kegiatan.nonaktifkan');

Route::get('/admin/kegiatan/{id}/log-akses', [PendaftaranController::class, 'riwayat'])
    ->middleware(['auth', PastikanAdminLembaga::class])
    ->whereNumber('id')
    ->name('kegiatan.log-akses');

