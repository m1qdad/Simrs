@extends('layouts.main')
@section('title', 'Dashboard')
@section('content')
<div class="row">
  <div class="col-6">
    <div class="card mb-2">
      <div class="card-header"><i class="fas fa-user"></i> Profile</div>
      <div class="card-body">
        <div class="row no-gutters align-items-center">
          <div class="col mr-2">
            <table class="table">
              <tr>
                <td>No. Pegawai</td>
                <td>{{ Session('user')->nik }}</td>
              </tr>
              <tr>
                <td>Nama Pegawai</td>
                <td>{{ Session('user')->nama }}</td>
              </tr>
              <tr>
                <td>Nomor KTP</td>
                <td>{{ Session('user')->no_ktp }}</td>
              </tr>
              <tr>
                <td>Akses</td>
                <td>{{ Session('user')->bidang }}</td>
              </tr>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
