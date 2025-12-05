<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="icon" href="{{ asset('template/img/logo_default.png') }}">
    <title>SIMRS</title>
    <link href="{{ asset('template/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('template/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <style>
        label { font-weight: 600; }
    </style>
    @stack('styles')
</head>
<body id="page-top" style="
background: url('{{ asset('template/img/background.jpg') }}') no-repeat center center fixed;
    background-size: cover;
    ">

    <div id="wrapper">
        <div class="container-fluid">

            @yield('content')

        </div>
    </div>

    <script src="{{ asset('template/vendor/jquery/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('template/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('template/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('template/js/sb-admin-2.min.js') }}"></script>
    @stack('scripts')
</body>
</html>
