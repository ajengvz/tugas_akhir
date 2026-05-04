@extends('layouts.master')

@section('content')
<div class="pc-container">
  <div class="pc-content">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Kelola Data Pengguna</h4>
        <a href="{{ route('admin.create') }}" class="btn btn-primary">+ Tambah Admin</a>
    </div>

    {{-- 🔥 NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
      <div class="card-body">
        <div class="table-responsive">

          <table class="table table-hover">
            <thead>
              <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th class="text-center">Aksi</th>
              </tr>
            </thead>

            <tbody>
              @foreach($admins as $a)
              <tr>
                <td>{{ $a->id_admin }}</td>
                <td>{{ $a->username }}</td>
                <td>{{ $a->email }}</td>
                <td class="text-center">

                  <a href="{{ route('admin.edit', $a->id_admin) }}" class="btn btn-warning btn-sm">
                    Edit
                  </a>

                  <form action="{{ route('admin.destroy', $a->id_admin) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">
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

{{-- 🔥 AUTO HILANG --}}
<script>
    setTimeout(function() {
        let alert = document.querySelector('.alert');
        if(alert){
            alert.style.display = 'none';
        }
    }, 3000);
</script>

@endsection