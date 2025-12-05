@extends('layouts.main')
@section('content') 

<div class="row mb-2">
  <div class="col-12 col-lg-6">
    <div class="card">
      <div class="card-header">
        <i class="fas fa-file"></i> Tambah Rawat Jalan
      </div>
      <div class="card-body">

        <form action="{{ route('rawat-jalan.store') }}" method="post">
          @csrf

          <input type="hidden" name="no_telpon" id="no_telpon">
          <input type="hidden" name="penanggung_jawab" id="penanggung_jawab" value="{{ old('penanggung_jawab') }}">
          <input type="hidden" name="hubungan" id="hubungan" value="{{ old('hubungan') }}">
          <input type="hidden" name="alamat_pj" id="alamat_pj" value="{{ old('alamat') }}">

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">No Identitas</label>
            <div class="col-12 col-sm-9">
              <input type="text" name="no_ktp" id="no_ktp" class="form-control" placeholder="Cari...">
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">Rekam Medis</label>
            <div class="col-12 col-sm-9">
              <input type="text" name="rekam_medis" id="rekam_medis" class="form-control {{ $errors->has('rekam_medis') ? 'is-invalid' : ''}}" value="{{ old('rekam_medis') }}" readonly="">
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">Nama Pasien</label>
            <div class="col-12 col-sm-9">
              <input type="text" name="nama_pasien" id="nama_pasien" class="form-control" readonly="">
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">Tanggal Lahir</label>
            <div class="col-12 col-sm-9">
              <input type="text" name="tanggal_lahir" id="tanggal_lahir" class="form-control" readonly="">
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">Asuransi</label>
            <div class="col-12 col-sm-9">
              <input type="text" name="penjamin" id="penjamin" class="form-control" readonly="">
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">No Asuransi</label>
            <div class="col-12 col-sm-9">
              <input type="text" name="no_kartu" id="no_kartu" class="form-control" readonly="">
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">Poliklinik</label>
            <div class="col-12 col-sm-9">
              <select name="poliklinik" class="form-control">
                @foreach($poliklinik as $data)
                <option value="{{ $data->kd_poli }}">{{ $data->nm_poli }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">Dokter</label>
            <div class="col-12 col-sm-9">
              <select name="dokter" class="form-control">
                @foreach($dokter as $data)
                <option value="{{ $data->kd_dokter }}">{{ $data->nm_dokter }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">Penjamin</label>
            <div class="col-12 col-sm-9">
              <select name="penjamin" class="form-control">
                @foreach($penjamin as $data)
                <option value="{{ $data->kd_pj }}">{{ $data->png_jawab }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label"></label>
            <div class="col-sm-9">
              <button type="submit" class="btn btn-success">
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

@push('scripts')

<script type="text/javascript">
  $(document).ready(function() {
    $("#no_ktp").autocomplete({
      minLength: 6,
      source: function( request, response ) {
        $.ajax({
          url: "{{ route('search.pasien') }}",
          dataType: "json",
          data: {no_ktp: request.term},
          success: function(data) {response(data);}
        });
      },
      select: function(event, ui){
        event.preventDefault();
        $("#no_ktp").val(ui.item.no_ktp);
        $("#rekam_medis").val(ui.item.no_rkm_medis);
        $("#nama_pasien").val(ui.item.nm_pasien);
        $("#tanggal_lahir").val(ui.item.tgl_lahir);
        $("#no_telpon").val(ui.item.no_tlp);
        $("#tgl_daftar").val(ui.item.tgl_daftar);
        $("#penanggung_jawab").val(ui.item.namakeluarga);
        $("#hubungan").val(ui.item.keluarga);
        $("#alamat_pj").val(ui.item.alamatpj);
        $("#penjamin").val(ui.item.png_jawab);
        $("#no_kartu").val(ui.item.no_peserta);
      },
      focus: function (event, ui) {
        event.preventDefault();
        $("#no_ktp").val(ui.item.no_ktp);
      }
    }).autocomplete( "instance" )._renderItem = function( ul, item ) {
      return $("<li>")
      .append("<dd><small>"+item.no_ktp+" ("+item.nm_pasien +")</small></dd>")
      .appendTo( ul );
    };
  });

</script>

@endpush