@extends('layouts.master')

@section('title', 'Pegawai')

@section('content')
<div class="pc-container">
  <div class="pc-content pt-4">
    <div class="container-fluid">
      <h2 class="mb-3">Daftar Pegawai</h2>

      <a href="{{ route('pegawai.create') }}" class="btn btn-primary mb-3">
        <i class="bi bi-plus-circle"></i> Tambah Pegawai
      </a>

      @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      <div class="card shadow-sm mx-auto" style="max-width: 95%;">
        <div class="card-body">
          <table class="table table-bordered table-striped align-middle text-center">
            <thead class="table-primary">
              <tr>
                <th>No</th>
                <th>Nama Pegawai</th>
                <th>Username</th>
                <th>No. Telepon</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($pegawaiList as $p)
                <tr>
                  <td>{{ $loop->iteration }}</td>
                  <td>{{ $p->nama_pegawai }}</td>
                  <td>{{ $p->username }}</td>
                  <td>{{ $p->no_telp ?? '-' }}</td>
                  <td>
                    <a href="{{ route('pegawai.edit', $p->id) }}" class="btn btn-warning btn-sm">
                      <i class="bi bi-pencil"></i> Edit
                    </a>
                    <form action="{{ route('pegawai.destroy', $p->id) }}" method="POST" class="d-inline">
                      @csrf
                      @method('DELETE')
                      <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin mau hapus?')">
                        <i class="bi bi-trash"></i> Hapus
                      </button>
                    </form>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="5" class="text-center">Belum ada pegawai</td>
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
