<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Support\Facades\Auth;

class RiwayatPesananController extends Controller
{
    /**
     * Menampilkan seluruh riwayat pesanan pembeli.
     */
    public function index()
    {
        $pesanans = Pesanan::where('user_id', Auth::id())
            ->withSum('pembayarans', 'jumlah_bayar')
            ->latest()
            ->get();

        return view('pembeli.riwayat.index', compact('pesanans'));
    }

    /**
     * Menampilkan detail pesanan milik pembeli.
     */
    public function show($id)
    {
        $pesanan = Pesanan::with([
            'detailPesanan',
            'pembayarans'
        ])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        $totalDibayar = $pesanan->pembayarans->sum('jumlah_bayar');

        $sisaPembayaran = max(
            0,
            $pesanan->total_harga - $totalDibayar
        );

        return view('pembeli.riwayat.detail', compact(
            'pesanan',
            'totalDibayar',
            'sisaPembayaran'
        ));
    }
}
