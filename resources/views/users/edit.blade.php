@extends('layouts.main')
@section('title', 'Pegawai')

@section('content')

<div class="row mb-2">
  <div class="col-lg-8">
    
    <div class="card">
      <div class="card-header">
        <h5>
          <i class="fas fa-file"></i> Edit Data Pegawai
        </h5>
      </div>
      <div class="card-body">

        <form action="{{ url('/pegawai', ['id' => $pegawai->id]) }}" method="post">
          @csrf
          @method('PUT')

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">No Pegawai</label>
            <div class="col-sm-9">
              <input type="text" name="no_pegawai" class="form-control {{ $errors->has('no_pegawai') ? 'is-invalid' : ''}}" value="{{ $pegawai->nik }}" readonly="">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Nama</label>
            <div class="col-sm-9">
              <input type="text" name="nama" class="form-control {{ $errors->has('nama') ? 'is-invalid' : ''}}" value="{{ $pegawai->nama }}" autocomplete="off">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Jenis Kelamin</label>
            <div class="col-sm-9">
              <select name="jenis_kelamin" class="form-control {{ $errors->has('jenis_kelamin') ? 'is-invalid' : ''}}">
                <option value="Pria" @if($pegawai->jk == 'Pria') selected @endif>Pria</option>
                <option value="Wanita" @if($pegawai->jk == 'Wanita') selected @endif>Wanita</option>
              </select>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Tempat</label>
            <div class="col-sm-9">
              <input type="text" name="tempat" class="form-control {{ $errors->has('tempat') ? 'is-invalid' : ''}}" value="{{ $pegawai->tmp_lahir }}" autocomplete="off">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Tanggal Lahir</label>
            <div class="col-sm-9">
              <input type="date" name="tanggal_lahir" class="form-control {{ $errors->has('tanggal_lahir') ? 'is-invalid' : ''}}" value="{{ $pegawai->tgl_lahir }}" autocomplete="off">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">No KTP</label>
            <div class="col-sm-9">
              <input type="text" name="no_ktp" class="form-control {{ $errors->has('no_ktp') ? 'is-invalid' : ''}}" value="{{ $pegawai->no_ktp }}" autocomplete="off">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Jabatan</label>
            <div class="col-sm-9">
              <input type="text" name="jabatan" class="form-control {{ $errors->has('jabatan') ? 'is-invalid' : ''}}" value="{{ $pegawai->jbtn }}" autocomplete="off">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Departemen</label>
            <div class="col-sm-9">
              <select name="departemen" class="form-control {{ $errors->has('departemen') ? 'is-invalid' : ''}}">
                @foreach($departemen as $data)
                <option value="{{ $data->dep_id }}" @if($pegawai->departemen == $data->dep_id) selected @endif>{{ $data->nama }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label"></label>
            <div class="col-sm-9">
              <button type="submit" class="btn btn-warning btn-sm">
                <i class="far fa-save"></i> Update
              </button>
            </div>
          </div>

        </form>
      </div>

    </div>
  </div>

  @endsection