@extends('layouts.master')
@section('title', 'Tambah Detail Penjualan')
@section('content')

<div class="container mt-4">
  <div class="card">
    <div class="card-header">
      <h4>Tambah Detail Penjualan</h4>
    </div>
    <div class="card-body">
      <form action="{{ route('detailpenjualan.store') }}" method="POST">
        @csrf

        {{-- Pilih Penjualan --}}
        <div class="mb-3">
          <label for="penjualan_id" class="form-label">ID Penjualan</label>
          <select name="penjualan_id" id="penjualan_id" class="form-select" required>
            <option value="">-- Pilih Penjualan --</option>
            @foreach ($penjualan as $p)
                <option value="{{ $p->id }}">
                    {{ $p->id }} - {{ $p->tgl ? \Carbon\Carbon::parse($p->tgl)->format('d M Y') : 'Tanggal belum diisi' }}
                </option>
            @endforeach
          </select>
        </div>

        {{-- Pilih Barang --}}
        <div class="mb-3">
          <label for="barang_id" class="form-label">Barang</label>
          <select name="barang_id" id="barang_id" class="form-select" required>
            <option value="">-- Pilih Barang --</option>
            @foreach ($barang as $b)
              <option value="{{ $b->id }}">{{ $b->nama_barang }}</option>
            @endforeach
          </select>
        </div>

        {{-- Jumlah --}}
        <div class="mb-3">
          <label for="jumlah" class="form-label">Jumlah</label>
          <input type="number" name="jumlah" id="jumlah" class="form-control" required>
        </div>

        {{-- Harga Satuan --}}
        <div class="mb-3">
          <label for="harga_satuan" class="form-label">Harga Satuan</label>
          <input type="number" name="harga_satuan" id="harga_satuan" class="form-control" required>
        </div>

        {{-- Harga Total (opsional, bisa dihitung otomatis di controller) --}}
        <div class="mb-3">
          <label for="harga" class="form-label">Total Harga</label>
          <input type="number" name="total_harga" id="total_harga" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('detailpenjualan.index') }}" class="btn btn-secondary">Kembali</a>
      </form>
    </div>
  </div>
</div>

@endsection
