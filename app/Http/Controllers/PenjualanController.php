<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Barang;
use Illuminate\Support\Facades\Auth;


class PenjualanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $penjualan = Penjualan::all();
        return view('home.penjualan.index', compact('penjualan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $barang = Barang::all();
        return view('home.penjualan.create', compact('barang'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tgl' => 'required|date',
            'total' => 'required|numeric|min:0',
            'diskon' => 'nullable|numeric|min:0',
            'tipe_diskon' => 'required|string',
            'status' => 'required|string',
            'tunai' => 'required|numeric|min:0',
            'barang_id' => 'required|array',
            'jumlah' => 'required|array',
            'harga_satuan' => 'required|array'
        ]);

        // Hitung total bayar
        $total = $request->total;
        $diskon = $request->diskon ?? 0;
        $tipe = $request->tipe_diskon ?? 'persen';

        // Perhitungan total bayar
        if ($tipe === 'persen') {
            $bayar = $total - ($total * ($diskon / 100));
        } else {
            // Kalau tipe diskon = rupiah
            $bayar = $total - $diskon;
        }

        // Hitung kembalian (tunai - bayar)
        $tunai = $request->tunai;
        $kembalian = $tunai - $bayar;

        // Simpan data penjualan utama
        $penjualan = Penjualan::create([
            'id_kasir' => Auth::id(),
            'tgl' => $request->tgl,
            'total' => $total,
            'bayar' => $bayar,
            'tunai' => $tunai,
            'diskon' => $diskon,
            'tipe_diskon' => $tipe,
            'status' => $request->status,
        ]);

        // Simpan detail barang yang dijual
        foreach ($request->barang_id as $index => $barang_id) {
            $jumlah = $request->jumlah[$index];
            $hargaSatuan = $request->harga_satuan[$index];
            $totalHarga = $jumlah * $hargaSatuan;

            DetailPenjualan::create([
                'penjualan_id' => $penjualan->id,
                'barang_id' => $barang_id,
                'jumlah' => $jumlah,
                'harga_satuan' => $hargaSatuan,
                'harga' => $totalHarga
            ]);
        }

        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil disimpan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $penjualan = Penjualan::find($id);
        return view('home.penjualan.edit', compact('penjualan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'tgl' => 'required|max:45',
            'total' => 'required|numeric|min:0',
            'bayar' => 'required|numeric|min:0',
            'status' => 'required|string',
            'diskon' => 'required|numeric|min:0',
        ]);

        $penjualan = Penjualan::findOrFail($id);

        $penjualan->update([
            'tgl' => $request->tgl,
            'total' => $request->total,
            'bayar' => $request->bayar,
            'status' => $request->status,
            'diskon' => $request->diskon,
        ]);

        return redirect()->route('penjualan.index')->with('success', 'Data penjualan berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $penjualan = Penjualan::findOrFail($id);
        $penjualan->delete();

        return redirect()->route('penjualan.index')->with('success', 'Data penjualan berhasil dihapus!');
    }

    /**
     * Tampilkan struk transaksi
     */
    public function struk($id)
    {
        $penjualan = Penjualan::with('detailPenjualan.barang')->findOrFail($id);
        return view('home.penjualan.struk', compact('penjualan'));
    }
}
