@extends('layouts.app')

@section('title', 'Data Tanah')

@section('content')
<div class="card-modern m-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="card-title">📑 Data Tanah</h2>
        <a href="{{ route('tanah.create') }}" class="btn btn-primary-custom">
            + Tambah Data
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle text-center">
            <thead class="table-primary">
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama Tanah</th>
                    <th scope="col">Kode Tanah</th>
                    <th scope="col">Luas (m<sup>2</sup>)</th>
                    <th scope="col">No Sertifikat</th>
                    <th scope="col" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->nama_tanah }}</td>
                        <td>{{ $item->kode_tanah }}</td>
                        <td>{{ $item->luas }}</td>
                        <td>{{ $item->no_sertifikat }}</td>
                        <td class="d-flex justify-content-center gap-2">
                            <a href="{{ route('tanah.edit', $item->id) }}" 
                               class="btn btn-sm btn-outline-success">
                                ✏️ Edit
                            </a>
                            <form action="{{ route('tanah.destroy', $item->id) }}" method="post" 
                                  onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    🗑 Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-muted">Belum ada data tanah</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
