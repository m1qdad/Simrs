@extends('layouts.main')
@section('title', 'Jenis Perawatan Ralan')

@section('content') 

<div class="row">

  <div class="col-md-8">
    <div class="card">
      <div class="card-header">
        <i class="fas fa-fw fa-list"></i> Jenis Perawatan Ralan
      </div>
      <div class="card-body">
        <form action="{{ url('/jenis_perawatan_ralan') }}" method="post">
          @csrf

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Kode Terakhir</label>
            <div class="col-sm-9">
              <b>{{ $max_kode }}</b>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Kode</label>
            <div class="col-sm-9">
              <input type="text" name="kode" class="form-control @error('kode') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Nama</label>
            <div class="col-sm-9">
              <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Kategori</label>
            <div class="col-sm-9">
              <select name="kategori" class="form-control">
                @foreach($kategori_perawatan as $data)
                <option value="{{ $data->kd_kategori }}">{{ $data->nm_kategori }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Material</label>
            <div class="col-sm-9">
              <input type="text" name="material" class="form-control @error('material') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">BHP</label>
            <div class="col-sm-9">
              <input type="text" name="bhp" class="form-control @error('bhp') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Tarif Dokter</label>
            <div class="col-sm-9">
              <input type="text" name="tarif_dokter" class="form-control @error('tarif_dokter') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Tarif Perawat</label>
            <div class="col-sm-9">
              <input type="text" name="tarif_perawat" class="form-control @error('tarif_perawat') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">KSO</label>
            <div class="col-sm-9">
              <input type="text" name="kso" class="form-control @error('kso') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Manajemen</label>
            <div class="col-sm-9">
              <input type="text" name="manajemen" class="form-control @error('manajemen') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Total Tarif Dokter</label>
            <div class="col-sm-9">
              <input type="text" name="total_tarif_dokter" class="form-control @error('total_tarif_dokter') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Total Tarif Perawat</label>
            <div class="col-sm-9">
              <input type="text" name="total_tarif_perawat" class="form-control @error('total_tarif_perawat') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Total Tarif Dokter Perawat</label>
            <div class="col-sm-9">
              <input type="text" name="total_tarif_dokter_perawat" class="form-control @error('total_tarif_dokter_perawat') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Penjamin</label>
            <div class="col-sm-9">
              <select name="penjamin" class="form-control">
                @foreach($penjamin as $data)
                <option value="{{ $data->kd_pj }}">{{ $data->png_jawab }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Poliklinik</label>
            <div class="col-sm-9">
              <select name="poliklinik" class="form-control">
                @foreach($poliklinik as $data)
                <option value="{{ $data->kd_poli }}">{{ $data->nm_poli }}</option>
                @endforeach
              </select>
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