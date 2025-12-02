<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JenisController;
use App\Http\Controllers\BarangController;

// Halaman utama diarahkan ke data barang
Route::get('/', function () {
    return redirect()->route('barang.index');
});

// Route CRUD Jenis Barang
Route::resource('jenis', JenisController::class);

// Route CRUD Barang
Route::resource('barang', BarangController::class);
