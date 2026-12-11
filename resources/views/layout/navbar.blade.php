<nav class="navbar navbar-expand-lg bg-body-primary px-3 px-md-5 shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ url('/') }}">BookBadmin</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse gap-3" id="navbarNavAltMarkup">
            <div class="navbar-nav ms-auto">
                <a class="nav-link {{ request()->routeIs('home') ? 'active fw-bold' : '' }}" href="{{ route('home') }}">
                    Beranda
                </a>
                <a class="nav-link {{ request()->routeIs('schedule') ? 'active fw-bold' : '' }}" href="{{ route('schedule') }}">
                    Jadwal
                </a>
                <a class="nav-link {{ request()->routeIs('orderhistory') ? 'active fw-bold' : '' }}" href="{{ route('orderhistory') }}">
                    Pesanan Saya
                </a>
            </div>
            <div class="d-flex gap-2 align-items-center">
                @auth('customer')
                    <p class="d-flex align-items-center text-body-secondary small m-0 me-2">
                        <i class="bi bi-person-circle me-2 fs-5"></i>
                        Halo, <strong>{{ Auth::guard('customer')->user()->name }}</strong>
                    </p>

                    <form action="{{ route('customer.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger px-3">
                            Keluar
                        </button>
                    </form>

                @else
                    <a href="{{ route('login') }}" class="btn btn-success px-3">
                        Masuk
                    </a>

                    <a href="{{ route('registration') }}" class="btn btn-outline-success px-3">
                        Daftar
                    </a>
                @endauth

            </div>
        </div>
    </div>
</nav>