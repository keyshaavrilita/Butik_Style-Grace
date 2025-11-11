@extends('layouts.master')
@section('title', 'Penjualan')
@section('content')

<div class="pc-container">
  <div class="pc-content pt-4">
    <div class="container-fluid">
      <div class="card mx-auto shadow-sm" style="max-width: 95%;">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h4 class="mb-0">Data Penjualan</h4>
          <a href="{{ route('penjualan.create') }}" class="btn btn-gold">
            <i class="bi bi-plus-circle"></i> Tambah Penjualan
          </a>
        </div>

        <div class="card-body">
          <table class="table table-bordered table-striped text-center align-middle">
            <thead class="table-primary">
              <tr>
                <th>#</th>
                <th>Tanggal</th>
                <th>Total</th>
                <th>Bayar</th>
                <th>Status</th>
                <th>Diskon</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($penjualan as $p)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $p->tgl }}</td>
                <td>Rp {{ number_format($p->total, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($p->bayar, 0, ',', '.') }}</td>
                <td>
                  @if($p->status == 'Lunas')
                    <span class="badge bg-success">Lunas</span>
                  @else
                    <span class="badge bg-warning text-dark">{{ $p->status }}</span>
                  @endif
                </td>
                <td>
                  {{ $p->diskon ? $p->diskon . '%' : '-' }}
                </td>
                <td>
                  <a href="{{ route('penjualan.struk', $p->id) }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-receipt"></i> Struk
                  </a>
                  <a href="{{ route('penjualan.edit', $p->id) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil-square"></i> Edit
                  </a>
                  <form action="{{ route('penjualan.destroy', $p->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Yakin ingin menghapus data ini?')" class="btn btn-danger btn-sm">
                      <i class="bi bi-trash"></i> Hapus
                    </button>
                  </form>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection
