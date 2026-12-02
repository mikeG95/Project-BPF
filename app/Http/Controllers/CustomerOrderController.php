<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;

class CustomerOrderController extends Controller
{
    // Menampilkan daftar transaksi
    public function index()
    {
        $pesanans = Pesanan::latest()->get();

        return view('owner.transaksi.index', compact('pesanans'));
    }

    // Melihat detail transaksi
    public function show($id)
    {
        $pesanan = Pesanan::with('detailPesanan')->findOrFail($id);

        return view('owner.transaksi.detail', compact('pesanan'));
    }

    // Mengubah status transaksi
    
public function updateStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:Menunggu,Diproses,Selesai',
    ]);

    $pesanan = Pesanan::findOrFail($id);

    if ($pesanan->status === 'Selesai') {
        return back()->with(
            'error',
            'Pesanan yang sudah selesai tidak dapat diubah kembali.'
        );
    }

    $pesanan->update([
        'status' => $request->status,
    ]);

    return back()->with(
        'success',
        'Status pesanan berhasil diperbarui!'
    );
}

}

