@extends('layouts.master')

@section('content')
<div class="container">

    <h3>Edit Detail Transaksi</h3>

    <form action="{{ url('detail/update/'.$detail->id_detail) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Perangko</label>
            <select name="id_perangko" class="form-control">
                @foreach($perangko as $p)
                    <option value="{{ $p->id_perangko }}"
                        {{ $detail->id_perangko == $p->id_perangko ? 'selected' : '' }}>
                        {{ $p->nama_perangko }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Jumlah</label>
            <input type="number" name="jumlah" class="form-control"
                value="{{ $detail->jumlah }}">
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ url('detail/'.$detail->id_transaksi) }}" class="btn btn-secondary">Kembali</a>

    </form>

</div>
@endsection