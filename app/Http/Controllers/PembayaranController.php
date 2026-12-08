<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PembayaranController extends Controller
{
    // ==========================================
    // HALAMAN PEMBAYARAN PEMBELI
    // ==========================================

    public function pilihMetode($id)
    {
        $pesanan = Pesanan::with('pembayarans')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        $totalDibayar = $pesanan->pembayarans->sum('jumlah_bayar');

        $sisaPembayaran = max(
            0,
            $pesanan->total_harga - $totalDibayar
        );

        if ($sisaPembayaran <= 0) {
            return redirect()
                ->route('pembeli.riwayat.detail', $id)
                ->with('success', 'Pesanan ini sudah lunas.');
        }

        if (
            $pesanan->jenis_pembelian === 'grosir' &&
            $totalDibayar <= 0
        ) {
            $jumlahBayar = round($pesanan->total_harga * 0.5, 2);
        } else {
            $jumlahBayar = $sisaPembayaran;
        }

        return view('pembeli.pembayaran', compact(
            'pesanan',
            'totalDibayar',
            'sisaPembayaran',
            'jumlahBayar'
        ));
    }


    // ==========================================
    // PROSES PEMBAYARAN PEMBELI
    // ==========================================

    public function prosesSimulasi(Request $request, $id)
    {
        $request->validate([
            'metode_pembayaran' => [
                'required',
                'in:gopay,ovo,dana,shopeepay,bca,bri,bni,mandiri,qris,cod'
            ],
        ]);

        $metode = $request->metode_pembayaran;

        try {

            DB::transaction(function () use ($id, $metode) {

                $pesanan = Pesanan::where('user_id', Auth::id())
                    ->lockForUpdate()
                    ->findOrFail($id);

                // Ambil seluruh pembayaran pesanan ini.
                $totalDibayar = Pembayaran::where(
                    'pesanan_id',
                    $pesanan->id
                )->sum('jumlah_bayar');

                $sisaPembayaran = max(
                    0,
                    $pesanan->total_harga - $totalDibayar
                );

                if ($sisaPembayaran <= 0) {
                    throw new \Exception(
                        'Pesanan ini sudah lunas.'
                    );
                }

                // BAYAR LANGSUNG DI TOKO
                if ($metode === 'cod') {

                    $pesanan->status = 'Menunggu';
                    $pesanan->status_pembayaran = 'COD';
                    $pesanan->save();

                    return;
                }

                // HITUNG NOMINAL PEMBAYARAN
                if (
                    $pesanan->jenis_pembelian === 'grosir' &&
                    $totalDibayar <= 0
                ) {
                    $jumlahBayar = round(
                        $pesanan->total_harga * 0.5,
                        2
                    );
                } else {
                    $jumlahBayar = $sisaPembayaran;
                }

                // SIMPAN PEMBAYARAN
                $pembayaran = new Pembayaran();

                $pembayaran->pesanan_id = $pesanan->id;
                $pembayaran->jumlah_bayar = $jumlahBayar;
                $pembayaran->keterangan = 'SIMULASI - ' . strtoupper($metode);

                $pembayaran->save();

                // HITUNG TOTAL PEMBAYARAN TERBARU
                $totalBaru = $totalDibayar + $jumlahBayar;

                $pesanan->status = 'Diproses';

                $pesanan->status_pembayaran =
                    $totalBaru >= $pesanan->total_harga
                    ? 'Lunas'
                    : 'DP';

                $pesanan->save();
            });

            if ($metode === 'cod') {

                return redirect()
                    ->route('pembeli.riwayat.detail', $id)
                    ->with(
                        'success',
                        'Metode bayar langsung di toko berhasil dipilih. Silakan siapkan uang pembayaran.'
                    );
            }

            return redirect()
                ->route('pembeli.riwayat.detail', $id)
                ->with(
                    'success',
                    'Pembayaran simulasi berhasil disimpan. Pesanan masuk ke proses.'
                );
        } catch (\Exception $e) {

            return redirect()
                ->route('pembeli.pembayaran', $id)
                ->with('error', $e->getMessage());
        }
    }


    // ==========================================
    // HALAMAN PEMBAYARAN PETUGAS
    // ==========================================

    public function index($id)
    {
        $pesanan = Pesanan::with('pembayarans')
            ->findOrFail($id);

        $totalDibayar = $pesanan->pembayarans->sum('jumlah_bayar');

        $sisaPembayaran = max(
            0,
            $pesanan->total_harga - $totalDibayar
        );

        return view('petugas.pesanan.pembayaran', compact(
            'pesanan',
            'totalDibayar',
            'sisaPembayaran'
        ));
    }


    // ==========================================
    // PETUGAS MENCATAT PEMBAYARAN
    // ==========================================

    public function store(Request $request, $id)
    {
        $request->validate([
            'jumlah_bayar' => 'required|numeric|min:1',
            'keterangan' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($request, $id) {

            $pesanan = Pesanan::lockForUpdate()
                ->findOrFail($id);

            $totalDibayar = Pembayaran::where(
                'pesanan_id',
                $id
            )->sum('jumlah_bayar');

            $sisaPembayaran = max(
                0,
                $pesanan->total_harga - $totalDibayar
            );

            if ($sisaPembayaran <= 0) {
                throw ValidationException::withMessages([
                    'jumlah_bayar' => 'Pesanan sudah lunas.',
                ]);
            }

            if ($request->jumlah_bayar > $sisaPembayaran) {
                throw ValidationException::withMessages([
                    'jumlah_bayar' => 'Jumlah pembayaran melebihi sisa tagihan.',
                ]);
            }

            $pembayaran = new Pembayaran();

            $pembayaran->pesanan_id = $pesanan->id;
            $pembayaran->jumlah_bayar = $request->jumlah_bayar;
            $pembayaran->keterangan = $request->keterangan;

            $pembayaran->save();

            $totalBaru = $totalDibayar + $request->jumlah_bayar;

            $pesanan->status = 'Diproses';

            $pesanan->status_pembayaran =
                $totalBaru >= $pesanan->total_harga
                ? 'Lunas'
                : 'DP';

            $pesanan->save();
        });

        return redirect()
            ->route('petugas.pesanan.pembayaran', $id)
            ->with(
                'success',
                'Pembayaran berhasil dicatat dan pesanan masuk proses!'
            );
    }


    // ==========================================
    // DAFTAR TAGIHAN PEMBAYARAN PETUGAS
    // ==========================================

    public function daftar()
    {
        $pesanans = Pesanan::with('pembayarans')
            ->whereIn('status_pembayaran', [
                'Belum Bayar',
                'COD',
                'DP'
            ])
            ->withSum('pembayarans', 'jumlah_bayar')
            ->latest()
            ->paginate(10);

        $jumlahTagihan = Pesanan::whereIn('status_pembayaran', [
            'Belum Bayar',
            'COD',
            'DP'
        ])->count();

        $jumlahCOD = Pesanan::where('status_pembayaran', 'COD')->count();

        $jumlahDP = Pesanan::where('status_pembayaran', 'DP')->count();

        return view('petugas.pembayaran.index', compact(
            'pesanans',
            'jumlahTagihan',
            'jumlahCOD',
            'jumlahDP'
        ));
    }
}
