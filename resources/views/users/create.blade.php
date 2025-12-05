@extends('layouts.main')
@section('content') 

<div class="row mb-2">
  <div class="col-12 col-lg-6">
    <div class="card">
      <div class="card-header">
        <i class="fas fa-file"></i> Tambah User
      </div>
      <div class="card-body">


        <form action="{{ route('users.store') }}" method="post">
          @csrf

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">Pegawai</label>
            <div class="col-12 col-sm-9">
              <select name="pegawai" class="form-control">
                @foreach($pegawai as $data)
                <option value="{{ $data->nik }}">{{ $data->nama }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="form-group row mb-3">
            <label class="col-12 col-sm-3 col-form-label">Set Password</label>
            <div class="col-12 col-sm-9">
              <input type="text" name="password"
              class="form-control @error('password') is-invalid @enderror"
              value="{{ old('password') }}" autocomplete="off">
            </div>
          </div>

          <div class="form-group row">
            <label class="col-12 col-sm-3 col-form-label"></label>
            <div class="col-12 col-sm-9">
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
