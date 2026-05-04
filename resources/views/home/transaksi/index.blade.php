@extends('layouts.master')

@section('content')
<div class="pc-container">
  <div class="pc-content">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Pengelolaan Data Transaksi</h4>
        <a href="{{ route('transaksi.create') }}" class="btn btn-primary">
            + Tambah Transaksi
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

          <table class="table table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Admin</th>
                <th>Customer</th>
                <th>Total Item</th>
                <th>Total</th>
                <th class="text-center">Aksi</th>
              </tr>
            </thead>

            <tbody>
              @forelse($transaksi as $t)
              <tr>
                <!-- ✅ FIX DI SINI -->
                <td>{{ $loop->iteration }}</td>

                <td>{{ $t->tanggal_format ?? $t->tanggal ?? '-' }}</td>

                <td>{{ $t->admin->username ?? '-' }}</td>

                <td>{{ $t->nama_customer ?? 'Umum' }}</td>

                <td>
                  <span class="badge bg-primary">
                    {{ $t->total_item ?? ($t->detail->count() ?? 0) }}
                  </span>
                </td>

                <td>
                  <strong>
                    Rp {{ number_format($t->total_harga ?? 0,0,',','.') }}
                  </strong>
                </td>

                <td class="text-center">

                  <a href="{{ route('detail.index', $t->id_transaksi) }}"
                     class="btn btn-info btn-sm">
                    Detail
                  </a>

                  <a href="{{ route('transaksi.struk', $t->id_transaksi) }}"
                     class="btn btn-success btn-sm"
                     target="_blank">
                    Struk
                  </a>

                  <a href="{{ route('transaksi.edit',$t->id_transaksi) }}"
                     class="btn btn-warning btn-sm">
                    Edit
                  </a>

                  <form action="{{ route('transaksi.destroy',$t->id_transaksi) }}"
                        method="POST"
                        style="display:inline;">
                    @csrf
                    @method('DELETE')
                  
                  </form>

                </td>
              </tr>

              @empty
              <tr>
                <td colspan="7" class="text-center text-muted">
                  Belum ada transaksi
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