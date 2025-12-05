@extends('layouts.main')
@section('title', 'Spesialis')

@section('content') 

<div class="row">

  <div class="col-md-12">
    <div class="card">
      <div class="card-header">
        <i class="fas fa-fw fa-list"></i> Spesialis
      </div>
      <div class="card-body">
        <a href="{{ url('/spesialis/create') }}" class="btn btn-primary btn-sm mb-2">
          <i class="fa fa-plus"></i> Tambah
        </a>
        <div class="table-responsive">
          <table class="table">
            <thead>
              <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>#</th>
              </tr>
            </thead>
            <tbody>
              @foreach($spesialis as $data)
              <tr>
                <td>{{ $data->kd_sps }}</td>
                <td>{{ $data->nm_sps }}</td>
                <td>
                  <div class="btn-group" role="group">
                    <a href="{{ url('/spesialis', ['id' => $data->kd_sps]) . '/edit' }}" class="btn btn-sm btn-warning mr-1">
                      <i class="fas fa-fw fa-pencil-alt"></i>
                    </a>
                    <form action="{{ url('/spesialis', ['id' => $data->kd_sps]) }}" method="post">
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
        </div>
      </div>
    </div>
    <br>
  </div>

</div>

@endsection