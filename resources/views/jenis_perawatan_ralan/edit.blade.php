@extends('layouts.main')
@section('title', 'Jenis Perawatan Ralan')

@section('content')

<div class="row">

  <div class="col-md-6">
    <div class="card">
      <div class="card-header">
        <i class="fas fa-fw fa-list"></i> Edit Jenis Perawatan Ralan
      </div>
      <div class="card-body">
        <form action="{{ url('/jenis_perawatan_ralan', ['id' => $jenis_perawatan_ralan->kd_jenis_prw]) }}" method="post">
          @csrf
          @method('PUT')

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Kode</label>
            <div class="col-sm-9">
              <input type="text" name="kode" value="{{ $jenis_perawatan_ralan->kd_jenis_prw }}" class="form-control @error('kode') is-invalid @enderror" readonly="">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Nama</label>
            <div class="col-sm-9">
              <input type="text" name="nama" value="{{ $jenis_perawatan_ralan->nm_perawatan }}" class="form-control @error('nama') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Kategori</label>
            <div class="col-sm-9">
              <select name="kategori" class="form-control">
                @foreach($kategori_perawatan as $data)
                <option value="{{ $data->kd_kategori }}" @if($jenis_perawatan_ralan->kd_kategori) selected @endif>{{ $data->nm_kategori }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Material</label>
            <div class="col-sm-9">
              <input type="text" name="material" value="{{ $jenis_perawatan_ralan->material }}" class="form-control @error('material') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">BHP</label>
            <div class="col-sm-9">
              <input type="text" name="bhp" value="{{ $jenis_perawatan_ralan->bhp }}" class="form-control @error('bhp') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Tarif Dokter</label>
            <div class="col-sm-9">
              <input type="text" name="tarif_dokter" value="{{ $jenis_perawatan_ralan->tarif_tindakandr }}" class="form-control @error('tarif_dokter') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Tarif Perawat</label>
            <div class="col-sm-9">
              <input type="text" name="tarif_perawat" value="{{ $jenis_perawatan_ralan->tarif_tindakanpr }}" class="form-control @error('tarif_perawat') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">KSO</label>
            <div class="col-sm-9">
              <input type="text" name="kso" value="{{ $jenis_perawatan_ralan->kso }}" class="form-control @error('kso') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Manajemen</label>
            <div class="col-sm-9">
              <input type="text" name="manajemen" value="{{ $jenis_perawatan_ralan->menejemen }}" class="form-control @error('manajemen') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Total Tarif Dokter</label>
            <div class="col-sm-9">
              <input type="text" name="total_tarif_dokter" value="{{ $jenis_perawatan_ralan->total_byrdr }}" class="form-control @error('total_tarif_dokter') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Total Tarif Perawat</label>
            <div class="col-sm-9">
              <input type="text" name="total_tarif_perawat" value="{{ $jenis_perawatan_ralan->total_byrpr }}" class="form-control @error('total_tarif_perawat') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Total Tarif Dokter Perawat</label>
            <div class="col-sm-9">
              <input type="text" name="total_tarif_dokter_perawat" value="{{ $jenis_perawatan_ralan->total_byrdrpr }}" class="form-control @error('total_tarif_dokter_perawat') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Penjamin</label>
            <div class="col-sm-9">
              <select name="penjamin" class="form-control">
                @foreach($penjamin as $data)
                <option value="{{ $data->kd_pj }}" @if($jenis_perawatan_ralan->kd_pj == $data->kd_pj) selected @endif>{{ $data->png_jawab }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Poliklinik</label>
            <div class="col-sm-9">
              <select name="poliklinik" class="form-control">
                @foreach($poliklinik as $data)
                <option value="{{ $data->kd_poli }}" @if($jenis_perawatan_ralan->kd_poli == $data->kd_poli) selected @endif>{{ $data->nm_poli }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Statu</label>
            <div class="col-sm-9">
              <select name="status" class="form-control">
                <option value="1" @if($jenis_perawatan_ralan->status == 1) selected @endif>Aktif</option>
                <option value="0" @if($jenis_perawatan_ralan->status == 0) selected @endif>Non Aktif</option>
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