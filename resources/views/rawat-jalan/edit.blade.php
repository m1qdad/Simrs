@extends('layouts.main')
@section('content')

<div class="row mb-2">
  <div class="col-12 col-lg-6">
    <div class="card">
      <div class="card-header">
        <i class="fas fa-file"></i> Edit Rawat Jalan
      </div>
      <div class="card-body">

        <form action="{{ route('rawat-jalan.update', Crypt::encryptString($rawat_jalan->no_rawat)) }}" method="post">
          @csrf
          @method('PUT')

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">No Rawat</label>
            <div class="col-12 col-sm-9">
              <input type="text" name="no_rawat" class="form-control" value="{{ $rawat_jalan->no_rawat }}" readonly="">
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">Rekam Medis</label>
            <div class="col-12 col-sm-9">
              <input type="text" name="rekam_medis" class="form-control" value="{{ $rawat_jalan->no_rkm_medis }}" readonly="">
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">Nama Pasien</label>
            <div class="col-12 col-sm-9">
              <input type="text" name="nama_pasien" class="form-control" value="{{ $rawat_jalan->nm_pasien }}" readonly="">
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">Poliklinik</label>
            <div class="col-12 col-sm-9">
              <select name="poliklinik" class="form-control">
                @foreach($poliklinik as $data)
                <option value="{{ $data->kd_poli }}" @if($rawat_jalan->kd_poli == $data->kd_poli) selected @endif>{{ $data->nm_poli }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">Dokter</label>
            <div class="col-12 col-sm-9">
              <select name="dokter" class="form-control">
                @foreach($dokter as $data)
                <option value="{{ $data->kd_dokter }}" @if($rawat_jalan->kd_dokter == $data->kd_dokter) selected @endif>{{ $data->nm_dokter }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">Penjamin</label>
            <div class="col-12 col-sm-9">
              <select name="penjamin" class="form-control">
                @foreach($penjamin as $data)
                <option value="{{ $data->kd_pj }}" @if($rawat_jalan->kd_pj == $data->kd_pj) selected @endif>{{ $data->png_jawab }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label"></label>
            <div class="col-12 col-sm-9">
              <button type="submit" class="btn btn-warning">
                <i class="far fa-save"></i> Update
              </button>
            </div>
          </div>

        </form>
      </div>

    </div>
  </div>
</div>

@endsection