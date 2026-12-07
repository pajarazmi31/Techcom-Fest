<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman form login
     */
    public function showLoginForm()
    {
        return view('login');
    }

    /**
     * Memproses data login
     */
    public function login(Request $request)
    {
        // 1. Validasi input
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        // 2. Cek checkbox "Ingat saya"
        $remember = $request->boolean('remember');

        // 3. Proses autentikasi
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            return match (Auth::user()->role) {
                'petani'      => redirect()->intended(route('petani.dashboard')),
                'pembeli'     => redirect()->intended(route('pembeli.dashboard')),
                'distributor' => redirect()->intended(route('distributor.dashboard')),
                'pendamping'  => redirect()->intended(route('pendamping.dashboard')),
                'admin'       => redirect()->intended(route('admin.dashboard')),
                default       => redirect('/'),
            };
        }

        // 4. Jika gagal login, kembalikan ke halaman login dengan pesan error
        return back()->withErrors([
            'email' => 'Email atau kata sandi yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    /**
     * Memproses logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
