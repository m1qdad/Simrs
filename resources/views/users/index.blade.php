@extends('layouts.main')
@section('content') 

<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-header">
        <i class="fas fa-fw fa-list"></i> Users
      </div>
      <div class="card-body">

        <div class="form-row align-items-center">

          <div class="col-12 col-md-2 mb-2">
            <a href="{{ route('users.create') }}" class="btn btn-primary">
              <i class="fa fa-plus"></i> Tambah
            </a>
          </div>

        </div>

        <div class="table-responsive">
          <table class="table table-bordered table-hover table-sm">
            <thead class="thead-light">
              <tr>
                <th>Username</th>
                <th>Nama</th>
                <th>Role</th>
                <th>Status</th>
                <th>#</th>
              </tr>
            </thead>
            <tbody>
              @if($users != null)
              @foreach($users as $data)
              <tr>
                <td>{{ $data->nik }}</td>
                <td>{{ $data->nama }}</td>
                <td>{{ $data->bidang }}</td>
                <td>{{ $data->status }}</td>
                <td>
                  <div class="btn-group" role="group">
                    <a href="{{ route('users.edit', $data->nik) }}" class="btn btn-sm btn-warning mr-1">
                      <i class="fas fa-fw fa-pencil-alt"></i>
                    </a>
                    <form action="{{ route('users.destroy', $data->nik) }}" method="post">
                      @csrf
                      @method('DELETE')
                      
                      <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to Remove?');">
                        <i class="fas fa-fw fa-trash"></i>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
              @endforeach
              @endif
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <br>
  </div>

</div>

@endsection