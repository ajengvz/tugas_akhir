<nav class="pc-sidebar">
    <div class="navbar-wrapper">
        <div class="m-header">
            <a href="{{ url('/') }}" class="b-brand text-primary">
                <img src="{{ asset('assets/images/logo-dark.svg') }}" class="img-fluid logo-lg" alt="logo">
            </a>
        </div>

        <div class="navbar-content">`
            <ul class="pc-navbar">

                {{-- DASHBOARD --}}
                <li class="pc-item">
                    <a href="{{ url('/') }}" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-dashboard"></i></span>
                        <span class="pc-mtext">Dashboard</span>
                    </a>
                </li>

                {{-- MASTER DATA --}}
                <li class="pc-item pc-caption">
                    <label>Master Data</label>
                    <i class="ti ti-database"></i>
                </li>

                {{-- USER / ADMIN --}}
                <li class="pc-item">
                    <a href="{{ url('admin') }}" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-user"></i></span>
                        <span class="pc-mtext">Admin</span>
                    </a>
                </li>

               <li class="pc-item">
                <a href="{{ url('perangko') }}" class="pc-link">
                    <span class="pc-micon"><i class="ti ti-ticket"></i></span>
                    <span class="pc-mtext">Perangko</span>
                </a>
              </li>
                {{-- TRANSAKSI --}}
                <li class="pc-item">
                    <a href="{{ url('transaksi') }}" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-shopping-cart"></i></span>
                        <span class="pc-mtext">Transaksi</span>
                    </a>
                </li>
                <li class="pc-item">
    <a href="#" class="pc-link"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        <span class="pc-micon"><i class="ti ti-logout"></i></span>
        <span class="pc-mtext">Logout</span>
    </a>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
</li>

       
            </ul>
        </div>
    </div>
</nav>