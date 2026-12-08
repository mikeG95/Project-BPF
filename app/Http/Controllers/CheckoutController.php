<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\Keranjang;
use App\Models\DetailPesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = Keranjang::with('produk.kategori')
            ->where('user_id', Auth::id())
            ->get();

        if ($cart->isEmpty()) {
            return redirect()->route('pembeli.keranjang')
                ->with('error', 'Keranjang masih kosong.');
        }

        $jenisPembelian = session('jenis_pembelian', 'eceran');

        if ($jenisPembelian === 'grosir') {
            foreach ($cart as $item) {
                if ($item->jumlah % 5 !== 0) {
                    return redirect()->route('pembeli.keranjang')
                        ->with('error', 'Jumlah setiap produk grosir harus kelipatan 5.');
                }
            }
        }

        $total = 0;

        foreach ($cart as $item) {
            if (!$item->produk) {
                return redirect()->route('pembeli.keranjang')
                    ->with('error', 'Ada produk yang sudah tidak tersedia.');
            }

            $total += $item->produk->harga * $item->jumlah;
        }

        return view('pembeli.checkout', compact(
            'cart',
            'total',
            'jenisPembelian'
        ));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        try {
            $pesanan = DB::transaction(function () use ($user) {
                $cart = Keranjang::where('user_id', $user->id)
                    ->get();

                if ($cart->isEmpty()) {
                    throw new \Exception('Keranjang masih kosong.');
                }

                $jenisPembelian = session('jenis_pembelian', 'eceran');
                $total = 0;
                $detailProduk = [];

                foreach ($cart as $item) {
                    $produk = Produk::lockForUpdate()
                        ->find($item->produk_id);

                    if (!$produk) {
                        throw new \Exception('Salah satu produk sudah tidak tersedia.');
                    }

                    if ($produk->stok < $item->jumlah) {
                        throw new \Exception(
                            'Stok ' . $produk->nama_produk . ' tidak mencukupi.'
                        );
                    }

                    if (
                        $jenisPembelian === 'grosir' &&
                        $item->jumlah % 5 !== 0
                    ) {
                        throw new \Exception(
                            'Jumlah setiap produk grosir harus kelipatan 5.'
                        );
                    }

                    $subtotal = $produk->harga * $item->jumlah;
                    $total += $subtotal;

                    $detailProduk[] = [
                        'produk' => $produk,
                        'jumlah' => $item->jumlah,
                        'subtotal' => $subtotal,
                    ];
                }

                $pesanan = Pesanan::create([
                    'user_id' => $user->id,
                    'nama_pembeli' => $user->name,
                    'no_hp' => $user->nomor_telepon ?? '-',
                    'alamat' => $user->alamat ?? '-',
                    'total_harga' => $total,
                    'jenis_pembelian' => $jenisPembelian,
                    'status' => 'Menunggu',
                    'status_pembayaran' => 'Belum Bayar',
                ]);

                foreach ($detailProduk as $detail) {
                    $produk = $detail['produk'];

                    DetailPesanan::create([
                        'pesanan_id' => $pesanan->id,
                        'produk_id' => $produk->id,
                        'nama_produk' => $produk->nama_produk,
                        'harga' => $produk->harga,
                        'jumlah' => $detail['jumlah'],
                        'subtotal' => $detail['subtotal'],
                    ]);

                    $produk->decrement('stok', $detail['jumlah']);
                }

                Keranjang::where('user_id', $user->id)->delete();

                return $pesanan;
            });

            // Langsung menuju halaman pembayaran setelah checkout
            return redirect()->route('pembeli.pembayaran', $pesanan->id)
                ->with('success', 'Pesanan berhasil dibuat. Silakan pilih metode pembayaran.');

        } catch (\Exception $e) {
            return redirect()->route('pembeli.checkout')
                ->with('error', $e->getMessage());
        }
    }

    public function sukses($id)
    {
        $pesanan = Pesanan::with('detailPesanan')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('pembeli.pesanan-sukses', compact('pesanan'));
    }
}
