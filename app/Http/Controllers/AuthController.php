<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kasir;
use App\Models\Pegawai;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('login'); // ini halaman login.blade.php
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Cek di tabel kasir
        $kasir = Kasir::where('username', $request->username)->first();
        if ($kasir && Hash::check($request->password, $kasir->password)) {
            session([
                'user_id' => $kasir->id,
                'nama' => $kasir->nama_kasir,
                'role' => 'kasir'
            ]);
            return redirect('/dashboard-kasir')->with('success', 'Login sebagai Kasir!');
        }

         // Cek di tabel pegawai
        $pegawai = Pegawai::where('username', $request->username)->first();
        if ($pegawai && Hash::check($request->password, $pegawai->password)) {
            session([
                'user_id' => $pegawai->id,
                'nama' => $pegawai->nama_pegawai,
                'role' => 'pegawai'
            ]);
            return redirect('/dashboard-pegawai')->with('success', 'Login sebagai Pegawai!');
        }

        // Kalau dua-duanya gagal
        return back()->with('error', 'Username atau password salah!');
    }

    public function logout(Request $request)
    {
        $request->session()->flush();
        return redirect()->route('login');
    }
}
