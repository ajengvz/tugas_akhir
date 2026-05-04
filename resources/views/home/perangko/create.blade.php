@extends('layouts.master')
@section('content')

<div class="pc-container">
  <div class="pc-content">

    <h4>Tambah Perangko</h4>

    <div class="card">
      <div class="card-body">

        <form action="{{ route('perangko.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- NAMA PERANGKO --}}
        <div class="mb-3">
            <label>Nama Perangko</label>
            <select name="nama_perangko" class="form-control" required>
                <option value="">-- Pilih Perangko --</option>
                <option value="Perangko Flora">Perangko Flora</option>
                <option value="Perangko Fauna">Perangko Fauna</option>
                <option value="Perangko Pahlawan">Perangko Pahlawan</option>
                <option value="Perangko Budaya">Perangko Budaya</option>
                <option value="Perangko Nasional">Perangko Nasional</option>
            </select>
        </div>

        {{-- GAMBAR --}}
        <div class="mb-3">
            <label>Gambar</label>
            <input type="file" name="gambar" class="form-control">
        </div>

        {{-- HARGA --}}
        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" required>
        </div>

        {{-- STOK --}}
        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control" required>
        </div>

        <button class="btn btn-success">Simpan</button>

        </form>

      </div>
    </div>

  </div>
</div>
@endsection