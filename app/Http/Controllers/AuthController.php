<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            if (Auth::user()->role === 'admin') {
                return redirect()->route('dashboard');
            }

            if (Auth::user()->role === 'kasir') {
                return redirect()->route('pos.index');
            }

            if (Auth::user()->role === 'admin_dapur') {
                return redirect()->route('kitchen.index');
            }

            if (Auth::user()->role === 'admin_pembersih_meja') {
                return redirect()->route('tables.index');
            }
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            if (Auth::user()->role === 'admin') {
                return redirect()->intended(route('dashboard'))
                    ->with('success', 'Selamat datang kembali, ' . Auth::user()->name . '!');
            }
            
            if (Auth::user()->role === 'kasir') {
                return redirect()->intended(route('pos.index'))
                    ->with('success', 'Selamat bertugas, ' . Auth::user()->name . '!');
            }
            
            if (Auth::user()->role === 'admin_dapur') {
                return redirect()->route('kitchen.index')
                    ->with('success', 'Selamat bertugas, ' . Auth::user()->name . '!');
            }
            
            if (Auth::user()->role === 'admin_pembersih_meja') {
                return redirect()->route('tables.index')
                    ->with('success', 'Selamat bertugas, ' . Auth::user()->name . '!');
            }
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil logout.');
    }
}
