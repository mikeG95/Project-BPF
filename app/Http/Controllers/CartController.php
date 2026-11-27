<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Menampilkan keranjang
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['harga'] * $item['jumlah'];
        }

        return view('pembeli.keranjang', compact('cart', 'total'));
    }

    // Menambahkan produk ke keranjang
    public function add(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);

        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        $jumlah = (int) $request->jumlah;

        $cart = session()->get('cart', []);

        $jumlahSekarang = $cart[$id]['jumlah'] ?? 0;

        if ($jumlahSekarang + $jumlah > $produk->stok) {
            return back()->with('error', 'Jumlah melebihi stok produk!');
        }

        if (isset($cart[$id])) {
            $cart[$id]['jumlah'] += $jumlah;
        } else {
            $cart[$id] = [
                'id' => $produk->id,
                'nama_produk' => $produk->nama_produk,
                'harga' => $produk->harga,
                'jumlah' => $jumlah,
            ];
        }

        session()->put('cart', $cart);

        return back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    // Mengubah jumlah produk
    public function update(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        $cart = session()->get('cart', []);

        if (!isset($cart[$id])) {
            return back()->with('error', 'Produk tidak ditemukan di keranjang.');
        }

        $produk = Produk::findOrFail($id);
        $jumlah = (int) $request->jumlah;

        if ($jumlah > $produk->stok) {
            return back()->with('error', 'Jumlah melebihi stok produk!');
        }

        $cart[$id]['jumlah'] = $jumlah;

        session()->put('cart', $cart);

        return back()->with('success', 'Jumlah produk berhasil diperbarui!');
    }

    // Menghapus produk dari keranjang
    public function remove($id)
    {
        $cart = session()->get('cart', []);

        unset($cart[$id]);

        session()->put('cart', $cart);

        return back()->with('success', 'Produk berhasil dihapus dari keranjang!');
    }
}

