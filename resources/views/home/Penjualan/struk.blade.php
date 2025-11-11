<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Struk Penjualan</title>
  <style>
    body {
      font-family: 'Courier New', monospace;
      background-color: #fff;
      color: #000;
      text-align: center;
      margin: 0;
      padding: 30px;
    }

    .struk {
      width: 350px;
      margin: 0 auto;
      border: 1px dashed #333;
      padding: 15px;
      border-radius: 5px;
    }

    h3 {
      margin: 0;
      font-size: 20px;
      font-weight: bold;
    }

    small {
      display: block;
      margin-top: 5px;
      margin-bottom: 10px;
      color: #555;
    }

    table {
      width: 100%;
      font-size: 14px;
      border-collapse: collapse;
      margin-top: 10px;
    }

    td {
      padding: 3px 0;
    }

    .total {
      border-top: 1px dashed #000;
      border-bottom: 1px dashed #000;
      margin-top: 10px;
      padding: 5px 0;
    }

    .footer {
      margin-top: 15px;
      font-size: 13px;
    }

    .print-btn {
      margin-top: 20px;
      padding: 10px 20px;
      background-color: #000;
      color: #fff;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 14px;
    }

    .print-btn:hover {
      background-color: #333;
    }

    @media print {
      .print-btn {
        display: none;
      }
    }
  </style>
</head>
<body>
  <div class="struk">
    <h3>BUTIK STYLE&GRACE</h3>

    <small>
      Tanggal:
      {{ $penjualan->tgl 
          ? \Carbon\Carbon::parse($penjualan->tgl)->format('d-m-Y H:i') 
          : ($penjualan->created_at ? $penjualan->created_at->format('d-m-Y H:i') : '-') }}
    </small>

    <table>
      @foreach ($penjualan->detailPenjualan as $detail)
        <tr>
          <td style="text-align:left">{{ $detail->barang->nama_barang }}</td>
          <td style="text-align:center">{{ $detail->jumlah }} x</td>
          <td style="text-align:right">
            Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}
          </td>
        </tr>
      @endforeach
    </table>

    <div class="total">
      <table>
        <tr>
          <td style="text-align:left">Total</td>
          <td style="text-align:right">
            Rp {{ number_format($penjualan->total, 0, ',', '.') }}
          </td>
        </tr>
        <tr>
          <td style="text-align:left">
            Diskon 
            ({{ $penjualan->tipe_diskon == 'persen' 
                ? $penjualan->diskon . '%' 
                : 'Rp ' . number_format($penjualan->diskon, 0, ',', '.') }})
          </td>
          <td style="text-align:right">
            - Rp {{ number_format(
                    $penjualan->tipe_diskon == 'persen'  
                    ? $penjualan->total * ($penjualan->diskon / 100)
                    : $penjualan->diskon
                , 0, ',', '.') }}
          </td>
        </tr>
        <tr>
          <td style="text-align:left">Total Bayar</td>
          <td style="text-align:right">
            Rp {{ number_format($penjualan->bayar, 0, ',', '.') }}
          </td>
        </tr>
        <tr>
          <td style="text-align:left">Tunai</td>
          <td style="text-align:right">
            Rp {{ number_format($penjualan->tunai ?? 0, 0, ',', '.') }}
          </td>
        </tr>
        <tr>
          <td style="text-align:left">Kembalian</td>
          <td style="text-align:right">
            Rp {{ number_format(($penjualan->tunai ?? 0) - $penjualan->bayar, 0, ',', '.') }}
          </td>
        </tr>
      </table>
    </div>

    <div class="footer">
      <p>Terima kasih telah berbelanja!</p>
      <p><small>Barang yang sudah dibeli tidak dapat ditukar kembali</small></p>
    </div>

    <button class="print-btn" onclick="window.print()">🧾 Cetak Struk</button>
  </div>
</body>
</html>
