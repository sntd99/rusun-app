@extends('layouts.app')
@section('title','Edit Penyewa')

@section('content')
<div class="card card-elegant p-3">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <div class="fw-bold">Edit Penyewa</div>
      <div class="text-muted small">{{ $penyewa->nama }} ({{ $penyewa->nik }})</div>
    </div>
    <a href="{{ route('penyewas.index') }}" class="btn btn-outline-secondary">Kembali</a>
  </div>

  <form method="POST" action="{{ route('penyewas.update', $penyewa) }}">
    @csrf
    @method('PUT')

    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Nama</label>
        <input name="nama" class="form-control" value="{{ old('nama', $penyewa->nama) }}" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">NIK</label>
        <input name="nik" class="form-control" value="{{ old('nik', $penyewa->nik) }}" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">No HP</label>
        <input name="no_hp" class="form-control" value="{{ old('no_hp', $penyewa->no_hp) }}">
      </div>

      <div class="col-md-6">
        <label class="form-label">Tanggal Masuk</label>
        <input type="date" name="tanggal_masuk" class="form-control"
               value="{{ old('tanggal_masuk', optional($penyewa->tanggal_masuk)->format('Y-m-d')) }}" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Unit</label>
        <select name="unit_id" class="form-select" required>
          @foreach($units as $u)
            <option value="{{ $u->id }}" {{ old('unit_id', $penyewa->unit_id)==$u->id?'selected':'' }}>
              {{ $u->kode_unit }}
              | Tower {{ $u->tower }}
              | Kondisi: {{ $u->kondisi }}
              | Status: {{ $u->status_unit }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="col-md-6">
        <label class="form-label">Status Penyewa</label>
        <select name="status" class="form-select" required>
          <option value="aktif" {{ old('status',$penyewa->status)==='aktif'?'selected':'' }}>Aktif</option>
          <option value="nonaktif" {{ old('status',$penyewa->status)==='nonaktif'?'selected':'' }}>Nonaktif</option>
        </select>
        <div class="small text-muted mt-1">
          Jika status jadi <b>nonaktif</b>, unit bisa otomatis berubah ke <b>kosong</b> (jika tidak ada penyewa aktif lain).
        </div>
      </div>

      <div class="col-12">
        <label class="form-label">Alamat Asal</label>
        <textarea name="alamat_asal" class="form-control" rows="2">{{ old('alamat_asal', $penyewa->alamat_asal) }}</textarea>
      </div>
    </div>

    <div class="col-md-3">
  <label class="form-label">Jumlah Anggota Keluarga</label>
  <input type="number" name="jumlah_anggota_keluarga" class="form-control"
         value="{{ old('jumlah_anggota_keluarga', $penyewa->jumlah_anggota_keluarga ?? 1) }}"
         min="1" required>
</div>

    <div class="mt-4 d-flex justify-content-end">
      <button class="btn btn-primary" type="submit">Update</button>
    </div>
  </form>
</div>
@endsection
