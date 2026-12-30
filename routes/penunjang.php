<?php

use App\Http\Controllers\Penunjang\DisplayController;
use App\Http\Controllers\Penunjang\FarmasiController;
use App\Http\Controllers\Penunjang\LabController;
use App\Http\Controllers\Penunjang\ObatController;
use App\Http\Middleware\CekRole;
use Illuminate\Support\Facades\Route;

// Halaman Layar Display Antrean TV ruang tunggu (publik, tanpa login)
Route::prefix('penunjang')->name('penunjang.')->group(function () {
    Route::get('tv', [DisplayController::class, 'index'])->name('tv');
    Route::get('tv/data', [DisplayController::class, 'data'])->name('tv.data');
});

// Modul Farmasi, Stok Obat & Laboratorium (khusus role apoteker)
Route::middleware(['auth', CekRole::class.':apoteker'])
    ->prefix('penunjang')
    ->name('penunjang.')
    ->group(function () {
        // Dashboard Apoteker & E-Resep
        Route::get('farmasi', [FarmasiController::class, 'index'])->name('farmasi');
        Route::post('farmasi/{kunjungan}/siapkan', [FarmasiController::class, 'siapkan'])->name('farmasi.siapkan');
        Route::post('farmasi/{kunjungan}/panggil', [FarmasiController::class, 'panggil'])->name('farmasi.panggil');
        Route::post('farmasi/{kunjungan}/selesai', [FarmasiController::class, 'selesai'])->name('farmasi.selesai');

        // Manajemen Stok Obat (CRUD)
        Route::resource('obat', ObatController::class)->only('index', 'store', 'update', 'destroy');

        // Dashboard Petugas Laboratorium
        Route::get('lab', [LabController::class, 'index'])->name('lab');
        Route::post('lab/{kunjungan}/simpan', [LabController::class, 'simpan'])->name('lab.simpan');
    });
