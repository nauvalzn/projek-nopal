<nav class="navbar navbar-expand-lg shadow-sm sticky-top" 
    style="background: #ffffff; border-bottom: 1px solid #e6e9f1;">
    <div class="container-fluid py-2">

        <!-- BRAND -->
        <a class="navbar-brand fw-bold text-primary" 
           style="font-size: 1.35rem;" 
           href="{{ auth()->check() ? '/dashboard' : '/' }}">
            <i class="bi bi-boxes me-1"></i> {{ config('app.name') }}
        </a>

        <!-- TOGGLER -->
        <button class="navbar-toggler border-0 shadow-none" type="button" 
            data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- NAV LINKS -->
        <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
            <div class="navbar-nav ms-2">

                @guest
                    <a class="nav-link fw-semibold" href="{{ route('login') }}">Login</a>
                    <a class="nav-link fw-semibold" href="#register">Register</a>
                @endguest

                @auth
                    <a class="nav-link {{ request()->is('dashboard') ? 'active text-primary fw-semibold' : '' }}"
                       href="/dashboard">Home</a>

                    @if (auth()->user()->role === 'admin')
                        <a class="nav-link" href="#">Users</a>
                    @endif

                    <a class="nav-link" href="{{ route('tanah.index') }}">Tanah</a>
                    <a class="nav-link" href="#">Bangunan</a>
                    <a class="nav-link" href="#">Ruangan</a>
                    <a class="nav-link" href="#">Kategori</a>
                    <a class="nav-link" href="#">Barang</a>
                @endauth

            </div>

            <!-- PROFILE DROPDOWN -->
            @auth
                <div class="dropdown ms-auto">
                    <a class="d-flex align-items-center text-decoration-none dropdown-toggle" 
                       href="#" role="button" data-bs-toggle="dropdown">

                        <img src="https://placehold.co/48x48/png" 
                             class="rounded-circle border" height="42" alt="Profile">
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">

                        <li>
                            <a class="dropdown-item py-2" href="#">
                                <i class="bi bi-gear me-2"></i> Preferences
                            </a>
                        </li>

                        <li><hr class="dropdown-divider"></li>

                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button class="dropdown-item text-danger fw-semibold py-2">
                                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                                </button>
                            </form>
                        </li>

                    </ul>
                </div>
            @endauth

        </div>
    </div>
</nav>
