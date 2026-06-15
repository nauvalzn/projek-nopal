@extends('layouts.app')

@section('content')
<style>
    .card-custom {
        border-radius: 14px;
        overflow: hidden;
        transition: 0.3s ease-in-out;
    }
    .card-custom:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.12);
    }
    .form-label {
        font-weight: 600;
    }
</style>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-7">

            <div class="card card-custom shadow">
                <div class="card-header bg-success text-white text-center py-3">
                    <h4 class="mb-0">Form Input Barang</h4>
                </div>

                <div class="card-body p-4">

                    <form action="{{ route('barang.store') }}" method="post">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Nama Barang</label>
                            <input type="text" name="nama_barang" class="form-control shadow-sm">
                        </div>

                        <input type="hidden" name="id">

                        <div class="mb-3">
                            <label class="form-label">Kode Inventaris</label>
                            <input type="text" name="kode_inventaris" class="form-control shadow-sm">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select name="kategori_id" class="form-select shadow-sm" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($kategori as $k)
                                    <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ruangan</label>
                            <select name="ruangan_id" class="form-select shadow-sm" required>
                                <option value="">-- Pilih Ruangan --</option>
                                @foreach ($ruangan as $r)
                                    <option value="{{ $r->id }}">{{ $r->nama_ruangan }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tahun Pengadaan</label>
                            <input type="text" name="tahun_pengadaan" class="form-control shadow-sm">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Sumber Dana</label>
                            <input type="text" name="sumber_dana" class="form-control shadow-sm">
                        </div>


                        <div class="mb-3">
                            <label class="form-label">Kondisi</label>
                            <input type="text" name="kondisi" class="form-control shadow-sm">
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-success px-4 me-2 shadow-sm">
                                Simpan
                            </button>
                            <button type="button" class="btn btn-danger px-4 shadow-sm"
                                onclick="window.location='{{ route('barang.index') }}'">
                                Batal
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection
