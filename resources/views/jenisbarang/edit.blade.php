@extends('layouts.main')
@section('title', 'Jenis Barang')

@section('content')

<div class="row">

  <div class="col-md-6">
    <div class="card">
      <div class="card-header">
        <i class="fas fa-fw fa-list"></i> Jenis Barang
      </div>
      <div class="card-body">
        <form action="{{ url('/jenisbarang', ['id' => $jenisbarang->kdjns]) }}" method="post">
          @csrf
          @method('PUT')
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Kode</label>
            <div class="col-sm-9">
              <input type="text" name="kode" value="{{ $jenisbarang->kdjns }}" class="form-control @error('kode') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Nama Barang</label>
            <div class="col-sm-9">
              <input type="text" name="nama" value="{{ $jenisbarang->nama }}" class="form-control @error('Satuan') is-invalid @enderror">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Keterangan</label>
            <div class="col-sm-9">
              <input type="text" name="keterangan" value="{{ $jenisbarang->keterangan }}" class="form-control @error('Satuan') is-invalid @enderror">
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
