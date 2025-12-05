@extends('layouts.main')
@section('content') 

<div class="row mb-2">
  <div class="col-12 col-lg-8">
    <div class="card">
      <div class="card-header">
        <i class="fas fa-file"></i> Tambah Data
      </div>
      <div class="card-body">

        <form action="{{ route('rekam-medis.store') }}" method="post">
          @csrf

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">No Identitas</label>
            <div class="col-12 col-sm-9">
              <input type="text" name="no_identitas" class="form-control @error('no_identitas') is-invalid @enderror" value="{{ old('no_identitas') }}" autocomplete="off">
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">Nama Pasien</label>
            <div class="col-12 col-sm-9">
              <input type="text" name="nama_pasien" class="form-control @error('nama_pasien') is-invalid @enderror" value="{{ old('nama_pasien') }}" oninput="this.value = this.value.toUpperCase()" autocomplete="off">
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">Tempat</label>
            <div class="col-12 col-sm-9">
              <input type="text" name="tempat" class="form-control @error('tempat') is-invalid @enderror" value="{{ old('tempat') }}" oninput="this.value = this.value.toUpperCase()" autocomplete="off">
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">Tanggal Lahir</label>
            <div class="col-12 col-sm-9">
              <input type="date" name="tanggal_lahir" class="form-control @error('tanggal_lahir') is-invalid @enderror" value="{{ old('tanggal_lahir') }}" autocomplete="off">
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">Jenis Kelamin</label>
            <div class="col-12 col-sm-9">
              <select name="jenis_kelamin" class="form-control @error('jenis_kelamin') is-invalid @enderror" value="{{ old('jenis_kelamin') }}">
                <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-Laki</option>
                <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
              </select>
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">Nama Ibu</label>
            <div class="col-12 col-sm-9">
              <input type="text" name="nama_ibu" class="form-control @error('nama_ibu') is-invalid @enderror" value="{{ old('nama_ibu') }}" oninput="this.value = this.value.toUpperCase()" autocomplete="off">
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">Alamat</label>
            <div class="col-12 col-sm-9">
              <input type="text" name="alamat" class="form-control @error('alamat') is-invalid @enderror" value="{{ old('alamat') }}" oninput="this.value = this.value.toUpperCase()" autocomplete="off">
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">Golongan Darah</label>
            <div class="col-12 col-sm-9">
              <select name="golongan_darah" class="form-control @error('golongan_darah') is-invalid @enderror" value="{{ old('golongan_darah') }}">
                <option value="-" {{ old('golongan_darah') == '-' ? 'selected' : '' }}>-</option>
                <option value="A" {{ old('golongan_darah') == 'A' ? 'selected' : '' }}>A</option>
                <option value="B" {{ old('golongan_darah') == 'B' ? 'selected' : '' }}>B</option>
                <option value="O" {{ old('golongan_darah') == 'O' ? 'selected' : '' }}>O</option>
                <option value="AB" {{ old('golongan_darah') == 'AB' ? 'selected' : '' }}>AB</option>
              </select>
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">Suku Bangsa</label>
            <div class="col-12 col-sm-9">
              <select name="suku_bangsa" class="form-control @error('suku_bangsa') is-invalid @enderror" value="{{ old('suku_bangsa') }}">
                @foreach($suku_bangsa as $data)
                <option value="{{ $data->id }}"
                  {{ old('suku_bangsa') == $data->id ? 'selected' : '' }}>
                  {{ $data->nama_suku_bangsa }}
                </option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">Bahasa Pasien</label>
            <div class="col-12 col-sm-9">
              <select name="bahasa_pasien" class="form-control @error('bahasa_pasien') is-invalid @enderror" value="{{ old('bahasa_pasien') }}">
                @foreach($bahasa_pasien as $data)
                <option value="{{ $data->id }}">{{ $data->nama_bahasa }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">Cacat Fisik</label>
            <div class="col-12 col-sm-9">
              <select name="cacat_fisik" class="form-control @error('cacat_fisik') is-invalid @enderror" value="{{ old('cacat_fisik') }}">
                @foreach($cacat_fisik as $data)
                <option value="{{ $data->id }}">{{ $data->nama_cacat }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">Pekerjaan</label>
            <div class="col-12 col-sm-9">
              <input type="text" name="pekerjaan" class="form-control @error('pekerjaan') is-invalid @enderror" value="{{ old('pekerjaan') }}" oninput="this.value = this.value.toUpperCase()" autocomplete="off">
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">Status Nikah</label>
            <div class="col-12 col-sm-9">
              <select name="status_nikah" class="form-control @error('status_nikah') is-invalid @enderror" value="{{ old('status_nikah') }}">
                <option value="BELUM MENIKAH" {{ old('status_nikah') == 'BELUM MENIKAH' ? 'selected' : '' }}>BELUM MENIKAH</option>
                <option value="MENIKAH" {{ old('status_nikah') == 'MENIKAH' ? 'selected' : '' }}>MENIKAH</option>
                <option value="JANDA" {{ old('status_nikah') == 'JANDA' ? 'selected' : '' }}>JANDA</option>
                <option value="DUDHA" {{ old('status_nikah') == 'DUDHA' ? 'selected' : '' }}>DUDHA</option>
              </select>
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">Agama</label>
            <div class="col-12 col-sm-9">
              <select name="agama" class="form-control @error('agama') is-invalid @enderror" value="{{ old('agama') }}">
                <option value="-" {{ old('agama') == '-' ? 'selected' : '' }}>-</option>
                <option value="ISLAM" {{ old('agama') == 'ISLAM' ? 'selected' : '' }}>ISLAM</option>
                <option value="PROTESTAN" {{ old('agama') == 'PROTESTAN' ? 'selected' : '' }}>PROTESTAN</option>
                <option value="KATOLIK" {{ old('agama') == 'KATOLIK' ? 'selected' : '' }}>KATOLIK</option>
                <option value="HINDU" {{ old('agama') == 'HINDU' ? 'selected' : '' }}>HINDU</option>
                <option value="BUDDHA" {{ old('agama') == 'BUDDHA' ? 'selected' : '' }}>BUDDHA</option>
                <option value="KHONGHUCU" {{ old('agama') == 'KHONGHUCU' ? 'selected' : '' }}>KHONGHUCU</option>
              </select>
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">No Telpon</label>
            <div class="col-12 col-sm-9">
              <input type="text" name="no_telpon" class="form-control @error('no_telpon') is-invalid @enderror" value="{{ old('no_telpon') }}" autocomplete="off">
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">Email</label>
            <div class="col-12 col-sm-9">
              <input type="text" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" autocomplete="off">
            </div>
          </div>

          {{-- <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">Pendidikan</label>
            <div class="col-12 col-sm-9">
              <select name="pendidikan" class="form-control @error('pendidikan') is-invalid @enderror" value="{{ old('pendidikan') }}">
                <option value="-">-</option>
                <option value="TS">TS</option>
                <option value="TK">TK</option>
                <option value="SD">SD</option>
                <option value="SMP">SMP</option>
                <option value="SMA">SMA</option>
                <option value="SLTA/SEDERAJAT">SLTA/SEDERAJAT</option>
                <option value="D1">D1</option>
                <option value="D2">D2</option>
                <option value="D3">D3</option>
                <option value="D4">D4</option>
                <option value="S1">S1</option>
                <option value="S2">S2</option>
                <option value="S3">S3</option>
              </select>
            </div>
          </div> --}}

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">Penjamin</label>
            <div class="col-12 col-sm-9">
              <select name="penjamin" class="form-control @error('penjamin') is-invalid @enderror" value="{{ old('penjamin') }}">
                @foreach($penjamin as $data)
                <option value="{{ $data->kd_pj }}">{{ $data->png_jawab }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">No Asuransi</label>
            <div class="col-12 col-sm-9">
              <input type="text" name="no_bpjs" class="form-control @error('no_bpjs') is-invalid @enderror" value="{{ old('no_bpjs') }}" autocomplete="off">
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">Penjamin</label>
            <div class="col-12 col-sm-9">
              <select name="keluarga" class="form-control @error('keluarga') is-invalid @enderror" value="{{ old('keluarga') }}">
                <option value="AYAH" {{ old('keluarga') == 'AYAH' ? 'selected' : '' }}>AYAH</option>
                <option value="IBU" {{ old('keluarga') == 'IBU' ? 'selected' : '' }}>IBU</option>
                <option value="ISTRI" {{ old('keluarga') == 'ISTRI' ? 'selected' : '' }}>ISTRI</option>
                <option value="SUAMI" {{ old('keluarga') == 'SUAMI' ? 'selected' : '' }}>SUAMI</option>
                <option value="SAUDARA" {{ old('keluarga') == 'SAUDARA' ? 'selected' : '' }}>SAUDARA</option>
                <option value="ANAK" {{ old('keluarga') == 'ANAK' ? 'selected' : '' }}>ANAK</option>
              </select>
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">Nama Penjamin</label>
            <div class="col-12 col-sm-9">
              <input type="text" name="nama_keluarga" class="form-control @error('nama_keluarga') is-invalid @enderror" value="{{ old('nama_keluarga') }}" oninput="this.value = this.value.toUpperCase()" autocomplete="off">
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">Pekerjaan Penjamin</label>
            <div class="col-12 col-sm-9">
              <input type="text" name="pekerjaan_pj" class="form-control @error('pekerjaan_pj') is-invalid @enderror" value="{{ old('pekerjaan_pj') }}" oninput="this.value = this.value.toUpperCase()" autocomplete="off">
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">Alamat Penjamin</label>
            <div class="col-12 col-sm-9">
              <input type="text" name="alamat_pj" class="form-control @error('alamat_pj') is-invalid @enderror" value="{{ old('alamat_pj') }}" oninput="this.value = this.value.toUpperCase()" autocomplete="off">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-12 col-sm-3 col-form-label"></label>
            <div class="col-12 col-sm-9">
              <button class="btn btn-success">
                <i class="far fa-save"></i> Simpan
              </button>
            </div>
          </div>

        </form>
      </div>
    </div>

  </div>
</div>

@endsection

{{-- @push('scripts')

<script type="text/javascript">

  $(document).ready(function() { 
    $("#provinsi").append('<option value="">Pilih</option>'); 
    $("#kabupaten").html(''); 
    $("#kecamatan").html(''); 
    $("#kelurahan").html(''); 

    url = 'https://api.hubungkan.my.id/wilayah/provinsi.php'; 
    $.ajax({ url: url, 
      type: 'GET', 
      dataType: 'json',
      success: function(result) { 
        for (var i = 0; i < result.length; i++) 
          $("#provinsi").append('<option value="' + result[i].id_provinsi + '">' + result[i].nama_provinsi + '</option>'); 
      } 
    }); 
  }); 

  $("#provinsi").change(function(){ 
    var id_provinsi = $("#provinsi").val(); 
    var url = 'https://rsudef.my.id/api/wilayah/kabupaten.php?id=' + id_provinsi; 
    $("#kabupaten").html(''); 
    $("#kecamatan").html(''); 
    $("#kelurahan").html(''); 
    $.ajax({ url : url, 
      type: 'GET', 
      dataType : 'json', 
      success : function(result){ 
        for(var i = 0; i < result.length; i++) 
          $("#kabupaten").append('<option value="'+ result[i].id_kabupaten +'">' + result[i].nama_kabupaten + '</option>'); 
      } 
    });  
  }); 

  $("#kabupaten").change(function(){ 
    var id_kabupaten = $("#kabupaten").val(); 
    var url = 'https://rsudef.my.id/api/wilayah/kecamatan.php?id=' + id_kabupaten;  
    $("#kecamatan").html(''); 
    $("#kelurahan").html('');  
    $.ajax({ url : url, 
      type: 'GET', 
      dataType : 'json', 
      success : function(result){ 
        for(var i = 0; i < result.length; i++) 
          $("#kecamatan").append('<option value="'+ result[i].id_kecamatan +'">' + result[i].nama_kecamatan + '</option>'); 
      } 
    });  
  }); 

  $("#kecamatan").change(function(){ 
    var id_kecamatan = $("#kecamatan").val(); 
    var url = 'https://rsudef.my.id/api/wilayah/kelurahan.php?id=' + id_kecamatan; 
    $("#kelurahan").html('');  
    $.ajax({ url : url, 
      type: 'GET', 
      dataType : 'json', 
      success : function(result){ 
        for(var i = 0; i < result.length; i++) 
          $("#kelurahan").append('<option value="'+ result[i].id_kelurahan +'">' + result[i].nama_kelurahan + '</option>'); 
      } 
    });  
  }); 

  $(document).ready(function() { 
    $("#provinsi_pj").append('<option value="">Pilih</option>'); 
    $("#kabupaten_pj").html(''); 
    $("#kecamatan_pj").html(''); 
    $("#kelurahan_pj").html(''); 

    url = 'https://rsudef.my.id/api/wilayah/provinsi.php'; 
    $.ajax({ url: url, 
      type: 'GET', 
      dataType: 'json',
      success: function(result) { 
        for (var i = 0; i < result.length; i++) 
          $("#provinsi_pj").append('<option value="' + result[i].id_provinsi + '">' + result[i].nama_provinsi + '</option>'); 
      } 
    }); 
  }); 

  $("#provinsi_pj").change(function(){ 
    var id_provinsi = $("#provinsi_pj").val(); 
    var url = 'https://rsudef.my.id/api/wilayah/kabupaten.php?id=' + id_provinsi; 
    $("#kabupaten_pj").html(''); 
    $("#kecamatan_pj").html(''); 
    $("#kelurahan_pj").html(''); 
    $.ajax({ url : url, 
      type: 'GET', 
      dataType : 'json', 
      success : function(result){ 
        for(var i = 0; i < result.length; i++) 
          $("#kabupaten_pj").append('<option value="'+ result[i].id_kabupaten +'">' + result[i].nama_kabupaten + '</option>'); 
      } 
    });  
  }); 

  $("#kabupaten_pj").change(function(){ 
    var id_kabupaten = $("#kabupaten_pj").val(); 
    var url = 'https://rsudef.my.id/api/wilayah/kecamatan.php?id=' + id_kabupaten;  
    $("#kecamatan_pj").html(''); 
    $("#kelurahan_pj").html('');  
    $.ajax({ url : url, 
      type: 'GET', 
      dataType : 'json', 
      success : function(result){ 
        for(var i = 0; i < result.length; i++) 
          $("#kecamatan_pj").append('<option value="'+ result[i].id_kecamatan +'">' + result[i].nama_kecamatan + '</option>'); 
      } 
    });  
  }); 

  $("#kecamatan_pj").change(function(){ 
    var id_kecamatan = $("#kecamatan_pj").val(); 
    var url = 'https://rsudef.my.id/api/wilayah/kelurahan.php?id=' + id_kecamatan; 
    $("#kelurahan_pj").html('');  
    $.ajax({ url : url, 
      type: 'GET', 
      dataType : 'json', 
      success : function(result){ 
        for(var i = 0; i < result.length; i++) 
          $("#kelurahan_pj").append('<option value="'+ result[i].id_kelurahan +'">' + result[i].nama_kelurahan + '</option>'); 
      } 
    });  
  }); 

</script>

@endpush --}}