<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PembayaranController extends Controller
{
    public function index($id)
    {
        $pesanan = Pesanan::with('pembayarans')->findOrFail($id);

        $totalDibayar = $pesanan->pembayarans->sum('jumlah_bayar');
        $sisaPembayaran = $pesanan->total_harga - $totalDibayar;

        return view('petugas.pesanan.pembayaran', compact(
            'pesanan',
            'totalDibayar',
            'sisaPembayaran'
        ));
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'jumlah_bayar' => 'required|numeric|min:1',
            'keterangan' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($request, $id) {

            $pesanan = Pesanan::lockForUpdate()->findOrFail($id);

            $totalDibayar = Pembayaran::where(
                'pesanan_id',
                $pesanan->id
            )->sum('jumlah_bayar');

            $sisaPembayaran = $pesanan->total_harga - $totalDibayar;

            if ($request->jumlah_bayar > $sisaPembayaran) {
                throw ValidationException::withMessages([
                    'jumlah_bayar' => 'Jumlah pembayaran melebihi sisa tagihan.'
                ]);
            }

            Pembayaran::create([
                'pesanan_id' => $pesanan->id,
                'jumlah_bayar' => $request->jumlah_bayar,
                'keterangan' => $request->keterangan,
            ]);

            $totalBaru = $totalDibayar + $request->jumlah_bayar;

            $status = $totalBaru >= $pesanan->total_harga
                ? 'Lunas'
                : 'DP';

            $pesanan->update([
                'status_pembayaran' => $status
            ]);
        });

        return redirect()
            ->route('petugas.pesanan.pembayaran', $id)
            ->with('success', 'Pembayaran berhasil dicatat!');
    }
}

