@extends('layouts.main')
@section('title', 'Dokter')

@section('content') 

<div class="row">

  <div class="col-md-12">
    <div class="card">
      <div class="card-header">
        <i class="fas fa-fw fa-list"></i> Dokter
      </div>
      <div class="card-body">
        <a href="{{ url('/dokter/create') }}" class="btn btn-primary btn-sm mb-2">
          <i class="fa fa-plus"></i> Tambah
        </a>
        <div class="table-responsive">
          <table class="table">
            <thead>
              <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>JK</th>
                <th>TTL</th>
                <th>GD</th>
                <th>Agama</th>
                <th>Alamat</th>
                <th>No Telp</th>
                <th>Status</th>
                <th>Spesialis</th>
                <th>Alumni</th>
                <th>Ijin Praktek</th>
                <th>Status</th>
                <th>#</th>
              </tr>
            </thead>
            <tbody>
              @foreach($dokter as $data)
              <tr>
                <td>{{ $data->kd_dokter }}</td>
                <td>{{ $data->nm_dokter }}</td>
                <td>{{ $data->jk }}</td>
                <td>{{ $data->tmp_lahir . ', ' . date('d-m-Y', strtotime($data->tgl_lahir)) }}</td>
                <td>{{ $data->gol_drh }}</td>
                <td>{{ $data->agama }}</td>
                <td>{{ $data->almt_tgl }}</td>
                <td>{{ $data->no_telp }}</td>
                <td>{{ $data->stts_nikah }}</td>
                <td>{{ $data->nm_sps }}</td>
                <td>{{ $data->alumni }}</td>
                <td>{{ $data->no_ijn_praktek }}</td>
                <td>@if($data->status == 1) Aktif @else Non Aktif @endif</td>
                <td>
                  <div class="btn-group" role="group">
                    <a href="{{ url('/dokter', ['id' => $data->kd_dokter]) . '/edit' }}" class="btn btn-sm btn-warning mr-1">
                      <i class="fas fa-fw fa-pencil-alt"></i>
                    </a>
                    <form action="{{ url('/dokter', ['id' => $data->kd_dokter]) }}" method="post">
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