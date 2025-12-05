<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="icon" href="{{ asset('template/img/logo_default.png') }}">
    <title>{{ Session::get('setting')->nama_instansi }}</title>
    
    <link href="{{ asset('template/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('template/vendor/jquery/jquery-ui.min.css') }}">
    <link href="{{ asset('template/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    
    <!-- custtom css-->
    <style type="text/css">
        .table {font-size: 13px;}
        .btn {font-size: 12px;}
        .ui-front {z-index: 9999999 !important;}
        .hiddenRow {padding: 0 !important;}
    </style>

    @stack('styles')

</head>
<body id="page-top">
    <div id="wrapper">
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <h2 class="sidebar-brand d-flex align-items-center justify-content-center">
                <img src="{{ asset('template/img/logo_default.png') }}" style="max-width: 50px;"> &nbsp;
                <div class="sidebar-brand-text mx-2">{{ Session::get('setting')->nama_instansi }}</div>
            </h2>
            <hr class="sidebar-divider">

            @if(Session('user')->bidang === 'administrasi')
            <li class="nav-item">
                <a class="nav-link" href="{{ route('rekam-medis.index') }}">
                    <i class="fas fa-user"></i>
                    <span>Rekam Medis</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('rawat-jalan.index') }}">
                    <i class="fas fa-user"></i>
                    <span>Rawat Jalan</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="{{ route('rawat-inap.index') }}">
                    <i class="fas fa-user"></i>
                    <span>Rawat Inap</span>
                </a>
            </li>
            @endif

            @if(Session('user')->bidang === 'perawat')
            <li class="nav-item">
                <a class="nav-link" href="{{ route('pasien-ralan-perawat.index') }}">
                    <i class="fas fa-user"></i>
                    <span>Pasien Ralan</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="{{ route('pasien-ralan-perawat.index') }}">
                    <i class="fas fa-user"></i>
                    <span>Rawat Inap</span>
                </a>
            </li>
            @endif

            @if(Session('user')->bidang === 'dokter')
            <li class="nav-item">
                <a class="nav-link" href="{{ route('pasien-ralan.index') }}">
                    <i class="fas fa-user"></i>
                    <span>Pasien Ralan</span>
                </a>
            </li>
            @endif

            @if(Session('user')->bidang === 'farmasi')

            <li class="nav-item">
                <a class="nav-link" href="">
                    <i class="fas fa-user"></i>
                    <span>Farmasi</span>
                </a>
            </li>

            @endif

            @if(Session('user')->bidang === 'admin')

            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#master" aria-expanded="true" aria-controls="collapseTwo">
                    <i class="fas fa-fw fa-cog"></i><span>Master</span>
                </a>
                <div id="master" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="{{ route('bidang.index') }}">Bidang</a>
                        <a class="collapse-item" href="{{ route('pegawai.index') }}">Pegawai</a>
                        <a class="collapse-item" href="{{ route('dokter.index') }}">Dokter</a>
                        <a class="collapse-item" href="{{ route('petugas.index') }}">Petugas</a>
                        <a class="collapse-item" href="{{ route('users.index') }}">Users</a>
                        <a class="collapse-item" href="{{ route('departemen.index') }}">Departemen</a>
                        <a class="collapse-item" href="{{ route('poliklinik.index') }}">Poliklinik</a>
                        <a class="collapse-item" href="{{ route('penjamin.index') }}">Penjamin</a>
                        <a class="collapse-item" href="{{ route('spesialis.index') }}">Spesialis</a>
                        <a class="collapse-item" href="{{ route('jenis-perawatan-ralan.index') }}">Jenis Perawatan Ralan</a>
                        <a class="collapse-item" href="{{ route('industri-farmasi.index') }}">Industri Farmasi</a>
                        <a class="collapse-item" href="{{ route('kategori-barang.index') }}">Kategori Barang</a>
                        <a class="collapse-item" href="{{ route('golongan-barang.index') }}">Golongan Barang</a>
                    </div>
                </div>
            </li>

            @endif

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>
                    <ul class="navbar-nav ml-auto">
                        <div class="topbar-divider d-none d-sm-block"></div>
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">{{ session('user')->nama . ' (' . session('user')->bidang . ')' }}</span>
                                <img class="img-profile rounded-circle" src="{{ asset('template/img/undraw_profile.svg') }}">
                            </a>
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="{{ route('profile') }}">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i> Profile
                                </a>
                                <a class="dropdown-item" href="">
                                    <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i> Settings
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="{{ route('logout') }}">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i> Logout
                                </a>
                            </div>
                        </li>
                    </ul>
                </nav>

                <div class="container-fluid">

                    @yield('content')

                </div>
            </div>

            <!-- Popup Notifikasi (Bootstrap modal) -->
            @if(session()->has('message'))
            <div class="modal fade" id="notificationModal" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-md" role="document"><!-- modal-md = medium, ganti ke modal-sm kalau mau lebih kecil -->
                    <div class="modal-content border-0 shadow-lg">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title"><i class="fas fa-info-circle"></i> Notifikasi</h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body text-center py-4">
                            <p class="mb-0">{{ session('message') }}</p>
                        </div>
                        <div class="modal-footer justify-content-center">
                            <button type="button" class="btn btn-primary px-4" id="notificationOk">OK</button>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <!-- footer -->
                    </div>
                </div>
            </footer>

        </div>
    </div>

    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

<!-- javascript-->
<script src="{{ asset('template/vendor/jquery/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('template/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('template/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
<script src="{{ asset('template/js/sb-admin-2.min.js') }}"></script>
<script src="{{ asset('template/vendor/jquery/jquery-ui.min.js') }}"></script>

<script>
    $(document).ready(function () {
        @if(session()->has('message'))
        // Tampilkan modal
        $('#notificationModal').modal({
            backdrop: 'static', // klik luar tidak langsung menutup (ubah ke true kalau mau bisa)
            keyboard: true
        });
        $('#notificationModal').modal('show');

        // Tombol OK menutup modal
        $('#notificationOk').on('click', function () {
            $('#notificationModal').modal('hide');
        });

        // Hapus modal dari DOM setelah tertutup (bersih-bersih)
        $('#notificationModal').on('hidden.bs.modal', function () {
            $(this).remove();
        });

        // Auto-close after 5 seconds (ubah sesuai keinginan)
        setTimeout(function () {
            $('#notificationModal').modal('hide');
        }, 5000);
        @endif
    });
</script>

@stack('scripts')

</body>

</html>
