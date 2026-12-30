<?php

use App\Http\Controllers\Medis\PoliController;
use App\Http\Controllers\Medis\TriaseController;
use App\Http\Middleware\CekRole;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', CekRole::class.':perawat'])->prefix('medis')->name('medis.')->group(function () {
    Route::get('triase', [TriaseController::class, 'index'])->name('triase');
    Route::put('triase/{kunjungan}', [TriaseController::class, 'update'])->name('triase.update');
});

Route::middleware(['auth', CekRole::class.':dokter'])->prefix('medis')->name('medis.')->group(function () {
    Route::get('poli', [PoliController::class, 'index'])->name('poli');
    Route::post('poli/{kunjungan}/panggil', [PoliController::class, 'panggil'])->name('poli.panggil');
    Route::post('poli/{kunjungan}/lewati', [PoliController::class, 'lewati'])->name('poli.lewati');
    Route::get('poli/{kunjungan}/periksa', [PoliController::class, 'periksa'])->name('poli.periksa');
    Route::put('poli/{kunjungan}/periksa', [PoliController::class, 'simpan'])->name('poli.simpan');
    Route::get('poli/{kunjungan}/rujukan', [PoliController::class, 'rujukan'])->name('poli.rujukan');
});
