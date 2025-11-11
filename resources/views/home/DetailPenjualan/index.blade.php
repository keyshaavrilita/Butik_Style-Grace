@extends('layouts.master')
@section('title', 'Detail Penjualan')
@section('content')

<div class="pc-container">
  <div class="pc-content pt-4">
    <div class="container-fluid">
      <div class="card mx-auto shadow-sm" style="max-width: 95%;">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h4 class="mb-0">Tabel Detail Penjualan</h4>
          <a href="{{ route('detailpenjualan.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Detail Penjualan
          </a>
        </div>

        <div class="card-body">
          @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
          @elseif(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
          @endif

          <table class="table table-bordered table-striped text-center align-middle">
            <thead class="table-primary">
              <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th>Harga Satuan</th>
                <th>Total Harga</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($detailpenjualan as $index => $dp)
              <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $dp->barang->nama_barang ?? '-' }}</td>
                <td>{{ $dp->jumlah }}</td>
                <td>Rp {{ number_format($dp->harga_satuan, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($dp->harga, 0, ',', '.') }}</td>
                <td>
                  <a href="{{ route('detailpenjualan.edit', $dp->id) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil-square"></i> Edit
                  </a>

                  <form action="{{ route('detailpenjualan.destroy', $dp->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm"
                      onclick="return confirm('Yakin ingin menghapus detail penjualan ini?')">
                      <i class="bi bi-trash"></i> Hapus
                    </button>
                  </form>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="6">Belum ada data detail penjualan</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection
