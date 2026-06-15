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
                    <h4 class="mb-0">Form Edit Barang</h4>
                </div>

                <div class="card-body p-4">

                    <form action="{{ route('barang.update', $barang->id) }}" method="post">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Nama Barang</label>
                            <input type="text" name="nama_barang" class="form-control shadow-sm"
                                   value="{{ $barang->nama_barang }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kode Inventaris</label>
                            <input type="text" name="kode_inventaris" class="form-control shadow-sm"
                                   value="{{ $barang->kode_inventaris }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select name="kategori_id" class="form-select shadow-sm" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($kategori as $k)
                                    <option value="{{ $k->id }}" 
                                        {{ $k->id == $barang->kategori_id ? 'selected' : '' }}>
                                        {{ $k->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ruangan</label>
                            <select name="ruangan_id" class="form-select shadow-sm" required>
                                <option value="">-- Pilih Ruangan --</option>
                                @foreach ($ruangan as $r)
                                    <option value="{{ $r->id }}" 
                                        {{ $r->id == $barang->ruangan_id ? 'selected' : '' }}>
                                        {{ $r->nama_ruangan }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tahun Pengadaan</label>
                            <input type="text" name="tahun_pengadaan" class="form-control shadow-sm"
                                   value="{{ $barang->tahun_pengadaan }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Sumber Dana</label>
                            <input type="text" name="sumber_dana" class="form-control shadow-sm"
                                   value="{{ $barang->sumber_dana }}">
                        </div>


                        <div class="mb-3">
                            <label class="form-label">Kondisi</label>
                            <input type="text" name="kondisi" class="form-control shadow-sm"
                                   value="{{ $barang->kondisi }}">
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-success px-4 me-2 shadow-sm">
                                Update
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
