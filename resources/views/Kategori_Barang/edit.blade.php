@extends('layouts.main')

@section('title', 'Edit Kategori Barang')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Edit Kategori Barang</h3>
                </div>
                <div class="card-body">
                    {{-- Arahkan form ke route update dengan metode PUT --}}
                    <form action="{{ route('kategori-barang.update', $kategoriBarang->kode) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="kode">Kode Kategori</label>
                            {{-- Tambahkan atribut readonly karena primary key tidak seharusnya diubah --}}
                            <input type="text" name="kode" id="kode" class="form-control" value="{{ $kategoriBarang->kode }}" readonly>
                        </div>

                        <div class="form-group">
                            <label for="nama">Nama Kategori</label>
                            {{-- Gunakan old() untuk menjaga input jika validasi gagal, dengan data asli sebagai default --}}
                            <input type="text" name="nama" id="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $kategoriBarang->nama) }}" required>
                            @error('nama')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="row mt-4">
                            <div class="col">
                                <button type="submit" class="btn btn-success">Update</button>
                                <a href="{{ route('kategori-barang.index') }}" class="btn btn-secondary">Kembali</a>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
