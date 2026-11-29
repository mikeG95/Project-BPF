
<?php

use Illuminate\Support\Facades\Route;
use App\Models\Produk;

use App\Http\Controllers\ProdukController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\PetugasOrderController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PetugasStokController;
use App\Http\Controllers\StokMasukController;
use App\Http\Controllers\PembayaranController;

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

// Dashboard Pemilik
Route::get('/owner', function () {

    // Menghitung total produk
    $totalBarang = \App\Models\Produk::count();

    // Menghitung total transaksi
    $totalTransaksi = \App\Models\Pesanan::count();

    // Menghitung total pelanggan berdasarkan nama pembeli unik
    $totalPelanggan = \App\Models\Pesanan::distinct('nama_pembeli')
        ->count('nama_pembeli');

    // Menghitung pendapatan dari pesanan yang selesai
    $pendapatan = \App\Models\Pesanan::where('status', 'Selesai')
        ->sum('total_harga');

    // Mengambil 5 transaksi terbaru
    $transaksiTerbaru = \App\Models\Pesanan::latest()
        ->take(5)
        ->get();

    return view('owner.dashboard', compact(
        'totalBarang',
        'totalTransaksi',
        'totalPelanggan',
        'pendapatan',
        'transaksiTerbaru'
    ));

})->name('owner.dashboard');

    Route::get('/owner/laporan', [LaporanController::class, 'index'])
    ->name('owner.laporan.index');

    Route::get('/owner/stok-masuk', [StokMasukController::class, 'index'])
    ->name('owner.stok-masuk.index');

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
| Halaman Petugas
|--------------------------------------------------------------------------
*/

Route::prefix('petugas')->name('petugas.')->group(function () {

    // Daftar Pesanan
    Route::get('/pesanan', [PetugasOrderController::class, 'index'])
        ->name('pesanan.index');

    // Detail Pesanan
    Route::get('/pesanan/{id}', [PetugasOrderController::class, 'show'])
        ->name('pesanan.show');

    // Update Status Pesanan
    Route::put('/pesanan/{id}/status', [PetugasOrderController::class, 'updateStatus'])
        ->name('pesanan.status');

});

Route::get('/petugas/pesanan/{id}/pembayaran',
    [PembayaranController::class, 'index']
)->name('petugas.pesanan.pembayaran');

Route::post('/petugas/pesanan/{id}/pembayaran',
    [PembayaranController::class, 'store']
)->name('petugas.pesanan.pembayaran.store');

Route::get('/petugas', function () {

    $barangTersedia = \App\Models\Produk::where('stok', '>', 0)->count();

    $stokMenipis = \App\Models\Produk::where('stok', '<=', 10)->count();

    $transaksiHariIni = \App\Models\Pesanan::whereDate(
        'created_at',
        today()
    )->count();

    $produks = \App\Models\Produk::latest()->take(10)->get();

    return view('petugas.dashboard', compact(
        'barangTersedia',
        'stokMenipis',
        'transaksiHariIni',
        'produks'
    ));

})->name('petugas.dashboard');

Route::post('/petugas/stok/{id}/tambah', [PetugasStokController::class, 'tambah'])
    ->name('petugas.stok.tambah');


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
