<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Laporan Bulanan {{ $namaBulan }} {{ $tahun }}</title>
  <style>
    body {
      font-family: DejaVu Sans, sans-serif;
      font-size: 12px;
      color: #111827;
    }

    .header {
      margin-bottom: 18px;
    }

    .header h2 {
      margin: 0 0 6px 0;
      font-size: 20px;
    }

    .muted {
      color: #6b7280;
    }

    .summary {
      margin: 14px 0 18px 0;
      padding: 12px;
      border: 1px solid #d1d5db;
      background: #f9fafb;
    }

    .summary div {
      margin-bottom: 4px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th, td {
      border: 1px solid #d1d5db;
      padding: 8px;
      vertical-align: top;
    }

    th {
      background: #f3f4f6;
      text-align: left;
    }

    .text-right {
      text-align: right;
    }

    .footer {
      margin-top: 18px;
      font-size: 11px;
      color: #6b7280;
    }
  </style>
</head>
<body>

  <div class="header">
    <h2>Laporan Tagihan Rusun</h2>
    <div class="muted">Periode: {{ $namaBulan }} {{ $tahun }}</div>
  </div>

  <div class="summary">
    <div><strong>Total Tagihan:</strong> Rp {{ number_format($totalTagihan, 0, ',', '.') }}</div>
    <div><strong>Total Lunas:</strong> Rp {{ number_format($totalLunas, 0, ',', '.') }}</div>
    <div><strong>Total Belum Bayar:</strong> Rp {{ number_format($totalBelum, 0, ',', '.') }}</div>
  </div>

  <table>
    <thead>
      <tr>
        <th width="20%">Unit</th>
        <th width="30%">Penyewa</th>
        <th width="15%">Periode</th>
        <th width="15%">Status</th>
        <th width="20%" class="text-right">Jumlah</th>
      </tr>
    </thead>
    <tbody>
      @forelse($bills as $bill)
        <tr>
          <td>{{ $bill->penyewa->unit->kode_unit ?? '-' }}</td>
          <td>{{ $bill->penyewa->nama ?? '-' }}</td>
          <td>{{ str_pad((string)$bill->bulan, 2, '0', STR_PAD_LEFT) }}/{{ $bill->tahun }}</td>
          <td>{{ strtoupper($bill->status) }}</td>
          <td class="text-right">Rp {{ number_format($bill->jumlah, 0, ',', '.') }}</td>
        </tr>
      @empty
        <tr>
          <td colspan="5" style="text-align:center;">Tidak ada data untuk periode ini.</td>
        </tr>
      @endforelse
    </tbody>
  </table>

  <div class="footer">
    Dicetak pada: {{ now()->format('d-m-Y H:i') }} WIB
  </div>

</body>
</html>
