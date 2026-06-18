@extends('layouts.app')
@section('title','Data Penyewa')

@section('content')
<div class="card card-elegant p-3">
  <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <div>
      <div class="fw-bold">Data Penyewa</div>
      <div class="text-muted small">CRUD • Filter tower • Status aktif/nonaktif • Keuangan (Lunas/Tertunggak)</div>
    </div>
    <a class="btn btn-primary" href="{{ route('penyewas.create') }}">
      <i class="bi bi-plus-lg me-1"></i> Tambah
    </a>
  </div>

  {{-- FILTERS --}}
  <div class="row g-2 mb-3">
    <div class="col-md-4">
      <label class="form-label">Filter Tower</label>
      <select id="filterTower" class="form-select">
        <option value="">Semua</option>
        @foreach($towers as $tw)
          <option value="{{ $tw }}" {{ ($tower===$tw)?'selected':'' }}>{{ $tw }}</option>
        @endforeach
      </select>
    </div>

    <div class="col-md-4">
      <label class="form-label">Status Penyewa</label>
      <select id="filterStatus" class="form-select">
        <option value="">Semua</option>
        <option value="aktif" {{ ($status==='aktif')?'selected':'' }}>Aktif</option>
        <option value="nonaktif" {{ ($status==='nonaktif')?'selected':'' }}>Nonaktif</option>
      </select>
    </div>

    <div class="col-md-4">
      <label class="form-label">Status Keuangan</label>
      <select id="filterKeuangan" class="form-select">
        <option value="">Semua</option>
        <option value="lunas" {{ ($keuangan==='lunas')?'selected':'' }}>LUNAS</option>
        <option value="tertunggak" {{ ($keuangan==='tertunggak')?'selected':'' }}>TERTUNGGAK</option>
      </select>
    </div>
  </div>

  <div class="table-responsive">
    <table id="penyewaTable" class="table table-striped table-hover align-middle mb-0 w-100">
      <thead>
        <tr>
          <th>Nama</th>
          <th>NIK</th>
          <th>No HP</th>
          <th>Unit</th>
          <th>Tower</th>
          <th>Tgl Masuk</th>
          <th class="text-center">Anggota</th>
          <th class="text-center">Status</th>
          <th class="text-center">Keuangan</th>
          <th width="160">Aksi</th>
        </tr>
      </thead>

      <tbody>
      @foreach($penyewas as $p)
        @php
          // Badge status aktif/nonaktif
          $badgeStatus = $p->status === 'aktif' ? 'text-bg-success' : 'text-bg-secondary';

          // Status keuangan: prioritas unpaid_bills_count dari controller
          // - kalau ada unpaid_bills_count > 0 => tertunggak
          // - kalau ada accessor status_keuangan => pakai itu
          $unpaid = $p->unpaid_bills_count ?? null;

          if (!is_null($unpaid)) {
            $statusKeu = ($unpaid > 0) ? 'TERTUNGGAK' : 'LUNAS';
          } elseif (isset($p->status_keuangan)) {
            $statusKeu = strtoupper($p->status_keuangan);
          } else {
            $statusKeu = 'LUNAS'; // fallback aman jika controller belum support
          }

          $badgeKeu = $statusKeu === 'LUNAS' ? 'text-bg-success' : 'text-bg-danger';
        @endphp

        <tr>
          <td class="fw-semibold">{{ $p->nama }}</td>
          <td style="white-space:nowrap;">{{ $p->nik }}</td>
          <td style="white-space:nowrap;">{{ $p->no_hp ?? '-' }}</td>
          <td>{{ $p->unit?->kode_unit ?? '-' }}</td>
          <td>{{ $p->unit?->tower ?? '-' }}</td>
          <td style="white-space:nowrap;">{{ optional($p->tanggal_masuk)->format('d-m-Y') }}</td>

          <td class="text-center">
            {{ $p->jumlah_anggota_keluarga ?? 1 }}
          </td>

          <td class="text-center">
            <span class="badge {{ $badgeStatus }}">
              {{ strtoupper($p->status) }}
            </span>
          </td>

          <td class="text-center">
            <span class="badge {{ $badgeKeu }}">
              {{ $statusKeu }}
            </span>

            {{-- kalau controller kirim unpaid_bills_count, tampilkan kecil untuk admin --}}
            @if(!is_null($unpaid) && $unpaid > 0)
              <div class="text-muted small mt-1">{{ $unpaid }} tagihan belum</div>
            @endif
          </td>

          <td>
            <a class="btn btn-sm btn-outline-primary" href="{{ route('penyewas.edit',$p) }}">
              Edit
            </a>

            <form class="d-inline" method="POST" action="{{ route('penyewas.destroy',$p) }}">
              @csrf
              @method('DELETE')
              <button class="btn btn-sm btn-outline-danger"
                      onclick="return confirm('Hapus penyewa ini?')">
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
  $(function () {
    $('#penyewaTable').DataTable({
      dom: "<'row mb-2'<'col-md-6 d-flex flex-wrap gap-2'B><'col-md-6'f>>" +
           "<'row'<'col-12'tr>>" +
           "<'row mt-2'<'col-md-5'i><'col-md-7'p>>",
      buttons: [
        { extend:'copy',  text:'<i class="bi bi-clipboard me-1"></i>Copy', className:'btn btn-outline-secondary btn-sm' },
        { extend:'excel', text:'<i class="bi bi-file-earmark-excel me-1"></i>Excel', className:'btn btn-outline-success btn-sm' },
        { extend:'csv',   text:'<i class="bi bi-filetype-csv me-1"></i>CSV', className:'btn btn-outline-primary btn-sm' },
        { extend:'pdf',   text:'<i class="bi bi-file-earmark-pdf me-1"></i>PDF', className:'btn btn-outline-danger btn-sm' },
        { extend:'print', text:'<i class="bi bi-printer me-1"></i>Cetak', className:'btn btn-outline-dark btn-sm' },
      ],
      pageLength: 10,
      scrollX: true,
      language: {
        search: "Cari:",
        lengthMenu: "Tampilkan _MENU_ data",
        info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
        paginate: { previous: "Sebelum", next: "Berikut" }
      }
    });
  });
</script>
@endpush
