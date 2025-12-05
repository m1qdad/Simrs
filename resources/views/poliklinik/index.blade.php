@extends('layouts.main')
@section('title', 'Poliklinik')

@section('content') 

<div class="row">

  <div class="col-md-12">
    <div class="card">
      <div class="card-header">
        <i class="fas fa-fw fa-list"></i> Poliklinik
      </div>
      <div class="card-body">
        <a href="{{ url('/poliklinik/create') }}" class="btn btn-primary btn-sm mb-2">
          <i class="fa fa-plus"></i> Tambah
        </a>
        <div class="table-responsive">
          <table class="table">
            <thead>
              <tr>
                <th>Kode</th>
                <th>Nama Poliklinik</th>
                <th>Registrasi</th>
                <th>Registrasi Lama</th>
                <th>Status</th>
                <th>#</th>
              </tr>
            </thead>
            <tbody>
              @foreach($poliklinik as $data)
              <tr>
                <td>{{ $data->kd_poli }}</td>
                <td>{{ $data->nm_poli }}</td>
                <td>{{ number_format($data->registrasi) }}</td>
                <td>{{ number_format($data->registrasilama) }}</td>
                <td>@if($data->status == 1) Aktif @else Non Aktif @endif</td>
                <td>
                  <div class="btn-group" role="group">
                    <a href="{{ url('/poliklinik', ['id' => $data->kd_poli]) . '/edit' }}" class="btn btn-sm btn-warning mr-1">
                      <i class="fas fa-fw fa-pencil-alt"></i>
                    </a>
                    <form action="{{ url('/poliklinik', ['id' => $data->kd_poli]) }}" method="post">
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