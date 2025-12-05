@extends('layouts.home')
@section('title', 'Home')
@section('content')
<div id="content-wrapper" class="d-flex flex-column">
  <div id="content">
    <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
      <div class="container">
        <h2 class="navbar-brand font-weight-bold text-danger" href="{{ url('/') }}">
          <img src="{{ asset('template/img/logo_default.png') }}" style="max-width: 50px;"> SIMRS
        </h2>
        <ul class="navbar-nav ml-auto">
          <li class="nav-item">
            <a href="https://wa.me/6282288954728?text=Halo%20Admin,%20saya%20butuh%20bantuan."
            target="_blank"
            class="btn btn-success btn-sm">
            <i class="fab fa-whatsapp"></i> Bantuan CS
          </a>
        </li>
      </ul>
    </div>
  </nav>
  <div class="container-fluid text-center mb-4">
    <h1 class="h3 mb-4 text-gray-800">Selamat Datang di Sistem Informasi Kesehatan</h1>
    <p class="lead">Ini adalah halaman informasi seputar kesehatan.</p>
    <a href="{{ route('login') }}" class="btn btn-success mt-3">
      <i class="fas fa-user"></i> Masuk Sekarang
    </a>
  </div>
</div>
<footer class="sticky-footer bg-white">
  <div class="container my-auto">
    <div class="copyright text-center my-auto">
      <span>Copyright &copy; {{ date('Y') }} simrs</span>
    </div>
  </div>
</footer>
</div>
@endsection
