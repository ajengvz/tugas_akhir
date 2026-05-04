@extends('layouts.master')

@section('content')
<div class="pc-container">
  <div class="pc-content">

    <h4 class="mb-3">Tambah Transaksi</h4>

    @if($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach($errors->all() as $e)
            <li>{{ $e }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="card">
      <div class="card-body">

        <form action="{{ route('transaksi.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Admin</label>
            <select name="id_admin" class="form-control" required>
                <option value="">-- Pilih Admin --</option>
                @foreach($admins as $a)
                    <option value="{{ $a->id_admin }}">
                        {{ $a->username }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
    <label>Nama Customer</label>
    <input type="text" name="nama_customer" class="form-control">
</div>

        <div class="d-flex gap-2">
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Kembali</a>
        </div>

        </form>

      </div>
    </div>

  </div>
</div>
@endsection