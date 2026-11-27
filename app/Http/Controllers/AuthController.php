<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (Auth::attempt($credentials)) {
            if (! Auth::user()->aktif) {
                Auth::logout();

                return back()
                    ->withErrors(['login' => 'Akun kamu sedang dinonaktifkan. Hubungi admin.'])
                    ->onlyInput('email');
            }

            $request->session()->regenerate();
            AuditLog::catat('Autentikasi', 'Login ke aplikasi');

            return redirect()->route(Auth::user()->role === 'admin' ? 'dashboard' : 'booking-cepat.create');
        }

        return back()
            ->withErrors(['login' => 'Email atau password salah.'])
            ->onlyInput('email');
    }

    public function logout(Request $request)
    {
        AuditLog::catat('Autentikasi', 'Logout dari aplikasi');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
