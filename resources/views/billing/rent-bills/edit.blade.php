@extends('layouts.app')
@section('title','Edit Tagihan')

@section('content')
<div class="card card-elegant p-3">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <div class="fw-bold">Edit Tagihan</div>
      <div class="text-muted small">{{ $bill->invoice_no }}</div>
    </div>
    <a href="{{ route('rent-bills.index') }}" class="btn btn-outline-secondary">Kembali</a>
  </div>

  <form method="POST" action="{{ route('rent-bills.update', $bill) }}">
    @csrf
    @method('PUT')

    <div class="row g-3">
      <div class="col-md-4">
        <label class="form-label">Jumlah</label>
        <input type="number" name="jumlah" class="form-control" value="{{ old('jumlah', $bill->jumlah) }}" required>
      </div>

      <div class="col-md-4">
        <label class="form-label">Status</label>
        <select name="status" class="form-select" required>
          <option value="belum" {{ old('status',$bill->status)==='belum'?'selected':'' }}>Belum</option>
          <option value="lunas" {{ old('status',$bill->status)==='lunas'?'selected':'' }}>Lunas</option>
        </select>
      </div>

      <div class="col-md-4">
        <label class="form-label">Metode Bayar</label>
        <input name="metode_bayar" class="form-control" value="{{ old('metode_bayar', $bill->metode_bayar) }}">
      </div>

      <div class="col-md-4">
        <label class="form-label">Tanggal Bayar</label>
        <input type="date" name="tanggal_bayar" class="form-control"
               value="{{ old('tanggal_bayar', optional($bill->tanggal_bayar)->format('Y-m-d')) }}">
      </div>
    </div>

    <div class="mt-4 d-flex justify-content-end">
      <button class="btn btn-primary" type="submit">Update</button>
    </div>
  </form>
</div>
@endsection
