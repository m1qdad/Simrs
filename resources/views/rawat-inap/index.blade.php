@extends('layouts.main')
@section('title', 'Rawat Inap')

@section('content') 

<div class="row">

  <div class="col-md-12">
    <div class="card">
      <div class="card-header">
        <i class="fas fa-fw fa-list"></i> Rawat Inap
      </div>
      <div class="card-body" style="overflow: visible !important;">

       <form action="" method="get">
        <div class="form-group row">
          <div class="col-sm-2 col-md-2">
            <a href="{{ url('/rawat_inap/create') }}" class="btn btn-primary btn-sm">
              <i class="fa fa-plus"></i> Tambah
            </a>
          </div>    
          <div class="col-sm-6 col-md-6">
            <input type="text" name="search" class="form-control" placeholder="Cari..." autocomplete="off">
          </div>
          <div class="col-sm-2 col-md-2">
            <button type="submit" class="btn btn-primary btn-sm">
              <i class="fa fa-search"></i> Cari
            </button>
          </div>
        </div>
      </form> 

      <div class="table-responsive">
        <table class="table table-hover">
          <thead>
            <tr>
              <th>Tanggal Masuk</th>
              <th>Tanggal Keluar</th>
              <th>No Rawat</th>
              <th>Nama Pasien</th>
              <th>Kamar</th>
              <th>#</th>
            </tr>
          </thead>
          <tbody>
            @foreach($rawat_inap as $data)
            <tr @if($data->tgl_registrasi == date('Y-m-d')) class="bg-light" @endif>
              <td>{{ date('d-m-Y', strtotime($data->tgl_masuk)) . ' ' . $data->jam_masuk }}</td>
              <td>{{ date('d-m-Y', strtotime($data->tgl_keluar)) . ' ' . $data->jam_keluar }}</td>
              <td>{{ $data->no_rawat }}</td>
              <td>{{ $data->nm_pasien . ' (' . $data->no_rkm_medis . ')' }}</td>
              <td>{{ $data->nm_bangsal . ' (' . $data->kelas . ')' }}</td>
              <td>
                <div class="btn-group" role="group">
                  <button class="btn btn-secondary btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-fw fa-pencil-alt"></i>
                  </button>
                  <div class="dropdown-menu">
                    <a class="dropdown-item" href="{{ url('pemeriksaan_ranap', ['id' => Crypt::encryptString($data->no_rawat)]) }}">Pemeriksaan</a>
                    <a class="dropdown-item" href="#">Tindakan</a>
                    <a class="dropdown-item" href="#">Diagnosa</a>
                    <a class="dropdown-item" href="#">Prosedur</a>
                    <a class="dropdown-item" href="#">Resep</a>
                    <a class="dropdown-item" href="#">Resep Racik</a>
                    <a class="dropdown-item" href="#">Laboratorium</a>
                    <a class="dropdown-item" href="#">Radiologi</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="#">Separated link</a>
                  </div>
                </div>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
        {!! $rawat_inap->appends(['select' => $select])->links('pagination::bootstrap-4') !!}
      </div>
    </div>
  </div>
  <br>
</div>

</div>

@endsection