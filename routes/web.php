
<?php

use Illuminate\Support\Facades\Route;
use App\Models\Produk;

use App\Http\Controllers\ProdukController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\CartController;

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

// Dashboard Pemilik
Route::get('/owner', function () {
    return view('owner.dashboard');
})->name('owner.dashboard');

// Dashboard Petugas
Route::get('/petugas', function () {
    return view('petugas.dashboard');
})->name('petugas.dashboard');

// Dashboard Pembeli
Route::get('/pembeli', function () {
    return view('pembeli.home');
})->name('pembeli.home');


/*
|--------------------------------------------------------------------------
| Halaman Pembeli
|--------------------------------------------------------------------------
*/

Route::prefix('pembeli')->name('pembeli.')->group(function () {

    // Katalog Produk
    Route::get('/produk', function () {
        $produks = Produk::latest()->get();

        return view('pembeli.produk', compact('produks'));
    })->name('produk');


    // Keranjang Belanja
    Route::get('/keranjang', [CartController::class, 'index'])
        ->name('keranjang');

    // Tambah Produk ke Keranjang
    Route::post('/keranjang/tambah/{id}', [CartController::class, 'add'])
        ->name('keranjang.add');

    // Update Jumlah Produk
    Route::put('/keranjang/update/{id}', [CartController::class, 'update'])
        ->name('keranjang.update');

    // Hapus Produk dari Keranjang
    Route::delete('/keranjang/hapus/{id}', [CartController::class, 'remove'])
        ->name('keranjang.remove');


    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout');

    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->name('checkout.store');


    // Halaman Pesanan Berhasil
    Route::get('/pesanan/{id}/sukses', [CheckoutController::class, 'sukses'])
        ->name('pesanan.sukses');

});


/*
|--------------------------------------------------------------------------
| Halaman Pemilik
|--------------------------------------------------------------------------
*/

Route::prefix('owner')->name('owner.')->group(function () {

    // CRUD Produk
    Route::resource('produk', ProdukController::class);


    // Data Transaksi
    Route::get('/transaksi', [CustomerOrderController::class, 'index'])
        ->name('transaksi.index');

    // Detail Transaksi
    Route::get('/transaksi/{id}', [CustomerOrderController::class, 'show'])
        ->name('transaksi.show');

    // Update Status Transaksi
    Route::put('/transaksi/{id}/status', [CustomerOrderController::class, 'updateStatus'])
        ->name('transaksi.status');

});
