<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\PeminjamanController; // [cite: 81]

Route::get('/', function () {
    return redirect('/buku');
}); // Redirect default ke buku

Route::resource('buku', BukuController::class);
Route::resource('siswa', SiswaController::class);
Route::resource('peminjaman', PeminjamanController::class); // [cite: 81]