@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="p-5 mb-4 bg-white rounded-3 shadow-sm">
    <div class="container-fluid py-5">
        <h1 class="display-5 fw-bold text-primary">Selamat Datang di Aplikasi Data Tanah</h1>
        <p class="col-md-8 fs-5 text-muted">
            Sistem ini membantu Anda mengelola informasi data tanah dengan mudah dan cepat.
            Anda bisa menambah, mengedit, dan menghapus data sesuai kebutuhan.
        </p>
        <a href="{{ route('tanah.index') }}" class="btn btn-lg btn-primary me-2">
            Lihat Data Tanah
        </a>
        <a href="{{ route('tanah.create') }}" class="btn btn-lg btn-outline-primary">
            Tambah Data Baru
        </a>
    </div>
</div>

{{-- Section informasi --}}
<div class="row text-center mt-5">
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <h5 class="card-title text-primary">Mudah Digunakan</h5>
                <p class="card-text text-muted">Antarmuka sederhana dan ramah pengguna.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <h5 class="card-title text-primary">Data Terstruktur</h5>
                <p class="card-text text-muted">Semua informasi tanah tersimpan rapi dalam database.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <h5 class="card-title text-primary">Cepat & Efisien</h5>
                <p class="card-text text-muted">Kelola data hanya dengan beberapa klik saja.</p>
            </div>
        </div>
    </div>
</div>
@endsection
