<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\pegawai;
use App\Models\Barang;
use Illuminate\Support\Facades\Hash;



class PegawaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pegawaiList = Pegawai::all();
        return view('home.pegawai.index', compact('pegawaiList'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('home.pegawai.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_pegawai' => 'required|string|max:100', 
            'username' => 'required|string|max:50|unique:pegawais,username', 
            'no_telp' => 'nullable|string|max:20',
            'password' => 'required|max:6'
        ]);

        Pegawai::create([
            'nama_pegawai' => $request->nama_pegawai,
            'username' => $request->username,
            'no_telp' => $request->no_telp,
            'password' => Hash::make($request->password),
        ]); 


        return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil ditambahkan!');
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
        $pegawai = Pegawai::findOrFail($id);
        return view('home.pegawai.edit', compact('pegawai'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $pegawai = Pegawai::findOrFail($id);

        $request->validate([
            'nama_pegawai' => 'required|string|max:100', 
            'username' => 'required|string|max:50|unique:pegawais,username,' . $pegawai->id, 
            'no_telp' => 'nullable|string|max:20',
            'password' => 'required|max:6'
        ]);

        $pegawai->nama_pegawai = $request->nama_pegawai;
        $pegawai->username = $request->username;
        $pegawai->no_telp = $request->no_telp;

        if ($request->filled('password')) {
            $pegawai->password = Hash::make($request->password);
        }

        $pegawai->save();

        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pegawai = Pegawai::findOrFail($id);
        $pegawai->delete();

        return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil di hapus!');
    }
}
