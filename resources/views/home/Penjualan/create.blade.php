@extends('layouts.master')

@section('content')
<style>
    /*  Tema Butik Elegan Classic Gold */
    .table thead {
        background: linear-gradient(90deg, #d4af37, #f7e7b0);
        color: #4a3c0a;
        font-weight: 600;
        text-align: center;
    }

    .table td, .table th {
        vertical-align: middle;
        text-align: center;
    }

    .btn-primary {
        background-color: #d4af37;
        border-color: #c7a126;
        color: #fff;
    }

    .btn-primary:hover {
        background-color: #c4a031;
        border-color: #a78629;
    }

    .btn-danger {
        background-color: #b84b4b;
        border: none;
    }

    .btn-danger:hover {
        background-color: #9f3c3c;
    }

    .form-control[readonly] {
        background-color: #f9f9f9;
        cursor: not-allowed;
    }
</style>

<div class="container">
    <h4 class="mb-4 fw-bold text-gold">Tambah Penjualan</h4>

    <form action="{{ route('penjualan.store') }}" method="POST" id="formPenjualan">
        @csrf

        <div class="mb-3">
            <label for="tgl" class="form-label">Tanggal</label>
            <input type="date" name="tgl" id="tgl" class="form-control" required>
        </div>

        <div class="table-responsive mb-3">
            <table class="table table-bordered align-middle" id="tabelBarang">
                <thead>
                    <tr>
                        <th>Barang</th>
                        <th>Harga Satuan</th>
                        <th>Jumlah</th>
                        <th>Total Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="width: 35%">
                            <select name="barang_id[]" class="form-select barangSelect" required>
                                <option value="">-- Pilih Barang --</option>
                                @foreach($barang as $b)
                                    <option value="{{ $b->id }}" data-harga="{{ $b->harga }}">
                                        {{ $b->nama_barang }}
                                    </option>
                                @endforeach
                            </select>
                        </td>
                        <td><input type="number" name="harga_satuan[]" class="form-control harga" readonly></td>
                        <td style="width: 15%"><input type="number" name="jumlah[]" class="form-control jumlah" min="1" value="1"></td>
                        <td><input type="number" class="form-control subtotal" readonly></td>
                        <td style="width: 10%">
                            <button type="button" class="btn btn-danger btn-sm hapusBaris">
                                <i class="ti ti-trash"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>

            <button type="button" class="btn btn-primary btn-sm" id="tambahBarang">
                <i class="ti ti-plus"></i> Tambah Barang
            </button>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Total</label>
            <input type="number" name="total" id="total" class="form-control" readonly>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <label>Diskon</label>
                <input type="number" name="diskon" id="diskon" class="form-control" value="0" min="0">
            </div>
            <div class="col-md-4">
                <label>Tipe Diskon</label>
                <select name="tipe_diskon" id="tipe_diskon" class="form-select">
                    <option value="persen">Persen (%)</option>
                    <option value="rupiah">Rupiah (Rp)</option>
                </select>
            </div>
            <div class="col-md-4">
                <label>Total Bayar</label>
                <input type="number" id="total_bayar" class="form-control" readonly>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label for="tunai" class="form-label">Uang Tunai</label>
                <input type="number" name="tunai" id="tunai" class="form-control" placeholder="Masukkan jumlah uang tunai" required>
            </div>
            <div class="col-md-6">
                <label>Kembalian</label>
                <input type="number" id="kembalian" class="form-control" readonly>
            </div>
        </div>

        <div class="mb-3">
            <label>Status Pembayaran</label>
            <select name="status" class="form-select" required>
                <option value="Lunas">Lunas</option>
                <option value="Belum Lunas">Belum Lunas</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success w-100 fw-semibold">
            Simpan Penjualan
        </button>
    </form>
</div>

{{-- JavaScript hitung otomatis --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const table = document.querySelector('#tabelBarang tbody');

    function hitungTotal() {
        let total = 0;
        document.querySelectorAll('.subtotal').forEach(sub => {
            total += parseFloat(sub.value) || 0;
        });
        document.getElementById('total').value = total;

        // hitung total bayar (dengan diskon)
        let diskon = parseFloat(document.getElementById('diskon').value) || 0;
        let tipe = document.getElementById('tipe_diskon').value;
        let totalBayar = tipe === 'persen' ? total - (total * (diskon / 100)) : total - diskon;
        document.getElementById('total_bayar').value = totalBayar;

        // hitung kembalian
        let tunai = parseFloat(document.getElementById('tunai').value) || 0;
        document.getElementById('kembalian').value = tunai - totalBayar;
    }

    // ubah harga ketika pilih barang
    table.addEventListener('change', function (e) {
        if (e.target.classList.contains('barangSelect')) {
            const harga = e.target.selectedOptions[0].dataset.harga || 0;
            const row = e.target.closest('tr');
            row.querySelector('.harga').value = harga;
            const jumlah = parseFloat(row.querySelector('.jumlah').value) || 0;
            row.querySelector('.subtotal').value = harga * jumlah;
            hitungTotal();
        }
    });

    // ubah subtotal saat jumlah diubah
    table.addEventListener('input', function (e) {
        if (e.target.classList.contains('jumlah')) {
            const row = e.target.closest('tr');
            const harga = parseFloat(row.querySelector('.harga').value) || 0;
            const jumlah = parseFloat(e.target.value) || 0;
            row.querySelector('.subtotal').value = harga * jumlah;
            hitungTotal();
        }
    });

    // ubah total bayar ketika diskon atau tunai berubah
    ['diskon', 'tipe_diskon', 'tunai'].forEach(id => {
        document.getElementById(id).addEventListener('input', hitungTotal);
        document.getElementById(id).addEventListener('change', hitungTotal);
    });

    // hapus baris
    table.addEventListener('click', function (e) {
        if (e.target.closest('.hapusBaris')) {
            e.target.closest('tr').remove();
            hitungTotal();
        }
    });

    // tambah baris baru
    document.getElementById('tambahBarang').addEventListener('click', function () {
        const firstRow = table.querySelector('tr');
        const newRow = firstRow.cloneNode(true);
        newRow.querySelectorAll('input').forEach(i => i.value = '');
        newRow.querySelector('.barangSelect').value = '';
        table.appendChild(newRow);
    });
});
</script>
@endsection
