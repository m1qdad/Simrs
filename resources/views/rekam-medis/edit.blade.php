@extends('layouts.main')
@section('content')

<div class="row mb-2">
  <div class="col-sm-12 col-md-8">

    <div class="card">
      <div class="card-header">
        <i class="fas fa-file"></i> Edit Data
      </div>

      <div class="card-body">

        <form action="{{ route('rekam-medis.update', $pasien->no_rkm_medis) }}" method="post">
          @csrf
          @method('PUT')

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Rekam Medis</label>
            <div class="col-sm-9">
              <input type="text" name="rekam_medis" class="form-control" value="{{ $pasien->no_rkm_medis }}" readonly="">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">No Identitas</label>
            <div class="col-sm-9">
              <input type="text" name="no_identitas" class="form-control {{ $errors->has('no_identitas') ? 'is-invalid' : ''}}" value="{{ $pasien->no_ktp }}" autocomplete="off">
              @if($errors->has('no_identitas')) 
              <div class="invalid-feedback"> {{ $errors->first('no_identitas') }} </div>
              @endif
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Nama Pasien</label>
            <div class="col-sm-9">
              <input type="text" name="nama_pasien" class="form-control {{ $errors->has('nama_pasien') ? 'is-invalid' : ''}}" value="{{ $pasien->nm_pasien }}" oninput="this.value = this.value.toUpperCase()" autocomplete="off">
              @if($errors->has('nama_pasien')) 
              <div class="invalid-feedback"> {{ $errors->first('nama_pasien') }} </div>
              @endif
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Tempat</label>
            <div class="col-sm-9">
              <input type="text" name="tempat" class="form-control {{ $errors->has('tempat') ? 'is-invalid' : ''}}" value="{{ $pasien->tmp_lahir }}" oninput="this.value = this.value.toUpperCase()" autocomplete="off">
              @if($errors->has('tempat')) 
              <div class="invalid-feedback"> {{ $errors->first('tempat') }} </div>
              @endif
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Tanggal Lahir</label>
            <div class="col-sm-9">
              <input type="date" name="tanggal_lahir" class="form-control {{ $errors->has('tanggal_lahir') ? 'is-invalid' : ''}}" value="{{ $pasien->tgl_lahir }}" autocomplete="off">
              @if($errors->has('tanggal_lahir')) 
              <div class="invalid-feedback"> {{ $errors->first('tanggal_lahir') }} </div>
              @endif
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Jenis Kelamin</label>
            <div class="col-sm-9">
              <select name="jenis_kelamin" class="form-control">
                <option value="L" @if ($pasien->jk == 'L') selected @endif>Laki-Laki</option>
                <option value="P" @if ($pasien->jk == 'P') selected @endif>Perempuan</option>
              </select>
              @if($errors->has('jenis_kelamin')) 
              <div class="invalid-feedback"> {{ $errors->first('jenis_kelamin') }} </div>
              @endif
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Nama Ibu</label>
            <div class="col-sm-9">
              <input type="text" name="nama_ibu" class="form-control {{ $errors->has('nama_ibu') ? 'is-invalid' : ''}}" value="{{ $pasien->nm_ibu }}" oninput="this.value = this.value.toUpperCase()" autocomplete="off">
              @if($errors->has('nama_ibu')) 
              <div class="invalid-feedback"> {{ $errors->first('alamat') }} </div>
              @endif
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Alamat</label>
            <div class="col-sm-9">
              <input type="text" name="alamat" class="form-control {{ $errors->has('alamat') ? 'is-invalid' : ''}}" value="{{ $pasien->alamat }}" oninput="this.value = this.value.toUpperCase()" autocomplete="off">
              @if($errors->has('alamat')) 
              <div class="invalid-feedback"> {{ $errors->first('alamat') }} </div>
              @endif
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Golongan Darah</label>
            <div class="col-sm-9">
              <select name="golongan_darah" class="form-control">
                <option value="-" @if ($pasien->gol_darah == '-') selected @endif>-</option>
                <option value="A" @if ($pasien->gol_darah == 'A') selected @endif>A</option>
                <option value="B" @if ($pasien->gol_darah == 'B') selected @endif>B</option>
                <option value="O" @if ($pasien->gol_darah == 'O') selected @endif>O</option>
                <option value="AB" @if ($pasien->gol_darah == 'AB') selected @endif>AB</option>
              </select>
              @if($errors->has('golongan_darah')) 
              <div class="invalid-feedback"> {{ $errors->first('golongan_darah') }} </div>
              @endif
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Pekerjaan</label>
            <div class="col-sm-9">
              <input type="text" name="pekerjaan" class="form-control {{ $errors->has('pekerjaan') ? 'is-invalid' : ''}}" value="{{ $pasien->pekerjaan }}" oninput="this.value = this.value.toUpperCase()" autocomplete="off">
              @if($errors->has('pekerjaan')) 
              <div class="invalid-feedback"> {{ $errors->first('pekerjaan') }} </div>
              @endif
            </div>
          </div>

          <div class="form-group row">
           <label class="col-sm-3 col-form-label">Status Nikah</label>
           <div class="col-sm-9">
            <select name="status_nikah" class="form-control">
              <option value="BELUM MENIKAH" @if ($pasien->stts_nikah == 'BELUM MENIKAH') selected @endif>Belum Menikah</option>
              <option value="MENIKAH" @if ($pasien->stts_nikah == 'MENIKAH') selected @endif>Menikah</option>
              <option value="JANDA" @if ($pasien->stts_nikah == 'JANDA') selected @endif>Janda</option>
              <option value="DUDHA" @if ($pasien->stts_nikah == 'DUDHA') selected @endif>Dudha</option>
            </select>
            @if($errors->has('status_nikah')) 
            <div class="invalid-feedback"> {{ $errors->first('status_nikah') }} </div>
            @endif
          </div>
        </div>

        <div class="form-group row">
          <label class="col-sm-3 col-form-label">Agama</label>
          <div class="col-sm-9">
            <select name="agama" class="form-control">
              <option value="-" @if ($pasien->agama == '-') selected @endif>-</option>
              <option value="Islam" @if ($pasien->agama == 'Islam') selected @endif>Islam</option>
              <option value="Protestan" @if ($pasien->agama == 'Protestan') selected @endif>Protestan</option>
              <option value="Katolik" @if ($pasien->agama == 'Katolik') selected @endif>Katolik</option>
              <option value="Hindu" @if ($pasien->agama == 'Hindu') selected @endif>Hindu</option>
              <option value="Buddha" @if ($pasien->agama == 'Buddha') selected @endif>Buddha</option>
              <option value="Khonghucu" @if ($pasien->agama == 'Khonghucu') selected @endif>Khonghucu</option>
            </select>
            @if($errors->has('status_nikah')) 
            <div class="invalid-feedback"> {{ $errors->first('status_nikah') }} </div>
            @endif
          </div>
        </div>

        <div class="form-group row">
          <label class="col-sm-3 col-form-label">No Telpon</label>
          <div class="col-sm-9">
            <input type="text" name="no_telpon" class="form-control {{ $errors->has('no_telpon') ? 'is-invalid' : ''}}" value="{{ $pasien->no_tlp }}" autocomplete="off">
            @if($errors->has('no_telpon')) 
            <div class="invalid-feedback"> {{ $errors->first('no_telpon') }} </div>
            @endif
          </div>
        </div>

        <div class="form-group row">
          <label class="col-sm-3 col-form-label">Email</label>
          <div class="col-sm-9">
            <input type="text" name="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : ''}}" value="{{ $pasien->email }}" autocomplete="off">
            @if($errors->has('email')) 
            <div class="invalid-feedback"> {{ $errors->first('email') }} </div>
            @endif
          </div>
        </div>

        <div class="form-group row">
          <label class="col-sm-3 col-form-label">Pendidikan</label>
          <div class="col-sm-9">
            <select name="pendidikan" class="form-control">
              <option value="-" @if ($pasien->pnd == '-') selected @endif>-</option>
              <option value="TS" @if ($pasien->pnd == 'TS') selected @endif>TS</option>
              <option value="TK" @if ($pasien->pnd == 'TK') selected @endif>TK</option>
              <option value="SD" @if ($pasien->pnd == 'SD') selected @endif>SD</option>
              <option value="SMP" @if ($pasien->pnd == 'SMP') selected @endif>SMP</option>
              <option value="SMA" @if ($pasien->pnd == 'SMA') selected @endif>SMA</option>
              <option value="SLTA/SEDERAJAT" @if ($pasien->pnd == 'SLTA/SEDERAJAT') selected @endif>SLTA/SEDERAJAT</option>
              <option value="D1" @if ($pasien->pnd == 'D1') selected @endif>D1</option>
              <option value="D2" @if ($pasien->pnd == 'D2') selected @endif>D2</option>
              <option value="D3" @if ($pasien->pnd == 'D3') selected @endif>D3</option>
              <option value="D4" @if ($pasien->pnd == 'D4') selected @endif>D4</option>
              <option value="S1" @if ($pasien->pnd == 'S1') selected @endif>S1</option>
              <option value="S2" @if ($pasien->pnd == 'S2') selected @endif>S2</option>
              <option value="S3" @if ($pasien->pnd == 'S3') selected @endif>S3</option>
            </select>
            @if($errors->has('status_nikah')) 
            <div class="invalid-feedback"> {{ $errors->first('status_nikah') }} </div>
            @endif
          </div>
        </div>

        <div class="form-group row">
          <label class="col-sm-3 col-form-label">Penjamin</label>
          <div class="col-sm-9">
            <select name="penjamin" class="form-control {{ $errors->has('penjamin') ? 'is-invalid' : ''}}">
              @foreach($penjamin as $data)
              <option value="{{ $data->kd_pj }}" @if($pasien->kd_pj == $data->kd_pj) selected @endif>{{ $data->png_jawab }}</option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="form-group row">
          <label class="col-sm-3 col-form-label">No Penjamin</label>
          <div class="col-sm-9">
            <input type="text" name="no_bpjs" class="form-control {{ $errors->has('no_bpjs') ? 'is-invalid' : ''}}" value="{{ $pasien->no_peserta }}" autocomplete="off">
          </div>
        </div>

        <div class="form-group row">
          <label class="col-sm-3 col-form-label">Keluarga</label>
          <div class="col-sm-9">
            <select name="keluarga" class="form-control">
              <option value="AYAH" @if ($pasien->keluarga == 'AYAH') selected @endif>AYAH</option>
              <option value="IBU" @if ($pasien->keluarga == 'IBU') selected @endif>IBU</option>
              <option value="ISTRI" @if ($pasien->keluarga == 'ISTRI') selected @endif>ISTRI</option>
              <option value="SUAMI" @if ($pasien->keluarga == 'SUAMI') selected @endif>SUAMI</option>
              <option value="SAUDARA" @if ($pasien->keluarga == 'SAUDARA') selected @endif>SAUDARA</option>
              <option value="ANAK" @if ($pasien->keluarga == 'ANAK') selected @endif>ANAK</option>
            </select>
            @if($errors->has('keluarga')) 
            <div class="invalid-feedback"> {{ $errors->first('keluarga') }} </div>
            @endif
          </div>
        </div>

        <div class="form-group row">
          <label class="col-sm-3 col-form-label">Nama Keluarga</label>
          <div class="col-sm-9">
            <input type="text" name="nama_keluarga" class="form-control {{ $errors->has('nama_keluarga') ? 'is-invalid' : ''}}" value="{{ $pasien->namakeluarga }}" oninput="this.value = this.value.toUpperCase()" autocomplete="off">
            @if($errors->has('nama_keluarga')) <div class="invalid-feedback"> {{ $errors->first('nama_keluarga') }} </div>@endif
          </div>
        </div>

        <div class="form-group row">
          <label class="col-sm-3 col-form-label">Pekerjaan</label>
          <div class="col-sm-9">
            <input type="text" name="pekerjaan_pj" class="form-control {{ $errors->has('pekerjaan_pj') ? 'is-invalid' : ''}}" value="{{ $pasien->pekerjaanpj }}" oninput="this.value = this.value.toUpperCase()" autocomplete="off">
            @if($errors->has('pekerjaan_pj')) 
            <div class="invalid-feedback"> {{ $errors->first('pekerjaan_pj') }} </div>
            @endif
          </div>
        </div>

        <div class="form-group row">
          <label class="col-sm-3 col-form-label">Alamat</label>
          <div class="col-sm-9">
            <input type="text" name="alamat_pj" class="form-control {{ $errors->has('alamat_pj') ? 'is-invalid' : ''}}" value="{{ $pasien->alamatpj }}" oninput="this.value = this.value.toUpperCase()" autocomplete="off">
            @if($errors->has('alamat_pj')) 
            <div class="invalid-feedback"> {{ $errors->first('alamat_pj') }} </div>
            @endif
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