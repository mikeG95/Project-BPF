<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\StokMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PetugasStokController extends Controller
{
    // Menampilkan halaman Data Barang
    public function index(Request $request)
    {
        $query = Produk::query();

        if ($request->filled('search')) {
            $query->where(
                'nama_produk',
                'like',
                '%' . $request->search . '%'
            );
        }

        $produks = $query->latest()->get();

        return view('petugas.barang.index', compact('produks'));
    }

    // Menampilkan daftar kategori barang
    public function kategori(Request $request)
    {
        $query = Produk::query()
            ->select('kategori')
            ->selectRaw('COUNT(*) as jumlah_produk')
            ->selectRaw('SUM(stok) as total_stok')
            ->groupBy('kategori');

        if ($request->filled('search')) {
            $query->where(
                'kategori',
                'like',
                '%' . $request->search . '%'
            );
        }

        $kategoris = $query->orderBy('kategori')->get();

        return view('petugas.kategori.index', compact('kategoris'));
    }

    // Menampilkan produk berdasarkan kategori
    public function detailKategori($kategori)
    {
        $produks = Produk::where('kategori', $kategori)
            ->latest()
            ->get();

        return view('petugas.kategori.detail', compact(
            'produks',
            'kategori'
        ));
    }

    // Menambahkan stok barang
    public function tambah(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1'
        ]);

        DB::transaction(function () use ($request, $id) {

            $produk = Produk::lockForUpdate()->findOrFail($id);

            $produk->increment('stok', $request->jumlah);

            StokMasuk::create([
                'produk_id' => $produk->id,
                'nama_produk' => $produk->nama_produk,
                'jumlah' => $request->jumlah,
            ]);
        });

        return back()->with(
            'success',
            'Stok berhasil ditambahkan dan riwayat berhasil dicatat!'
        );
    }
}
