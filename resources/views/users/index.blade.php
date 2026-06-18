@extends('layouts.app')
@section('title','Manajemen User')

@section('content')
<div class="card card-elegant p-3">
  <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <div>
      <div class="fw-bold">Manajemen User</div>
      <div class="text-muted small">Kelola akun dan role pengguna sistem.</div>
    </div>
    <a class="btn btn-primary" href="{{ route('users.create') }}">
      <i class="bi bi-plus-lg me-1"></i> Tambah User
    </a>
  </div>

  <div class="table-responsive">
    <table id="userTable" class="table table-striped table-hover align-middle mb-0 w-100">
      <thead>
        <tr>
          <th>Nama</th>
          <th>Email</th>
          <th>Role</th>
          <th>Last Login</th>
          <th width="160">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($users as $user)
          <tr>
            <td class="fw-semibold">{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>
              @php
                $role = $user->roles->first();
                $slug = $role->slug ?? '-';
                $badge = match($slug) {
                  'super_admin' => 'text-bg-danger',
                  'admin' => 'text-bg-primary',
                  'view_only' => 'text-bg-secondary',
                  default => 'text-bg-dark',
                };
              @endphp
              <span class="badge {{ $badge }}">
                {{ strtoupper(str_replace('_', ' ', $slug)) }}
              </span>
            </td>
            <td>{{ optional($user->last_login_at)->format('d-m-Y H:i') ?? '-' }}</td>
            <td>
              <a class="btn btn-sm btn-outline-primary" href="{{ route('users.edit', $user) }}">Edit</a>

              <form class="d-inline" method="POST" action="{{ route('users.destroy', $user) }}">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-outline-danger"
                        onclick="return confirm('Hapus user ini?')">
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
    $('#userTable').DataTable({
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
