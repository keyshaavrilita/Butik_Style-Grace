@extends('layouts.master')

@section('content')
<div class="pc-container">
  <div class="pc-content">

    <!-- [ Main Content ] start -->
    <div class="row">

      <!-- Total Barang -->
      <div class="col-md-6 col-xl-3">
        <div class="card shadow-sm border-0" style="background: linear-gradient(135deg, #fff8e1 0%, #fff 100%); border-left: 5px solid #d4af37;">
          <div class="card-body d-flex align-items-center justify-content-between">
            <div>
              <h6 class="mb-1 text-muted">Total Stok Barang</h6>
              <h4 class="mb-0 text-gold">{{ $stokBarang }}</h4>
            </div>
            <div class="pc-icon-lg text-gold">
              <i class="ti ti-package fs-1"></i>
            </div>
          </div>
        </div>
      </div>

      <!-- Total Penjualan -->
      <div class="col-md-6 col-xl-3">
        <div class="card shadow-sm border-0" style="background: linear-gradient(135deg, #fff6da 0%, #fff 100%); border-left: 5px solid #d4af37;">
          <div class="card-body d-flex align-items-center justify-content-between">
            <div>
              <h6 class="mb-1 text-muted">Total Penjualan</h6>
              <h4 class="mb-0 text-gold">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</h4>
            </div>
            <div class="pc-icon-lg text-gold">
              <i class="ti ti-shopping-cart fs-1"></i>
            </div>
          </div>
        </div>
      </div>

      <!-- Total Detail Penjualan -->
      <div class="col-md-6 col-xl-3">
        <div class="card shadow-sm border-0" style="background: linear-gradient(135deg, #fff8e1 0%, #fff 100%); border-left: 5px solid #d4af37;">
          <div class="card-body d-flex align-items-center justify-content-between">
            <div>
              <h6 class="mb-1 text-muted">Total Barang Terjual</h6>
              <h4 class="mb-0 text-gold">{{ $totalDetail }}</h4>
            </div>
            <div class="pc-icon-lg text-gold">
              <i class="ti ti-tags fs-1"></i>
            </div>
          </div>
        </div>
      </div>

      <!-- Total Kasir -->
      <div class="col-md-6 col-xl-3">
        <div class="card shadow-sm border-0" style="background: linear-gradient(135deg, #fff6da 0%, #fff 100%); border-left: 5px solid #d4af37;">
          <div class="card-body d-flex align-items-center justify-content-between">
            <div>
              <h6 class="mb-1 text-muted">Total Kasir</h6>
              <h4 class="mb-0 text-gold">{{ $totalKasir }}</h4>
            </div>
            <div class="pc-icon-lg text-gold">
              <i class="ti ti-users fs-1"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Grafik Penjualan -->
    <div class="row mt-4">
      <div class="col-xl-12">
        <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #fff8e1 0%, #fff 100%); border-left: 5px solid #d4af37;">
          <div class="card-body">
            <h5 class="card-title text-gold mb-3">Grafik Penjualan per Bulan</h5>
            <div id="chartPenjualan"></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Penjualan Terbaru -->
    <div class="row mt-4">
      <div class="col-xl-12">
        <div class="card shadow-sm border-0">
          <div class="card-header" style="border-bottom: 2px solid #f7e7b4;">
            <h5 class="text-gold mb-0">Penjualan Terbaru</h5>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-hover align-middle">
                <thead class="table-light">
                  <tr>
                    <th>#</th>
                    <th>ID Penjualan</th>
                    <th>Nama Kasir</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse ($recentOrders as $index => $order)
                    <tr>
                      <td>{{ $index + 1 }}</td>
                      <td>{{ $order->id }}</td>
                      <td>{{ $order->kasir->nama ?? '-' }}</td>
                      <td>{{ $order->created_at ? $order->created_at->format('d M Y H:i') : '-' }}</td>
                      <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="5" class="text-center text-muted">Belum ada data penjualan</td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>

{{-- Script ApexCharts --}}
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
  var options = {
    chart: {
      type: 'area',
      height: 320,
      toolbar: { show: false },
      fontFamily: 'Inter, sans-serif',
      foreColor: '#5e5e5e'
    },
    series: [{
      name: 'Total Penjualan',
      data: @json($dataPenjualan)
    }],
    xaxis: {
      categories: @json($bulanLabels)
    },
    colors: ['#d4af37'],
    fill: {
      type: 'gradient',
      gradient: {
        shadeIntensity: 1,
        opacityFrom: 0.5,
        opacityTo: 0.1,
        stops: [0, 90, 100]
      }
    },
    stroke: {
      curve: 'smooth',
      width: 3,
      colors: ['#b8860b']
    },
    grid: {
      borderColor: '#f0e6c3',
      strokeDashArray: 4
    },
    tooltip: {
      theme: 'light',
      y: {
        formatter: function (val) {
          return 'Rp ' + val.toLocaleString();
        }
      }
    }
  };

  var chart = new ApexCharts(document.querySelector("#chartPenjualan"), options);
  chart.render();
</script>

<style>
  body {
    background-color: #fffdf7;
  }
  .text-gold {
    color: #b8860b !important;
  }
  .card-title {
    font-weight: 600;
    letter-spacing: 0.5px;
  }
  .pc-container {
    background: linear-gradient(180deg, #fffaf2 0%, #fff 100%);
  }
</style>
@endsection
