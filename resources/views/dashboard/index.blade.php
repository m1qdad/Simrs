@extends('layouts.main')
@section('content')
<div class="row">
  <div class="col-12">
    <div class="card border-left-primary shadow py-2 mb-2">
      <div class="card-body">
        <div class="row no-gutters align-items-center">
          <div class="col mr-2">
            <div class="text-primary mb-1">
              <div class="row">
                <div class="col-md-12">
                  <h6>Selamat Datang, {{ session('user')->nama }}</h6>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  @endsection
