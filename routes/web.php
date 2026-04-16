<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\AlatController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Peminjam\DashboardController as PeminjamDashboard;
use App\Http\Controllers\Petugas\PeminjamanController as PetugasPeminjaman;
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboard;
use App\Http\Controllers\Peminjam\PeminjamanController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'loginProses'])->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::middleware(['auth'])->group(function () {

    // ADMIN
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    // PETUGAS
    Route::get('/petugas/dashboard', [PetugasDashboard::class, 'index'])
        ->name('petugas.dashboard');

    // PEMINJAM
    Route::get('/peminjam/dashboard', [PeminjamDashboard::class, 'index'])
        ->name('peminjam.dashboard');

});

Route::prefix('admin')->middleware('auth')->name('admin.')->group(function () {

    Route::resource('users', UserController::class)
        ->names('users')
        ->except(['create','edit','show']);

    Route::resource('kategori', KategoriController::class)
        ->names('kategori')
        ->except(['create','edit','show']);

    Route::resource('alat', AlatController::class)
        ->except(['create','edit','show']);
});

Route::prefix('peminjam')->middleware('auth')->name('peminjam.')->group(function () {

    Route::get('/alat', [PeminjamanController::class, 'alat'])
        ->name('alat');

    Route::post('/pinjam', [PeminjamanController::class, 'store'])
        ->name('pinjam');

    Route::delete('/batal/{alat_id}', [PeminjamanController::class, 'batalByAlat'])
        ->name('batal.alat');

    Route::get('/riwayat', [PeminjamanController::class, 'riwayat'])
        ->name('riwayat');

});

Route::prefix('petugas')->middleware('auth')->name('petugas.')->group(function () {

    Route::get('/peminjaman', [PetugasPeminjaman::class, 'index'])
        ->name('peminjaman');

    Route::get('/riwayat', [PetugasPeminjaman::class, 'riwayat'])
    ->name('riwayat');

    Route::post('/approve/{id}', [PetugasPeminjaman::class, 'approve'])
        ->name('approve');

    Route::post('/tolak/{id}', [PetugasPeminjaman::class, 'tolak'])
    ->name('tolak');

    Route::post('/kembalikan/{id}', [PetugasPeminjaman::class, 'kembalikan'])
        ->name('kembalikan');

});


