<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DetailPenjualanController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;

// Redirect ke login kalau buka '/'
Route::get('/', function () {
    return redirect()->route('login');
});



// AUTH (LOGIN)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    // DASHBOARD ROLE
    // Kasir Dashboard
    Route::get('/dashboard-kasir', [DashboardController::class, 'index'])
        ->name('dashboard.kasir');

    // Pegawai Dashboard
    Route::get('/dashboard-pegawai', [DashboardController::class, 'index'])
        ->name('dashboard.pegawai');

    // BARANG ROUTE
    Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
    Route::get('/barang/tambah', [BarangController::class, 'create'])->name('barang.create');
    Route::post('/barang/simpan', [BarangController::class, 'store'])->name('barang.store');
    Route::get('/barang/edit/{id}', [BarangController::class, 'edit'])->name('barang.edit');
    Route::post('/barang/update/{id}', [BarangController::class, 'update'])->name('barang.update');
    Route::get('/barang/hapus/{id}', [BarangController::class, 'destroy'])->name('barang.destroy');

    // KASIR ROUTE
    Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');
    Route::get('/kasir/tambah', [KasirController::class, 'create'])->name('kasir.create');
    Route::post('/kasir/simpan', [KasirController::class, 'store'])->name('kasir.store');
    Route::get('/kasir/edit/{id}', [KasirController::class, 'edit'])->name('kasir.edit');
    Route::post('/kasir/update/{id}', [KasirController::class, 'update'])->name('kasir.update');
    Route::delete('/kasir/hapus/{id}', [KasirController::class, 'destroy'])->name('kasir.destroy');

    // DETAIL PENJUALAN
    Route::get('/detailpenjualan', [DetailPenjualanController::class, 'index'])->name('detailpenjualan.index');
    Route::get('/detailpenjualan/tambah', [DetailPenjualanController::class, 'create'])->name('detailpenjualan.create');
    Route::post('/detailpenjualan/simpan', [DetailPenjualanController::class, 'store'])->name('detailpenjualan.store');
    Route::get('/detailpenjualan/edit/{id}', [DetailPenjualanController::class, 'edit'])->name('detailpenjualan.edit');
    Route::put('/detailpenjualan/update/{id}', [DetailPenjualanController::class, 'update'])->name('detailpenjualan.update');
    Route::delete('/detailpenjualan/hapus/{id}', [DetailPenjualanController::class, 'destroy'])->name('detailpenjualan.destroy');

    // PEGAWAI
    Route::get('/pegawai', [PegawaiController::class, 'index'])->name('pegawai.index');
    Route::get('/pegawai/tambah', [PegawaiController::class, 'create'])->name('pegawai.create');
    Route::post('/pegawai/simpan', [PegawaiController::class, 'store'])->name('pegawai.store');
    Route::get('/pegawai/edit/{id}', [PegawaiController::class, 'edit'])->name('pegawai.edit');
    Route::put('/pegawai/update/{id}', [PegawaiController::class, 'update'])->name('pegawai.update');
    Route::get('/pegawai/hapus/{id}', [PegawaiController::class, 'destroy'])->name('pegawai.destroy');

    // PENJUALAN
    Route::get('/penjualan', [PenjualanController::class, 'index'])->name('penjualan.index');
    Route::get('/penjualan/tambah', [PenjualanController::class, 'create'])->name('penjualan.create');
    Route::post('/penjualan/simpan', [PenjualanController::class, 'store'])->name('penjualan.store');
    Route::get('/penjualan/edit/{id}', [PenjualanController::class, 'edit'])->name('penjualan.edit');
    Route::put('/penjualan/update/{id}', [PenjualanController::class, 'update'])->name('penjualan.update');
    Route::delete('/penjualan/hapus/{id}', [PenjualanController::class, 'destroy'])->name('penjualan.destroy');

    // STRUK 
    Route::get('/penjualan/{id}/struk', [PenjualanController::class, 'struk'])->name('penjualan.struk');

