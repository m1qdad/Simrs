@extends('layouts.main')
@section('title', 'Departemen')

@section('content') 

<div class="row">

  <div class="col-md-12">
    <div class="card">
      <div class="card-header">
        <i class="fas fa-fw fa-list"></i> Departemen
      </div>
      <div class="card-body">

       <form action="" method="get">
        <div class="form-group row">
          <div class="col-sm-2 col-md-2">
            <a href="{{ url('/departemen/create') }}" class="btn btn-primary btn-sm">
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
        <table class="table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Nama</th>
              <th>#</th>
            </tr>
          </thead>
          <tbody>
            @foreach($departemen as $data)
            <tr>
              <td>{{ $data->dep_id }}</td>
              <td>{{ $data->nama }}</td>
              <td>
                <div class="btn-group" role="group">
                  <a href="{{ url('departemen', ['id' => $data->id]) . '/edit' }}" class="btn btn-sm btn-warning mr-1">
                    <i class="fas fa-fw fa-pencil-alt"></i>
                  </a>
                  <form action="{{ url('departemen', ['id' => $data->id]) }}" method="post">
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
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <br>
</div>

</div>

@endsection