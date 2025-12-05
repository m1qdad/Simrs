@extends('layouts.main')
@section('title', 'Penjamin')

@section('content') 

<div class="row">

  <div class="col-md-6">
    <div class="card">
      <div class="card-header">
        <i class="fas fa-fw fa-list"></i> Penjamin
      </div>
      <div class="card-body">
        <form action="{{ url('/penjamin') }}" method="post">
          @csrf

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Kode</label>
            <div class="col-sm-9">
              <input type="text" name="kode" class="form-control @error('kode') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Penanggung Jawab</label>
            <div class="col-sm-9">
              <input type="text" name="penanggung_jawab" class="form-control @error('penanggung_jawab') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Nama Perusahaan</label>
            <div class="col-sm-9">
              <input type="text" name="nama_perusahaan" class="form-control @error('nama_perusahaan') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Alamat</label>
            <div class="col-sm-9">
              <input type="text" name="alamat" class="form-control @error('alamat') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">No Telpon</label>
            <div class="col-sm-9">
              <input type="text" name="no_telp" class="form-control @error('no_telp') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Attn</label>
            <div class="col-sm-9">
              <input type="text" name="attn" class="form-control @error('attn') is-invalid @enderror">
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