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

        // Pencarian berdasarkan nama barang
        if ($request->filled('search')) {
            $query->where(
                'nama_produk',
                'like',
                '%' . $request->search . '%'
            );
        }

        // Mengambil seluruh barang terbaru
        $produks = $query->latest()->get();

        return view('petugas.barang.index', compact('produks'));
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
