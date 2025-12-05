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
        <form action="{{ url('/poliklinik', ['id' => $poliklinik->kd_poli]) }}" method="post">
          @csrf
          @method('PUT')

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Kode</label>
            <div class="col-sm-9">
              <input type="text" name="kode" value="{{ $poliklinik->kd_poli }}" class="form-control @error('kode') is-invalid @enderror" disabled>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Nama Poliklinik</label>
            <div class="col-sm-9">
              <input type="text" name="nama" value="{{ $poliklinik->nm_poli }}" class="form-control @error('nama') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Registrasi</label>
            <div class="col-sm-9">
              <input type="text" name="registrasi" value="{{ $poliklinik->registrasi }}" class="form-control @error('registrasi') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Registrasi Lama</label>
            <div class="col-sm-9">
              <input type="text" name="registrasi_lama" value="{{ $poliklinik->registrasilama }}" class="form-control @error('registrasi_lama') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Statu</label>
            <div class="col-sm-9">
              <select name="status" class="form-control">
                <option value="1" @if($poliklinik->status == 1) selected @endif>Aktif</option>
                <option value="0" @if($poliklinik->status == 0) selected @endif>Non Aktif</option>
              </select>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label"></label>
            <div class="col-sm-9">
              <button class="btn btn-sm btn-primary">
                <i class="fas fa-fw fa-save"></i> Update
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