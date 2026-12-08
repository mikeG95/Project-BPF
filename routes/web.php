
<?php

use App\Http\Controllers\PetugasPelangganController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Produk;
use App\Http\Controllers\PetugasKategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\PetugasOrderController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PetugasStokController;
use App\Http\Controllers\StokMasukController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RiwayatPesananController;
use App\Http\Controllers\ProfileController;


/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

// Login
Route::get('/login', [AuthController::class, 'showLoginForm'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

// Register
Route::get('/register', [AuthController::class, 'showRegisterForm'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.process');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| Halaman Pemilik
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:owner'])
    ->prefix('owner')
    ->name('owner.')
    ->group(function () {

        // Dashboard Pemilik

        Route::get('/', function () {
            $barangTersedia = Produk::where('stok', '>', 0)->count();

            $stokMenipis = Produk::where('stok', '<=', 10)->count();

            $transaksiHariIni = \App\Models\Pesanan::whereDate(
                'created_at',
                today()
            )->count();

            // Mengambil semua barang beserta relasi kategorinya
            $produks = Produk::with('kategori')
                ->latest()
                ->get();

            return view('petugas.dashboard', compact(
                'barangTersedia',
                'stokMenipis',
                'transaksiHariIni',
                'produks'
            ));
        })->name('dashboard');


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

        // Laporan
        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');

        // Riwayat Stok Masuk
        Route::get('/stok-masuk', [StokMasukController::class, 'index'])
            ->name('stok-masuk.index');
    });



/*
|--------------------------------------------------------------------------
| Halaman Petugas
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:petugas'])
    ->prefix('petugas')
    ->name('petugas.')
    ->group(function () {

        // Dashboard Petugas
        Route::get('/', function () {
            $barangTersedia = Produk::where('stok', '>', 0)->count();
            $stokMenipis = Produk::where('stok', '<=', 10)->count();
            $transaksiHariIni = \App\Models\Pesanan::whereDate('created_at', today())->count();
            $produks = Produk::latest()->take(10)->get();

            return view('petugas.dashboard', compact(
                'barangTersedia',
                'stokMenipis',
                'transaksiHariIni',
                'produks'
            ));
        })->name('dashboard');

        // Data Barang
        Route::get('/barang', [PetugasStokController::class, 'index'])
            ->name('barang.index');

        Route::get('/barang/create', [PetugasStokController::class, 'create'])
            ->name('barang.create');

        Route::post('/barang', [PetugasStokController::class, 'store'])
            ->name('barang.store');

        Route::get('/barang/{id}/edit', [PetugasStokController::class, 'edit'])
            ->name('barang.edit');

        Route::put('/barang/{id}', [PetugasStokController::class, 'update'])
            ->name('barang.update');

        // Tambah Stok
        Route::post('/stok/{id}/tambah', [PetugasStokController::class, 'tambah'])
            ->name('stok.tambah');

        // Kategori Barang
        Route::get('/kategori', [PetugasKategoriController::class, 'index'])
            ->name('kategori.index');

        Route::get('/kategori/create', [PetugasKategoriController::class, 'create'])
            ->name('kategori.create');

        Route::post('/kategori', [PetugasKategoriController::class, 'store'])
            ->name('kategori.store');

        Route::get('/kategori/{kategori}/edit', [PetugasKategoriController::class, 'edit'])
            ->name('kategori.edit');

        Route::put('/kategori/{kategori}', [PetugasKategoriController::class, 'update'])
            ->name('kategori.update');

        Route::delete('/kategori/{kategori}', [PetugasKategoriController::class, 'destroy'])
            ->name('kategori.destroy');

        Route::get('/kategori/{kategori}', [PetugasKategoriController::class, 'show'])
            ->name('kategori.detail');

        // Daftar Pesanan
        Route::get('/pesanan', [PetugasOrderController::class, 'index'])
            ->name('pesanan.index');

        // Detail Pesanan
        Route::get('/pesanan/{id}', [PetugasOrderController::class, 'show'])
            ->name('pesanan.show');

        // Update Status Pesanan
        Route::put('/pesanan/{id}/status', [PetugasOrderController::class, 'updateStatus'])
            ->name('pesanan.status');

        // Kelola Pembayaran
        Route::get('/pesanan/{id}/pembayaran', [PembayaranController::class, 'index'])
            ->name('pesanan.pembayaran');

        Route::post('/pesanan/{id}/pembayaran', [PembayaranController::class, 'store'])
            ->name('pesanan.pembayaran.store');

        // Data Pelanggan
        Route::get('/pelanggan', [PetugasPelangganController::class, 'index'])
            ->name('pelanggan.index');

        Route::get('/pelanggan/{id}', [PetugasPelangganController::class, 'show'])
            ->name('pelanggan.show');
    });


/*
|--------------------------------------------------------------------------
| Halaman Pembeli
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:pembeli'])
    ->prefix('pembeli')
    ->name('pembeli.')
    ->group(function () {

        // Dashboard Pembeli
        Route::get('/', function () {
            return view('pembeli.home');
        })->name('home');

        // Pilih dan Ganti Jenis Pembelian
        Route::post('/pilih-jenis-pembelian', function (Request $request) {

            $request->validate([
                'jenis_pembelian' => 'required|in:eceran,grosir',
            ]);

            session([
                'jenis_pembelian' => $request->jenis_pembelian
            ]);

            return redirect()->back()->with(
                'success',
                'Mode belanja berhasil diubah menjadi ' .
                    strtoupper($request->jenis_pembelian) . '!'
            );
        })->name('pilih-jenis-pembelian');

        // Profil Pembeli
        Route::get('/profil', [ProfileController::class, 'index'])
            ->name('profil');

        Route::put('/profil', [ProfileController::class, 'update'])
            ->name('profil.update');

        // Katalog Produk
        Route::get('/produk', function () {
            $produks = Produk::latest()->get();

            return view('pembeli.produk', compact('produks'));
        })->name('produk');

        // Keranjang
        Route::get('/keranjang', [CartController::class, 'index'])
            ->name('keranjang');

        Route::post('/keranjang/tambah/{id}', [CartController::class, 'add'])
            ->name('keranjang.add');

        Route::put('/keranjang/update/{id}', [CartController::class, 'update'])
            ->name('keranjang.update');

        Route::delete('/keranjang/hapus/{id}', [CartController::class, 'remove'])
            ->name('keranjang.remove');

        // Checkout
        Route::get('/checkout', [CheckoutController::class, 'index'])
            ->name('checkout');

        Route::post('/checkout', [CheckoutController::class, 'store'])
            ->name('checkout.store');

        // Riwayat Pesanan
        Route::get('/riwayat', [RiwayatPesananController::class, 'index'])
            ->name('riwayat');

        Route::get('/riwayat/{id}', [RiwayatPesananController::class, 'show'])
            ->name('riwayat.detail');

        // Pesanan Berhasil
        Route::get('/pesanan/{id}/sukses', [CheckoutController::class, 'sukses'])
            ->name('pesanan.sukses');
    });
