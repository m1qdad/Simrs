@extends('layouts.main')
@section('content')

<div class="row mb-2">
  <div class="col-12 col-lg-6">
    <div class="card">
      <div class="card-header">
        <i class="fas fa-file"></i> Tambah Pegawai
      </div>
      <div class="card-body">

        <form action="{{ route('pegawai.store') }}" method="post">
          @csrf

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">No Pegawai</label>
            <div class="col-12 col-sm-9">
              <input type="text" name="no_pegawai"
              class="form-control @error('no_pegawai') is-invalid @enderror"
              value="{{ old('no_pegawai') }}" autocomplete="off">
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">Nama</label>
            <div class="col-12 col-sm-9">
              <input type="text" name="nama"
              class="form-control @error('nama') is-invalid @enderror"
              value="{{ old('nama') }}" autocomplete="off">
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">Jenis Kelamin</label>
            <div class="col-12 col-sm-9">
              <select name="jenis_kelamin" class="form-control @error('jenis_kelamin') is-invalid @enderror">
                <option value="Pria" {{ old('jenis_kelamin') == 'Pria' ? 'selected' : '' }}>Pria</option>
                <option value="Wanita" {{ old('jenis_kelamin') == 'Wanita' ? 'selected' : '' }}>Wanita</option>
              </select>
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">Tempat</label>
            <div class="col-12 col-sm-9">
              <input type="text" name="tempat"
              class="form-control @error('tempat') is-invalid @enderror"
              value="{{ old('tempat') }}" autocomplete="off">
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">Tanggal Lahir</label>
            <div class="col-12 col-sm-9">
              <input type="date" name="tanggal_lahir"
              class="form-control @error('tanggal_lahir') is-invalid @enderror"
              value="{{ old('tanggal_lahir') }}">
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">No KTP</label>
            <div class="col-12 col-sm-9">
              <input type="text" name="no_ktp"
              class="form-control @error('no_ktp') is-invalid @enderror"
              value="{{ old('no_ktp') }}" autocomplete="off">
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">Jabatan</label>
            <div class="col-12 col-sm-9">
              <input type="text" name="jabatan"
              class="form-control @error('jabatan') is-invalid @enderror"
              value="{{ old('jabatan') }}" autocomplete="off">
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">Departemen</label>
            <div class="col-12 col-sm-9">
              <select name="departemen" class="form-control @error('departemen') is-invalid @enderror">
                @foreach($departemen as $data)
                <option value="{{ $data->dep_id }}"
                  {{ old('departemen') == $data->dep_id ? 'selected' : '' }}>
                  {{ $data->nama }}
                </option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">(Akses User Role)</label>
            <div class="col-12 col-sm-9">
              <select name="bidang" class="form-control @error('bidang') is-invalid @enderror">
                @foreach($bidang as $data)
                <option value="{{ $data->nama }}"
                  {{ old('bidang') == $data->nama ? 'selected' : '' }}>
                  {{ $data->nama }}
                </option>
                @endforeach
              </select>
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
