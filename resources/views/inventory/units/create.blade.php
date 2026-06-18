@extends('layouts.app')
@section('title','Tambah Unit')

@section('content')
<div class="card card-elegant p-3">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <div class="fw-bold">Tambah Unit</div>
      <div class="text-muted small">Isi data unit lalu simpan.</div>
    </div>
    <a href="{{ route('units.index') }}" class="btn btn-outline-secondary">Kembali</a>
  </div>

  <form method="POST" action="{{ route('units.store') }}">
    @csrf

    <div class="row g-3">
      <div class="col-md-4">
        <label class="form-label">Kode Unit</label>
        <input name="kode_unit" class="form-control" value="{{ old('kode_unit') }}" required>
      </div>

      <div class="col-md-4">
        <label class="form-label">Tower</label>
        <input name="tower" class="form-control" value="{{ old('tower') }}" required>
      </div>

      <div class="col-md-4">
        <label class="form-label">Lantai</label>
        <input type="number" name="lantai" class="form-control" value="{{ old('lantai') }}" required>
      </div>

      <div class="col-md-4">
        <label class="form-label">Nomor Unit</label>
        <input name="nomor_unit" class="form-control" value="{{ old('nomor_unit') }}" required>
      </div>

      <div class="col-md-4">
        <label class="form-label">No KWH</label>
        <input name="no_kwh" class="form-control" value="{{ old('no_kwh') }}" required>
      </div>

      <div class="col-md-4">
        <label class="form-label">Harga Sewa</label>
        <input type="number" name="harga_sewa" class="form-control" value="{{ old('harga_sewa') }}" required>
      </div>

      {{-- KONDISI (baik/rusak) --}}
      <div class="col-md-6">
        <label class="form-label">Kondisi Unit</label>
        <select name="kondisi" class="form-select" required>
          <option value="baik" {{ old('kondisi','baik')==='baik' ? 'selected' : '' }}>Baik</option>
          <option value="rusak" {{ old('kondisi')==='rusak' ? 'selected' : '' }}>Rusak</option>
        </select>
        <div class="small text-muted mt-1">
          Jika kondisi <b>rusak</b>, sebaiknya set status unit menjadi <b>maintenance</b>.
        </div>
      </div>

      {{-- STATUS UNIT (kosong/terisi/maintenance) --}}
      <div class="col-md-6">
        <label class="form-label">Status Unit</label>
        <select name="status_unit" class="form-select" required>
          <option value="kosong" {{ old('status_unit','kosong')==='kosong' ? 'selected' : '' }}>Kosong</option>
          <option value="terisi" {{ old('status_unit')==='terisi' ? 'selected' : '' }}>Terisi</option>
          <option value="maintenance" {{ old('status_unit')==='maintenance' ? 'selected' : '' }}>Maintenance</option>
        </select>
        <div class="small text-muted mt-1">
          <b>Maintenance</b> berarti unit tidak boleh diisi penyewa aktif.
        </div>
      </div>
    </div>

    <div class="mt-4 d-flex justify-content-end">
      <button class="btn btn-primary" type="submit">Simpan</button>
    </div>
  </form>
</div>
@endsection
