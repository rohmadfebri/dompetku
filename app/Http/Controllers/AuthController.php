<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($request->email === 'admin@dompetku.com' && $request->password === 'admin') {
            session(['is_logged_in' => true]);
            return redirect('/')->with('success', 'Selamat datang kembali, Admin!');
        }

        return back()->with('error', 'Email atau password salah!');
    }

    public function logout()
    {
        session()->forget('is_logged_in');
        return redirect('/login')->with('success', 'Anda berhasil logout.');
    }
}