@extends('layouts.main')
@section('title', 'Kodesatuan')

@section('content')

    <div class="row">

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-fw fa-list"></i> Kodesatuan
                </div>
                <div class="card-body">
                    <form action="{{ route('kode-satuan.update', ['kode_satuan' => $kodesatuan->kode_sat]) }}" method="post">
                        @csrf
                        @method('PUT')

                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Kode</label>
                            <div class="col-sm-9">
                                <input type="text" name="kode" value="{{ $kodesatuan->kode_sat }}"
                                    class="form-control @error('kode') is-invalid @enderror">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Satuan</label>
                            <div class="col-sm-9">
                                <input type="text" name="Satuan" value="{{ $kodesatuan->satuan }}"
                                    class="form-control @error('Satuan') is-invalid @enderror">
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
