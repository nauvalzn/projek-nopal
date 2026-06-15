@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8 d-flex justify-content-center align-items-start" style="margin-top: 80px;">
                <div class="card shadow w-100">

                    <!-- HEADER -->
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0 text-center">Input Ruangan</h4>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('ruangan.store') }}" method="post">
                            @csrf

                            <!-- Nama Ruangan -->
                            <div class="mb-3">
                                <label for="nama_ruangan" class="form-label">Nama Ruangan</label>
                                <input type="text" name="nama_ruangan" class="form-control" id="nama_ruangan"
                                       required>
                            </div>

                            <!-- Kode Ruangan -->
                            <div class="mb-3">
                                <label for="kode_ruangan" class="form-label">Kode Ruangan</label>
                                <input type="text" name="kode_ruangan" class="form-control" id="kode_ruangan"
                                       required>
                            </div>

                            <!-- Bangunan -->
                            <div class="mb-3">
                                <label for="bangunan_id" class="form-label">Bangunan</label>
                                <select name="bangunan_id" id="bangunan_id" class="form-control" required>
                                    <option value="">-- Pilih Bangunan --</option>
                                    @foreach ($bangunan as $b)
                                        <option value="{{ $b->id }}">
                                            {{ $b->nama_bangunan }} ({{ $b->kode_bangunan }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Lantai -->
                            <div class="mb-3">
                                <label for="lantai" class="form-label">Lantai</label>
                                <input type="number" name="lantai" class="form-control" id="lantai">
                            </div>

                            <!-- Tombol -->
                            <div class="d-flex justify-content-end">
                                <button class="btn btn-success me-2" type="submit">Simpan</button>

                                <button type="button" class="btn btn-danger"
                                        onclick="window.location='{{ route('ruangan.index') }}'">
                                    BATAL
                                </button>
                            </div>

                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
