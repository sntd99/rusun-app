<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
    .header { margin-bottom: 16px; }
    .title { font-size: 18px; font-weight: bold; }
    .muted { color: #666; }
    table { width:100%; border-collapse: collapse; margin-top: 12px;}
    th, td { border: 1px solid #ddd; padding: 8px; }
    th { background: #f5f5f5; text-align: left; }
    .right { text-align:right; }
  </style>
</head>
<body>
  <div class="header">
    <div class="title">INVOICE SEWA RUSUN</div>
    <div class="muted">No Invoice: <b>{{ $bill->invoice_no }}</b></div>
    <div class="muted">Tanggal Cetak: {{ now()->format('d-m-Y') }}</div>
  </div>

  <table>
    <tr>
      <th width="35%">Penyewa</th>
      <td>{{ $bill->penyewa->nama }} (NIK: {{ $bill->penyewa->nik }})</td>
    </tr>
    <tr>
      <th>Unit</th>
      <td>{{ $bill->unit->kode_unit }} / Tower {{ $bill->unit->tower }} / Lantai {{ $bill->unit->lantai }}</td>
    </tr>
    <tr>
      <th>Periode</th>
      <td>{{ str_pad($bill->bulan,2,'0',STR_PAD_LEFT) }} / {{ $bill->tahun }}</td>
    </tr>
    <tr>
      <th>Status</th>
      <td>{{ strtoupper($bill->status) }}</td>
    </tr>
    <tr>
      <th>Tanggal Bayar</th>
      <td>{{ $bill->tanggal_bayar ? $bill->tanggal_bayar->format('d-m-Y') : '-' }}</td>
    </tr>
  </table>

  <table>
    <thead>
      <tr>
        <th>Deskripsi</th>
        <th class="right">Jumlah</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>Sewa Unit ({{ $bill->unit->kode_unit }})</td>
        <td class="right">Rp {{ number_format($bill->jumlah,0,',','.') }}</td>
      </tr>
      <tr>
        <th class="right">TOTAL</th>
        <th class="right">Rp {{ number_format($bill->jumlah,0,',','.') }}</th>
      </tr>
    </tbody>
  </table>

  <p class="muted" style="margin-top:16px;">
    Invoice ini dibuat oleh sistem Rusun Management.
  </p>
</body>
</html>
