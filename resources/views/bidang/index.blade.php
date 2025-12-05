@extends('layouts.main')
@section('content') 

<div class="row">
  <div class="col-md-12">
    <div class="card">

      <div class="card-header">
        <i class="fas fa-fw fa-list"></i> Bidang (Role Access)
      </div>
      <div class="card-body">

        <div class="table-responsive">
          <table class="table table-bordered table-hover table-sm">
            <thead class="thead-light">
              <tr>
                <th>Nama</th>
                <th>#</th>
              </tr>
            </thead>
            <tbody>
              @foreach($bidang as $data)
              <tr>
                <td>{{ $data->nama }}</td>
                <td>
                  {{-- <div class="btn-group" role="group">
                    <form action="{{ route('bidang.destroy', $bidang->nama) }}" method="post">
                      @csrf
                      @method('DELETE')
                      <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to Remove?');">
                        <i class="fas fa-fw fa-trash"></i>
                      </button>
                    </form>
                  </div> --}}
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </div>
</div>

@endsection