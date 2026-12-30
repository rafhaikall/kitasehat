<?php
use App\Http\Controllers\Admin\{DokterController, LoketController, PoliController};
use App\Http\Middleware\CekRole;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', CekRole::class.':admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [LoketController::class, 'index'])->name('dashboard');
    Route::post('checkin', [LoketController::class, 'checkin'])->name('checkin');
    Route::get('surat/{kunjungan}', [LoketController::class, 'surat'])->name('surat');
    Route::resource('poli', PoliController::class)->only('index', 'store', 'update', 'destroy');
    Route::resource('dokter', DokterController::class)->only('index', 'store', 'update', 'destroy');
});
