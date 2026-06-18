@extends('layouts.app')
@section('title','Tambah Penyewa')

@section('content')
<div class="card card-elegant p-3">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <div class="fw-bold">Tambah Penyewa</div>
      <div class="text-muted small">Penyewa aktif akan membuat unit otomatis menjadi terisi.</div>
    </div>
    <a href="{{ route('penyewas.index') }}" class="btn btn-outline-secondary">Kembali</a>
  </div>

  <form method="POST" action="{{ route('penyewas.store') }}">
    @csrf

    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Nama</label>
        <input name="nama" class="form-control" value="{{ old('nama') }}" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">NIK</label>
        <input name="nik" class="form-control" value="{{ old('nik') }}" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">No HP</label>
        <input name="no_hp" class="form-control" value="{{ old('no_hp') }}">
      </div>

      <div class="col-md-6">
        <label class="form-label">Tanggal Masuk</label>
        <input type="date" name="tanggal_masuk" class="form-control"
               value="{{ old('tanggal_masuk', now()->format('Y-m-d')) }}" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Unit</label>
        <select name="unit_id" class="form-select" required>
          <option value="">-- pilih unit --</option>
          @foreach($units as $u)
            <option value="{{ $u->id }}" {{ old('unit_id')==$u->id?'selected':'' }}>
              {{ $u->kode_unit }}
              | Tower {{ $u->tower }}
              | Kondisi: {{ $u->kondisi }}
              | Status: {{ $u->status_unit }}
            </option>
          @endforeach
        </select>
        <div class="small text-muted mt-1">
          Unit <b>maintenance</b> atau kondisi <b>rusak</b> tidak boleh diisi penyewa aktif.
        </div>
      </div>

      <div class="col-md-6">
        <label class="form-label">Status Penyewa</label>
        <select name="status" class="form-select" required>
          <option value="aktif" {{ old('status','aktif')==='aktif'?'selected':'' }}>Aktif</option>
          <option value="nonaktif" {{ old('status')==='nonaktif'?'selected':'' }}>Nonaktif</option>
        </select>
      </div>

      <div class="col-12">
        <label class="form-label">Alamat Asal</label>
        <textarea name="alamat_asal" class="form-control" rows="2">{{ old('alamat_asal') }}</textarea>
      </div>
    </div>

    <div class="col-md-3">
  <label class="form-label">Jumlah Anggota Keluarga</label>
  <input type="number" name="jumlah_anggota_keluarga" class="form-control"
         value="{{ old('jumlah_anggota_keluarga', $penyewa->jumlah_anggota_keluarga ?? 1) }}"
         min="1" required>
</div>

    <div class="mt-4 d-flex justify-content-end">
      <button class="btn btn-primary" type="submit">Simpan</button>
    </div>
  </form>
</div>
@endsection
