@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">

  {{-- HEADER --}}
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
      <h4 class="fw-bold mb-1">Dashboard Analytics</h4>
      <div class="text-muted small">Ringkasan operasional Rusun Management</div>
    </div>
    <div class="text-muted small">
      Tahun Analitik: <span class="fw-semibold">{{ $year }}</span>
    </div>
  </div>

  {{-- KPI UTAMA --}}
  <div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
      <div class="card card-elegant p-3 h-100 dashboard-kpi">
        <div class="kpi-label">Total Unit</div>
        <div class="kpi-value">{{ $totalUnit }}</div>
        <div class="kpi-sub">Seluruh unit terdaftar</div>
      </div>
    </div>

    <div class="col-6 col-lg-3">
      <div class="card card-elegant p-3 h-100 dashboard-kpi">
        <div class="kpi-label">Unit Terisi</div>
        <div class="kpi-value">{{ $unitTerisi }}</div>
        <div class="kpi-sub">
          {{ $totalUnit > 0 ? round(($unitTerisi / $totalUnit) * 100, 1) : 0 }}% okupansi
        </div>
      </div>
    </div>

    <div class="col-6 col-lg-3">
      <div class="card card-elegant p-3 h-100 dashboard-kpi">
        <div class="kpi-label">Unit Kosong</div>
        <div class="kpi-value">{{ $unitKosong }}</div>
        <div class="kpi-sub">Siap ditempati</div>
      </div>
    </div>

    <div class="col-6 col-lg-3">
      <div class="card card-elegant p-3 h-100 dashboard-kpi">
        <div class="kpi-label">Tagihan Bulan Ini</div>
        <div class="kpi-value fs-4">
          Rp {{ number_format($totalTagihanBulanIni ?? 0, 0, ',', '.') }}
        </div>
        <div class="kpi-sub">Periode berjalan</div>
      </div>
    </div>
  </div>

  {{-- CHARTS ROW 1 --}}
  <div class="row g-3 mb-4">
    <div class="col-12 col-xl-8">
      <div class="card card-elegant p-3 h-100">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div>
            <div class="fw-bold">Pembayaran Lunas per Bulan</div>
            <div class="text-muted small">Grafik pembayaran tahun {{ $year }}</div>
          </div>

          <form method="GET" action="{{ route('dashboard') }}">
            <select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
              @foreach($yearOptions as $y)
                <option value="{{ $y }}" {{ (int)$year === (int)$y ? 'selected' : '' }}>
                  {{ $y }}
                </option>
              @endforeach
            </select>
          </form>
        </div>

        <div style="height: 320px;">
          <canvas id="chartPayments"></canvas>
        </div>
      </div>
    </div>

    <div class="col-12 col-xl-4">
      <div class="card card-elegant p-3 h-100">
        <div class="fw-bold mb-1">Status Unit</div>
        <div class="text-muted small mb-3">Distribusi status unit saat ini</div>

        <div style="height: 320px;">
          <canvas id="chartUnitPie"></canvas>
        </div>
      </div>
    </div>
  </div>

  {{-- CHARTS ROW 2 --}}
  <div class="row g-3 mb-4">
    <div class="col-12 col-xl-8">
      <div class="card card-elegant p-3 h-100">
        <div class="fw-bold mb-1">Unit Terisi per Tower</div>
        <div class="text-muted small mb-3">Distribusi okupansi berdasarkan tower</div>

        <div style="height: 300px;">
          <canvas id="chartTower"></canvas>
        </div>
      </div>
    </div>

    <div class="col-12 col-xl-4">
      <div class="card card-elegant p-3 h-100">
        <div class="fw-bold mb-3">Ringkasan Operasional</div>

        <div class="dashboard-mini-stat">
          <span>Total Penyewa</span>
          <strong>{{ $totalPenyewa }}</strong>
        </div>

        <div class="dashboard-mini-stat">
          <span>Penyewa Aktif</span>
          <strong>{{ $penyewaAktif }}</strong>
        </div>

        <div class="dashboard-mini-stat">
          <span>Total Penduduk</span>
          <strong>{{ $totalPenduduk }}</strong>
        </div>

        <div class="dashboard-mini-stat">
          <span>Penduduk Aktif</span>
          <strong>{{ $pendudukAktif }}</strong>
        </div>

        <div class="dashboard-mini-stat">
          <span>Total Penghuni</span>
          <strong>{{ $totalPenghuni }}</strong>
        </div>

        <div class="dashboard-mini-stat">
          <span>Unit Maintenance</span>
          <strong>{{ $unitMaintenance }}</strong>
        </div>
      </div>
    </div>
  </div>

  {{-- PEOPLE SUMMARY --}}
  <div class="row g-3">
    <div class="col-12">
      <div class="card card-elegant p-3">
        <div class="fw-bold mb-3">Statistik Penghuni</div>

        <div class="row g-3">
          <div class="col-6 col-lg-3">
            <div class="dashboard-summary-box">
              <div class="summary-label">Total Penyewa</div>
              <div class="summary-value">{{ $totalPenyewa }}</div>
            </div>
          </div>

          <div class="col-6 col-lg-3">
            <div class="dashboard-summary-box">
              <div class="summary-label">Penyewa Aktif</div>
              <div class="summary-value">{{ $penyewaAktif }}</div>
            </div>
          </div>

          <div class="col-6 col-lg-3">
            <div class="dashboard-summary-box">
              <div class="summary-label">Total Penduduk</div>
              <div class="summary-value">{{ $totalPenduduk }}</div>
            </div>
          </div>

          <div class="col-6 col-lg-3">
            <div class="dashboard-summary-box">
              <div class="summary-label">Penduduk Aktif</div>
              <div class="summary-value">{{ $pendudukAktif }}</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>
@endsection

@push('scripts')
<script>
  new Chart(document.getElementById('chartPayments'), {
    type: 'line',
    data: {
      labels: ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'],
      datasets: [{
        label: 'Total Lunas',
        data: @json($payments),
        tension: 0.35,
        fill: true
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false
    }
  });

  new Chart(document.getElementById('chartUnitPie'), {
    type: 'doughnut',
    data: {
      labels: ['Terisi','Kosong','Maintenance'],
      datasets: [{
        data: [{{ $unitTerisi }}, {{ $unitKosong }}, {{ $unitMaintenance }}]
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      cutout: '62%'
    }
  });

  const towerLabels = @json($byTower->pluck('tower'));
  const towerData   = @json($byTower->pluck('terisi'));

  new Chart(document.getElementById('chartTower'), {
    type: 'bar',
    data: {
      labels: towerLabels,
      datasets: [{
        label: 'Unit Terisi',
        data: towerData
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false
    }
  });
</script>
@endpush
