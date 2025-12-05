@extends('layouts.main')
@section('content') 

<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-header">
        <i class="fas fa-fw fa-list"></i> Pegawai
      </div>
      <div class="card-body">

        <form action="" method="get">
          <div class="form-row align-items-center">

            <!-- Tombol Tambah (tetap kiri) -->
            <div class="col-12 col-md-2 mb-2">
              <a href="{{ route('pegawai.create') }}" class="btn btn-primary">
                <i class="fa fa-plus"></i> Tambah
              </a>
            </div>

            <!-- Search (rata kanan) -->
            <div class="col d-flex justify-content-end mb-2">
              <div class="input-group" style="max-width: 300px;">
                <input type="text" name="search" class="form-control" placeholder="Cari...">
                <div class="input-group-append">
                  <button class="btn btn-primary" type="submit">
                    <i class="fa fa-search"></i>
                  </button>
                </div>
              </div>
            </div>

          </div>
        </form>

        <div class="table-responsive">
          <table class="table table-bordered table-hover table-sm">
            <thead class="thead-light">
              <tr>
                <th>No Pegawai</th>
                <th>Nama</th>
                <th>JK</th>
                <th>TTL</th>
                <th class="d-none d-md-table-cell">KTP</th>
                <th>Jabatan</th>
                <th class="d-none d-md-table-cell">Departemen</th>
                <th>Role</th>
                <th>Status</th>
                <th>#</th>
              </tr>
            </thead>

            <tbody>
              @foreach($pegawai as $data)
              <tr>
                <td>{{ $data->nik }}</td>
                <td>{{ $data->nama_pegawai }}</td>
                <td>{{ $data->jk }}</td>
                <td>{{ $data->tmp_lahir . ', ' . date('d-m-Y', strtotime($data->tgl_lahir)) }}</td>
                <td class="d-none d-md-table-cell">{{ $data->no_ktp }}</td>
                <td>{{ $data->jbtn }}</td>
                <td class="d-none d-md-table-cell">{{ $data->nama_departemen }}</td>
                <td>{{ $data->bidang }}</td>
                <td>{{ $data->stts_aktif }}</td>
                <td>
                  <div class="btn-group">
                    <a href="{{ route('pegawai.edit', $data->id) }}" class="btn btn-warning btn-sm mr-1">
                      <i class="fas fa-fw fa-pencil-alt"></i>
                    </a>

                    <form action="{{ route('pegawai.destroy', $data->id) }}" method="post">
                      @csrf
                      @method('DELETE')
                      <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to Remove?');">
                        <i class="fas fa-fw fa-trash"></i>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>

          {!! $pegawai->appends(['select' => $select])->links('pagination::bootstrap-4') !!}
        </div>

      </div>
    </div>
  </div>
</div>

@endsection
