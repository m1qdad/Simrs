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
        <form action="{{ url('/penjamin', ['id' => $penjamin->kd_pj]) }}" method="post">
          @csrf
          @method('PUT')

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Kode</label>
            <div class="col-sm-9">
              <input type="text" name="kode" value="{{ $penjamin->kd_pj }}" class="form-control @error('kode') is-invalid @enderror" readonly="">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Penanggung Jawab</label>
            <div class="col-sm-9">
              <input type="text" name="penanggung_jawab" value="{{ $penjamin->png_jawab }}" class="form-control @error('penanggung_jawab') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Nama Perusahaan</label>
            <div class="col-sm-9">
              <input type="text" name="nama_perusahaan" value="{{ $penjamin->nama_perusahaan }}" class="form-control @error('registrasi') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Alamat</label>
            <div class="col-sm-9">
              <input type="text" name="alamat" value="{{ $penjamin->alamat_asuransi }}" class="form-control @error('alamat') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">No Telpon</label>
            <div class="col-sm-9">
              <input type="text" name="no_telp" value="{{ $penjamin->no_telp }}" class="form-control @error('no_telp') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Attn</label>
            <div class="col-sm-9">
              <input type="text" name="attn" value="{{ $penjamin->attn }}" class="form-control @error('attn') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Statu</label>
            <div class="col-sm-9">
              <select name="status" class="form-control">
                <option value="1" @if($penjamin->status == 1) selected @endif>Aktif</option>
                <option value="0" @if($penjamin->status == 0) selected @endif>Non Aktif</option>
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