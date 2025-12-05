@extends('layouts.main')
@section('title', 'Pasien')

@section('content') 

<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-header"><i class="fas fa-list"></i> Pasien Rawat Jalan</div>
      <div class="card-body">

        <form action="" method="get">
          <div class="form-group row">
            <div class="col-sm-6 col-md-6">
              <div class="input-group">
                <input type="date" name="tanggal" value="{{ $tanggal }}" class="form-control" aria-label="search" aria-describedby="basic-addon2">
                <div class="input-group-append">
                  <button type="submit" class="btn btn-outline-secondary" type="button">Cari</button>
                </div>
              </div>
            </div>
          </div>
        </form> 

        @if(!empty($pasien_rujukan_internal))
        <div class="table-responsive">
          <p><i class="fas fa-share"></i> Pasien Rujukan Internal</p>
          <table class="table table-bordered table-hover">
            <thead>
              <tr>
                <th>No Rawat</th>
                <th>No RM</th>
                <th>Nama Pasien</th>
                <th>Dokter Perujuk</th>
                <th>Poli Perujuk</th>
                <th>Konsultasi Medik</th>
                <th>#</th>
              </tr>
            </thead>
            <tbody>
              @foreach($pasien_rujukan_internal as $data)
              <tr>
                <td>{{ $data['no_rawat'] }}</td>
                <td>{{ $data['no_rkm_medis'] }}</td>
                <td>{{ $data['nm_pasien'] }}</td>
                <td>{{ $data['dokter_perujuk'] }}</td>
                <td>{{ $data['poli_perujuk'] }}</td>
                <td>
                  @if($data['jumlah_konsul'] > 0)
                  <a href="{{ url('konsultasi_medik', ['no_rawat' => Crypt::encryptString($data['no_rawat']), 'kd_dokter' => Session('userData')->nik]) }}" class="btn btn-success btn-sm">{{ $data['jumlah_konsul'] }} Konsultasi</a>
                  @else
                  Belum Ada Konsul
                  @endif
                </td>
                <td>
                  <a href="{{ url('pasien_ralan',['id' => Crypt::encryptString($data['no_rawat'])]) }}" class="btn btn-primary btn-sm">Periksa</a>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        @endif
        <hr>


        <p><i class="fas fa-hospital-user"></i> Pasien Rawat Jalan</p>
        <div class="table-responsive">
          <table class="table table-bordered table-hover table-sm">
            <thead class="thead-light">
              <tr>
                <th>Tanggal Reg</th>
                <th>Antrian</th>
                <th>No Rawat</th>
                <th>No RM</th>
                <th>Nama Pasien</th>
                <th>Umur Daftar</th>
                <th>Penjamin</th>
                <th>Jenis</th>
                <th>Status</th>
                <th>#</th>
              </tr>
            </thead>
            <tbody>
              @foreach($pasien_ralan as $data)
              <tr>
                <td>{{ date('d-m-Y', strtotime($data->tgl_registrasi)) }}</td>
                <td>{{ $data->no_reg }}</td>
                <td>{{ $data->no_rawat }}</td>
                <td>{{ $data->no_rkm_medis }}</td>
                <td>{{ $data->nm_pasien }}</td>
                <td>{{ Carbon\Carbon::parse($data->tgl_lahir)->diff($data->tgl_registrasi)->format('%y Tahun, %m Bulan, %d Hari') }}</td>
                <td>{{ $data->png_jawab }}</td>
                <td>{{ $data->status_lanjut }}</td>
                <td @if($data->stts == 'Sudah') class="bg-success text-light" @elseif($data->stts == 'Batal') class="bg-danger text-light" @else @endif>{{ $data->stts }}</td>
                <td>
                  <a href="{{ route('pasien-ralan.show', Crypt::encryptString($data->no_rawat)) }}" class="btn btn-primary btn-sm"><i class="fas fa-fw fa-user-md"></i></a>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </div>
</div>

@endsection
