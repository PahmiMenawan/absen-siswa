<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect('/login/siswa'));

// ── Auth ───────────────────────────────────────────────
Route::get ('/login/siswa', [AuthController::class, 'showSiswaLogin'])->name('login');
Route::post('/login/siswa', [AuthController::class, 'siswaLogin']);
Route::get ('/login/admin', [AuthController::class, 'showAdminLogin']);
Route::post('/login/admin', [AuthController::class, 'adminLogin']);
Route::post('/logout',      [AuthController::class, 'logout'])->middleware('auth');

// ── Student ────────────────────────────────────────────
Route::middleware(['auth', 'role:SISWA'])->group(function () {
    Route::get ('/dashboard',             [PresensiController::class, 'index']);
    Route::post('/absen/masuk',           [PresensiController::class, 'masuk'])->name('presensi.masuk');
    Route::get ('/riwayat',               [PresensiController::class, 'riwayat']);
    Route::get ('/profil',                [ProfileController::class,  'show']);
    Route::post('/profil/ganti-password', [ProfileController::class,  'gantiPassword']);
});

// ── Admin ──────────────────────────────────────────────
Route::middleware(['auth', 'role:ADMIN'])->prefix('admin')->group(function () {
    Route::get('/presensi',         [AdminController::class, 'presensiIndex']);
    Route::get('/siswa',            [AdminController::class, 'siswaIndex']);
    Route::post('/siswa',           [AdminController::class, 'siswaStore']);
    Route::get('/siswa/{user}/edit',[AdminController::class, 'siswaEdit']);
    Route::put('/siswa/{user}',     [AdminController::class, 'siswaUpdate']);
    Route::delete('/siswa/{user}',  [AdminController::class, 'siswaDestroy']);
});