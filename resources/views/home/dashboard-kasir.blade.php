@extends('layouts.master')

@section('content')
<div class="container-fluid mt-5" style="padding-left: 280px; padding-right: 40px;">
  <h4 class="mb-4 text-primary">Selamat datang, {{ session('nama') }}</h4>

  <div class="row g-3">
    <!-- Total Stok Barang -->
    <div class="col-md-3">
      <div class="card p-3 shadow-sm text-center stat-card">
        <div class="d-flex align-items-center justify-content-center gap-3">
          <div class="icon-wrapper bg-primary-subtle rounded-circle d-flex justify-content-center align-items-center">
            <i data-feather="box" class="text-primary" style="width:22px; height:22px;"></i>
          </div>
          <div>
            <h6>Total Stok Barang</h6>
            <h4 class="fw-bold">{{ $stokBarang }}</h4>
          </div>
        </div>
      </div>
    </div>

    <!-- Total Penjualan --> 
    <div class="col-md-3">
      <div class="card p-3 shadow-sm text-center">
        <div class="d-flex align-items-center justify-content-center gap-3">
          <div class="icon-wrapper bg-success-subtle rounded-circle d-flex justify-content-center align-items-center">
            <i data-feather="dollar-sign" class="text-success" style="width:22px; height:22px;"></i>
          </div>
          <div>
              <h6>Total Penjualan</h6>
              <h4 class="fw-bold text-success">Rp {{ number_format($totalPenjualan,0,',','.') }}</h4>
          </div>
        </div>
      </div>
    </div>

    <!-- Total Barang Terjual --> 
    <div class="col-md-3">
      <div class="card p-3 shadow-sm text-center">
        <div class="d-flex align-items-center justify-content-center gap-3">
          <div class="icon-wrapper bg-success-subtle rounded-circle d-flex justify-content-center align-items-center">
            <i data-feather="shopping-bag" class="text-warning" style="width:22px; height:22px;"></i>
          </div>
          <div>
              <h6>Total Barang Terjual</h6>
              <h4 class="fw-bold">{{ $totalDetail }}</h4>
          </div>
        </div>
      </div>
    </div>

    <!-- Total Kasir --> 
    <div class="col-md-3">
      <div class="card p-3 shadow-sm text-center">
        <div class="d-flex align-items-center justify-content-center gap-3">
          <div class="icon-wrapper bg-success-subtle rounded-circle d-flex justify-content-center align-items-center">
            <i data-feather="users" class="text-info" style="width:22px; height:22px;"></i>
          </div>
          <div>
              <h6>Total Kasir</h6>
              <h4 class="fw-bold">{{ $totalKasir }}</h4>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Penjualan Terbaru --}}
  <div class="mt-5">
    <h5 class="mb-3">Penjualan Terbaru</h5>
    <table class="table table-striped align-middle">
      <thead class="table-warning text-center">
        <tr>
          <th>Tanggal</th>
          <th>Total</th>
          <th>Diskon</th>
          <th>Total Bayar</th>
        </tr>
      </thead>
      <tbody class="text-center">
        @foreach($recentOrders as $order)
          <tr>
            <td>{{ \Carbon\Carbon::parse($order->tgl)->format('d M Y') }}</td>
            <td>Rp {{ number_format($order->total,0,',','.') }}</td>
            <td>
                @if($order->tipe_diskon == 'persen')
                    {{ $order->diskon }}%
                @else
                    Rp {{ number_format($order->diskon,0,',','.') }}
                @endif
            </td>
            <td>Rp {{ number_format($order->total - $order->diskon,0,',','.') }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  {{-- Grafik --}}
  <div class="mt-5">
    <h5 class="mb-3">Grafik Penjualan Bulanan</h5>
    <canvas id="penjualanChart" height="100"></canvas>
    <p class="text-muted text-center mt-2">Data berdasarkan transaksi bulan berjalan</p>
  </div>
</div>

{{-- Script Chart --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('penjualanChart').getContext('2d');
    const penjualanChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($bulanLabels) !!},
            datasets: [{
                label: 'Total Penjualan',
                data: {!! json_encode($dataPenjualan) !!},
                borderColor: '#C5A572',
                backgroundColor: 'rgba(197, 165, 114, 0.25)',
                borderWidth: 3,
                fill: true,
                pointRadius: 5,
                pointBackgroundColor: '#3E2723',
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    labels: { color: '#3E2723', font: { weight: 'bold', size: 14 } }
                },
                title: {
                    display: true,
                    text: 'Grafik Penjualan per Bulan',
                    color: '#3E2723',
                    font: { size: 18, weight: 'bold' }
                }
            },
            scales: {
                x: { ticks: { color: '#3E2723' }, grid: { display: false } },
                y: { ticks: { color: '#3E2723' }, grid: { color: 'rgba(0,0,0,0.1)' } }
            }
        }
    });
});
</script>

<style>
body { background-color: #fffdf7; }
.text-gold { color: #b8860b !important; }
.stat-card { transition: transform 0.2s ease, box-shadow 0.2s ease; }
.stat-card:hover { transform: translateY(-4px); box-shadow: 0 8px 18px rgba(0, 0, 0, 0.08); }
.icon-wrapper { width: 48px; height: 48px; background-color: #f8f9fa; }
.bg-primary-subtle { background-color: rgba(13,110,253,0.1) !important; }
.bg-success-subtle { background-color: rgba(25,135,84,0.1) !important; }
.bg-warning-subtle { background-color: rgba(255,193,7,0.1) !important; }
.bg-info-subtle { background-color: rgba(13,202,240,0.1) !important; }
</style>

<script src="https://unpkg.com/feather-icons"></script>
<script> feather.replace(); </script>
@endsection
