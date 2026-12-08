
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Models\Produk;
use App\Models\Pesanan;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\PetugasOrderController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PetugasStokController;
use App\Http\Controllers\StokMasukController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\RiwayatPesananController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PetugasPelangganController;
use App\Http\Controllers\PetugasKategoriController;


/*
|--------------------------------------------------------------------------
| AUTHENTICATION
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLoginForm'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::get('/register', [AuthController::class, 'showRegisterForm'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| OWNER
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:owner'])
    ->prefix('owner')
    ->name('owner.')
    ->group(function () {

        // DASHBOARD OWNER
        Route::get('/', function () {

            // Total seluruh produk
            $totalBarang = Produk::count();

            // Total seluruh transaksi
            $totalTransaksi = Pesanan::count();

            // Total pelanggan unik yang pernah bertransaksi
            $totalPelanggan = Pesanan::whereNotNull('user_id')
                ->distinct()
                ->count('user_id');

            // Pendapatan dari transaksi yang sudah selesai
            $pendapatan = Pesanan::where('status', 'Selesai')
                ->sum('total_harga');

            // Lima transaksi terbaru
            $transaksiTerbaru = Pesanan::latest()
                ->take(5)
                ->get();

            return view('owner.dashboard', compact(
                'totalBarang',
                'totalTransaksi',
                'totalPelanggan',
                'pendapatan',
                'transaksiTerbaru'
            ));
        })->name('dashboard');


        // KELOLA PRODUK
        Route::resource('produk', ProdukController::class);


        // TRANSAKSI
        Route::get('/transaksi', [CustomerOrderController::class, 'index'])
            ->name('transaksi.index');

        Route::get('/transaksi/{id}', [CustomerOrderController::class, 'show'])
            ->name('transaksi.show');

        Route::put('/transaksi/{id}/status', [CustomerOrderController::class, 'updateStatus'])
            ->name('transaksi.status');


        // LAPORAN
        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');


        // RIWAYAT BARANG MASUK
        Route::get('/stok-masuk', [StokMasukController::class, 'index'])
            ->name('stok-masuk.index');
    });


/*
|--------------------------------------------------------------------------
| PETUGAS
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:petugas'])
    ->prefix('petugas')
    ->name('petugas.')
    ->group(function () {

        // DASHBOARD PETUGAS
        Route::get('/', function () {

            $barangTersedia = Produk::where('stok', '>', 0)->count();

            $stokMenipis = Produk::where('stok', '<=', 10)->count();

            $transaksiHariIni = Pesanan::whereDate(
                'created_at',
                today()
            )->count();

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


        // DATA BARANG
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


        // TAMBAH STOK
        Route::post('/stok/{id}/tambah', [PetugasStokController::class, 'tambah'])
            ->name('stok.tambah');


        // KATEGORI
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


        // PESANAN
        Route::get('/pesanan', [PetugasOrderController::class, 'index'])
            ->name('pesanan.index');

        Route::get('/pesanan/{id}', [PetugasOrderController::class, 'show'])
            ->name('pesanan.show');

        Route::put('/pesanan/{id}/status', [PetugasOrderController::class, 'updateStatus'])
            ->name('pesanan.status');


        // PEMBAYARAN
        Route::get('/pesanan/{id}/pembayaran', [PembayaranController::class, 'index'])
            ->name('pesanan.pembayaran');

        Route::post('/pesanan/{id}/pembayaran', [PembayaranController::class, 'store'])
            ->name('pesanan.pembayaran.store');

        Route::get('/pembayaran', [PembayaranController::class, 'daftar'])
            ->name('pembayaran.index');


        // DATA PELANGGAN
        Route::get('/pelanggan', [PetugasPelangganController::class, 'index'])
            ->name('pelanggan.index');

        Route::get('/pelanggan/{id}', [PetugasPelangganController::class, 'show'])
            ->name('pelanggan.show');
    });


/*
|--------------------------------------------------------------------------
| PEMBELI
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:pembeli'])
    ->prefix('pembeli')
    ->name('pembeli.')
    ->group(function () {

        // DASHBOARD
        Route::get('/', function () {
            return view('pembeli.home');
        })->name('home');


        // PILIH MODE PEMBELIAN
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


        // PROFIL
        Route::get('/profil', [ProfileController::class, 'index'])
            ->name('profil');

        Route::put('/profil', [ProfileController::class, 'update'])
            ->name('profil.update');


        // PRODUK
        Route::get('/produk', function () {

            $produks = Produk::with('kategori')
                ->latest()
                ->get();

            return view('pembeli.produk', compact('produks'));
        })->name('produk');


        // KERANJANG
        Route::get('/keranjang', [CartController::class, 'index'])
            ->name('keranjang');

        Route::post('/keranjang/tambah/{id}', [CartController::class, 'add'])
            ->name('keranjang.add');

        Route::put('/keranjang/update/{id}', [CartController::class, 'update'])
            ->name('keranjang.update');

        Route::delete('/keranjang/hapus/{id}', [CartController::class, 'remove'])
            ->name('keranjang.remove');



        // CHECKOUT
        Route::get('/checkout', [CheckoutController::class, 'index'])
            ->name('checkout');

        Route::post('/checkout', [CheckoutController::class, 'store'])
            ->name('checkout.store');

        // RIWAYAT PESANAN
        Route::get('/riwayat', [RiwayatPesananController::class, 'index'])
            ->name('riwayat');

        Route::get('/riwayat/{id}', [RiwayatPesananController::class, 'show'])
            ->name('riwayat.detail');

        // PEMBAYARAN PEMBELI
        Route::get('/pesanan/{id}/pembayaran', [PembayaranController::class, 'pilihMetode'])
            ->name('pembayaran');

        Route::post('/pesanan/{id}/pembayaran', [PembayaranController::class, 'prosesSimulasi'])
            ->name('pembayaran.proses');

        // PESANAN BERHASIL (jika masih digunakan)
        Route::get('/pesanan/{id}/sukses', [CheckoutController::class, 'sukses'])
            ->name('pesanan.sukses');
    });
