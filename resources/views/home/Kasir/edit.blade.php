@extends('layouts.master')
@section('content')

<div class="pc-container">
  <div class="pc-content">
    <div class="row mt-4">
      <div class="col-md-12">
        <h5 class="mb-3">Edit Halaman Kasir</h5>
        <div class="card">
          <div class="card-body">
            <form action="{{ route('kasir.update', $kasir->id) }}" method="POST">
              @csrf

              <div class="mb-3">
                <label for="nama_kasir" class="form-label">Nama Kasir</label>
                <input type="text" class="form-control" name="nama_kasir" id="nama_kasir"
                  value="{{ $kasir->nama_kasir }}" placeholder="Masukkan nama_kasir">
                @error('nama_kasir')
                  <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror
              </div>

              <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" name="username" id="username"
                  value="{{ $kasir->username }}" placeholder="Masukkan username">
                @error('username')
                  <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror
              </div>

              <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" name="password" id="password"
                  value="{{ $kasir->password }}" placeholder="Masukkan password">
                @error('password')
                  <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror
              </div>

              <div class="mb-3">
                <label for="no_telp" class="form-label">No Telepon</label>
                <input type="text" class="form-control" name="no_telp" id="no_telp"
                  value="{{ $kasir->no_telp }}" placeholder="Masukkan nomor telepon">
                @error('no_telp')
                  <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror
              </div>

              <button class="btn btn-primary" type="submit">Update</button>
              <a class="btn btn-warning" href="{{ route('kasir.index') }}">Kembali ke Halaman Kasir</a>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection
