@extends('layouts.main')
@section('title', 'Jenis Barang')

@section('content')

    <div class="row">

        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-fw fa-list"></i>Jenis Barang
                </div>
                <div class="card-body">

                    <form action="" method="get">
                        <div class="form-group row">
                            <div class="col-sm-2 col-md-2">
                                <a href="{{ route('jenis-barang.create') }}" class="btn btn-primary btn-sm">
                                    <i class="fa fa-plus"></i> Tambah
                                </a>
                            </div>
                            <div class="col-sm-6 col-md-6">
                                <input type="text" name="search" class="form-control" placeholder="Cari..."
                                    autocomplete="off" value="">
                            </div>
                            <div class="col-sm-2 col-md-2">
                                <button type="submit" class="btn btn-primary btn-sm">
                                    <i class="fa fa-search"></i> Cari
                                </button>
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Kode jenis</th>
                                    <th>Nama</th>
                                    <th>Keterangan</th>
                                    <th>#</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($jenisbarang as $data)
                                    <tr>
                                        <td>{{ $data->kdjns }}</td>
                                        <td>{{ $data->nama }}</td>
                                        <td>{{ $data->keterangan }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('jenis-barang.edit', ['jenis_barang' => $data->kdjns]) }}"
                                                    class="btn btn-sm btn-warning mr-1">
                                                    <i class="fas fa-fw fa-pencil-alt"></i>
                                                </a>
                                                <form action="{{ url('/jenisbarang', ['id' => $data->kdjns]) }}"
                                                    method="post">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-danger">
                                                        <i class="fas fa-fw fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        {{ $jenisbarang->links('pagination::bootstrap-4') }}
                        {{-- {!! $jenisbarang->links('pagination::bootstrap-4') !!} --}}
                    </div>
                </div>
            </div>
            <br>
        </div>
    </div>
@endsection
