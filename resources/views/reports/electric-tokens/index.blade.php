@extends('layouts.app')
@section('title','Laporan Token Listrik')

@section('content')
<div class="card card-elegant p-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
      <div class="fw-bold">Laporan Token Listrik</div>
      <div class="text-muted small">Generate laporan PDF token listrik berdasarkan bulan, tahun, dan tower.</div>
    </div>
  </div>

  <form method="POST" action="{{ route('reports.electric-tokens.pdf') }}">
    @csrf

    <div class="row g-3">
      <div class="col-md-4">
        <label class="form-label">Bulan</label>
        <select name="bulan" class="form-select" required>
          <option value="">-- pilih bulan --</option>
          @foreach($months as $key => $label)
            <option value="{{ $key }}" {{ old('bulan') == $key ? 'selected' : '' }}>
              {{ $label }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="col-md-4">
        <label class="form-label">Tahun</label>
        <input
          type="number"
          name="tahun"
          class="form-control"
          value="{{ old('tahun', date('Y')) }}"
          min="2000"
          max="2100"
          required
        >
      </div>

      <div class="col-md-4">
        <label class="form-label">Tower (Opsional)</label>
        <select name="tower" class="form-select">
          <option value="">Semua Tower</option>
          @foreach($towers as $tw)
            <option value="{{ $tw }}" {{ old('tower') == $tw ? 'selected' : '' }}>
              {{ $tw }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="col-md-12 d-flex justify-content-end">
        <button class="btn btn-primary" type="submit">
          <i class="bi bi-file-earmark-pdf me-1"></i>
          Generate PDF
        </button>
      </div>
    </div>
  </form>
</div>
@endsection
