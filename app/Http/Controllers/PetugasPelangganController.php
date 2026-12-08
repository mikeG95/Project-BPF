<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class PetugasPelangganController extends Controller
{
    // Menampilkan daftar pelanggan
    public function index(Request $request)
    {
        $query = User::where('role', 'pembeli');

        // Fitur pencarian pelanggan
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%')
                    ->orWhere('nomor_telepon', 'like', '%' . $search . '%');
            });
        }

        $pelanggans = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalPelanggan = User::where('role', 'pembeli')->count();

        return view('petugas.pelanggan.index', compact(
            'pelanggans',
            'totalPelanggan'
        ));
    }

    // Menampilkan detail profil pelanggan
    public function show($id)
    {
        $pelanggan = User::where('role', 'pembeli')
            ->findOrFail($id);

        return view('petugas.pelanggan.show', compact('pelanggan'));
    }
}
