<?php

namespace App\Http\Controllers;

use App\Models\Keranjang;
use App\Models\Produk;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Menampilkan keranjang
    public function index()
    {
        $cart = Keranjang::with('produk')
            ->where('user_id', auth()->id())
            ->get();

        $total = 0;

        foreach ($cart as $item) {
            if ($item->produk) {
                $total += $item->produk->harga * $item->jumlah;
            }
        }

        return view('pembeli.keranjang', compact('cart', 'total'));
    }

    // Menambahkan produk ke keranjang
    public function add(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        $produk = Produk::findOrFail($id);
        $jumlah = (int) $request->jumlah;

        $keranjang = Keranjang::where('user_id', auth()->id())
            ->where('produk_id', $id)
            ->first();

        $jumlahSekarang = $keranjang ? $keranjang->jumlah : 0;

        if ($jumlahSekarang + $jumlah > $produk->stok) {
            return back()->with('error', 'Jumlah melebihi stok produk!');
        }
        $produk = Produk::findOrFail($id);

if ($produk->stok < 1) {
    return back()->with('error', 'Produk sedang habis!');
}

        Keranjang::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'produk_id' => $id,
            ],
            [
                'jumlah' => $jumlahSekarang + $jumlah,
            ]
        );

        return back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    // Mengubah jumlah produk
    public function update(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        $keranjang = Keranjang::where('user_id', auth()->id())
            ->where('produk_id', $id)
            ->firstOrFail();

        $produk = Produk::findOrFail($id);
        $jumlah = (int) $request->jumlah;

        if ($jumlah > $produk->stok) {
            return back()->with('error', 'Jumlah melebihi stok produk!');
        }
        if ($produk->stok < 1) {
    return back()->with('error', 'Produk sedang habis!');
}

        $keranjang->update([
            'jumlah' => $jumlah,
        ]);

        return back()->with('success', 'Jumlah produk berhasil diperbarui!');
    }

    // Menghapus produk dari keranjang
    public function remove($id)
    {
        Keranjang::where('user_id', auth()->id())
            ->where('produk_id', $id)
            ->delete();

        return back()->with('success', 'Produk berhasil dihapus dari keranjang!');
    }
}

