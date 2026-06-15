<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    {{-- Google Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to bottom right, #f0f4ff, #f9fbff);
        }

        /* SIDEBAR */
        .sidebar {
            height: 100vh;
            width: 260px;
            position: fixed;
            top: 0;
            left: 0;
            background: rgba(13, 110, 253, 0.93);
            backdrop-filter: blur(10px);
            color: #fff;
            padding-top: 35px;
            border-radius: 0 22px 22px 0;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.15);
        }

        .sidebar .brand {
            font-size: 1.8rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 35px;
            letter-spacing: 1.2px;
        }

        .sidebar .nav-link {
            color: #f1f1f1;
            font-weight: 500;
            padding: 12px 24px;
            border-radius: 12px;
            margin: 8px 18px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 14px;
            font-size: 0.95rem;
            letter-spacing: 0.3px;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.28);
            color: #fff;
            transform: translateX(7px);
            box-shadow: 0 4px 10px rgba(255, 255, 255, 0.18);
        }

        .sidebar button.nav-link {
            margin-top: 40px;
            color: #ffe8a6 !important;
        }

        /* CONTENT */
        .main-content {
            margin-left: 260px;
            padding: 35px;
        }

        /* TOPBAR */
        .topbar {
            background: #ffffffcc;
            backdrop-filter: blur(10px);
            padding: 16px 26px;
            margin-bottom: 24px;
            border-radius: 16px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.07);
        }

        .topbar h4 {
            font-weight: 600;
            margin-bottom: 0;
        }

        .topbar .profile-icon {
            font-size: 2.2rem;
            color: #0d6efd;
        }

        /* Cards */
        .card {
            border-radius: 20px;
            border: none;
            box-shadow: 0 10px 22px rgba(0, 0, 0, 0.06);
            transition: 0.28s ease;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 26px rgba(0, 0, 0, 0.12);
        }

        html {
            scroll-behavior: smooth;
        }
    </style>
</head>

<body>

   <div class="sidebar">

    <div class="brand">
        <i class="bi bi-boxes"></i> SIMASET
    </div>

    {{-- Jika belum login: semua menu disabled --}}
    @guest

        <div class="nav-link disabled-link">
            <i class="bi bi-speedometer2"></i> Dashboard
        </div>

        <div class="nav-link disabled-link">
            <i class="bi bi-globe-americas"></i> Tanah
        </div>

        <div class="nav-link disabled-link">
            <i class="bi bi-box-seam"></i> Barang
        </div>

        <div class="nav-link disabled-link">
            <i class="bi bi-building"></i> Bangunan
        </div>

        <div class="nav-link disabled-link">
            <i class="bi bi-door-open"></i> Ruangan
        </div>

        <div class="nav-link disabled-link">
            <i class="bi bi-tags"></i> Kategori
        </div>

        <a href="{{ route('login') }}" class="nav-link text-warning">
            <i class="bi bi-box-arrow-in-right"></i> Login
        </a>

    @endguest

    {{-- Jika sudah login --}}
    @auth

        <a href="{{ url('/dashboard') }}" class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <a href="{{ route('tanah.index') }}" class="nav-link {{ request()->is('tanah*') ? 'active' : '' }}">
            <i class="bi bi-globe-americas"></i> Tanah
        </a>

        <a href="{{ route('barang.index') }}" class="nav-link {{ request()->is('barang*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i> Barang
        </a>

        <a href="{{ route('bangunan.index') }}" class="nav-link {{ request()->is('bangunan*') ? 'active' : '' }}">
            <i class="bi bi-building"></i> Bangunan
        </a>

        <a href="{{ route('ruangan.index') }}" class="nav-link {{ request()->is('ruangan*') ? 'active' : '' }}">
            <i class="bi bi-door-open"></i> Ruangan
        </a>

        <a href="{{ route('kategori.index') }}" class="nav-link {{ request()->is('kategori*') ? 'active' : '' }}">
            <i class="bi bi-tags"></i> Kategori
        </a>

        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="nav-link text-warning border-0 bg-transparent w-100 text-start">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>

    @endauth

</div>

    {{-- MAIN CONTENT --}}
    <div class="main-content">

        {{-- TOPBAR --}}
        <div class="topbar d-flex justify-content-between align-items-center">
            <h4>@yield('title')</h4>
            <i class="bi bi-person-circle profile-icon"></i>
        </div>

        @yield('content')

    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
