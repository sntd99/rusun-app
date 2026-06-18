@extends('layouts.app')
@section('title','Data Unit')

@section('content')
<div class="card card-elegant p-3">
  <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <div>
      <div class="fw-bold">Data Unit</div>
      <div class="text-muted small">CRUD • Filter Tower • Export</div>
    </div>

    <div class="d-flex gap-2">
      <a class="btn btn-primary" href="{{ route('units.create') }}">
        <i class="bi bi-plus-lg me-1"></i> Tambah
      </a>

      <a class="btn btn-outline-success"
         href="{{ route('units.export', ['tower' => request('tower')]) }}">
        <i class="bi bi-file-earmark-excel me-1"></i> Export Excel (Server)
      </a>
    </div>
  </div>

  <div class="row g-2 mb-3">
    <div class="col-md-4">
      <label class="form-label">Filter Tower</label>
      <select id="filterTower" class="form-select">
        <option value="">Semua</option>
        @foreach($towers as $tw)
          <option value="{{ $tw }}" {{ $tower === $tw ? 'selected' : '' }}>{{ $tw }}</option>
        @endforeach
      </select>
    </div>
  </div>

  <div class="table-responsive">
    <table id="unitsTable" class="table table-striped table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>Kode</th>
          <th>Tower</th>
          <th>Lantai</th>
          <th>No Unit</th>
          <th>No KWH</th>
          <th>Harga Sewa</th>
          <th>Kondisi</th>
          <th>Status</th>
          <th width="140">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($units as $u)
        <tr>
          <td>{{ $u->kode_unit }}</td>
          <td>{{ $u->tower }}</td>
          <td>{{ $u->lantai }}</td>
          <td>{{ $u->nomor_unit }}</td>
          <td>{{ $u->no_kwh }}</td>
          <td>Rp {{ number_format($u->harga_sewa,0,',','.') }}</td>
          <td>
            <span class="badge {{ $u->kondisi === 'baik' ? 'text-bg-success' : 'text-bg-danger' }}">
              {{ strtoupper($u->kondisi) }}
            </span>
          </td>
          <td>
            <span class="badge text-bg-secondary">{{ strtoupper($u->status_unit) }}</span>
          </td>
          <td>
            <a class="btn btn-sm btn-outline-primary" href="{{ route('units.edit',$u) }}">Edit</a>
            <form class="d-inline" method="POST" action="{{ route('units.destroy',$u) }}">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-outline-danger"
                      onclick="return confirm('Yakin hapus unit ini?')">
                Hapus
              </button>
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
  // Init DataTables + export client side
  const dt = $('#unitsTable').DataTable({
    dom: 'Bfrtip',
    buttons: [
      { extend: 'excelHtml5', title: 'Data Unit' },
      { extend: 'pdfHtml5', title: 'Data Unit' },
      { extend: 'print', title: 'Data Unit' }
    ]
  });

  // Filter tower realtime (client side)
  $('#filterTower').on('change', function(){
    const val = $(this).val();

    // opsi 1: reload server (lebih akurat untuk data besar)
    const url = new URL(window.location.href);
    if (val) url.searchParams.set('tower', val);
    else url.searchParams.delete('tower');
    window.location.href = url.toString();
  });
</script>
@endpush
