<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
        public function login(Request $request)
    {
        $username = $request->input('username');
        $password = $request->input('password');

        // Cek kasir dulu
        $kasir = \App\Models\Kasir::where('username', $username)->first();

        if ($kasir && password_verify($password, $kasir->password)) {
            session([
                'role' => 'kasir',
                'id' => $kasir->id,
                'nama' => $kasir->nama_kasir,
            ]);
            return redirect('/dashboard')->with('success', 'Login sebagai kasir berhasil!');
        }

        // Kalau bukan kasir, cek pegawai
        $pegawai = \App\Models\Pegawai::where('username', $username)->first();

        if ($pegawai && password_verify($password, $pegawai->password)) {
            session([
                'role' => 'pegawai',
                'id' => $pegawai->id,
                'nama' => $pegawai->nama_pegawai,
            ]);
            return redirect('/dashboard')->with('success', 'Login sebagai pegawai berhasil!');
        }

        // Kalau dua-duanya gagal
        return back()->with('error', 'Username atau password salah!');
    }

        public function logout(Request $request)
    {
        // Hapus semua data sesi
        $request->session()->flush();

        // Arahkan balik ke halaman login
        return redirect('/login')->with('success', 'Berhasil logout!');
    }

}
