<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\PresensiController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::middleware(['auth', 'isSiswa'])->group(function () {

    Route::get('/dashboard', [PresensiController::class, 'index']);

    Route::post('/absen/masuk', [PresensiController::class, 'absenMasuk']);
    Route::post('/absen/pulang', [PresensiController::class, 'absenPulang']);
});

Route::middleware(['auth', 'isAdmin'])->group(function () {
    Route::get('/admin/presensi', [AdminController::class, 'index']);
});

Route::middleware(['auth', 'isAdmin'])->group(function () {
    Route::get('/admin/presensi', [AdminController::class, 'index']);
});
