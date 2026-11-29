<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pesanan::query();

        // Filter berdasarkan tanggal mulai
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('created_at', '>=', $request->tanggal_mulai);
        }

        // Filter berdasarkan tanggal akhir
        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('created_at', '<=', $request->tanggal_akhir);
        }

        $pesanans = (clone $query)
            ->where('status', 'Selesai')
            ->latest()
            ->get();

        $totalTransaksi = $pesanans->count();

        $totalPendapatan = $pesanans->sum('total_harga');

        return view('owner.laporan.index', compact(
            'pesanans',
            'totalTransaksi',
            'totalPendapatan'
        ));
    }
}