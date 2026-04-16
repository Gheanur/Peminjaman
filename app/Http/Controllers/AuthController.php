<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;


class AuthController extends Controller
{
    public function login() {
        return view('layout.login');
    }

    public function loginProses(Request $request) {
        $credentials = $request->only('email', 'password');

        if(Auth::attempt($credentials)) {
            $request->session()->regenerate();
            if (Auth::user()->role == 'admin'){
                return redirect('admin/dashboard');
            }elseif (Auth::user()->role == 'petugas'){
                return redirect('petugas/dashboard');
            } else {
                return redirect('peminjam/dashboard');
            }
        }

        return back()->with('error', 'Email atau Password Salah');
    }

    public function logout(Request $request)  {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
