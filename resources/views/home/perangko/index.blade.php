@extends('layouts.master')

@section('content')
<div class="pc-container">
  <div class="pc-content">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Penggolaan Data Perangko</h4>
        <a href="{{ route('perangko.create') }}" class="btn btn-primary">
            + Tambah Perangko
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
      <div class="card-body">
        <div class="table-responsive">

          <table class="table table-hover">
            <thead>
              <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Gambar</th>
                <th>Harga</th>
                <th>Stok</th>
                <th class="text-center">Aksi</th>
              </tr>
            </thead>

            <tbody>
              @foreach($perangkos as $i => $p)
              <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $p->nama_perangko }}</td>
                <td>
                  @if($p->gambar)
                    <img src="{{ asset('storage/'.$p->gambar) }}" width="70">
                  @else
                    -
                  @endif
                </td>
                <td>Rp {{ number_format($p->harga) }}</td>
                <td>{{ $p->stok }}</td>
                <td class="text-center">

                  <a href="{{ route('perangko.edit', $p->id_perangko) }}"
                     class="btn btn-warning btn-sm">
                    Edit
                  </a>

                  <form action="{{ route('perangko.destroy', $p->id_perangko) }}"
                        method="POST"
                        style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm"
                            onclick="return confirm('Yakin hapus?')">
                      Hapus
                    </button>
                  </form>

                </td>
              </tr>
              @endforeach
            </tbody>

          </table>

        </div>
      </div>
    </div>

  </div>
</div>
@endsection