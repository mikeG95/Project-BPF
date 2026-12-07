<?php

namespace App\Http\Controllers;

use App\Models\Keranjang;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // Menampilkan keranjang
    public function index()
    {
        $cart = Keranjang::with('produk')
            ->where('user_id', Auth::id())
            ->get();

        $total = 0;

        foreach ($cart as $item) {
            if ($item->produk) {
                $total += $item->produk->harga * $item->jumlah;
            }
        }

        $modeBelanja = session('jenis_pembelian');

        return view('pembeli.keranjang', compact(
            'cart',
            'total',
            'modeBelanja'
        ));
    }

    // Menambahkan produk ke keranjang
    public function add(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        $produk = Produk::findOrFail($id);

        if ($produk->stok < 1) {
            return back()->with('error', 'Produk sedang habis!');
        }

        $jumlah = (int) $request->jumlah;

        $keranjang = Keranjang::where('user_id', Auth::id())
            ->where('produk_id', $id)
            ->first();

        $jumlahSekarang = $keranjang ? $keranjang->jumlah : 0;
        $jumlahAkhir = $jumlahSekarang + $jumlah;

        // Validasi kelipatan 5 untuk mode grosir
        if (
            session('jenis_pembelian') === 'grosir'
            && $jumlahAkhir % 5 !== 0
        ) {
            return back()->with(
                'error',
                'Pembelian grosir untuk ' . $produk->nama_produk .
                ' harus berjumlah kelipatan 5. Contoh: 5, 10, 15, dan seterusnya.'
            );
        }

        // Memeriksa stok
        if ($jumlahAkhir > $produk->stok) {
            return back()->with('error', 'Jumlah melebihi stok produk!');
        }

        Keranjang::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'produk_id' => $id,
            ],
            [
                'jumlah' => $jumlahAkhir,
            ]
        );

        return back()->with(
            'success',
            'Produk berhasil ditambahkan ke keranjang!'
        );
    }

    // Mengubah jumlah produk
    public function update(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        $keranjang = Keranjang::where('user_id', Auth::id())
            ->where('produk_id', $id)
            ->firstOrFail();

        $produk = Produk::findOrFail($id);

        if ($produk->stok < 1) {
            return back()->with('error', 'Produk sedang habis!');
        }

        $jumlah = (int) $request->jumlah;

        // Validasi kelipatan 5 untuk mode grosir
        if (
            session('jenis_pembelian') === 'grosir'
            && $jumlah % 5 !== 0
        ) {
            return back()->with(
                'error',
                'Jumlah ' . $produk->nama_produk .
                ' harus berjumlah kelipatan 5. Contoh: 5, 10, 15, dan seterusnya.'
            );
        }

        if ($jumlah > $produk->stok) {
            return back()->with('error', 'Jumlah melebihi stok produk!');
        }

        $keranjang->update([
            'jumlah' => $jumlah,
        ]);

        return back()->with(
            'success',
            'Jumlah produk berhasil diperbarui!'
        );
    }

    // Menghapus produk dari keranjang
    public function remove($id)
    {
        Keranjang::where('user_id', Auth::id())
            ->where('produk_id', $id)
            ->delete();

        return back()->with(
            'success',
            'Produk berhasil dihapus dari keranjang!'
        );
    }
}
