@extends('layouts.main')
@section('content') 

<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-header">
        <i class="fas fa-fw fa-list"></i> Rawat Jalan
      </div>
      <div class="card-body">

       <form action="" method="get">
        <div class="form-row align-items-center">

          <div class="col-12 col-md-2 mb-2">
            <a href="{{ route('rawat-jalan.create') }}" class="btn btn-primary">
              <i class="fa fa-plus"></i> Tambah
            </a>
          </div>

          <div class="col-12 col-md-9 mb-2 d-flex justify-content-end align-items-center gap-2">
            <input type="text" name="search" class="form-control mr-md-2" placeholder="Cari..." style="max-width: 250px;">
            <button type="submit" class="btn btn-primary">
              <i class="fa fa-search"></i> Cari
            </button>
          </div>

        </div>
      </form>

      <div class="table-responsive">
        <table class="table table-bordered table-hover table-sm">
          <thead class="thead-light">
            <tr>
              <th>Tanggal Reg</th>
              <th>No Rawat</th>
              <th>No RM</th>
              <th>Nama Pasien</th>
              <th>Umur Daftar</th>
              <th>Poliklinik</th>
              <th>Dokter</th>
              <th>No Antri</th>
              <th>Penjamin</th>
              <th>#</th>
            </tr>
          </thead>
          <tbody>
            @foreach($data as $value)
            <tr @if($value->tgl_registrasi == date('Y-m-d')) class="bg-light" @endif>
              <td>{{ date('d-m-Y', strtotime($value->tgl_registrasi)) }}</td>
              <td>{{ $value->no_rawat }}</td>
              <td>{{ $value->no_rkm_medis }}</td>
              <td>{{ $value->nm_pasien }}</td>
              <td>{{ $value->umur_lengkap }}</td>
              <td>{{ $value->nm_poli }}</td>
              <td>{{ $value->nm_dokter }}</td>
              <td>{{ $value->no_reg }}</td>
              <td>{{ $value->png_jawab }}</td>
              <td>
                <div class="btn-group" role="group">
                  @if(Session('user')->bidang === 'perawat')
                  <a href="" class="btn btn-sm btn-primary mr-1">
                    <i class="fas fa-fw fa-user-md"></i>
                  </a>
                  @endif
                  @if(Session('user')->bidang === 'administrasi')
                  <a href="{{ route('rawat-jalan.edit', Crypt::encryptString($value->no_rawat)) }}" class="btn btn-sm btn-warning mr-1">
                    <i class="fas fa-fw fa-pencil-alt"></i>
                  </a>
                  <form action="{{ route('rawat-jalan.destroy', Crypt::encryptString($value->no_rawat)) }}" method="post">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to Remove?');">
                      <i class="fas fa-fw fa-trash"></i>
                    </button>
                  </form>
                  @endif
                </div>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
        {!! $data->appends(['select' => $select])->links('pagination::bootstrap-4') !!}
      </div>
    </div>
  </div>
  <br>
</div>

</div>

@endsection