@extends('layouts.master')
@section('title','Barang')
@section('content')

<div class="content-wrapper mt-4" style="margin-left: 260px; padding-right: 20px;"> 
    {{-- margin-left = lebar sidebar kamu, biasanya 250–280px --}}
    <div class="card mx-auto" style="width: 95%;">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Tabel Barang</h4>
            <a href="{{ route('barang.create') }}" class="btn btn-gold mb-2">
                <i class="bi bi-plus-circle"></i> Tambah Barang
            </a>
        </div>

        <div class="card-body" style="width: 95%; margin: 0 auto;">
            <table class="table table-bordered table-striped text-center align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Gambar</th>
                        <th>Nama Barang</th>
                        <th>Id Jenis</th>
                        <th>Ukuran</th>
                        <th>Warna</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($barang as $b)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            @if(empty($b->photo))
                                <img src="{{ url('image/nophoto.jpg') }}" class="rounded" style="width: 80px; height: auto;">
                            @else
                                <img src="{{ url('image/'.$b->photo) }}" class="rounded" style="width: 80px; height: auto;">
                            @endif
                        </td>
                        <td class="text-start">{{ $b->nama_barang }}</td>
                        <td>{{ $b->id_jenis }}</td>
                        <td>{{ $b->ukuran }}</td>
                        <td>{{ $b->warna }}</td>
                        <td>{{ $b->stok }}</td>
                        <td>
                            <a href="{{ route('barang.edit', $b->id) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <a href="{{ route('barang.destroy', $b->id) }}" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin barang mau dihapus?')">
                               <i class="bi bi-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
