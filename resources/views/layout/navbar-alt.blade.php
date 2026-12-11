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
                <a class="nav-link {{ request()->routeIs('orders') ? 'active fw-bold' : '' }}" href="{{ route('orderhistory') }}">
                    Pesanan Saya
                </a>
            </div>
        </div>
    </div>
</nav>