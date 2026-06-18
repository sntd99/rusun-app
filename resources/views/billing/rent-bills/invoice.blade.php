<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Invoice {{ $invoiceNumber }}</title>
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111; }
    .muted { color: #666; }
    .box { border: 1px solid #ddd; padding: 12px; border-radius: 6px; }
    .title { font-size: 18px; font-weight: 700; margin: 0; }
    .subtitle { margin: 4px 0 0; }
    table { width: 100%; border-collapse: collapse; }
    th, td { padding: 10px; border-bottom: 1px solid #eee; vertical-align: top; }
    th { text-align: left; background: #f6f8fb; }
    .right { text-align: right; }
    .total { font-size: 14px; font-weight: 700; }
    .footer { margin-top: 16px; font-size: 11px; color: #666; }
    .hr { height: 1px; background: #eee; margin: 12px 0; }
  </style>
</head>
<body>

  {{-- HEADER --}}
  <table>
    <tr>
      <td style="width:65%;">
        <p class="title">INVOICE TAGIHAN SEWA</p>
        <p class="subtitle muted">Sistem Manajemen Rusun Terintegrasi</p>
        <div class="hr"></div>
        <div class="muted">
          <div><b>Nomor Invoice:</b> {{ $invoiceNumber }}</div>
          <div><b>Tanggal Cetak:</b> {{ now()->format('d-m-Y H:i') }} WIB</div>
          <div><b>Periode:</b> {{ str_pad($bill->bulan,2,'0',STR_PAD_LEFT) }}/{{ $bill->tahun }}</div>
        </div>
      </td>
      <td style="width:35%;">
        <div class="box">
          <div style="font-weight:700;">Instansi / Pengelola</div>
          <div class="muted" style="margin-top:6px;">
            UPT Rusunawa Depok<br>
            Kota Depok<br>
            Telp: (021) 000-000<br>
            Email: admin@rusun.local
          </div>
        </div>
      </td>
    </tr>
  </table>

  <div style="height:10px;"></div>

  {{-- INFO PENYEWA --}}
  <div class="box">
    <table>
      <tr>
        <td style="width:50%;">
          <div style="font-weight:700; margin-bottom:6px;">Ditagihkan Kepada</div>
          <div><b>Nama:</b> {{ $bill->penyewa?->nama ?? '-' }}</div>
          <div><b>NIK:</b> {{ $bill->penyewa?->nik ?? '-' }}</div>
          <div><b>No HP:</b> {{ $bill->penyewa?->no_hp ?? '-' }}</div>
        </td>
        <td style="width:50%;">
          <div style="font-weight:700; margin-bottom:6px;">Detail Unit</div>
          <div><b>Kode Unit:</b> {{ $bill->penyewa?->unit?->kode_unit ?? '-' }}</div>
          <div><b>Tower:</b> {{ $bill->penyewa?->unit?->tower ?? '-' }}</div>
          <div><b>Nomor KWH:</b> {{ $bill->penyewa?->unit?->no_kwh ?? '-' }}</div>
        </td>
      </tr>
    </table>
  </div>

  <div style="height:10px;"></div>

  {{-- DETAIL TAGIHAN --}}
  <table>
    <thead>
      <tr>
        <th>Deskripsi</th>
        <th class="right">Jumlah</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>
          <div style="font-weight:700;">Sewa Rusun</div>
          <div class="muted">Periode {{ str_pad($bill->bulan,2,'0',STR_PAD_LEFT) }}/{{ $bill->tahun }}</div>
        </td>
        <td class="right">Rp {{ number_format($bill->jumlah ?? 0, 0, ',', '.') }}</td>
      </tr>

      <tr>
        <td>
          <div style="font-weight:700;">Status Pembayaran</div>
          <div class="muted">
            {{ strtoupper($bill->status ?? '-') }}
            @if(($bill->status ?? '') === 'lunas')
              — dibayar pada {{ $bill->tanggal_bayar ? \Carbon\Carbon::parse($bill->tanggal_bayar)->format('d-m-Y') : '-' }}
            @endif
          </div>
        </td>
        <td class="right">-</td>
      </tr>

      <tr>
        <td class="right total">TOTAL</td>
        <td class="right total">Rp {{ number_format($bill->jumlah ?? 0, 0, ',', '.') }}</td>
      </tr>
    </tbody>
  </table>

  <div class="footer">
    <div><b>Catatan:</b></div>
    <ul style="margin: 6px 0 0 18px;">
      <li>Invoice ini dihasilkan otomatis oleh sistem.</li>
      <li>Simpan invoice ini sebagai bukti pembayaran.</li>
      <li>Jika ada perbedaan data, hubungi pengelola rusun.</li>
    </ul>
  </div>

</body>
</html>
