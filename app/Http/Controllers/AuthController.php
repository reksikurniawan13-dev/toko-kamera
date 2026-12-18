<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login (yang sudah login langsung ke halaman kamera).
     */
    public function showLogin()
    {
        return Auth::check() ? redirect()->route('cameras.index') : view('login');
    }

    /**
     * Proses login.
     */
    public function login(Request $request)
    {
        $akun = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($akun)) {
            $request->session()->regenerate();

            return redirect()->route('cameras.index');
        }

        return back()->withErrors(['login_error' => 'Email atau password salah'])->onlyInput('email');
    }

    /**
     * Proses logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        // bersihkan session dan buat token CSRF baru
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
