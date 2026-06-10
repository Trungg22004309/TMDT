<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title','Admin Dashboard')</title>
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
    <style>
        .sidebar-heading{
    font-size:11px;
    letter-spacing:1px;
}

.sidebar .nav-item .nav-link{
    transition:.25s;
}

.sidebar .nav-item .nav-link:hover{
    padding-left:1.4rem;
}

.sidebar .nav-item.active{
    background:rgba(255,255,255,.12);
    border-left:4px solid #fff;
}
    </style>
</head>
<body id="page-top">

<div id="wrapper">
    @include('admin.layouts.sidebar')

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            @include('admin.layouts.navbar')
            <div class="container-fluid">
                @yield('content')
            </div>
        </div>
        @include('admin.layouts.footer')
    </div>
</div>

<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>
<script src="{{ asset('js/sb-admin-2.min.js') }}"></script>
<script src="{{ asset('vendor/chart.js/Chart.min.js') }}"></script>
<script src="{{ asset('vendor/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
@stack('scripts')
</body>
</html>
