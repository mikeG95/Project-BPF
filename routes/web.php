<?php

use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;
use App\Models\Produk;

// DASHBOARD PEMILIK
Route::get('/owner', function () {
    return view('owner.dashboard');
});

// DASHBOARD PETUGAS
Route::get('/petugas', function () {
    return view('petugas.dashboard');
});

// HALAMAN PEMBELI
Route::get('/pembeli', function () {
    return view('pembeli.home');
});

Route::get('/pembeli/produk', function () {
    $produks = Produk::latest()->get();

    return view('pembeli.produk', compact('produks'));
})->name('pembeli.produk');

Route::prefix('owner')->name('owner.')->group(function () {
    Route::resource('produk', ProdukController::class);
});