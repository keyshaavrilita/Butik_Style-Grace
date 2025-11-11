@extends('layouts.master')
@section('title','barang')
@section('content')

<div class="card-header">
    <h3>Halaman Edit Barang</h3>
</div>

<form action="{{ route('barang.update', $barang->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        @if (isset($barang->photo) && !empty($barang->photo))
            <img src="{{ url('image/' . $barang->photo) }}" alt="" class="rounded"
                style="width:100%; max-width: 10px; height: auto;">
        @else
            <img src="{{ url('image/nophoto.jpg') }}" alt="" class="rounded"
                style="width:100%; max-width: 10px; height: auto;">
        @endif
        <label for="" class="form-label">Photo</label>
        <input type="file" class="form-control" name="photo" id="photo" aria-describedby="helpId" placeholder="" />
    </div>

    <div class="mb-3">
        <label for="" class="form-label">Nama Barang</label>
        <input type="text" class="form-control" name="nama_barang" id="nama_barang"
         value="{{ $barang->nama_barang }}" />
        @error('nama_barang')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror
    </div>

<select class="form-control" name="id_jenis" required>
    <option value="">Pilih Jenis</option>
    @foreach ($jenis as $j)
        <option value="{{ $j->id }}" {{ $barang->id_jenis == $j->id ? 'selected' : '' }}>
            {{ $j->nama_jenis }}
        </option>
    @endforeach
</select>

    <div class="mb-3">
        <label for="" class="form-label">Ukuran</label>
        <input type="text" class="form-control" name="ukuran" id="ukuran"
         value="{{ $barang->ukuran }}" />
        @error('ukuran')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="" class="form-label">Warna</label>
        <input type="text" class="form-control" name="warna" id="warna"
         value="{{ $barang->warna }}" />
        @error('warna')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="" class="form-label">Stok</label>
        <input type="text" class="form-control" name="stok" id="stok"
         value="{{ $barang->stok }}" />
        @error('stok')
            <div class="alert alert-danger mt-2">{{ $message }}</div>
        @enderror
    </div>

    <button class="btn btn-primary" type="submit">Update</button>
    <a class="btn btn-warning" href="{{ route('barang.index') }}">Kembali ke Barang</a>
</form>

@endsection 
