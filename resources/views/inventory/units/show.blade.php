@extends('layouts.app')
@section('title','Detail Unit')

@section('content')
<div class="card card-elegant p-3">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div class="fw-bold">Detail Unit</div>
    <a href="{{ route('units.index') }}" class="btn btn-outline-secondary">Kembali</a>
  </div>

  <div class="row g-3">
    <div class="col-md-4"><div class="text-muted small">Kode</div><div class="fw-semibold">{{ $unit->kode_unit }}</div></div>
    <div class="col-md-4"><div class="text-muted small">Tower</div><div class="fw-semibold">{{ $unit->tower }}</div></div>
    <div class="col-md-4"><div class="text-muted small">Lantai</div><div class="fw-semibold">{{ $unit->lantai }}</div></div>
    <div class="col-md-4"><div class="text-muted small">No Unit</div><div class="fw-semibold">{{ $unit->nomor_unit }}</div></div>
    <div class="col-md-4"><div class="text-muted small">No KWH</div><div class="fw-semibold">{{ $unit->no_kwh }}</div></div>
    <div class="col-md-4"><div class="text-muted small">Harga</div><div class="fw-semibold">Rp {{ number_format($unit->harga_sewa,0,',','.') }}</div></div>
  </div>
</div>
@endsection
