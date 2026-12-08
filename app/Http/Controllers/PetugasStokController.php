<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use App\Models\StokMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PetugasStokController extends Controller
{
    // Menampilkan seluruh Data Barang
    public function index(Request $request)
    {
        $query = Produk::with('kategori');

        // Pencarian berdasarkan nama barang
        if ($request->filled('search')) {
            $query->where('nama_produk', 'like', '%' . $request->search . '%');
        }

        // Mengambil seluruh produk tanpa batas jumlah
        $produks = $query->orderByDesc('created_at')->get();

        return view('petugas.barang.index', compact('produks'));
    }

    // Form tambah barang
    public function create()
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('petugas.barang.create', compact('kategoris'));
    }

    // Menyimpan barang baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
        ]);

        DB::transaction(function () use ($data) {

            $produk = Produk::create([
                'nama_produk' => $data['nama_produk'],
                'kategori_id' => $data['kategori_id'],
                'harga' => $data['harga'],
                'stok' => $data['stok'],
                'deskripsi' => $data['deskripsi'] ?? null,
            ]);

            // Mencatat stok awal
            if ($data['stok'] > 0) {
                StokMasuk::create([
                    'produk_id' => $produk->id,
                    'nama_produk' => $produk->nama_produk,
                    'jumlah' => $data['stok'],
                ]);
            }
        });

        return redirect()
            ->route('petugas.barang.index')
            ->with('success', 'Barang baru berhasil ditambahkan!');
    }

    // Form edit barang
    public function edit($id)
    {
        $produk = Produk::with('kategori')->findOrFail($id);

        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('petugas.barang.edit', compact('produk', 'kategoris'));
    }

    // Memperbarui barang
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
        ]);

        $produk = Produk::findOrFail($id);

        $produk->update([
            'nama_produk' => $data['nama_produk'],
            'kategori_id' => $data['kategori_id'],
            'harga' => $data['harga'],
            'deskripsi' => $data['deskripsi'] ?? null,
        ]);

        return redirect()
            ->route('petugas.barang.index')
            ->with('success', 'Data barang berhasil diperbarui!');
    }

    // Menambahkan stok barang
    public function tambah(Request $request, $id)
    {
        $data = $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($data, $id) {

            $produk = Produk::lockForUpdate()->findOrFail($id);

            $produk->increment('stok', $data['jumlah']);

            StokMasuk::create([
                'produk_id' => $produk->id,
                'nama_produk' => $produk->nama_produk,
                'jumlah' => $data['jumlah'],
            ]);
        });

        return back()->with(
            'success',
            'Stok berhasil ditambahkan dan riwayat berhasil dicatat!'
        );
    }
}
