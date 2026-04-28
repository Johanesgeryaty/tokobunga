<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLogin()
    {
        return view('backend.v_login.login');
    }

    public function login(Request $request)
    {
        // dd($request)->all();
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            if (Auth::user()->status == 0) {
                Auth::logout();
                return back()->with('error', 'Akun belum aktif');
            }

            $request->session()->regenerate();

            // redirect sesuai role
            if (Auth::user()->role == 1) {
                return redirect()->route('admin.beranda');
            }

            return redirect()->route('karyawan.beranda');
        }



        return back()->with('error', 'Username atau password salah');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
