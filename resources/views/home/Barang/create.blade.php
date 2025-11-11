@extends('layouts.master')
@section('title', 'barang')
@section('content')

<h2>Tambah Data Barang</h2>

<form action="{{ route('barang.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label for="" class="form-label">Gambar</label>
        <input type="file" class="form-control" name="photo" id="photo"
            aria-describedby="helpId" placeholder="" />

            <!-- error message untuk gambar -->
             @error('gambar')
             <div class="alert alert-danger mt-2">
                {{ $message }}
             </div>
             @enderror

    </div>
    <div class="mb-3">
        <label for="" class="form-label">Nama Barang</label>
        <input type="text" class="form-control" name="nama_barang" id="nama_barang"
            value="{{ old('nama_barang') }}" />
        @error('nama_barang')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror
    </div>

<select class="form-control" name="id_jenis" required>
    <option value="">Pilih Jenis</option>
    @foreach ($jenis as $j)
        <option 
            value="{{ $j->id }}" 
            {{ old('id_jenis') == $j->id ? 'selected' : '' }}>
            {{ $j->nama_jenis }}
        </option>
    @endforeach
</select>


    <div class="mb-3">
        <label for="" class="form-label">Ukuran</label>
        <input type="text" class="form-control" name="ukuran" id="ukuran"
            value="{{ old('ukuran') }}" />
        @error('ukuran')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="" class="form-label">Warna</label>
        <input type="text" class="form-control" name="warna" id="warna"
            value="{{ old('warna') }}" />
        @error('warna')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="" class="form-label">stok</label>
        <input type="text" class="form-control" name="stok" id="stok"
            value="{{ old('stok') }}" />
        @error('stok')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror
    </div>

    <button class="btn btn-primary" type="submit">Submit</button>
    <a class="btn btn-warning" href="{{ route('barang.index') }}">Kembali ke Barang</a>
</form>

@endsection