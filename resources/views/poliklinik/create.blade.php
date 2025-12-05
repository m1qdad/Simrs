@extends('layouts.main')
@section('title', 'Poliklinik')

@section('content') 

<div class="row">

  <div class="col-md-6">
    <div class="card">
      <div class="card-header">
        <i class="fas fa-fw fa-list"></i> Poliklinik
      </div>
      <div class="card-body">
        <form action="{{ url('/poliklinik') }}" method="post">
          @csrf

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Kode</label>
            <div class="col-sm-9">
              <input type="text" name="kode" class="form-control @error('kode') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Nama Poliklinik</label>
            <div class="col-sm-9">
              <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Registrasi</label>
            <div class="col-sm-9">
              <input type="text" name="registrasi" class="form-control @error('registrasi') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Registrasi Lama</label>
            <div class="col-sm-9">
              <input type="text" name="registrasi_lama" class="form-control @error('registrasi_lama') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label"></label>
            <div class="col-sm-9">
              <button class="btn btn-sm btn-primary">
                <i class="fas fa-fw fa-save"></i> Save
              </button>
            </div>
          </div>

        </form>
      </div>
    </div>
    <br>
  </div>

</div>

@endsection