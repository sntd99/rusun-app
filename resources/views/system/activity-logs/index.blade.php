@extends('layouts.app')
@section('title','Audit Log Viewer')

@section('content')
<div class="card card-elegant p-3">
  <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <div>
      <div class="fw-bold">Audit Log Viewer</div>
      <div class="text-muted small">Riwayat aktivitas user dalam sistem.</div>
    </div>
  </div>

  {{-- FILTERS --}}
  <div class="row g-2 mb-3">
    <div class="col-md-4">
      <label class="form-label">Filter User</label>
      <select id="filterUser" class="form-select">
        <option value="">Semua User</option>
        @foreach($users as $u)
          <option value="{{ $u->id }}" {{ (string)$userId === (string)$u->id ? 'selected' : '' }}>
            {{ $u->name }} ({{ $u->email }})
          </option>
        @endforeach
      </select>
    </div>

    <div class="col-md-4">
      <label class="form-label">Filter Action</label>
      <select id="filterAction" class="form-select">
        <option value="">Semua Action</option>
        @foreach($actions as $act)
          <option value="{{ $act }}" {{ $action === $act ? 'selected' : '' }}>
            {{ strtoupper($act) }}
          </option>
        @endforeach
      </select>
    </div>

    <div class="col-md-4">
      <label class="form-label">Filter Tanggal</label>
      <input type="date" id="filterDate" class="form-control" value="{{ $date }}">
    </div>
  </div>

  <div class="table-responsive">
    <table id="activityLogTable" class="table table-striped table-hover align-middle mb-0 w-100">
      <thead>
        <tr>
          <th>Waktu</th>
          <th>User</th>
          <th>Action</th>
          <th>Deskripsi</th>
          <th>Subject</th>
          <th>IP</th>
          <th>User Agent</th>
        </tr>
      </thead>
      <tbody>
        @foreach($logs as $log)
          @php
            $badge = match($log->action) {
              'login'  => 'text-bg-success',
              'create' => 'text-bg-primary',
              'update' => 'text-bg-warning',
              'delete' => 'text-bg-danger',
              default  => 'text-bg-secondary',
            };
          @endphp

          <tr>
            <td style="white-space: nowrap;">
              {{ optional($log->created_at)->format('d-m-Y H:i:s') }}
            </td>
            <td>
              <div class="fw-semibold">{{ $log->user?->name ?? '-' }}</div>
              <div class="text-muted small">{{ $log->user?->email ?? '-' }}</div>
            </td>
            <td>
              <span class="badge {{ $badge }}">{{ strtoupper($log->action) }}</span>
            </td>
            <td>{{ $log->description ?? '-' }}</td>
            <td>
              <div>{{ class_basename($log->subject_type ?? '-') }}</div>
              <div class="text-muted small">ID: {{ $log->subject_id ?? '-' }}</div>
            </td>
            <td>{{ $log->ip_address ?? '-' }}</td>
            <td style="max-width: 260px; white-space: normal; word-break: break-word;">
              {{ $log->user_agent ?? '-' }}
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
    $('#activityLogTable').DataTable({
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

    function applyFilters() {
      const url = new URL(window.location.href);

      const userId = $('#filterUser').val();
      const action = $('#filterAction').val();
      const date   = $('#filterDate').val();

      if (userId) url.searchParams.set('user_id', userId); else url.searchParams.delete('user_id');
      if (action) url.searchParams.set('action', action); else url.searchParams.delete('action');
      if (date)   url.searchParams.set('date', date); else url.searchParams.delete('date');

      window.location.href = url.toString();
    }

    $('#filterUser').on('change', applyFilters);
    $('#filterAction').on('change', applyFilters);
    $('#filterDate').on('change', applyFilters);
  });
</script>
@endpush
