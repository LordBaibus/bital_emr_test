<!DOCTYPE html>
<html lang="en" class="guest-html">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('images/AlphamedLogo.png') }}">

    <!-- AdminLTE CSS -->
    {{-- <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.css') }}">
    <link rel="stylesheet" href="{{ asset('adminlte/plugins/bootstrap/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('adminlte/plugins/jquery-ui/jquery-ui.css') }}">
    <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.css') }}">
    <link rel="stylesheet" href="{{ asset('adminlte/plugins/datatables-bs4/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('adminlte/plugins/select2/css/select2.css') }}"> --}}

    @vite('resources/css/app.css')

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    
</head>
<body class="bg-transparent overflow-x-hidden">
    <div class="jumbotron-fluid hero" style="backdrop-filter: blur(8px); min-height: 100vh; background-color: rgba(0, 0, 0, 0.5)">
        <div class="container-fluid">
            <div class="row justify-content-center pt-5">
                @yield('content')
            </div>
        </div>
    </div>

    
<!-- AdminLTE JS -->
<script src="{{ asset('adminlte/plugins/jquery/jquery.js') }}"></script>
<script type="module" src="{{ asset('adminlte/plugins/bootstrap/js/bootstrap.bundle.js') }}"></script>
{{-- <script src="{{ asset('adminlte/plugins/jquery-ui/jquery-ui.js') }}"></script>
<script src="{{ asset('adminlte/plugins/jquery-validation/jquery.validate.js') }}"></script> --}}
<script src="{{ asset('adminlte/dist/js/adminlte.js') }}"></script>
{{-- <script src="{{ asset('adminlte/plugins/datatables/jquery.dataTables.js') }}"></script>
<script src="{{ asset('adminlte/plugins/datatables-bs4/js/dataTables.bootstrap4.js') }}"></script>
<script src="{{ asset('adminlte/plugins/select2/js/select2.full.js') }}"></script> --}}

@vite('resources/js/app.js')

</body>
</html>