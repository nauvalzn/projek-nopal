@extends('layouts.app')

@section('title', 'Data Bangunan')

@section('content')
<div class="card-modern m-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="card-title">🏢 Data Bangunan</h2>

        <a href="{{ route('bangunan.create') }}" class="btn btn-primary-custom">
            + Tambah Data
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle text-center">
            <thead class="table-primary">
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama Bangunan</th>
                    <th scope="col">Kode Bangunan</th>
                    <th scope="col">Tanah ID</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->nama_bangunan }}</td>
                        <td>{{ $item->kode_bangunan }}</td>
                        <td>{{ $item->tanah_id }}</td>

                        <td class="d-flex justify-content-center gap-2">
                            <a href="{{ route('bangunan.edit', $item->id) }}"
                               class="btn btn-sm btn-outline-success">
                                ✏️ Edit
                            </a>

                            <form action="{{ route('bangunan.destroy', $item->id) }}" 
                                  method="post"
                                  onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-sm btn-outline-danger" type="submit">
                                    🗑 Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-muted">Belum ada data bangunan</td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>
@endsection
