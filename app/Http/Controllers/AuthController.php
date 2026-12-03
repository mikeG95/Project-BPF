<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Proses login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Memeriksa email dan password
        if (!Auth::attempt($credentials)) {
            return back()->withErrors([
                'email' => 'Email atau password salah.',
            ])->onlyInput('email');
        }

        // Regenerasi session setelah login
        $request->session()->regenerate();

        $user = Auth::user();

        // Mengarahkan pengguna berdasarkan role
        $redirect = match ($user->role) {
            'owner' => '/owner',
            'petugas' => '/petugas',
            'pembeli' => route('pembeli.home'),
            default => null,
        };

        // Jika role tidak valid
        if (!$redirect) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'email' => 'Role pengguna tidak valid.',
            ]);
        }

        return redirect($redirect);
    }

    // Proses logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')
            ->with('success', 'Berhasil logout!');
    }
}
