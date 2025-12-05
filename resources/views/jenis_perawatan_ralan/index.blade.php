@extends('layouts.main')
@section('title', 'Jenis Perawatan Ralan')

@section('content') 

<div class="row">

  <div class="col-md-12">
    <div class="card">
      <div class="card-header">
        <i class="fas fa-fw fa-list"></i> Jenis Perawatan Ralan
      </div>
      <div class="card-body">

        <form action="" method="get">
          <div class="form-group row">
            <div class="col-sm-2 col-md-2">
              <a href="{{ url('/jenis_perawatan_ralan/create') }}" class="btn btn-primary btn-sm">
                <i class="fa fa-plus"></i> Tambah
              </a>
            </div>    
            <div class="col-sm-6 col-md-6">
              <input type="text" name="search" class="form-control" placeholder="Cari..." autocomplete="off">
            </div>
            <div class="col-sm-2 col-md-2">
              <button type="submit" class="btn btn-primary btn-sm">
                <i class="fa fa-search"></i> Cari
              </button>
            </div>
          </div>
        </form> 

        <div class="table-responsive">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Material</th>
                <th>BHP</th>
                <th>Tarif Dokter</th>
                <th>Tarif Perawat</th>
                <th>KSO</th>
                <th>Manajemen</th>
                <th>Total Bayar Dokter</th>
                <th>Total Bayar Perawat</th>
                <th>Total Bayar Dokter & Perawat</th>
                <th>Penjamin</th>
                <th>Poliklinik</th>
                <th>Status</th>
                <th>#</th>
              </tr>
            </thead>
            <tbody>
              @foreach($jenis_perawatan_ralan as $data)
              <tr>
                <td>{{ $data->kd_jenis_prw }}</td>
                <td>{{ $data->nm_perawatan }}</td>
                <td>{{ $data->nm_kategori }}</td>
                <td>{{ $data->material }}</td>
                <td>{{ $data->bhp }}</td>
                <td>{{ $data->tarif_tindakandr }}</td>
                <td>{{ $data->tarif_tindakanpr }}</td>
                <td>{{ $data->kso }}</td>
                <td>{{ $data->menejemen }}</td>
                <td>{{ $data->total_byrdr }}</td>
                <td>{{ $data->total_byrpr }}</td>
                <td>{{ $data->total_byrdrpr }}</td>
                <td>{{ $data->png_jawab }}</td>
                <td>{{ $data->nm_poli }}</td>
                <td>@if($data->status == 1) Aktif @else Non Aktif @endif</td>
                <td>
                  <div class="btn-group" role="group">
                    <a href="{{ url('/jenis_perawatan_ralan', ['id' => $data->kd_jenis_prw]) . '/edit' }}" class="btn btn-sm btn-warning mr-1">
                      <i class="fas fa-fw fa-pencil-alt"></i>
                    </a>
                    <form action="{{ url('/jenis_perawatan_ralan', ['id' => $data->kd_jenis_prw]) }}" method="post">
                      @csrf
                      @method('DELETE')
                      <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete ?');">
                        <i class="fas fa-fw fa-trash"></i>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
          {!! $jenis_perawatan_ralan->appends(['select' => $select])->links('pagination::bootstrap-4') !!}
        </div>
      </div>
    </div>
    <br>
  </div>

</div>

@endsection