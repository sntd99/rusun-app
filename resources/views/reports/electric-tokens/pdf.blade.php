<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Laporan Token Listrik {{ $namaBulan }} {{ $tahun }}</title>
  <style>
    body {
      font-family: DejaVu Sans, sans-serif;
      font-size: 11px;
      color: #111827;
    }

    .header {
      margin-bottom: 16px;
    }

    .header h2 {
      margin: 0 0 6px 0;
      font-size: 18px;
    }

    .muted {
      color: #6b7280;
    }

    .summary {
      margin: 12px 0 16px 0;
      padding: 10px;
      border: 1px solid #d1d5db;
      background: #f9fafb;
    }

    .summary-table {
      width: 100%;
      border-collapse: collapse;
    }

    .summary-table td {
      border: none;
      padding: 4px 6px;
      vertical-align: top;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th, td {
      border: 1px solid #d1d5db;
      padding: 6px;
      vertical-align: top;
    }

    th {
      background: #f3f4f6;
      text-align: left;
    }

    .text-right {
      text-align: right;
    }

    .text-center {
      text-align: center;
    }

    .footer {
      margin-top: 18px;
      font-size: 10px;
      color: #6b7280;
    }
  </style>
</head>
<body>

  <div class="header">
    <h2>Laporan Token Listrik</h2>
    <div class="muted">Periode: {{ $namaBulan }} {{ $tahun }}</div>
    <div class="muted">Tower: {{ $tower ?: 'Semua Tower' }}</div>
  </div>

  <div class="summary">
    <table class="summary-table">
      <tr>
        <td><strong>Total Transaksi:</strong> {{ $totalTransaksi }}</td>
        <td><strong>Total Nominal:</strong> Rp {{ number_format($totalNominal, 0, ',', '.') }}</td>
        <td><strong>Total kWh:</strong> {{ number_format($totalKwh, 0, ',', '.') }}</td>
      </tr>
      <tr>
        <td><strong>VALID:</strong> {{ $totalValid }}</td>
        <td><strong>INVALID:</strong> {{ $totalInvalid }}</td>
        <td><strong>REJECT:</strong> {{ $totalReject }}</td>
      </tr>
    </table>
  </div>

  <table>
    <thead>
      <tr>
        <th width="10%">Tanggal</th>
        <th width="12%">Tower</th>
        <th width="12%">Unit</th>
        <th width="15%">Serial No</th>
        <th width="20%">Token Key</th>
        <th width="10%" class="text-right">Nominal</th>
        <th width="8%" class="text-center">kWh</th>
        <th width="8%" class="text-center">Status</th>
        <th width="15%">User</th>
      </tr>
    </thead>
    <tbody>
      @forelse($tokens as $token)
        <tr>
          <td>{{ optional($token->tanggal_transaksi)->format('d-m-Y') }}</td>
          <td>{{ $token->unit->tower ?? '-' }}</td>
          <td>{{ $token->unit->kode_unit ?? '-' }}</td>
          <td>{{ $token->serial_no ?: '-' }}</td>
          <td>{{ $token->token_key ?: '-' }}</td>
          <td class="text-right">Rp {{ number_format($token->nominal ?? 0, 0, ',', '.') }}</td>
          <td class="text-center">{{ $token->kwh ?? '-' }}</td>
          <td class="text-center">{{ strtoupper($token->status ?? '-') }}</td>
          <td>{{ $token->createdBy->name ?? '-' }}</td>
        </tr>
      @empty
        <tr>
          <td colspan="9" class="text-center">Tidak ada data untuk periode ini.</td>
        </tr>
      @endforelse
    </tbody>
  </table>

  <div class="footer">
    Dicetak pada: {{ now()->format('d-m-Y H:i') }} WIB
  </div>

</body>
</html>
