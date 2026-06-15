@extends('layouts.app')

@section('title', 'Data Barang')

@section('content')
<div class="card-modern m-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="card-title">📦 Data Barang</h2>
        <a href="{{ route('barang.create') }}" class="btn btn-primary-custom">
            + Tambah Data
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle text-center">
            <thead class="table-primary">
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama Barang</th>
                    <th scope="col">Kode Inventaris</th>
                    <th scope="col">Kategori ID</th>
                    <th scope="col">Ruangan ID</th>
                    <th scope="col">Tahun Pengadaan</th>
                    <th scope="col">Sumber Dana</th>
                    <th scope="col">Kondisi</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->nama_barang }}</td>
                        <td>{{ $item->kode_inventaris }}</td>
                        <td>{{ $item->kategori_id }}</td>
                        <td>{{ $item->ruangan_id }}</td>
                        <td>{{ $item->tahun_pengadaan }}</td>
                        <td>{{ $item->sumber_dana }}</td>
                        <td>{{ $item->kondisi }}</td>
                        <td class="d-flex justify-content-center gap-2">
                            <a href="{{ route('barang.edit', $item->id) }}" class="btn btn-sm btn-outline-success">
                                ✏️ Edit
                            </a>

                            <form action="{{ route('barang.destroy', $item->id) }}" 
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
                        <td colspan="10" class="text-muted">Belum ada data barang</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
