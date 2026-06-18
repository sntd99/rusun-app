@extends('layouts.app')
@section('title','Buat Tagihan Sewa')

@section('content')
<div class="card card-elegant p-3">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div class="fw-bold">Buat Tagihan Sewa</div>
    <a href="{{ route('rent-bills.index') }}" class="btn btn-outline-secondary">Kembali</a>
  </div>

  <form method="POST" action="{{ route('rent-bills.store') }}">
    @csrf

    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Penyewa (Aktif)</label>
        <select name="penyewa_id" class="form-select" required>
          <option value="">-- pilih penyewa --</option>
          @foreach($penyewas as $p)
            <option value="{{ $p->id }}" {{ old('penyewa_id')==$p->id?'selected':'' }}>
              {{ $p->nama }} - Unit: {{ $p->unit?->kode_unit }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="col-md-3">
        <label class="form-label">Bulan</label>
        <input type="number" name="bulan" class="form-control" min="1" max="12" value="{{ old('bulan', now()->month) }}" required>
      </div>

      <div class="col-md-3">
        <label class="form-label">Tahun</label>
        <input type="number" name="tahun" class="form-control" min="2000" max="2100" value="{{ old('tahun', now()->year) }}" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Jumlah</label>
        <input type="number" name="jumlah" class="form-control" value="{{ old('jumlah') }}" required>
      </div>
    </div>

    <div class="mt-4 d-flex justify-content-end">
      <button class="btn btn-primary" type="submit">Simpan</button>
    </div>
  </form>
</div>
@endsection
