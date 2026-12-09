<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return redirect()->route('pengaduan.index');
});

// Halaman Pengaduan
Route::get('/pengaduan', [PengaduanController::class, 'index'])
    ->name('pengaduan.index');

// Login dan Logout
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

    // Halaman khusus Mahasiswa
Route::middleware(['auth', 'role:mahasiswa'])->group(function () {

    Route::get('/pengaduan/create', [PengaduanController::class, 'create'])
        ->name('pengaduan.create');

    Route::post('/pengaduan', [PengaduanController::class, 'store'])
        ->name('pengaduan.store');

});

// Halaman khusus Admin dan Petugas
Route::middleware(['auth', 'role:petugas,admin'])->group(function () {

    Route::get('/petugas', [PetugasController::class, 'index'])
        ->name('petugas.index');

    Route::put('/petugas/{id}', [PetugasController::class, 'update'])
        ->name('petugas.update');

});

// Halaman khusus Admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/pengaduan/{id}', [AdminController::class, 'showPengaduan'])
    ->name('admin.pengaduan.show');

    Route::get('/admin', [AdminController::class, 'index'])
        ->name('admin.index');

    Route::get('/admin/pengguna/create', [AdminController::class, 'create'])
    ->name('admin.pengguna.create');

Route::post('/admin/pengguna', [AdminController::class, 'store'])
    ->name('admin.pengguna.store');

Route::delete('/admin/pengguna/{id}', [AdminController::class, 'destroy'])
    ->name('admin.pengguna.destroy');

Route::get('/admin/pengguna/{id}/edit', [AdminController::class, 'edit'])
    ->name('admin.pengguna.edit');

Route::put('/admin/pengguna/{id}', [AdminController::class, 'update'])
    ->name('admin.pengguna.update');

});
