@extends('layouts.master')

@section('content')
<div class="pc-container">
  <div class="pc-content">

    <!-- 🔥 HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4 class="mb-0">Detail Transaksi</h4>

      <div class="d-flex gap-2">
        <h5 class="mb-0 text-primary">
          Total: Rp {{ number_format($transaksi->total_harga) }}
        </h5>

        <!-- 🔥 STRUK PINDAH KE SINI -->
        <a href="{{ route('transaksi.struk', $transaksi->id_transaksi) }}" 
           class="btn btn-success btn-sm" target="_blank">
           🧾 Struk
        </a>
      </div>
    </div>

    <!-- 🔥 INFO -->
    <div class="row mb-3">
      <div class="col-md-4">
        <div class="card">
          <div class="card-body">
            <h6 class="text-muted">Tanggal</h6>
            <h5>{{ $transaksi->tanggal }}</h5>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card">
          <div class="card-body">
            <h6 class="text-muted">Customer</h6>
            <h5>{{ $transaksi->nama_customer ?? 'Umum' }}</h5>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card">
          <div class="card-body">
            <h6 class="text-muted">Jumlah Item</h6>
            <h5>{{ $transaksi->detail->count() }}</h5>
          </div>
        </div>
      </div>
    </div>

    <!-- 🔥 FORM TAMBAH -->
    <div class="card mb-3">
      <div class="card-body">
        <h5 class="mb-3">Tambah Barang</h5>

        <form action="{{ route('detail.store') }}" method="POST">
          @csrf
          <input type="hidden" name="id_transaksi" value="{{ $transaksi->id_transaksi }}">

          <div class="row">
            <!-- 🔥 DROPDOWN FIX -->
            <div class="col-md-5">
              <select name="id_perangko" class="form-control" required>
                <option value="">-- Pilih Perangko --</option>

                @foreach($perangkos as $p)
                  <option value="{{ $p->id_perangko }}">
                    {{ $p->nama ?? 'Perangko' }} 
                    - Rp {{ number_format($p->harga ?? 0) }} 
                    (stok: {{ $p->stok ?? 0 }})
                  </option>
                @endforeach
              </select>
            </div>

            <div class="col-md-3">
              <input type="number" name="jumlah" class="form-control" placeholder="Jumlah" required>
            </div>

            <div class="col-md-2">
              <button class="btn btn-primary w-100">Tambah</button>
            </div>
          </div>

        </form>
      </div>
    </div>

    <!-- 🔥 TABEL -->
    <div class="card">
      <div class="card-body">
        <h5 class="mb-3">Daftar Barang</h5>

        <div class="table-responsive">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>Perangko</th>
                <th>Jumlah</th>
                <th>Harga</th>
                <th>Subtotal</th>
                <th>Aksi</th>
              </tr>
            </thead>

            <tbody>
              @forelse($transaksi->detail as $d)
              <tr>
                <!-- 🔥 AMAN DARI NULL -->
                <td>{{ $d->perangko->nama ?? 'Data tidak ada' }}</td>

                <td>{{ $d->jumlah }}</td>

                <td>Rp {{ number_format($d->harga_satuan) }}</td>

                <td>Rp {{ number_format($d->subtotal) }}</td>

                <td>
                  <!-- HAPUS -->
                  <form action="{{ route('detail.destroy', $d->id_detail) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm"
                      onclick="return confirm('Hapus item ini?')">
                      Hapus
                    </button>
                  </form>
                </td>
              </tr>

              @empty
              <tr>
                <td colspan="5" class="text-center text-muted">
                  Belum ada data
                </td>
              </tr>
              @endforelse
            </tbody>

          </table>
        </div>

      </div>
    </div>

  </div>
</div>
@endsection