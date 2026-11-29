<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;

class RiwayatPesananController extends Controller
{
    public function index()
    {
        $pesanans = Pesanan::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('pembeli.riwayat.index', compact('pesanans'));
    }

    public function show($id)
    {
        $pesanan = Pesanan::with([
            'detailPesanan',
            'pembayarans'
        ])
        ->where('user_id', auth()->id())
        ->findOrFail($id);

        return view('pembeli.riwayat.detail', compact('pesanan'));
    }
}
