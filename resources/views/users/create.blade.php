@extends('layouts.app')
@section('title','Tambah User')

@section('content')
<div class="card card-elegant p-4">
  <div class="fw-bold mb-3">Tambah User</div>

  <form method="POST" action="{{ route('users.store') }}">
    @csrf

    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Nama</label>
        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Konfirmasi Password</label>
        <input type="password" name="password_confirmation" class="form-control" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Role</label>
        <select name="role_id" class="form-select" required>
          <option value="">-- pilih role --</option>
          @foreach($roles as $role)
            <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
              {{ $role->name }}
            </option>
          @endforeach
        </select>
      </div>
    </div>

    <div class="mt-4 d-flex justify-content-end gap-2">
      <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Kembali</a>
      <button class="btn btn-primary" type="submit">Simpan</button>
    </div>
  </form>
</div>
@endsection
