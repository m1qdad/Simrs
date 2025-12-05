@extends('layouts.main')

@section('title', $title)

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ $title }}</h3>
                        <div class="card-tools">
                            {{-- Tombol untuk menuju halaman tambah data --}}
                            <a href="{{ route('golongan-barang.create') }}" class="btn btn-success btn-sm">
                                <i class="fas fa-plus"></i> Tambah Golongan Barang
                            </a>
                        </div>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        {{-- Menampilkan pesan sukses jika ada --}}
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif

                        <table id="golongan-barang-table" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode Golongan</th>
                                    <th>Nama Golongan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- Looping data golongan barang --}}
                                @foreach ($golonganBarang as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->kode }}</td>
                                        <td>{{ $item->nama }}</td>
                                        <td>
                                            {{-- Tombol Edit --}}
                                            <a href="{{ route('golongan-barang.edit', $item->kode) }}" class="btn btn-warning btn-sm">Edit</a>
                                            {{-- Tombol Hapus --}}
                                            <form action="{{ route('golongan-barang.destroy', $item->kode) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <!-- /.card-body -->
                    <div class="card-footer clearfix">
                        {{-- Menampilkan Paginasi --}}
                        {{ $golonganBarang->links() }}
                    </div>
                </div>
                <!-- /.card -->
            </div>
        </div>
    </div>
@endsection
