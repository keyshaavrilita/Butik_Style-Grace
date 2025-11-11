<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Kasir;
use App\Models\Pegawai;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil role dari session
        $role = session('role');

        // Cek role user
        if ($role === 'kasir') {
            return $this->kasirDashboard();
        } elseif ($role === 'pegawai') {
            return $this->pegawaiDashboard();
        } else {
            // Kalau belum login atau role tidak dikenal
            return redirect()->route('login');
        }
    }

    // DASHBOARD KASIR
    private function kasirDashboard()
    {
        // Hitung total data
        $stokBarang = Barang::sum('stok');
        $totalPenjualan = Penjualan::sum('total');
        $totalDetail = DetailPenjualan::sum('jumlah');
        $totalKasir = Kasir::count();

        // Data penjualan per bulan untuk grafik
        $penjualanBulanan = Penjualan::select(
            DB::raw("YEAR(created_at) as tahun"),
            DB::raw("MONTH(created_at) as bulan"),
            DB::raw("SUM(total) as total")
        )
            ->groupBy('tahun', 'bulan')
            ->orderBy('tahun', 'asc')
            ->orderBy('bulan', 'asc')
            ->get();

        $dataPenjualan = [];
        $bulanLabels = [];

        foreach ($penjualanBulanan as $p) {
            $namaBulan = date("F", mktime(0, 0, 0, $p->bulan, 1)); // Januari, Februari, dst.
            $bulanLabels[] = $namaBulan . '' . $p->tahun;
            $dataPenjualan[] = $p->total;
        }

        // Ambil 5 penjualan terbaru
        $recentOrders = Penjualan::latest()->take(5)->get();

        return view('home.dashboard-kasir', compact(
            'stokBarang',
            'totalPenjualan',
            'totalDetail',
            'totalKasir',
            'recentOrders',
            'dataPenjualan',
            'bulanLabels'
        ));
    }

    // DASHBOARD PEGAWAI
    private function pegawaiDashboard()
    {
        $stokBarang = Barang::sum('stok');
        $totalPenjualan = \App\Models\Penjualan::sum('total');
        $totalDetail = \App\Models\DetailPenjualan::sum('jumlah');
        $jumlahPegawai = \App\Models\Pegawai::count();
        $pegawaiList = \App\Models\Pegawai::all();

        // Pegawai tidak perlu lihat grafik penjualan atau daftar kasir
        return view('home.dashboard-pegawai', compact(
            'stokBarang',
            'totalPenjualan',
            'totalDetail',
            'jumlahPegawai',
            'pegawaiList'
        ));
    }
}
