<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// /master-data/kategori-barang/create
// master-data.kategori-barang.index

Route::middleware('auth')->group(function () {
    Route::prefix('master-data')->name('master-data.')-> group(function () {
        Route::resource('kategori-barang', \App\Http\Controllers\KategoriBarangController::class);
        Route::resource('barang', \App\Http\Controllers\BarangController::class);
    });
});