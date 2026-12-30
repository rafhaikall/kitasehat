<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Pasien\BookingController;

// Halaman Beranda Publik KitaSehat
Route::get('/', [BookingController::class, 'beranda'])->name('pasien.beranda');
Route::get('/pasien/beranda', [BookingController::class, 'beranda']);
Route::middleware('auth')->group(function () {
    Route::get('/pasien/keluarga', [BookingController::class, 'pasienIndex'])->name('pasien.keluarga');
    Route::post('/pasien/keluarga', [BookingController::class, 'pasienStore'])->name('pasien.keluarga.store');
    Route::get('/pasien/booking', [BookingController::class, 'bookingIndex'])->name('pasien.booking');
    Route::post('/pasien/booking', [BookingController::class, 'bookingStore'])->name('pasien.booking.store');
    Route::get('/pasien/tiket/{id}', [BookingController::class, 'tiketShow'])->name('pasien.tiket');
});