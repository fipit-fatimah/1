<?php

use App\Http\Controllers\KontakController;
use App\Http\Controllers\EskulController;
use App\Http\Controllers\GaleriController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/profil', function () {
    return view('profil');
});

Route::get('/galeri', [GaleriController::class, 'index']);

// tampilkan halaman form kontak
Route::get('/kontak', function () {
    return view('kontak'); // pastikan file resources/views/kontak.blade.php ada
})->name('kontak.index');

// simpan data kontak
Route::post('/kontak', [KontakController::class, 'store'])->name('kontak.store');


Route::get('/ekskul', [EskulController::class, 'index']);

