<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Jenis;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barang = Barang::all();
        return view('home.barang.index', compact('barang'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jenis = Jenis::all();
        return view('home.barang.create', compact('jenis'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // melakukan validasi data terlebih dahulu
        $request->validate([
            'photo' => 'nullable|image|mimes:jpg,png,jpeg|max:4096',
            'nama_barang' => 'required|max:45',
            'id_jenis' => 'required',
            'ukuran' => 'required',
            'warna' => 'required',
            'stok' => 'required',
        ]);

        // jika file gambar ada yangn terupload
        if (!empty($request->photo)) {
            // maka proses berikut dijalankan
            $fileName = 'photo-' . uniqid() . '.' . $request->photo->extension();
            // setelah gambarnya masu, maka pindahkan gambar ke folder image di public
            $request->photo->move(public_path('image'), $fileName);
        } else {
            $fileName = 'nophoto.jpg';
        }

        // sekarang tambah data produk ke database
        Barang::create([
        'photo' => $fileName,
        'nama_barang' => $request->nama_barang,
        'id_jenis' => $request->id_jenis,
        'ukuran' => $request->ukuran,
        'warna' => $request->warna,
        'stok' => $request->stok,
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil disimpan!');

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
        $jenis = Jenis::all();
        $barang = Barang::find($id);

        if (!$barang) {
            return redirect()->route('barang.index')->with('error', 'Barang tidak ditemukan');
        }

        return view('home.barang.edit', compact('barang', 'jenis'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // validasi data terlebih dahulu
        $request->validate([
        'photo' => 'nullable|image|mimes:jpg,png,jpeg|max:4096',
        'nama_barang' => 'required|max:45',
        'id_jenis' => 'required',
        'ukuran' => 'required',
        'warna' => 'required',
        'stok' => 'required',
        ]);

        // cari data barang berdasarkan id
        $barang = Barang::findOrFail($id);

        // cek jika ada file gambar baru yang di upload
        if (!empty($request->photo)) {
            // hapus gambra lama kecualidefault "nophoto.jpg"
            if ($barang->photo && $barang->photo != 'nophoto.jpg' && file_exists(public_path('/image' . $barang->photo))) {
                unlink(public_path('/image' . $barang->photo));
            }

            // simpan gambar baru
            $fileName = 'photo-' . uniqid() . '.' . $request->photo->extension();
            $request->photo->move(public_path('image'), $fileName);
        } else {
            // kalau tidak upload gambar baru, pakai gambar lama
            $fileName = $barang->photo;
        }

        // update data barang
        $barang->update([
        'photo' => $fileName,
        'nama_barang' => $request->nama_barang,
        'id_jenis' => $request->id_jenis,
        'ukuran' => $request->ukuran,
        'warna' => $request->warna,
        'stok' => $request->stok,
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil di update!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // cari data barang
        $barang = Barang::find($id);

        // hapus gambar kalau bukan default "nophoto.jpg"
        if ($barang->photo && $barang->photo != 'nophoto.jpg' && file_exists(public_path('image/' . $barang->photo))) {
            unlink(public_path('image/' . $barang->photo));
        }

        // hapus data barang dari database
        $barang->delete();

        return redirect()->route('barang.index')->with('success', 'Barang berhasil di hapus');
    }
}
