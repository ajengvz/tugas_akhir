@extends('layouts.master')

@section('content')
<div class="pc-container">
  <div class="pc-content">

    <h4 class="mb-3">Edit Transaksi</h4>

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

        <form action="{{ route('transaksi.update',$transaksi->id_transaksi) }}" method="POST">
          @csrf
          @method('PUT')

          <div class="mb-3">
              <label class="form-label">Tanggal</label>
              <input type="date" name="tanggal" class="form-control"
                  value="{{ $transaksi->tanggal }}" required>
          </div>

          <div class="mb-3">
              <label class="form-label">Admin</label>
              <select name="id_admin" class="form-control">
                  @foreach($admins as $a)
                      <option value="{{ $a->id_admin }}"
                          {{ $transaksi->id_admin == $a->id_admin ? 'selected' : '' }}>
                          {{ $a->username }}
                      </option>
                  @endforeach
              </select>
          </div>

          <div class="d-flex gap-2">
              <button class="btn btn-primary">Update</button>
              <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Kembali</a>
          </div>

        </form>

      </div>
    </div>

  </div>
</div>
@endsection