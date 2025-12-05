@extends('layouts.main')
@section('content') 

<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-header">
        <i class="fas fa-fw fa-list"></i> Rawat Jalan
      </div>
      <div class="card-body">

        <form action="" method="get" class="d-flex justify-content-end">
          <div class="input-group mb-2" style="max-width: 300px;">
            <input type="text" name="search" class="form-control" placeholder="Cari..." aria-describedby="button-addon2">
            <div class="input-group-append">
              <button class="btn btn-primary" type="submit">
                <i class="fa fa-search"></i>
              </button>
            </div>
          </div>
        </form>

        <div class="table-responsive">
          <table class="table table-bordered table-hover table-sm">
            <thead class="thead-light">
              <tr>
                <th>Tanggal Reg</th>
                <th>No Rawat</th>
                <th>No RM</th>
                <th>Nama Pasien</th>
                <th>Umur Daftar</th>
                <th>Poliklinik</th>
                <th>Dokter</th>
                <th>No Antri</th>
                <th>Penjamin</th>
                <th>#</th>
              </tr>
            </thead>
            <tbody>
              @foreach($data as $value)
              <tr @if($value->tgl_registrasi == date('Y-m-d')) class="bg-light" @endif>
                <td>{{ date('d-m-Y', strtotime($value->tgl_registrasi)) }}</td>
                <td>{{ $value->no_rawat }}</td>
                <td>{{ $value->no_rkm_medis }}</td>
                <td>{{ $value->nm_pasien }}</td>
                <td>{{ $value->umur_lengkap }}</td>
                <td>{{ $value->nm_poli }}</td>
                <td>{{ $value->nm_dokter }}</td>
                <td>{{ $value->no_reg }}</td>
                <td>{{ $value->png_jawab }}</td>
                <td>
                  <div class="btn-group" role="group">
                    <a href="{{ route('pasien-ralan-perawat.show', Crypt::encryptString($value->no_rawat)) }}" class="btn btn-sm btn-primary mr-1">
                      <i class="fas fa-fw fa-user-md"></i>
                    </a>
                  </div>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
          {!! $data->appends(['select' => $select])->links('pagination::bootstrap-4') !!}
        </div>
      </div>
    </div>
    <br>
  </div>

</div>

@endsection