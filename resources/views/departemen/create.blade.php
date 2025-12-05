@extends('layouts.main')
@section('title', 'Pegawai')
@section('content') 

<div class="row mb-2">
  <div class="col-sm-12 col-lg-8">
    <div class="card">
      <div class="card-header">
        <i class="fas fa-file"></i> Tambah Pegawai
      </div>

      <div class="card-body">

        <form action="{{ url('/pegawai') }}" method="post">
          @csrf

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">No Pegawai</label>
            <div class="col-sm-9">
              <input type="text" name="no_pegawai" class="form-control {{ $errors->has('no_pegawai') ? 'is-invalid' : ''}}" value="{{ old('no_pegawai') }}" autocomplete="off">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Nama</label>
            <div class="col-sm-9">
              <input type="text" name="nama" class="form-control {{ $errors->has('nama') ? 'is-invalid' : ''}}" value="{{ old('nama') }}" autocomplete="off">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Jenis Kelamin</label>
            <div class="col-sm-9">
              <select name="jenis_kelamin" class="form-control {{ $errors->has('jenis_kelamin') ? 'is-invalid' : ''}}" value="{{ old('jenis_kelamin') }}">
                <option value="Pria">Pria</option>
                <option value="Wanita">Wanita</option>
              </select>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Tempat</label>
            <div class="col-sm-9">
              <input type="text" name="tempat" class="form-control {{ $errors->has('tempat') ? 'is-invalid' : ''}}" value="{{ old('tempat') }}" autocomplete="off">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Tanggal Lahir</label>
            <div class="col-sm-9">
              <input type="date" name="tanggal_lahir" class="form-control {{ $errors->has('tanggal_lahir') ? 'is-invalid' : ''}}" value="{{ old('tanggal_lahir') }}" autocomplete="off">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">No KTP</label>
            <div class="col-sm-9">
              <input type="text" name="no_ktp" class="form-control {{ $errors->has('no_ktp') ? 'is-invalid' : ''}}" value="{{ old('no_ktp') }}" autocomplete="off">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Jabatan</label>
            <div class="col-sm-9">
              <input type="text" name="jabatan" class="form-control {{ $errors->has('jabatan') ? 'is-invalid' : ''}}" value="{{ old('jabatan') }}" autocomplete="off">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Departemen</label>
            <div class="col-sm-9">
              <select name="departemen" class="form-control {{ $errors->has('departemen') ? 'is-invalid' : ''}}" value="{{ old('departemen') }}">
                @foreach($departemen as $data)
                <option value="{{ $data->dep_id }}">{{ $data->nama }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label"></label>
            <div class="col-sm-9">
              <button type="submit" class="btn btn-success btn-sm">
                <i class="far fa-save"></i> Save
              </button>
            </div>
          </div>

        </form>
      </div>
    </div>

  </div>
</div>

@endsection
