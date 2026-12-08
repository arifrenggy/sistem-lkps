<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user()->role);
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return $this->redirectByRole(Auth::user()->role)
                ->with('success_popup', 'Login Berhasil! Selamat datang kembali di Sistem Pendalaman Infokom.');
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi tidak sesuai.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success_popup', 'Berhasil Keluar! Sesi Anda telah diakhiri.');
    }

    private function redirectByRole(string $role)
    {
        return match ($role) {
            'kaprodi' => redirect()->route('kaprodi.dashboard'),
            'dosen' => redirect()->route('dosen.dashboard'),
            'staf', 'superadmin' => redirect()->route('staf.dashboard'),
            'mahasiswa' => redirect()->route('home'),
            default => redirect()->route('home'),
        };
    }
}