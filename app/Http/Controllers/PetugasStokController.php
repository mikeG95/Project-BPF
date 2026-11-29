<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class PetugasStokController extends Controller
{
    public function tambah(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        $produk = Produk::findOrFail($id);

        $produk->increment('stok', $request->jumlah);

        return back()->with(
            'success',
            'Stok ' . $produk->nama_produk . ' berhasil ditambahkan!'
        );
    }
}
