<?php
use Illuminate\Support\Facades\Route;

// Modul penunjang: ganti route sementara ini dengan route modul.
Route::middleware('auth')->get('penunjang/farmasi', fn () => 'Halaman ini belum dibuat.');
