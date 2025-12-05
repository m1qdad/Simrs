@extends('layouts.main')
@section('title', 'Kodesatuan')

@section('content')

    <div class="row">

        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-fw fa-list"></i> Kodesatuan
                </div>
                <div class="card-body">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    {{-- Form input data --}}
                    <form action="{{ route('kode-satuan.store') }}" method="post">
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
                                <input type="text" name="kode"
                                    class="form-control @error('kode') is-invalid @enderror" value="{{ old('kode') }}">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Satuan</label>
                            <div class="col-sm-9">
                                <input type="text" name="Satuan"
                                    class="form-control @error('Satuan') is-invalid @enderror">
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
