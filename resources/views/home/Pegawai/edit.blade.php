@extends('layouts.master')

@section('content')
<div class="container mt-5">
  <h3 class="mb-4 text-primary">Edit Data Pegawai</h3>

  {{-- Pesan sukses --}}
  @if(session('success'))
    <div class="alert alert-success">
      {{ session('success') }}
    </div>
  @endif

  {{-- Pesan error --}}
  @if($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="card shadow-sm p-4">
    <form action="{{ route('pegawai.update', $pegawai->id) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label for="nama_pegawai" class="form-label fw-semibold">Nama Pegawai</label>
        <input 
          type="text" 
          name="nama_pegawai" 
          id="nama_pegawai" 
          class="form-control" 
          value="{{ old('nama_pegawai', $pegawai->nama_pegawai) }}" 
          required>
      </div>

      <div class="mb-3">
        <label for="username" class="form-label fw-semibold">Username</label>
        <input 
          type="text" 
          name="username" 
          id="username" 
          class="form-control" 
          value="{{ old('username', $pegawai->username) }}" 
          required>
      </div>

      <div class="mb-3">
        <label for="no_telp" class="form-label fw-semibold">Nomor Telepon</label>
        <input 
          type="text" 
          name="no_telp" 
          id="no_telp" 
          class="form-control" 
          value="{{ old('no_telp', $pegawai->no_telp) }}" 
          placeholder="Masukkan nomor telepon (opsional)">
      </div>

      <div class="mb-3">
        <label for="password" class="form-label fw-semibold">Password (kosongkan jika tidak ingin diubah)</label>
        <input 
          type="password" 
          name="password" 
          id="password" 
          class="form-control" 
          placeholder="Masukkan password baru (opsional)">
      </div>

      <div class="mt-4 text-end">
        <a href="{{ route('pegawai.index') }}" class="btn btn-secondary">Kembali</a>
        <button type="submit" class="btn btn-primary">Perbarui Data</button>
      </div>
    </form>
  </div>
</div>
@endsection
