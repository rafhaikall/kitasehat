<?php
use Illuminate\Support\Facades\Route;

// Modul medis: ganti route sementara ini dengan route modul.
Route::middleware('auth')->get('medis/triase', fn () => 'Halaman ini belum dibuat.');
Route::middleware('auth')->get('medis/poli', fn () => 'Halaman ini belum dibuat.');
