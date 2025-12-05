@extends('layouts.main')
@section('content') 

<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-header">
        <i class="fas fa-fw fa-list"></i> Petugas
      </div>
      <div class="card-body">

        <form action="" method="get">
          <div class="form-row align-items-center">

            <div class="col-12 col-md-2 mb-2">
              <a href="{{ route('petugas.create') }}" class="btn btn-primary">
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
                <th>NIP</th>
                <th>Nama Petugas</th>
                <th>JK</th>
                <th>Tempat, Tanggal Lahir</th>
                <th>GD</th>
                <th>Agama</th>
                <th>Status Nikah</th>
                <th>Alamat</th>
                <th>Jabatan</th>
                <th>No Telp</th>
                <th>Email</th>
                <th>Status</th>
                <th>#</th>
              </tr>
            </thead>
            <tbody>
              @foreach($petugas as $value)
              <tr>
                <td>{{ $value->nip }}</td>
                <td>{{ $value->nama }}</td>
                <td>{{ $value->jk }}</td>
                <td>{{ $value->tmp_lahir . ', ' . $value->tgl_lahir }}</td>
                <td>{{ $value->gol_darah }}</td>
                <td>{{ $value->agama }}</td>
                <td>{{ $value->stts_nikah }}</td>
                <td>{{ $value->alamat }}</td>
                <td>{{ $value->nm_jbtn }}</td>
                <td>{{ $value->no_telp }}</td>
                <td>{{ $value->email }}</td>
                <td>{{ $value->status == '0' ? 'Tidak Aktif' : 'Aktif' }}</td>
                <td>
                  <div class="btn-group">
                    <a href="{{ route('petugas.edit', $value->nip) }}" class="btn btn-sm btn-warning mr-1" title="Edit">
                      <i class="fas fa-fw fa-pencil-alt"></i>
                    </a>

                    <form action="{{ route('petugas.destroy', $value->nip) }}" method="post" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-danger mr-1" title="Hapus">
                        <i class="fas fa-fw fa-trash"></i>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
          {!! $petugas->appends(['select' => $select])->links('pagination::bootstrap-4') !!}
        </div>

      </div>
    </div>
  </div>

</div>

@endsection