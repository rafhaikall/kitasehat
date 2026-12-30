<?php
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

//Route::view('/', 'welcome');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => redirect(match (auth()->user()->role) {
        'admin' => '/admin/dashboard',
        'perawat' => '/medis/triase',
        'dokter' => '/medis/poli',
        'apoteker' => '/penunjang/farmasi',
        default => '/pasien/beranda',
    }))->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
require __DIR__.'/admin.php';
require __DIR__.'/pasien.php';
require __DIR__.'/medis.php';
require __DIR__.'/penunjang.php';