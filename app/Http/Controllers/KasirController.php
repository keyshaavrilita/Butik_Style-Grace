<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kasir;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Barang;


class KasirController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kasir = Kasir::all();
        return view('home.kasir.index', compact('kasir'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('home.kasir.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Melakukan pengecekan inputan agar tidak boleh kosong
            $request->validate([
                'nama_kasir' => 'required|max:45',
                'username' => 'required',
                'password' => 'required',
                'no_telp' => 'required'
    ]);

        // Tambah data kasir baru ke database
            Kasir::create([
                'nama_kasir' => $request->nama_kasir,
                'username' => $request->username,
                'password' => bcrypt($request->password),
                'no_telp' => $request->no_telp,
    ]);

        // Jika berhasil menambah data, arahkan kembali ke halaman daftar kasir
            return redirect()->route('kasir.index')->with('success', 'Data kasir berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $kasir = Kasir::find($id);
        return view('home.kasir.edit', compact('kasir'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         // Validasi input supaya tidak boleh kosong
        $request->validate([
            'nama_kasir' => 'required|max:45',
            'username'   => 'required',
            'password'   => 'required',
            'no_telp'    => 'required',
        ]);

        // Cari data kasir berdasarkan ID
        $kasir = Kasir::find($id);

        // Update data kasir
        $kasir->update([
            'nama_kasir' => $request->nama_kasir,
            'username'   => $request->username,
            'password'   => bcrypt($request->password), // pastikan tetap di-enkripsi
            'no_telp'    => $request->no_telp,
        ]);

        // Redirect kembali ke index dengan pesan sukses
        return redirect()->route('kasir.index')->with('success', 'Data kasir berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Cari data kasir yang akan dihapus
            $kasir = Kasir::find($id);

            // Cek apakah kasir memiliki penjualan terkait
            if ($kasir->penjualan()->exists()) {
                return redirect()->route('kasir.index')->with('error', 'Kasir tidak dapat dihapus karena memiliki data penjualan terkait!');
            }

            $kasir->delete();
            return redirect()->route('kasir.index')->with('success', 'Data kasir berhasil dihapus!');
    }

}
