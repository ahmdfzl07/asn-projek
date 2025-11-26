<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PegawaiLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.pegawai-login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'nip' => 'required|string',
            'password' => 'required|string'
        ]);

        if(Auth::guard('pegawai')->attempt($credentials)){
            $request->session()->regenerate();
            return redirect()->intended('/pegawai/dashboard');
        }

        return back()->withErrors(['nip'=>'NIP atau password salah']);
    }

    public function logout(Request $request)
    {
        Auth::guard('pegawai')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/pegawai/login');
    }
}
