<?php
use Illuminate\Support\Facades\Route;

// Modul pasien: ganti route sementara ini dengan route modul.
Route::middleware('auth')->get('pasien/beranda', fn () => 'Halaman ini belum dibuat.');
