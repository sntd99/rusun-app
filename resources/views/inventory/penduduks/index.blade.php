@extends('layouts.app')
@section('title','Data Penduduk')

@section('content')
<div class="card card-elegant p-3">
  <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <div>
      <div class="fw-bold">Data Penduduk</div>
      <div class="text-muted small">Penduduk terhubung ke penyewa & unit.</div>
    </div>
    <a class="btn btn-primary" href="{{ route('penduduks.create') }}">
      <i class="bi bi-plus-lg me-1"></i> Tambah
    </a>
  </div>

  <div class="row g-2 mb-3">
    <div class="col-md-4">
      <label class="form-label">Filter Status Penyewa</label>
      <select id="filterStatus" class="form-select">
        <option value="" {{ $statusPenyewa===''?'selected':'' }}>Semua</option>
        <option value="aktif" {{ $statusPenyewa==='aktif'?'selected':'' }}>Aktif</option>
        <option value="nonaktif" {{ $statusPenyewa==='nonaktif'?'selected':'' }}>Nonaktif</option>
      </select>
    </div>
  </div>

  <div class="table-responsive">
    <table id="pendudukTable" class="table table-striped table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>Nama</th>
          <th>NIK</th>
          <th>JK</th>
          <th>Hubungan</th>
          <th>Penyewa</th>
          <th>Unit</th>
          <th>Tower</th>
          <th width="150">Aksi</th>
        </tr>
      </thead>
      <tbody>
      @foreach($penduduks as $p)
        <tr>
          <td>{{ $p->nama }}</td>
          <td>{{ $p->nik }}</td>
          <td>{{ $p->jenis_kelamin }}</td>
          <td>{{ $p->hubungan }}</td>
          <td>{{ $p->penyewa?->nama }}</td>
          <td>{{ $p->penyewa?->unit?->kode_unit }}</td>
          <td>{{ $p->penyewa?->unit?->tower }}</td>
          <td>
            <a class="btn btn-sm btn-outline-primary" href="{{ route('penduduks.edit',$p) }}">Edit</a>
            <form class="d-inline" method="POST" action="{{ route('penduduks.destroy',$p) }}">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus penduduk ini?')">Hapus</button>
            </form>
          </td>
        </tr>
      @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection

@push('scripts')
<script>
  $('#pendudukTable').DataTable();

  $('#filterStatus').on('change', function(){
    const url = new URL(window.location.href);
    const v = $(this).val();
    if (v) url.searchParams.set('status', v);
    else url.searchParams.delete('status');
    window.location.href = url.toString();
  });
</script>
@endpush
