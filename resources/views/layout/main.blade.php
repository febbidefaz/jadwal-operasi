<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Jadwal OK</title>

  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ asset('lte/plugins/fontawesome-free/css/all.min.css') }}">
  {{-- Bootstrap 5 --}}
  <link rel="stylesheet" href="{{ asset('lte/plugins/bootstrap5/BS5.min.css') }}">
  <link rel="stylesheet" href="{{ asset('lte/plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
  <!-- JQVMap -->
  <link rel="stylesheet" href="{{ asset('lte/plugins/jqvmap/jqvmap.min.css') }}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{ asset('lte/dist/css/adminlte.min.css') }}">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="{{ asset('lte/plugins/overlayScrollbars/css/OverlayScrollbars.min.css') }}">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="{{ asset('lte/plugins/daterangepicker/daterangepicker.css') }}">
  <!-- summernote -->
  <link rel="stylesheet" href="{{ asset('lte/plugins/summernote/summernote-bs4.min.css') }}">

  <link rel="stylesheet" href="{{ asset('lte/dist/css/select2.min.css')}}">
  {{-- <link href="{{ asset('css/bootstrap.min.css')}}" rel="stylesheet"> --}}

  <!-- Ionicons -->
  {{-- <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css"> --}}
  <!-- Tempusdominus Bootstrap 4 -->
  {{-- <link rel="stylesheet" href="{{ asset('lte/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css') }}"> --}}

  <!-- iCheck -->
  {{-- <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous"> --}}
  @yield('header')
  
  <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Preloader -->
  <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="{{ asset('lte/dist/img/logo.png')}}" alt="AdminLTELogo" height="100" width="100">
  </div>

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="{{route('admin')}}" class="nav-link">Home</a>
      </li>
    </ul>

    <ul class="navbar-nav ml-auto">
      <li class="nav-item d-none d-sm-inline-block">
        <a href="{{route('logout')}}" class="btn btn-primary">Logout</a>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container --> 
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{route('lihat-jadwalok')}}" class="brand-link">
      <img src="{{asset('images/logo.png')}}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">RS Aisyiyah <br style="margin-left: 40px">Bojonegoro</span>
    </a>

    <div class="sidebar"> 
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          @if (Auth::user()->role == 'admin')
            <li class="nav-item">
              <a href="{{route('admin')}}" 
              class="nav-link {{ Request::routeIs('admin') ? 'active' : '' }}">
                <i class="nav-icon fas fa-th"></i>
                <p>
                  Dashboard Admin
                </p>
              </a>
            </li>
          @endif
          <li class="nav-item">
            <a href="{{route('lihat-jadwalok')}}" 
            class="nav-link {{ Request::routeIs('lihat-jadwalok') ? 'active' : '' }}">
              <i class="nav-icon fas fa-eye"></i>
              <p>
                Lihat Jadwal OK
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{route('edit_jadwalok')}}" 
            class="nav-link {{ Request::routeIs('edit_jadwalok') ? 'active' : '' }}">
              <i class="nav-icon fas fa-pen"></i>
              <p>
                Edit Jadwal OK
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{route('tambah_jadwal_ranap')}}" 
            class="nav-link d-flex align-items-center 
            {{ Request::routeIs('tambah_jadwal_ranap') ? 'active' : '' }}">
              <i class="nav-icon fas fa-plus"></i>
              <p class="ml-2 mb-0">
                Tambah Jadwal Pasien Rawat Inap
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{route('tambah_jadwal_rajal')}}" 
            class="nav-link d-flex align-items-center 
            {{ Request::routeIs('tambah_jadwal_rajal') ? 'active' : '' }}">
              <i class="nav-icon fas fa-plus"></i>
              <p class="ml-2 mb-0">
                Tambah Jadwal Pasien Rawat Jalan
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{route('tambah_jadwal_temporary')}}" 
            class="nav-link d-flex align-items-center 
            {{ Request::routeIs('tambah_jadwal_temporary') ? 'active' : '' }}">
              <i class="nav-icon fas fa-plus" style="color: yellow"></i>
              <p class="ml-2 mb-0" style="color: yellow">
                Tambah Jadwal Pasien Sementara
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{route('tambah_jadwal_jadop')}}" 
            class="nav-link d-flex align-items-center 
            {{ Request::routeIs('tambah_jadwal_jadop') ? 'active' : '' }}">
              <i class="nav-icon fas fa-plus"></i>
              <p class="ml-2 mb-0">
                Tambah Jadwal Dari Jadwal OP
              </p>
            </a>
          </li>
          </li>
        </ul>
      </nav>
    </div>
  </aside>

  <!-- Content Wrapper. Contains page content -->
  @yield('content')
  
  <!-- /.content-wrapper -->
  <footer class="main-footer">
    <strong><a href="https://rsabojonegoro.com/">RSA Bojonegoro</a>.</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
    </div>
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="{{ asset('lte/plugins/jquery/jquery.min.js')}}"></script>
<!-- jQuery UI 1.11.4 -->
<script src="{{ asset('lte/plugins/jquery-ui/jquery-ui.min.js')}}"></script>
<!-- jQuery -->
<script src="{{ asset('lte/plugins/bootstrap5/jquery.min.js')}}"></script> 
<script src="{{ asset('lte/plugins/bootstrap5/toastr.min.js')}}"></script> 
{{-- <script src="{{ asset('lte/plugins/jquery/jquery.min.js')}}"></script> --}}
<!-- jQuery UI 1.11.4 -->
{{-- <script src="{{ asset('lte/plugins/jquery-ui/jquery-ui.min.js')}}"></script> --}}
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script src="{{ asset('lte/dist/js/select2.min.js')}}"></script>
<script>
  const base_url = "{{ URL::to('') }}"
  const csrf_token = $('meta[name="csrf-token"]').attr('content')
</script>
{{-- <script>
  $.widget.bridge('uibutton', $.ui.button)
</script> --}}
<!-- Bootstrap 4 -->
{{-- <script src="{{ asset('lte/plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>  --}}
<!-- Bootstrap 5 -->
<script src="{{ asset('lte/plugins/bootstrap5/BS5.min.js')}}"></script> 
<!-- overlayScrollbars -->
<script src="{{ asset('lte/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js')}}"></script>
<!-- AdminLTE App -->
<script src="{{ asset('lte/dist/js/adminlte.js')}}"></script> 

<script src="{{ asset('js/sweetalert.all.min.js') }}"></script>
@stack('Select2')


</body>
</html>
