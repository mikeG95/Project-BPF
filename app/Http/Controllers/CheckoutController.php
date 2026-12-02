<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\Keranjang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    // Menampilkan halaman checkout
    public function index()
    {
        $cart = Keranjang::with('produk')
            ->where('user_id', auth()->id())
            ->get();

        if ($cart->isEmpty()) {
            return redirect()->route('pembeli.keranjang')
                ->with('error', 'Keranjang masih kosong.');
        }

        $total = 0;

        foreach ($cart as $item) {
            if (!$item->produk) {
                continue;
            }

            $total += $item->produk->harga * $item->jumlah;
        }

        return view('pembeli.checkout', compact('cart', 'total'));
    }

    // Menyimpan pesanan
    public function store(Request $request)
    {
        $request->validate([
            'nama_pembeli' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string',
        ]);

        try {
            $pesanan = DB::transaction(function () use ($request) {

                // Ambil keranjang milik pembeli yang sedang login
                $cart = Keranjang::where('user_id', auth()->id())
                    ->get();

                if ($cart->isEmpty()) {
                    throw ValidationException::withMessages([
                        'cart' => 'Keranjang masih kosong.',
                    ]);
                }

                $total = 0;
                $produkList = [];

                // Periksa stok dan hitung harga terbaru
                foreach ($cart as $item) {
                    $produk = Produk::whereKey($item->produk_id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    if ($item->jumlah < 1 || $item->jumlah > $produk->stok) {
                        throw ValidationException::withMessages([
                            'cart' => 'Stok ' . $produk->nama_produk . ' tidak mencukupi.',
                        ]);
                    }

                    $subtotal = $produk->harga * $item->jumlah;
                    $total += $subtotal;

                    $produkList[] = [
                        'produk' => $produk,
                        'jumlah' => $item->jumlah,
                        'subtotal' => $subtotal,
                    ];
                }

                // Buat pesanan
                $pesanan = Pesanan::create([
                    'user_id' => auth()->id(),
                    'nama_pembeli' => $request->nama_pembeli,
                    'no_hp' => $request->no_hp,
                    'alamat' => $request->alamat,
                    'total_harga' => $total,
                    'status' => 'Menunggu',
                    'status_pembayaran' => 'Belum Bayar',
                ]);

                // Simpan detail pesanan dan kurangi stok
                foreach ($produkList as $item) {
                    $produk = $item['produk'];

                    $pesanan->detailPesanan()->create([
                        'produk_id' => $produk->id,
                        'nama_produk' => $produk->nama_produk,
                        'harga' => $produk->harga,
                        'jumlah' => $item['jumlah'],
                        'subtotal' => $item['subtotal'],
                    ]);

                    $produk->decrement('stok', $item['jumlah']);
                }

                // Hapus keranjang setelah pesanan berhasil dibuat
                Keranjang::where('user_id', auth()->id())->delete();

                return $pesanan;
            });

            return redirect()
                ->route('pembeli.pesanan.sukses', $pesanan->id)
                ->with('success', 'Pesanan berhasil dibuat!');

        } catch (ValidationException $e) {
            throw $e;

        } catch (\Exception $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Pesanan gagal dibuat. Silakan coba kembali.');
        }
    }

    // Halaman pesanan berhasil
    public function sukses($id)
    {
        $pesanan = Pesanan::with('detailPesanan')
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return view('pembeli.pesanan-sukses', compact('pesanan'));
    }
}
