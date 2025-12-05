@extends('layouts.main')
@section('title', 'Penjamin')

@section('content') 

<div class="row">

  <div class="col-md-12">
    <div class="card">
      <div class="card-header">
        <i class="fas fa-fw fa-list"></i> Penjamin
      </div>
      <div class="card-body">
        <a href="{{ url('/penjamin/create') }}" class="btn btn-primary btn-sm mb-2">
          <i class="fa fa-plus"></i> Tambah
        </a>
        <div class="table-responsive">
          <table class="table">
            <thead>
              <tr>
                <th>Kode</th>
                <th>Nama Penjamin</th>
                <th>Nama Perusahaan</th>
                <th>Alamat</th>
                <th>No Telpon</th>
                <th>Attn</th>
                <th>Status</th>
                <th>#</th>
              </tr>
            </thead>
            <tbody>
              @foreach($penjamin as $data)
              <tr>
                <td>{{ $data->kd_pj }}</td>
                <td>{{ $data->png_jawab }}</td>
                <td>{{ $data->nama_perusahaan }}</td>
                <td>{{ $data->alamat_asuransi }}</td>
                <td>{{ $data->no_telp }}</td>
                <td>{{ $data->attn }}</td>
                <td>@if($data->status == 1) Aktif @else Non Aktif @endif</td>
                <td>
                  <div class="btn-group" role="group">
                    <a href="{{ url('/penjamin', ['id' => $data->kd_pj]) . '/edit' }}" class="btn btn-sm btn-warning mr-1">
                      <i class="fas fa-fw fa-pencil-alt"></i>
                    </a>
                    <form action="{{ url('/penjamin', ['id' => $data->kd_pj]) }}" method="post">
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