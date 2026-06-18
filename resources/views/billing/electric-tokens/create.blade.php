@extends('layouts.app')
@section('title','Tambah Token Listrik')

@section('content')
<div class="card card-elegant p-3">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div class="fw-bold">Tambah Token Listrik</div>
    <a href="{{ route('electric-tokens.index') }}" class="btn btn-outline-secondary">Kembali</a>
  </div>

  <form method="POST" action="{{ route('electric-tokens.store') }}">
    @csrf

    <div class="row g-3">
      <div class="col-md-4">
        <label class="form-label">Tanggal Transaksi</label>
        <input type="date" name="tanggal_transaksi" class="form-control"
               value="{{ old('tanggal_transaksi', now()->format('Y-m-d')) }}" required>
      </div>

      <div class="col-md-8">
        <label class="form-label">Unit</label>
        <select name="unit_id" class="form-select" required>
          <option value="">-- pilih unit --</option>
          @foreach($units as $u)
            <option value="{{ $u->id }}" {{ old('unit_id')==$u->id?'selected':'' }}>
              {{ $u->kode_unit }} | Tower {{ $u->tower }} | KWH: {{ $u->no_kwh }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="col-md-4">
        <label class="form-label">Nominal</label>
        <input type="number" name="nominal" class="form-control" value="{{ old('nominal', 50000) }}" required>
      </div>

      <div class="col-md-4">
        <label class="form-label">Kwh</label>
        <input type="number" name="kwh" class="form-control" value="{{ old('kwh') }}">
      </div>

      <div class="col-md-4">
        <label class="form-label">Status</label>
        <select name="status" class="form-select" required>
          <option value="valid" {{ old('status','valid')==='valid'?'selected':'' }}>VALID</option>
          <option value="invalid" {{ old('status')==='invalid'?'selected':'' }}>INVALID</option>
          <option value="reject" {{ old('status')==='reject'?'selected':'' }}>REJECT</option>
        </select>
      </div>

      <div class="col-md-6">
        <label class="form-label">Serial No</label>
        <input name="serial_no" class="form-control" value="{{ old('serial_no') }}" placeholder="contoh: 47000059452">
      </div>

      <div class="col-md-6">
        <label class="form-label">Nama Pembeli</label>
        <input name="nama_pembeli" class="form-control" value="{{ old('nama_pembeli') }}" placeholder="contoh: Asep Suhendar">
      </div>

      <div class="col-12">
        <label class="form-label">Token Key</label>
        <input name="token_key" class="form-control" value="{{ old('token_key') }}" placeholder="contoh: 1857 4329 2508 1178 0554">
      </div>
    </div>

    <div class="mt-4 d-flex justify-content-end">
      <button class="btn btn-primary" type="submit">Simpan</button>
    </div>
  </form>
</div>
@endsection
