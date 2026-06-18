@extends('layouts.app')
@section('title','Edit Penduduk')

@section('content')
<div class="card card-elegant p-3">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div class="fw-bold">Edit Penduduk</div>
    <a href="{{ route('penduduks.index') }}" class="btn btn-outline-secondary">Kembali</a>
  </div>

  <form method="POST" action="{{ route('penduduks.update', $penduduk) }}">
    @csrf
    @method('PUT')

    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Nama</label>
        <input name="nama" class="form-control" value="{{ old('nama', $penduduk->nama) }}" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">NIK</label>
        <input name="nik" class="form-control" value="{{ old('nik', $penduduk->nik) }}" required>
      </div>

      <div class="col-md-4">
        <label class="form-label">Jenis Kelamin</label>
        <select name="jenis_kelamin" class="form-select" required>
          <option value="L" {{ old('jenis_kelamin', $penduduk->jenis_kelamin)==='L'?'selected':'' }}>Laki-laki</option>
          <option value="P" {{ old('jenis_kelamin', $penduduk->jenis_kelamin)==='P'?'selected':'' }}>Perempuan</option>
        </select>
      </div>

      <div class="col-md-4">
        <label class="form-label">Hubungan</label>
        <input name="hubungan" class="form-control" value="{{ old('hubungan', $penduduk->hubungan) }}" required>
      </div>

      <div class="col-md-4">
        <label class="form-label">Penyewa</label>
        <select name="penyewa_id" class="form-select" required>
          @foreach($penyewas as $s)
            <option value="{{ $s->id }}" {{ old('penyewa_id', $penduduk->penyewa_id)==$s->id?'selected':'' }}>
              {{ $s->nama }} | Status: {{ $s->status }} | Unit: {{ $s->unit?->kode_unit }}
            </option>
          @endforeach
        </select>
      </div>
    </div>

    <div class="mt-4 d-flex justify-content-end">
      <button class="btn btn-primary" type="submit">Update</button>
    </div>
  </form>
</div>
@endsection
