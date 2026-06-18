@extends('layouts.app')
@section('title','Edit User')

@section('content')
<div class="card card-elegant p-4">
  <div class="fw-bold mb-3">Edit User</div>

  <form method="POST" action="{{ route('users.update', $user) }}">
    @csrf
    @method('PUT')

    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Nama</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Password Baru <span class="text-muted small">(opsional)</span></label>
        <input type="password" name="password" class="form-control">
      </div>

      <div class="col-md-6">
        <label class="form-label">Konfirmasi Password Baru</label>
        <input type="password" name="password_confirmation" class="form-control">
      </div>

      <div class="col-md-6">
        <label class="form-label">Role</label>
        <select name="role_id" class="form-select" required>
          <option value="">-- pilih role --</option>
          @foreach($roles as $role)
            <option value="{{ $role->id }}"
              {{ old('role_id', optional($user->roles->first())->id) == $role->id ? 'selected' : '' }}>
              {{ $role->name }}
            </option>
          @endforeach
        </select>
      </div>
    </div>

    <div class="mt-4 d-flex justify-content-end gap-2">
      <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Kembali</a>
      <button class="btn btn-primary" type="submit">Update</button>
    </div>
  </form>
</div>
@endsection
