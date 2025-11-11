@extends('layouts.master')
@section('title', 'Edit Detail Penjualan')
@section('content')

<div class="container mt-4">
  <div class="card">
    <div class="card-header">
      <h4>Edit Detail Penjualan</h4>
    </div>

    <div class="card-body">
      <form action="{{ route('detailpenjualan.update', $detail->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
          <label for="penjualan_id" class="form-label">Penjualan</label>
          <select name="penjualan_id" id="penjualan_id" class="form-control" required>
            @foreach ($penjualan as $p)
              <option value="{{ $p->id }}" {{ $detail->penjualan_id == $p->id ? 'selected' : '' }}>
                Penjualan #{{ $p->id }} - {{ $p->tgl }}
              </option>
            @endforeach
          </select>
        </div>

        <div class="mb-3">
          <label for="barang_id" class="form-label">Barang</label>
          <select name="barang_id" id="barang_id" class="form-control" required>
            @foreach ($barang as $b)
              <option value="{{ $b->id }}" {{ $detail->barang_id == $b->id ? 'selected' : '' }}>
                {{ $b->nama_barang }}
              </option>
            @endforeach
          </select>
        </div>

        <div class="mb-3">
          <label for="jumlah" class="form-label">Jumlah</label>
          <input type="number" name="jumlah" id="jumlah" class="form-control" value="{{ $detail->jumlah }}" required>
        </div>

        <div class="mb-3">
          <label for="harga_satuan" class="form-label">Harga Satuan</label>
          <input type="number" name="harga_satuan" id="harga_satuan" class="form-control" value="{{ $detail->harga_satuan }}" required>
        </div>

        <div class="mb-3">
          <label for="total_hargga" class="form-label">Total Harga</label>
          <input type="number" name="total_harga" id="total_harga" class="form-control" value="{{ $detail->total_harga }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="{{ route('detailpenjualan.index') }}" class="btn btn-secondary">Kembali</a>
      </form>
    </div>
  </div>
</div>

@endsection
