@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="card" style="max-width: 600px; width: 100%;">
        <div class="card-header text-center">
            Edit Data Tanah
        </div>

        <div class="card-body">
            <form action="{{ route('tanah.update', $tanah->id) }}" method="post">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="nama_tanah" class="form-label">Nama Tanah</label>
                    <input type="text" name="nama_tanah" id="nama_tanah"
                           value="{{ old('nama_tanah', $tanah->nama_tanah) }}"
                           class="form-control @error('nama_tanah') is-invalid @enderror">
                    @error('nama_tanah')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="kode_tanah" class="form-label">Kode Tanah</label>
                    <input type="text" name="kode_tanah" id="kode_tanah"
                           value="{{ old('kode_tanah', $tanah->kode_tanah) }}"
                           class="form-control @error('kode_tanah') is-invalid @enderror">
                    @error('kode_tanah')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                  <div class="mb-3">
                    <label for="luas" class="form-label">Luas</label>
                    <input type="text" name="luas" id="luas"
                           value="{{ old('luas', $tanah->luas) }}"
                           class="form-control @error('luas') is-invalid @enderror">
                    @error('luas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                     <div class="mb-3">
                    <label for="no_sertifikat" class="form-label">No Sertifikat</label>
                    <input type="text" name="no_sertifikat" id="no_sertifikat"
                           value="{{ old('no_sertifikat', $tanah->no_sertifikat) }}"
                           class="form-control @error('no_sertifikat') is-invalid @enderror">
                    @error('no_sertifikat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="text-end">
                    <button class="btn btn-success me-2" type="submit">SIMPAN</button>
                    <button type="button" class="btn btn-danger"
                        onclick="window.location='{{ route('tanah.index') }}'">BATAL</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
