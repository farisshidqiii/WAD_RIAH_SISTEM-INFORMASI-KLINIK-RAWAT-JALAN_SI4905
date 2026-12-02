<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\WilayahController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

// Publik: boleh dibuka tanpa login
Route::get('/', [PasienController::class, 'index'])->name('home');
Route::post('/pasien', [PasienController::class, 'store'])->name('pasien.store');
Route::get('/daftar-pasien', [PasienController::class, 'daftar'])->name('pasien.daftar');
Route::get('/wilayah', [WilayahController::class, 'index'])->name('wilayah.index');

// Hanya untuk yang BELUM login (halaman login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
});

// Hanya untuk yang SUDAH login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Gate: halaman laporan hanya untuk yang lolos 'lihat-laporan' (admin)
    Route::get('/laporan', function () {
        return view('laporan');
    })->can('lihat-laporan')->name('laporan.index');

    // Di dalam auth: dibatasi lagi berdasarkan peran + Policy
    Route::middleware('role:admin,petugas')->group(function () {
        Route::get('/pasien/{pasien}/edit', [PasienController::class, 'edit'])
            ->name('pasien.edit')
            ->can('update', 'pasien');
        Route::put('/pasien/{pasien}', [PasienController::class, 'update'])
            ->name('pasien.update')
            ->can('update', 'pasien');
    });

    // Hanya admin
    Route::delete('/pasien/{pasien}', [PasienController::class, 'destroy'])
        ->name('pasien.destroy')
        ->middleware('role:admin')
        ->can('delete', 'pasien');
});

Route::get('/tes-koneksi', function () {
    try {
        DB::connection()->getPdo();
        return 'DB berhasil connect!';
    } catch (\Exception $e) {
        return 'DB gagal connect: ' . $e->getMessage();
    }
})->withoutMiddleware('web');