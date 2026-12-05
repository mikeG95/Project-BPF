<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    // Menampilkan halaman profil
    public function index()
    {
        $user = User::findOrFail(Auth::id());

        return view('pembeli.profil', compact('user'));
    }

    // Memperbarui profil

    public function update(Request $request)
    {
        // Validasi data profil
        $request->validate([
            'name' => 'required|string|max:255',
            'tanggal_lahir' => 'nullable|date|before:today',
            'nomor_telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'jenis_kelamin' => 'nullable|in:Laki-laki,Perempuan',
            'bio' => 'nullable|string|max:500',

            // Validasi foto profil
            'foto_profil' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Mengambil user yang sedang login
        $user = User::findOrFail(Auth::id());

        // Memperbarui data profil
        $user->name = $request->name;
        $user->tanggal_lahir = $request->tanggal_lahir;
        $user->nomor_telepon = $request->nomor_telepon;
        $user->alamat = $request->alamat;
        $user->jenis_kelamin = $request->jenis_kelamin;
        $user->bio = $request->bio;

        // Jika pembeli mengunggah foto baru
        if ($request->hasFile('foto_profil')) {

            // Simpan foto baru
            $fotoBaru = $request->file('foto_profil')
                ->store('foto-profil', 'public');

            // Hapus foto lama jika tersedia
            if ($user->foto_profil) {
                Storage::disk('public')->delete($user->foto_profil);
            }

            // Simpan lokasi foto baru ke database
            $user->foto_profil = $fotoBaru;
        }

        // Simpan perubahan
        $user->save();

        return redirect()->route('pembeli.profil')
            ->with('success', 'Profil berhasil diperbarui!');
    }
}
