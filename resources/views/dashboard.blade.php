@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="container py-4">

    <h3 class="mb-4 fw-bold text-primary">Dashboard Aset</h3>

    <div class="row g-4">

        {{-- Card Tanah --}}
        <div class="col-md-4 col-lg-3">
            <div class="dashboard-card glass-card" onclick="location.href='{{ url('/tanah') }}'">
                <div class="icon-box gradient-tanah shadow-lg">
                    <i class="bi bi-globe-americas"></i>
                </div>
                <h5 class="fw-bold mt-3">Tanah</h5>
                <p class="text-muted small">Data aset tanah</p>
            </div>
        </div>

        {{-- Card Barang --}}
        <div class="col-md-4 col-lg-3">
            <div class="dashboard-card glass-card" onclick="location.href='{{ url('/barang') }}'">
                <div class="icon-box gradient-barang shadow-lg">
                    <i class="bi bi-box-seam"></i>
                </div>
                <h5 class="fw-bold mt-3">Barang</h5>
                <p class="text-muted small">Manajemen aset barang</p>
            </div>
        </div>

        {{-- Card Bangunan --}}
        <div class="col-md-4 col-lg-3">
            <div class="dashboard-card glass-card" onclick="location.href='{{ url('/bangunan') }}'">
                <div class="icon-box gradient-bangunan shadow-lg">
                    <i class="bi bi-building"></i>
                </div>
                <h5 class="fw-bold mt-3">Bangunan</h5>
                <p class="text-muted small">Informasi bangunan</p>
            </div>
        </div>

        {{-- Card Ruangan --}}
        <div class="col-md-4 col-lg-3">
            <div class="dashboard-card glass-card" onclick="location.href='{{ url('/ruangan') }}'">
                <div class="icon-box gradient-ruangan shadow-lg">
                    <i class="bi bi-door-open"></i>
                </div>
                <h5 class="fw-bold mt-3">Ruangan</h5>
                <p class="text-muted small">Daftar ruangan aset</p>
            </div>
        </div>

        {{-- Card Kategori --}}
        <div class="col-md-4 col-lg-3">
            <div class="dashboard-card glass-card" onclick="location.href='{{ url('/kategori') }}'">
                <div class="icon-box gradient-kategori shadow-lg">
                    <i class="bi bi-tags"></i>
                </div>
                <h5 class="fw-bold mt-3">Kategori</h5>
                <p class="text-muted small">Kategori aset</p>
            </div>
        </div>

    </div>
</div>

{{-- STYLE --}}
<style>

    .dashboard-card {
        background: rgba(255, 255, 255, 0.65);
        border-radius: 22px;
        padding: 25px;
        text-align: center;
        cursor: pointer;
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        box-shadow: 0 10px 28px rgba(0, 0, 0, 0.10);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .dashboard-card:hover {
        transform: translateY(-10px) scale(1.03);
        box-shadow: 0 18px 32px rgba(0, 0, 0, 0.20);
    }

    .icon-box {
        width: 75px;
        height: 75px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 36px;
        color: white;
        margin: 0 auto;
        transition: 0.3s ease;
    }

    .dashboard-card:hover .icon-box {
        transform: rotate(6deg) scale(1.08);
    }

    /* GRADIENT WARNA AESTHETIC */
    .gradient-tanah {
        background: linear-gradient(135deg, #8d5a2d, #d0a46b);
    }

    .gradient-barang {
        background: linear-gradient(135deg, #0052cc, #4da3ff);
    }

    .gradient-bangunan {
        background: linear-gradient(135deg, #6a1b9a, #c77bdb);
    }

    .gradient-ruangan {
        background: linear-gradient(135deg, #00695c, #4db6ac);
    }

    .gradient-kategori {
        background: linear-gradient(135deg, #d84315, #ff8f5a);
    }

    /* EFFECT GLASS */
    .glass-card {
        background: rgba(255, 255, 255, 0.55);
        backdrop-filter: blur(12px);
    }
</style>

@endsection
