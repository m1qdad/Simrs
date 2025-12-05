@extends('layouts.main')
@section('title', 'Dokter')

@section('content')

<div class="row">

  <div class="col-md-6">
    <div class="card">
      <div class="card-header">
        <i class="fas fa-fw fa-list"></i> Dokter
      </div>
      <div class="card-body">
        <form action="{{ url('/dokter', ['id' => $dokter->kd_dokter]) }}" method="post">
          @csrf
          @method('PUT')

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Kode</label>
            <div class="col-sm-9">
              <input type="text" name="kode" value="{{ $dokter->kd_dokter }}" class="form-control @error('kode') is-invalid @enderror" readonly="">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Nama</label>
            <div class="col-sm-9">
              <input type="text" name="nama" value="{{ $dokter->nm_dokter }}" class="form-control @error('nama') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">JK</label>
            <div class="col-sm-9">
              <select name="jk" class="form-control">
                <option value="L" @if($dokter->jk == 'L') selected @endif>L (Laki-Laki)</option>
                <option value="P" @if($dokter->jk == 'P') selected @endif>P (Perempuan)</option>
              </select>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Tempat</label>
            <div class="col-sm-9">
              <input type="text" name="tempat" value="{{ $dokter->tmp_lahir }}" class="form-control @error('tempat') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Tanggal Lahir</label>
            <div class="col-sm-9">
              <input type="date" name="tgl_lahir" value="{{ $dokter->tgl_lahir }}" class="form-control @error('tgl_lahir') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">GD</label>
            <div class="col-sm-9">
              <select name="gd" class="form-control">
                <option value="-" @if($dokter->gol_drh == '-') selected @endif>-</option>
                <option value="A" @if($dokter->gol_drh == 'A') selected @endif>A</option>
                <option value="B"@if($dokter->gol_drh == 'B') selected @endif >B</option>
                <option value="AB" @if($dokter->gol_drh == 'AB') selected @endif>AB</option>
                <option value="O" @if($dokter->gol_drh == 'O') selected @endif>O</option>
              </select>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Alamat</label>
            <div class="col-sm-9">
              <input type="text" name="alamat" value="{{ $dokter->almt_tgl }}" class="form-control @error('alamat') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Agama</label>
            <div class="col-sm-9">
              <select name="agama" class="form-control">
                <option value="Islam" @if($dokter->agama == 'Islam') selected @endif>Islam</option>
                <option value="Protestan" @if($dokter->agama == 'Protestan') selected @endif>Protestan</option>
                <option value="Katolik" @if($dokter->agama == 'Katolik') selected @endif>Katolik</option>
                <option value="Hindu" @if($dokter->agama == 'Hindu') selected @endif>Hindu</option>
                <option value="Buddha" @if($dokter->agama == 'Buddha') selected @endif>Buddha</option>
                <option value="Konghucu" @if($dokter->agama == 'Konghucu') selected @endif>Konghucu</option>
              </select>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">No Telp</label>
            <div class="col-sm-9">
              <input type="text" name="no_telp" value="{{ $dokter->no_telp }}" class="form-control @error('no_telp') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Status</label>
            <div class="col-sm-9">
              <select name="status" class="form-control">
                <option value="BELUM MENIKAH" @if($dokter->stts_nikah == 'BELUM MENIKAH') selected @endif>BELUM MENIKAH</option>
                <option value="MENIKAH" @if($dokter->stts_nikah == 'MENIKAH') selected @endif>MENIKAH</option>
                <option value="DUDHA" @if($dokter->stts_nikah == 'DUDHA') selected @endif>DUDHA</option>
                <option value="JANDA" @if($dokter->stts_nikah == 'JANDA') selected @endif>JANDA</option>
              </select>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Spesialis</label>
            <div class="col-sm-9">
              <select name="spesialis" class="form-control">
                @foreach($spesialis as $data)
                <option value="{{ $data->kd_sps }}" @if($dokter->kd_sps == $data->kd_sps) selected @endif>{{ $data->nm_sps }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Alumni</label>
            <div class="col-sm-9">
              <input type="text" name="alumni" value="{{ $dokter->alumni }}" class="form-control @error('alumni') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">No Ijin</label>
            <div class="col-sm-9">
              <input type="text" name="no_ijin" value="{{ $dokter->no_ijn_praktek }}" class="form-control @error('no_ijin') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Statu Aktif</label>
            <div class="col-sm-9">
              <select name="status_aktif" class="form-control">
                <option value="1" @if($dokter->status == 1) selected @endif>Aktif</option>
                <option value="0" @if($dokter->status == 0) selected @endif>Non Aktif</option>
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