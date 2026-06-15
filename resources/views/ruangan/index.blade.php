@extends('layouts.app')

@section('title', 'Data Ruangan')

@section('content')
<div class="card-modern m-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="card-title">📑 Data Ruangan</h2>
        <a href="{{ route('ruangan.create') }}" class="btn btn-primary-custom">
            + Tambah Data
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle text-center">
            <thead class="table-primary">
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama Ruangan</th>
                    <th scope="col">Kode Ruangan</th>
                    <th scope="col">Bangunan</th>
                    <th scope="col" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->nama_ruangan }}</td>
                        <td>{{ $item->kode_ruangan }}</td>
                        <td>{{ $item->bangunan_id }}</td>
                        <td class="d-flex justify-content-center gap-2">
                            <a href="{{ route('ruangan.edit', $item->id) }}" 
                               class="btn btn-sm btn-outline-success">
                                ✏️ Edit
                            </a>
                            <form action="{{ route('ruangan.destroy', $item->id) }}" method="post" 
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
                        <td colspan="5" class="text-muted">Belum ada data ruangan</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
    