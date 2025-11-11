@extends('layouts.master')

@section('title', 'Dashboard')

@section('content')
<div class="pc-container">
  <div class="pc-content pt-4">
    <div class="container-fluid">
      <h4 class="mb-4 text-primary">Selamat datang, {{ session('nama') }}</h4>

      <div class="row g-3">
        <div class="col-md-3">
          <div class="card p-3 shadow-sm text-center">
            <h6>Total Stok Barang</h6>
            <h4 class="fw-bold text-primary">{{ $stokBarang }}</h4>
          </div>
        </div>

        <div class="col-md-3">
          <div class="card p-3 shadow-sm text-center">
            <h6>Jumlah Pegawai</h6>
            <h4 class="fw-bold text-success">{{ $jumlahPegawai }}</h4>
          </div>
        </div>
      </div>

      <div class="mt-5">
        <h5 class="mb-3">Daftar Pegawai</h5>
        <div class="card shadow-sm">
          <div class="card-body p-0">
            <table class="table table-striped align-middle mb-0">
              <thead class="table-info text-center">
                <tr>
                  <th>Nama Pegawai</th>
                  <th>Username</th>
                  <th>Tanggal Dibuat</th>
                </tr>
              </thead>
              <tbody class="text-center">
                @foreach($pegawaiList as $pegawai)
                <tr>
                  <td>{{ $pegawai->nama_pegawai }}</td>
                  <td>{{ $pegawai->username }}</td>
                  <td>{{ \Carbon\Carbon::parse($pegawai->created_at)->format('d M Y') }}</td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>
@endsection
