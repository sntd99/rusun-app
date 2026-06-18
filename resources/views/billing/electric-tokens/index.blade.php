@extends('layouts.app')
@section('title','Token Listrik')

@section('content')
<div class="card card-elegant p-3">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
      <div class="fw-bold">Token Listrik</div>
      <div class="text-muted small">Pencatatan transaksi token listrik per unit.</div>
    </div>
    <a href="{{ route('electric-tokens.create') }}" class="btn btn-primary">
      <i class="bi bi-plus-lg me-1"></i> Tambah
    </a>
  </div>

  <form method="GET" class="row g-2 align-items-end mb-3">
    <div class="col-md-2">
      <label class="form-label">Tower</label>
      <select name="tower" class="form-select">
        <option value="">Semua</option>
        @foreach($towers as $tw)
          <option value="{{ $tw }}" {{ ($tower==$tw)?'selected':'' }}>{{ $tw }}</option>
        @endforeach
      </select>
    </div>

    <div class="col-md-3">
      <label class="form-label">Unit</label>
      <select name="unit_id" class="form-select">
        <option value="">Semua</option>
        @foreach($units as $u)
          <option value="{{ $u->id }}" {{ ((string)$unitId===(string)$u->id)?'selected':'' }}>
            {{ $u->kode_unit }} | Tower {{ $u->tower }}
          </option>
        @endforeach
      </select>
    </div>

    <div class="col-md-2">
      <label class="form-label">Bulan</label>
      <select name="month" class="form-select">
        <option value="">Semua</option>
        @for($m=1;$m<=12;$m++)
          <option value="{{ $m }}" {{ ((string)$month===(string)$m)?'selected':'' }}>
            {{ str_pad($m,2,'0',STR_PAD_LEFT) }}
          </option>
        @endfor
      </select>
    </div>

    <div class="col-md-2">
      <label class="form-label">Tahun</label>
      <input type="number" name="year" class="form-control" value="{{ $year }}" placeholder="2026">
    </div>

    <div class="col-md-2">
      <label class="form-label">Status</label>
      <select name="status" class="form-select">
        <option value="">Semua</option>
        <option value="valid" {{ $status==='valid'?'selected':'' }}>VALID</option>
        <option value="invalid" {{ $status==='invalid'?'selected':'' }}>INVALID</option>
        <option value="reject" {{ $status==='reject'?'selected':'' }}>REJECT</option>
      </select>
    </div>

    <div class="col-md-1 d-grid">
      <button class="btn btn-outline-primary" type="submit">Filter</button>
    </div>

    <div class="col-md-1 d-grid">
      <a class="btn btn-outline-secondary" href="{{ route('electric-tokens.index') }}">Reset</a>
    </div>
  </form>

  <div class="table-responsive">
    <table id="tokenTable" class="table table-hover table-striped align-middle mb-0 w-100">
      <thead>
        <tr>
          <th width="90">Aksi</th>
          <th>Tanggal</th>
          <th>Unit</th>
          <th>SerialNo</th>
          <th>TokenKey</th>
          <th class="text-end">Nominal</th>
          <th class="text-end">Kwh</th>
          <th>Date Created</th>
          <th>User Created</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
      @foreach($tokens as $t)
        <tr>
          <td>
            <a class="btn btn-sm btn-primary" href="{{ route('electric-tokens.edit',$t) }}">
              <i class="bi bi-pencil"></i>
            </a>
            <form class="d-inline" method="POST" action="{{ route('electric-tokens.destroy',$t) }}">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus data token ini?')">
                <i class="bi bi-trash"></i>
              </button>
            </form>
          </td>

          <td>{{ optional($t->tanggal_transaksi)->format('d/m/Y') }}</td>
          <td>{{ $t->unit?->kode_unit }} ({{ $t->unit?->tower }})</td>
          <td>{{ $t->serial_no ?? '-' }}</td>
          <td style="white-space:nowrap;">{{ $t->token_key ?? '-' }}</td>
          <td class="text-end">Rp {{ number_format($t->nominal ?? 0,0,',','.') }}</td>
          <td class="text-end">{{ $t->kwh ?? '-' }}</td>
          <td>{{ optional($t->created_at)->format('d/m/Y H:i') }}</td>
          <td>{{ $t->createdBy?->name ?? '-' }}</td>
          <td>
            @php
              $badge = match($t->status){
                'valid' => 'bg-success',
                'invalid' => 'bg-secondary',
                'reject' => 'bg-danger',
                default => 'bg-light text-dark'
              };
            @endphp
            <span class="badge {{ $badge }}">{{ strtoupper($t->status) }}</span>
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
    $('#tokenTable').DataTable({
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
      scrollX: true
    });
  });
</script>
@endpush
