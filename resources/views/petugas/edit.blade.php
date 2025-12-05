@extends('layouts.main')
@section('content')

<div class="row">

  <div class="col-md-6">
    <div class="card">
      <div class="card-header">
        <i class="fas fa-fw fa-list"></i> Dokter
      </div>
      <div class="card-body">
        <form action="{{ route('petugas.update', $petugas->nip) }}" method="post">
          @csrf
          @method('PUT')

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">NIP</label>
            <div class="col-sm-9">
              <input type="text" name="nip" value="{{ $petugas->nip }}" class="form-control @error('nip') is-invalid @enderror" readonly="">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Nama</label>
            <div class="col-sm-9">
              <input type="text" name="nama" value="{{ $petugas->nama }}" class="form-control @error('nama') is-invalid @enderror" readonly="">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">JK</label>
            <div class="col-sm-9">
              <input type="text" name="jk" value="{{ $petugas->jk }}" class="form-control @error('jk') is-invalid @enderror" readonly="">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Tempat</label>
            <div class="col-sm-9">
              <input type="text" name="tempat" value="{{ $petugas->tmp_lahir }}" class="form-control @error('tempat') is-invalid @enderror" readonly="">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Tanggal Lahir</label>
            <div class="col-sm-9">
              <input type="date" name="tgl_lahir" value="{{ $petugas->tgl_lahir }}" class="form-control @error('tgl_lahir') is-invalid @enderror" readonly="">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Golongan Darah</label>
            <div class="col-sm-9">
              <select name="golongan_darah" class="form-control">
                <option value="-" @if($petugas->gol_darah == '-') selected @endif>-</option>
                <option value="A" @if($petugas->gol_darah == 'A') selected @endif>A</option>
                <option value="B" @if($petugas->gol_darah == 'B') selected @endif>B</option>
                <option value="AB" @if($petugas->gol_darah == 'AB') selected @endif>AB</option>
                <option value="O" @if($petugas->gol_darah == 'O') selected @endif>O</option>
              </select>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Alamat</label>
            <div class="col-sm-9">
              <input type="text" name="alamat" value="{{ $petugas->alamat }}" class="form-control @error('alamat') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Agama</label>
            <div class="col-sm-9">
              <select name="agama" class="form-control">
                <option value="Islam" @if($petugas->agama == 'Islam') selected @endif>Islam</option>
                <option value="Protestan" @if($petugas->agama == 'Protestan') selected @endif>Protestan</option>
                <option value="Katolik" @if($petugas->agama == 'Katolik') selected @endif>Katolik</option>
                <option value="Hindu" @if($petugas->agama == 'Hindu') selected @endif>Hindu</option>
                <option value="Buddha" @if($petugas->agama == 'Buddha') selected @endif>Buddha</option>
                <option value="Konghucu" @if($petugas->agama == 'Konghucu') selected @endif>Konghucu</option>
              </select>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">No Telp</label>
            <div class="col-sm-9">
              <input type="text" name="no_telp" value="{{ $petugas->no_telp }}" class="form-control @error('no_telp') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Status Nikah</label>
            <div class="col-sm-9">
              <select name="status_nikah" class="form-control">
                <option value="BELUM MENIKAH" @if($petugas->stts_nikah == 'BELUM MENIKAH') selected @endif>BELUM MENIKAH</option>
                <option value="MENIKAH" @if($petugas->stts_nikah == 'MENIKAH') selected @endif>MENIKAH</option>
                <option value="DUDHA" @if($petugas->stts_nikah == 'DUDHA') selected @endif>DUDHA</option>
                <option value="JANDA" @if($petugas->stts_nikah == 'JANDA') selected @endif>JANDA</option>
              </select>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Jabatan</label>
            <div class="col-sm-9">
              <select name="jabatan" class="form-control">
                @foreach($jabatan as $data)
                <option value="{{ $data->kd_jbtn }}" @if($petugas->kd_jbtn == $data->kd_jbtn) selected @endif>{{ $data->nm_jbtn }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Email</label>
            <div class="col-sm-9">
              <input type="email" name="email" value="{{ $petugas->email }}" class="form-control @error('email') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Status</label>
            <div class="col-sm-9">
              <select name="status" class="form-control">
                <option value="0" @if($petugas->status == '0') selected @endif>Tidak Aktif</option>
                <option value="1" @if($petugas->status == '1') selected @endif>Aktif</option>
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
  </div>

</div>

@endsection