<?php

use App\Http\Controllers\Admin\KrsController as AdminKrsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Mahasiswa\DashboardController;
use App\Http\Controllers\Mahasiswa\JadwalKuliahController;
use App\Http\Controllers\Mahasiswa\KrsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'landing'])->name('landing');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/krs', [KrsController::class, 'index'])->name('krs');
    Route::post('/krs', [KrsController::class, 'store'])->name('krs.store');
    Route::get('/krs/cetak', [KrsController::class, 'cetak'])->name('krs.cetak');
    Route::get('/jadwal', [JadwalKuliahController::class, 'index'])->name('jadwal');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/krs/{krs}/cetak', [AdminKrsController::class, 'cetak'])->name('krs.cetak');
});
