@extends('layouts.app')
@section('title','Laporan Bulanan')

@section('content')
<div class="card card-elegant p-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
      <div class="fw-bold">Laporan Tagihan Bulanan</div>
      <div class="text-muted small">Generate laporan PDF berdasarkan bulan dan tahun.</div>
    </div>
  </div>

  <form method="POST" action="{{ route('reports.monthly.pdf') }}">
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

      <div class="col-md-4 d-flex align-items-end">
        <button class="btn btn-primary w-100" type="submit">
          <i class="bi bi-file-earmark-pdf me-1"></i>
          Generate PDF
        </button>
      </div>
    </div>
  </form>
</div>
@endsection
