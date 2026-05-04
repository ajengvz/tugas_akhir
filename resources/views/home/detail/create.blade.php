@extends('layouts.master')

@section('content')
<div class="container">

    <h3>Tambah Detail Transaksi</h3>

    <form action="{{ url('detail/store') }}" method="POST">
        @csrf

        <input type="hidden" name="id_transaksi" value="{{ $transaksi->id_transaksi }}">

        <div class="mb-3">
            <label>Perangko</label>
            <select name="id_perangko" class="form-control" required>
                <option value="">-- Pilih Perangko --</option>
                @foreach($perangko as $p)
                    <option value="{{ $p->id_perangko }}">
                        {{ $p->nama_perangko }} (Stok: {{ $p->stok }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Jumlah</label>
            <input type="number" name="jumlah" class="form-control" required>
        </div>

        <button class="btn btn-success">Simpan</button>
        <a href="{{ url('detail/'.$transaksi->id_transaksi) }}" class="btn btn-secondary">Kembali</a>

    </form>

</div>
@endsection