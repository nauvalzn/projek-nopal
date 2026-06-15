@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8 d-flex justify-content-center align-items-start" style="margin-top: 80px;">
            <div class="card shadow w-100">

                <!-- HEADER sama seperti form bangunan -->
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0 text-center">Edit Ruangan</h4>
                </div>

                <div class="card-body">
                    <form action="{{ route('ruangan.update', $ruangan->id) }}" method="post">
                        @csrf
                        @method('PUT')

                        <!-- Kode Ruangan -->
                        <div class="mb-3">
                            <label for="kode_ruangan" class="form-label">Kode Ruangan</label>
                            <input id="kode_ruangan" name="kode_ruangan"
                                   class="form-control"
                                   value="{{ old('kode_ruangan', $ruangan->kode_ruangan ?? '') }}">
                        </div>

                        <!-- Nama Ruangan -->
                        <div class="mb-3">
                            <label for="nama_ruangan" class="form-label">Nama Ruangan</label>
                            <input id="nama_ruangan" name="nama_ruangan"
                                   class="form-control"
                                   value="{{ old('nama_ruangan', $ruangan->nama_ruangan ?? '') }}">
                        </div>

                        <!-- Bangunan -->
                        <div class="mb-3">
                            <label for="bangunan_id" class="form-label">Bangunan</label>
                            <select id="bangunan_id" name="bangunan_id" class="form-control">
                                <option value="">-- Pilih Bangunan --</option>
                                @foreach($bangunans as $b)
                                    <option value="{{ $b->id }}"
                                        {{ old('bangunan_id', $ruangan->bangunan_id ?? '') == $b->id ? 'selected' : '' }}>
                                        {{ $b->nama_bangunan ?? 'Bangunan '.$b->id }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Lantai -->
                        <div class="mb-3">
                            <label for="lantai" class="form-label">Lantai</label>
                            <input id="lantai" name="lantai" type="number"
                                   class="form-control"
                                   value="{{ old('lantai', $ruangan->lantai ?? '') }}">
                        </div>

                        <!-- Tombol -->
                        <div class="d-flex justify-content-end">
                            <button class="btn btn-success me-2" type="submit">SIMPAN</button>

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
