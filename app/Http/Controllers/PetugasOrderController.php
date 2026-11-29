<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;

class PetugasOrderController extends Controller
{
    // Menampilkan daftar pesanan
    public function index()
    {
        $pesanans = Pesanan::latest()->get();

        return view('petugas.pesanan.index', compact('pesanans'));
    }

    // Menampilkan detail pesanan
    public function show($id)
    {
        $pesanan = Pesanan::with('detailPesanan')->findOrFail($id);

        return view('petugas.pesanan.detail', compact('pesanan'));
    }

    // Mengubah status pesanan
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Menunggu,Diproses,Selesai',
        ]);

        $pesanan = Pesanan::findOrFail($id);

        $pesanan->update([
            'status' => $request->status,
        ]);

        return back()->with('success', 'Status pesanan berhasil diperbarui!');
    }
}

