<!DOCTYPE html>
<html lang="en">
<head>
  <title>Login</title>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/style-preset.css') }}">
</head>

<body>

<div class="auth-main">
  <div class="auth-wrapper v3">
    <div class="auth-form">

      <div class="auth-header text-center">
        <a href="#">
          <img src="{{ asset('assets/images/logo-dark.svg') }}" alt="logo" style="max-width: 120px;">
        </a>
      </div>

      <div class="card my-5">
        <form action="{{ route('login.proses') }}" method="POST">
          @csrf

          <div class="card-body">

            <h3 class="mb-4 text-center"><b>Login</b></h3>

            {{-- 🔥 NOTIFIKASI --}}
            @if(session('error'))
              <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>
            @endif

            @if(session('success'))
              <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>
            @endif

            {{-- EMAIL --}}
            <div class="mb-3">
              <label class="form-label">Email / Username</label>
              <input type="text"
                     name="email"
                     value="{{ old('email') }}"
                     class="form-control @error('email') is-invalid @enderror"
                     placeholder="Masukkan email / username"
                     required>

              @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            {{-- PASSWORD --}}
            <div class="mb-3">
              <label class="form-label">Password</label>
              <input type="password"
                     name="password"
                     class="form-control @error('password') is-invalid @enderror"
                     placeholder="Masukkan password"
                     required>

              @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            {{-- CHECKBOX --}}
            <div class="d-flex justify-content-between mb-3">
              <div>
                <input type="checkbox" id="remember">
                <label for="remember">Keep me login</label>
              </div>
            </div>

            {{-- BUTTON --}}
            <div class="d-grid">
              <button type="submit" class="btn btn-primary">Login</button>
            </div>

          </div>
        </form>
      </div>

    </div>
  </div>
</div>

{{-- 🔥 AUTO HILANG NOTIF --}}
<script>
setTimeout(() => {
    let alerts = document.querySelectorAll('.alert');
    alerts.forEach(a => a.remove());
}, 3000);
</script>

</body>
</html>