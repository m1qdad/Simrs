@extends('layouts.main')
@section('content') 

<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-header">
        <i class="fas fa-fw fa-list"></i> Rekam Medis
      </div>
      <div class="card-body">

        <form action="" method="get">
          <div class="form-row align-items-center">

            <div class="col-12 col-md-2 mb-2">
              <a href="{{ route('rekam-medis.create') }}" class="btn btn-primary">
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
                <th>Rekam Medis</th>
                <th>Nama Pasien</th>
                <th>No Identitas</th>
                <th>JK</th>
                <th>Tempat, Tanggal Lahir</th>
                <th>No Telpon</th>
                <th>Penjamin</th>
                <th>#</th>
              </tr>
            </thead>
            <tbody>
              @foreach($data as $value)
              <tr>
                <td>{{ $value->no_rkm_medis }}</td>
                <td>{{ $value->nm_pasien }}</td>
                <td>{{ $value->no_ktp }}</td>
                <td>{{ $value->jk }}</td>
                <td>{{ $value->tmp_lahir . ', ' . date('d-m-Y', strtotime($value->tgl_lahir)) }}</td>
                <td>{{ $value->no_tlp }}</td>
                <td>{{ $value->png_jawab . ' - ' . $value->no_peserta }}</td>
                <td>
                  <div class="btn-group">
                    <a href="{{ route('rekam-medis.show', $value->no_rkm_medis) }}" class="btn btn-sm btn-info mr-1" title="Lihat">
                      <i class="fas fa-fw fa-eye"></i>
                    </a>

                    <a href="{{ route('rekam-medis.edit', $value->no_rkm_medis) }}" class="btn btn-sm btn-warning mr-1" title="Edit">
                      <i class="fas fa-fw fa-pencil-alt"></i>
                    </a>

                    <form action="{{ route('rekam-medis.destroy', $value->no_rkm_medis) }}" method="post" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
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
          {!! $data->appends(['select' => $select])->links('pagination::bootstrap-4') !!}
        </div>

      </div>
    </div>
  </div>

</div>

@endsection