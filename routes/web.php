<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

/**
 * Rute Manajemen Data Master (Bab 5.1)
 */
Route::resource('kelas', KelasController::class);

/**
 * Rute Fitur Penilaian (Bab 5.2, 5.3, 5.4)
 */
Route::get('/penilaian', [PenilaianController::class, 'index'])->name('penilaian.index');
Route::get('/penilaian/create', [PenilaianController::class, 'create'])->name('penilaian.create');
Route::post('/penilaian/store', [PenilaianController::class, 'store'])->name('penilaian.store');

// TAMBAHKAN BARIS INI (6.2)
Route::get('/penilaian/cetak', [PenilaianController::class, 'cetakPDF'])->name('penilaian.cetak');

/**
 * Rute Dashboard (6.1 & 6.3)
 */
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');