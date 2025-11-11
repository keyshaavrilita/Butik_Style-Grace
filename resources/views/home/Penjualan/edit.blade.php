@extends('layouts.master')
@section('title', 'Edit Penjualan')
@section('content')

<div class="container mt-4">
  <div class="card">
    <div class="card-header">
      <h4>Edit Penjualan</h4>
    </div>
    <div class="card-body">
      <form action="{{ route('penjualan.update', $penjualan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
          <label for="tgl" class="form-label">Tanggal</label>
          <input type="date" name="tgl" id="tgl" class="form-control"
                 value="{{ old('tgl', $penjualan->tgl) }}" required>
        </div>

        <div class="mb-3">
          <label for="total" class="form-label">Total (Rp)</label>
          <input type="number" name="total" id="total" class="form-control"
                 value="{{ old('total', $penjualan->total) }}" required>
        </div>

        <div class="mb-3">
          <label for="tipe_diskon" class="form-label">Tipe Diskon</label>
          <select name="tipe_diskon" id="tipe_diskon" class="form-control">
            <option value="persen" {{ $penjualan->tipe_diskon == 'persen' ? 'selected' : '' }}>Persen (%)</option>
            <option value="nominal" {{ $penjualan->tipe_diskon == 'nominal' ? 'selected' : '' }}>Nominal (Rp)</option>
          </select>
        </div>

        <div class="mb-3">
          <label for="diskon" class="form-label">Diskon</label>
          <input type="number" name="diskon" id="diskon" class="form-control"
                 value="{{ old('diskon', $penjualan->diskon) }}" min="0">
        </div>

        <div class="mb-3">
          <label for="bayar" class="form-label">Bayar (Rp)</label>
          <input type="number" name="bayar" id="bayar" class="form-control"
                 value="{{ old('bayar', $penjualan->bayar) }}" required>
        </div>

        <div class="mb-3">
          <label for="status" class="form-label">Status</label>
          <select name="status" id="status" class="form-select" required>
            <option value="Lunas" {{ $penjualan->status == 'Lunas' ? 'selected' : '' }}>Lunas</option>
            <option value="Belum Lunas" {{ $penjualan->status == 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
          </select>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Kembali</a>
      </form>
    </div>
  </div>
</div>

@endsection
