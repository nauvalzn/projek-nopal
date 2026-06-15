@extends('layouts.app')

@section('title', 'Data Kategori')

@section('content')
<div class="card-modern m-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="card-title">🏷️ Data Kategori</h2>

        <a href="{{ route('kategori.create') }}" class="btn btn-primary-custom">
            + Tambah Data
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle text-center">
            <thead class="table-primary">
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama Kategori</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->nama_kategori }}</td>

                        <td class="d-flex justify-content-center gap-2">
                            <a href="{{ route('kategori.edit', $item->id) }}" 
                               class="btn btn-sm btn-outline-success">
                                ✏️ Edit
                            </a>

                            <form action="{{ route('kategori.destroy', $item->id) }}" 
                                  method="post"
                                  onsubmit="return confirm('Yakin ingin menghapus data ini?');">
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
                        <td colspan="3" class="text-muted">Belum ada data kategori</td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>
@endsection
