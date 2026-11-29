<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    // Menampilkan halaman checkout
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('pembeli.keranjang')
                ->with('error', 'Keranjang masih kosong.');
        }

        $total = 0;

        foreach ($cart as $item) {
            $total += $item['harga'] * $item['jumlah'];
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

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('pembeli.keranjang')
                ->with('error', 'Keranjang masih kosong.');
        }

        try {
            $pesanan = DB::transaction(function () use ($request, $cart) {

                $total = 0;

                // Periksa stok dan hitung total terbaru
                foreach ($cart as $item) {
                    $produk = Produk::whereKey($item['id'])
                        ->lockForUpdate()
                        ->firstOrFail();

                    if ($item['jumlah'] > $produk->stok) {
                        throw new \Exception(
                            'Stok ' . $produk->nama_produk . ' tidak mencukupi.'
                        );
                    }

                    $total += $produk->harga * $item['jumlah'];
                }

                $pesanan = Pesanan::create([
                    'user_id' => auth()->id(),
                    'nama_pembeli' => $request->nama_pembeli,
                    'no_hp' => $request->no_hp,
                    'alamat' => $request->alamat,
                    'total_harga' => $total,
                    'status' => 'Menunggu',
                    'status_pembayaran' => 'Belum Bayar',
                ]);

                // Simpan detail dan kurangi stok
                foreach ($cart as $item) {
                    $produk = Produk::whereKey($item['id'])
                        ->lockForUpdate()
                        ->firstOrFail();

                    $subtotal = $produk->harga * $item['jumlah'];

                    $pesanan->detailPesanan()->create([
                        'produk_id' => $produk->id,
                        'nama_produk' => $produk->nama_produk,
                        'harga' => $produk->harga,
                        'jumlah' => $item['jumlah'],
                        'subtotal' => $subtotal,
                    ]);

                    $produk->decrement('stok', $item['jumlah']);
                }

                return $pesanan;
            });

            session()->forget('cart');

            return redirect()->route('pembeli.pesanan.sukses', $pesanan->id)
                ->with('success', 'Pesanan berhasil dibuat!');

        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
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

