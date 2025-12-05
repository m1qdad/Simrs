@extends('layouts.main')
@section('title', 'Dokter')

@section('content') 

<div class="row">

  <div class="col-md-8">
    <div class="card">
      <div class="card-header">
        <i class="fas fa-fw fa-list"></i> Dokter
      </div>
      <div class="card-body">
        <form action="{{ url('/dokter') }}" method="post">
          @csrf

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Nama</label>
            <div class="col-sm-9">
              <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" id="nama" placeholder="Cari...">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">NIK</label>
            <div class="col-sm-9">
              <input type="text" name="nik" class="form-control @error('nik') is-invalid @enderror" id="nik">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">JK</label>
            <div class="col-sm-9">
              <input type="text" name="jk" class="form-control @error('jk') is-invalid @enderror" id="jk">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Tempat</label>
            <div class="col-sm-9">
              <input type="text" name="tempat" class="form-control @error('tempat') is-invalid @enderror" id="tempat">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Tanggal Lahir</label>
            <div class="col-sm-9">
              <input type="date" name="tgl_lahir" class="form-control @error('tgl_lahir') is-invalid @enderror" id="tgl_lahir">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">GD</label>
            <div class="col-sm-9">
              <select name="gd" class="form-control">
                <option value="-">-</option>
                <option value="A">A</option>
                <option value="B">B</option>
                <option value="AB">AB</option>
                <option value="O">O</option>
              </select>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Alamat</label>
            <div class="col-sm-9">
              <input type="text" name="alamat" class="form-control @error('alamat') is-invalid @enderror" id="alamat">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Agama</label>
            <div class="col-sm-9">
              <select name="agama" class="form-control">
                <option value="Islam">Islam</option>
                <option value="Protestan">Protestan</option>
                <option value="Katolik">Katolik</option>
                <option value="Hindu">Hindu</option>
                <option value="Buddha">Buddha</option>
                <option value="Konghucu">Konghucu</option>
              </select>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">No Telp</label>
            <div class="col-sm-9">
              <input type="text" name="no_telp" class="form-control @error('no_telp') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Status</label>
            <div class="col-sm-9">
              <select name="status" class="form-control">
                <option value="BELUM MENIKAH">BELUM MENIKAH</option>
                <option value="MENIKAH">MENIKAH</option>
                <option value="DUDHA">DUDHA</option>
                <option value="JANDA">JANDA</option>
              </select>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Spesialis</label>
            <div class="col-sm-9">
              <select name="spesialis" class="form-control">
                @foreach($spesialis as $data)
                <option value="{{ $data->kd_sps }}">{{ $data->nm_sps }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Alumni</label>
            <div class="col-sm-9">
              <input type="text" name="alumni" class="form-control @error('alumni') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">No Ijin</label>
            <div class="col-sm-9">
              <input type="text" name="no_ijin" class="form-control @error('no_ijin') is-invalid @enderror">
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

@push('scripts')

<script type="text/javascript">

  $(document).ready(function() {
    $("#nama").autocomplete({
      minLength: 3,
      source: function( request, response ) {
        $.ajax({
          url: "{{ url('/search/pegawai') }}",
          dataType: "json",
          data: {nama: request.term},
          success: function(data) {response(data);}
        });
      },
      select: function(event, ui){
        event.preventDefault();
        $("#nama").val(ui.item.nama);
        $("#nik").val(ui.item.nik);
        $("#jk").val(ui.item.jk);
        $("#tempat").val(ui.item.tmp_lahir);
        $("#tgl_lahir").val(ui.item.tgl_lahir);
        $("#alamat").val(ui.item.alamat);
      },
      focus: function (event, ui) {
        event.preventDefault();
        $("#nama").val(ui.item.nama);
      }
    }).autocomplete( "instance" )._renderItem = function( ul, item ) {
      return $("<li>")
      .append("<dd><small>" + item.nik + " | " + item.nama + "</small></dd>")
      .appendTo( ul );
    };
  });

</script>

@endpush