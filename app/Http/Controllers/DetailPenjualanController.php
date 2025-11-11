<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DetailPenjualan;
use App\Models\Penjualan;
use App\Models\Barang;

class DetailPenjualanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $detailpenjualan = DetailPenjualan::with(['barang', 'penjualan'])->get();
        return view('home.detailpenjualan.index', compact('detailpenjualan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $penjualan = Penjualan::all();
        $barang = Barang::all();
        return view('home.detailpenjualan.create', compact('penjualan', 'barang'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'penjualan_id' => 'required|exists:penjualans,id',
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'harga_satuan' => 'required|numeric|min:0',
        ]);

        // Cari barang yang dijual
        $barang = Barang::findOrFail($request->barang_id);

        // Cek apakah stok cukup
        if ($barang->stok < $request->jumlah) {
            return back()->with('error', 'Stok barang tidak mencukupi!');
        }

        // Simpan detail penjualan
        $detail = DetailPenjualan::create([
            'penjualan_id' => $request->penjualan_id,
            'barang_id' => $request->barang_id,
            'jumlah' => $request->jumlah,
            'harga_satuan' => $request->harga_satuan,
            'harga' => $request->jumlah * $request->harga_satuan,
        ]);

        // Kurangi stok barang
        $barang->decrement('stok', $request->jumlah);

        // Arahkan kembali ke halaman daftar
        return redirect()->route('detailpenjualan.index')->with('success', 'Detail penjualan berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $detail = DetailPenjualan::with(['barang', 'penjualan'])->findOrFail($id);
        return view('home.detailpenjualan.show', compact('detail'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $detail = DetailPenjualan::findOrFail($id);
        $penjualan = Penjualan::all();
        $barang = Barang::all();

        return view('home.detailpenjualan.edit', compact('detail', 'penjualan', 'barang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
        'penjualan_id' => 'required|exists:penjualans,id',
        'barang_id' => 'required|exists:barangs,id',
        'jumlah' => 'required|integer|min:1',
        'harga_satuan' => 'required|numeric|min:0',
    ]);

        $detail = DetailPenjualan::findOrFail($id);
        $barang = Barang::findOrFail($request->barang_id);

        // Kembalikan stok lama dulu (sebelum update)
        $barang->increment('stok', $detail->jumlah);

        // Cek apakah stok cukup untuk jumlah baru
        if ($barang->stok < $request->jumlah) {
            return back()->with('error', 'Stok barang tidak mencukupi!');
        }

        // Update data detail penjualan
        $detail->update([
            'penjualan_id' => $request->penjualan_id,
            'barang_id' => $request->barang_id,
            'jumlah' => $request->jumlah,
            'harga_satuan' => $request->harga_satuan,
            'harga' => $request->jumlah * $request->harga_satuan,
        ]);

        // Kurangi stok sesuai jumlah baru
        $barang->decrement('stok', $request->jumlah);

        return redirect()->route('detailpenjualan.index')->with('success', 'Detail penjualan berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Cari data detail penjualan
        $detail = DetailPenjualan::findOrFail($id);

        // Kembalikan stok barang yang terkait
        $barang = Barang::findOrFail($detail->barang_id);
        $barang->increment('stok', $detail->jumlah);

        // Hapus detail penjualan
        $detail->delete();

        // Redirect kembali
        return redirect()->route('detailpenjualan.index')->with('success', 'Detail penjualan berhasil dihapus dan stok dikembalikan!');
        }
}
