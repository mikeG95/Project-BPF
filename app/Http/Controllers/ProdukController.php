<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    // Menampilkan semua produk
    public function index()
    {
        $produks = Produk::with('kategori')
            ->latest()
            ->get();

        return view('owner.produk.index', compact('produks'));
    }

    // Menampilkan form tambah produk
    public function create()
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('owner.produk.create', compact('kategoris'));
    }

    // Menyimpan produk baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'harga' => 'required|numeric|gt:0',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
        ]);

        Produk::create([
            'nama_produk' => $data['nama_produk'],
            'kategori_id' => $data['kategori_id'],
            'harga' => $data['harga'],
            'stok' => $data['stok'],
            'deskripsi' => $data['deskripsi'] ?? null,
        ]);

        return redirect()->route('owner.produk.index')
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    // Menampilkan form edit
    public function edit(Produk $produk)
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('owner.produk.edit', compact(
            'produk',
            'kategoris'
        ));
    }

    // Memperbarui produk
    public function update(Request $request, Produk $produk)
    {
        $data = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'harga' => 'required|numeric|gt:0',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
        ]);

        $produk->update([
            'nama_produk' => $data['nama_produk'],
            'kategori_id' => $data['kategori_id'],
            'harga' => $data['harga'],
            'stok' => $data['stok'],
            'deskripsi' => $data['deskripsi'] ?? null,
        ]);

        return redirect()->route('owner.produk.index')
            ->with('success', 'Produk berhasil diperbarui!');
    }

    // Menghapus produk
    public function destroy(Produk $produk)
    {
        if ($produk->keranjangs()->exists()) {
            return back()->with(
                'error',
                'Produk masih berada di keranjang pembeli dan tidak dapat dihapus.'
            );
        }

        if ($produk->detailPesanan()->exists()) {
            return back()->with(
                'error',
                'Produk sudah memiliki riwayat transaksi dan tidak dapat dihapus.'
            );
        }

        $produk->delete();

        return redirect()->route('owner.produk.index')
            ->with('success', 'Produk berhasil dihapus!');
    }
}
