@extends('layouts.master')

@section('content')
<div class="pc-container">
  <div class="pc-content">

    <h4 class="mb-3">Edit Admin</h4>

    <div class="card">
      <div class="card-body">

        <form action="{{ route('admin.update', $admin->id_admin) }}" method="POST">
          @csrf
          @method('PUT')

          <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" value="{{ $admin->username }}" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" value="{{ $admin->email }}" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Password Baru</label>
            <input type="password" name="password" class="form-control">
            <small class="text-muted">Kosongkan jika tidak ingin mengganti password</small>
          </div>

          <button class="btn btn-primary">Update</button>
          <a href="{{ route('admin.index') }}" class="btn btn-secondary">Kembali</a>

        </form>

      </div>
    </div>

  </div>
</div>
@endsection