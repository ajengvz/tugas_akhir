@extends('layouts.master')

@section('content')
<div class="pc-container">
  <div class="pc-content">

    <h4 class="mb-3">Tambah Admin</h4>

    <div class="card">
      <div class="card-body">

        <form action="{{ route('admin.store') }}" method="POST">
          @csrf

          <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>

          <button class="btn btn-success">Simpan</button>
          <a href="{{ route('admin.index') }}" class="btn btn-secondary">Kembali</a>

        </form>

      </div>
    </div>

  </div>
</div>
@endsection