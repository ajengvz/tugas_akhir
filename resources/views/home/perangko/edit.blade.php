@extends('layouts.master')

@section('content')
<div class="pc-container">
  <div class="pc-content">

    <h4>Edit Perangko</h4>

    <div class="card">
      <div class="card-body">

        <form action="{{ route('perangko.update', $perangko->id_perangko) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- NAMA PERANGKO --}}
        <div class="mb-3">
            <label>Nama Perangko</label>
            <select name="nama_perangko" class="form-control" required>
                <option value="">-- Pilih Perangko --</option>

                <option value="Perangko Flora" {{ $perangko->nama_perangko == 'Perangko Flora' ? 'selected' : '' }}>Perangko Flora</option>

                <option value="Perangko Fauna" {{ $perangko->nama_perangko == 'Perangko Fauna' ? 'selected' : '' }}>Perangko Fauna</option>

                <option value="Perangko Pahlawan" {{ $perangko->nama_perangko == 'Perangko Pahlawan' ? 'selected' : '' }}>Perangko Pahlawan</option>

                <option value="Perangko Budaya" {{ $perangko->nama_perangko == 'Perangko Budaya' ? 'selected' : '' }}>Perangko Budaya</option>

                <option value="Perangko Nasional" {{ $perangko->nama_perangko == 'Perangko Nasional' ? 'selected' : '' }}>Perangko Nasional</option>
            </select>
        </div>

        {{-- GAMBAR --}}
        <div class="mb-3">
            <label>Gambar</label><br>

            @if($perangko->gambar)
                <img src="{{ asset('storage/'.$perangko->gambar) }}" width="80" class="mb-2">
            @endif

            <input type="file" name="gambar" class="form-control">
        </div>

        {{-- HARGA --}}
        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control"
                   value="{{ $perangko->harga }}" required>
        </div>

        {{-- STOK --}}
        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control"
                   value="{{ $perangko->stok }}" required>
        </div>

        <button class="btn btn-success">Update</button>

        </form>

      </div>
    </div>

  </div>
</div>
@endsection