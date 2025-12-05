@extends('layouts.main')

@section('title', 'Daftar Kategori Barang')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Data Kategori Barang</h3>
                    <div class="card-tools">
                        <a href="{{ route('kategori-barang.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Tambah Baru
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th style="width: 10px">#</th>
                                    <th>Kode Kategori</th>
                                    <th>Nama Kategori</th>
                                    <th style="width: 150px">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($kategoriBarang as $kategori)
                                    <tr>
                                        <td>{{ $loop->iteration + ($kategoriBarang->currentPage() - 1) * $kategoriBarang->perPage() }}</td>
                                        <td>{{ $kategori->kode }}</td>
                                        <td>{{ $kategori->nama }}</td>
                                        <td>
                                            <a href="{{ route('kategori-barang.edit', $kategori->kode) }}" class="btn btn-warning btn-sm">Edit</a>
                                            <form action="{{ route('kategori-barang.destroy', $kategori->kode) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">Data kategori barang masih kosong.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer clearfix">
                    {{ $kategoriBarang->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
