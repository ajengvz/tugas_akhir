@extends('layouts.master')

@section('content')
<div class="pc-container">
  <div class="pc-content">

    <h4 class="mb-3">Dashboard Penjualan</h4>

    <div class="row">

      <!-- TOTAL TRANSAKSI -->
      <div class="col-md-6 col-xl-3">
        <div class="card">
          <div class="card-body">
            <h6 class="text-muted">Total Transaksi</h6>
            <h3>{{ $totalTransaksi }}</h3>
          </div>
        </div>
      </div>

      <!-- TOTAL PENDAPATAN -->
      <div class="col-md-6 col-xl-3">
        <div class="card">
          <div class="card-body">
            <h6 class="text-muted">Total Pendapatan</h6>
            <h3>Rp {{ number_format($totalPendapatan,0,',','.') }}</h3>
          </div>
        </div>
      </div>

      <!-- TOTAL ADMIN -->
      <div class="col-md-6 col-xl-3">
        <div class="card">
          <div class="card-body">
            <h6 class="text-muted">Total Admin</h6>
            <h3>{{ $totalAdmin }}</h3>
          </div>
        </div>
      </div>

      <!-- TOTAL PERANGKO -->
      <div class="col-md-6 col-xl-3">
        <div class="card">
          <div class="card-body">
            <h6 class="text-muted">Total Perangko</h6>
            <h3>{{ $totalPerangko }}</h3>
          </div>
        </div>
      </div>

    </div>

    <!-- 🔥 TRANSAKSI TERBARU -->
    <div class="card mt-4">
      <div class="card-body">
        <h5>Transaksi Terbaru</h5>

        <div class="table-responsive">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Admin</th>
                <th>Customer</th>
                <th>Total</th>
              </tr>
            </thead>

            <tbody>
              @forelse($transaksiTerbaru as $i => $t)
              <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $t->tanggal }}</td>
                <td>{{ $t->admin->username ?? '-' }}</td>
                <td>{{ $t->nama_customer ?? 'Umum' }}</td>
                <td>Rp {{ number_format($t->total_harga,0,',','.') }}</td>
              </tr>
              @empty
              <tr>
                <td colspan="5" class="text-center text-muted">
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