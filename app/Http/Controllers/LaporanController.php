<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // Validasi filter tanggal
        $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        // Filter berdasarkan tanggal pembayaran
        $filterPembayaran = function ($query) use ($request) {

            if ($request->filled('tanggal_mulai')) {
                $query->whereDate(
                    'created_at',
                    '>=',
                    $request->tanggal_mulai
                );
            }

            if ($request->filled('tanggal_akhir')) {
                $query->whereDate(
                    'created_at',
                    '<=',
                    $request->tanggal_akhir
                );
            }
        };

        // Ambil pesanan yang memiliki pembayaran
        $pesanans = Pesanan::whereHas(
            'pembayarans',
            $filterPembayaran
        )
        ->with([
            'pembayarans' => $filterPembayaran
        ])
        ->latest()
        ->get();

        // Menghitung jumlah transaksi yang memiliki pembayaran
        $totalTransaksi = $pesanans->count();

        // Menghitung uang yang benar-benar sudah diterima
        $totalPendapatan = $pesanans->sum(function ($pesanan) {
            return $pesanan->pembayarans->sum('jumlah_bayar');
        });

        return view('owner.laporan.index', compact(
            'pesanans',
            'totalTransaksi',
            'totalPendapatan'
        ));
    }
}
