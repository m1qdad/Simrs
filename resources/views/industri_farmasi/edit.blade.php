@extends('layouts.main')

@section('content')
<div class="page-body">
    <div class="container-xl">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Edit Data Industri Farmasi</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ url('industrifarmasi/' . $industrifarmasi->kode_industri) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label for="kode_industri" class="form-label">Kode Industri</label>
                                <input type="text" class="form-control" id="kode_industri" name="kode_industri" value="{{ $industrifarmasi->kode_industri }}" readonly>
                            </div>
                            <div class="mb-3">
                                <label for="nama_industri" class="form-label">Nama Industri</label>
                                <input type="text" class="form-control @error('nama_industri') is-invalid @enderror" id="nama_industri" name="nama_industri" value="{{ old('nama_industri', $industrifarmasi->nama_industri) }}" required>
                                @error('nama_industri')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat</label>
                                <textarea class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat" rows="3" required>{{ old('alamat', $industrifarmasi->alamat) }}</textarea>
                                @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="kota" class="form-label">Kota</label>
                                <input type="text" class="form-control @error('kota') is-invalid @enderror" id="kota" name="kota" value="{{ old('kota', $industrifarmasi->kota) }}" required>
                                @error('kota')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="no_telp" class="form-label">No. Telepon</label>
                                <input type="text" class="form-control @error('no_telp') is-invalid @enderror" id="no_telp" name="no_telp" value="{{ old('no_telp', $industrifarmasi->no_telp) }}" required>
                                @error('no_telp')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ url('industrifarmasi') }}" class="btn btn-secondary">Kembali</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
