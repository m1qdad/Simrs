@extends('layouts.main')
@section('title', 'Kodesatuan')

@section('content')

    <div class="row">

        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-fw fa-list"></i>Kodesatuan
                </div>
                <div class="card-body">

                    <form action="" method="get">
                        <div class="form-group row">
                            <div class="col-sm-2 col-md-2">
                                <a href="{{ route('kode-satuan.create') }}" class="btn btn-primary btn-sm">
                                    <i class="fa fa-plus"></i> Tambah
                                </a>
                            </div>
                            <div class="col-sm-6 col-md-6">
                                <input type="text" name="search" class="form-control" placeholder="Cari..."
                                    autocomplete="off" value="{{ request('search') }}">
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
                                    <th>Kode</th>
                                    <th>Satuan</th>
                                    <th>#</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($kodesatuan as $data)
                                    <tr>
                                        <td>{{ $data->kode_sat }}</td>
                                        <td>{{ $data->satuan }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ url('/kode-satuan', ['kode_satuan' => $data->kode_sat]) . '/edit' }}"
                                                    class="btn btn-sm btn-warning mr-1">
                                                    <i class="fas fa-fw fa-pencil-alt"></i>
                                                </a>
                                                <form action="{{ url('/kode-satuan', ['id' => $data->kode_sat]) }}"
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
                        {!! $kodesatuan->appends(['select' => $select])->links('pagination::bootstrap-4') !!}
                        <div class="col-sm-2 col-md-2">
                        </div>
                    </div>
                </div>
            </div>
            <br>
        </div>
    </div>
@endsection
