<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title> SEVKA CODING | @yield('title')</title>
    <link rel="icon" type="image/png" clas href="{{asset ('template/dist/img/logo.png')}}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="{{ asset('template/plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css'">
    <link rel="stylesheet" href="{{ asset('template/plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css')}}">
    <link rel="stylesheet" href="{{ asset('template/plugins/jqvmap/jqvmap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template/plugins/overlayScrollbars/css/OverlayScrollbars.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template/plugins/daterangepicker/daterangepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('template/plugins/summernote/summernote-bs4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template/dist/css/adminlte.min.css') }}">
    {{-- <style>
    html {
        font-size: 14px;
    }

    body {
        font-size: 14px;
    }
</style> --}}
</head>

<body class="hold-transition sidebar-mini layout-fixed text-sm">    <div class="wrapper">

        @include('layouts.navbar')
        @include('layouts.sidebar')


        <div class="content-wrapper">
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0">@yield('title')</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="{{route ('dashboard')}}">Home</a></li>
                                <li class="breadcrumb-item active">@yield('title')</li>
                            </ol>
                        </div>
                    </div><!-- /.row -->
                </div>
            </div>

            @yield('content')    
        </div>
        <footer class="main-footer">
            <strong>Copyright &copy; 2026 <a href="https://adminlte.io">Sevka Coding</a>.</strong>
            All rights reserved.
            <div class="float-right d-none d-sm-inline-block">
                <strong>IP</strong> 127.0.0.1
            </div>
        </footer>

        <aside class="control-sidebar control-sidebar-dark">
        </aside>
    </div>
    <script src="{{asset ('template/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{asset ('template/plugins/jquery-ui/jquery-ui.min.js') }}"></script>
    <script src="{{asset ('template/plugins/bootstrap/js/bootstrap.bundle.min.js')}} "></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{asset ('template/sweetalert/sweet.js') }}"></script>
    <script src="{{asset ('template/plugins/sparklines/sparkline.js') }}"></script>
    <script src="{{asset ('template/plugins/chart.js/Chart.min.js') }} "></script>
    <script src="{{asset ('template/plugins/jqvmap/jquery.vmap.min.js') }}"></script>
    <script src="{{asset ('template/plugins/jqvmap/maps/jquery.vmap.usa.js') }}"></script>
    <script src="{{asset ('template/plugins/jquery-knob/jquery.knob.min.js') }}"></script>
    <script src="{{asset ('template/plugins/moment/moment.min.js') }}"></script>
    <script src="{{asset ('template/plugins/daterangepicker/daterangepicker.js') }}"></script>
    <script src="{{asset ('template/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}"></script>
    <script src="{{asset ('template/plugins/summernote/summernote-bs4.min.js') }}"></script>
    <script src="{{asset ('template/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js') }}"></script>
    <script src="{{asset ('template/dist/js/adminlte.js') }}"></script>
    <script src="{{asset ('template/dist/js/pages/dashboard.js') }}"></script>
    @include('layouts.alert')
    <script>
        $.widget.bridge('uibutton', $.ui.button)
    </script>
</body>

</html>