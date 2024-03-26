<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>{{ config('app.name') }}</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('images/AlphamedLogo.png') }}">

    <!-- AdminLTE CSS -->
    {{-- <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.css') }}">
    <link rel="stylesheet" href="{{ asset('adminlte/plugins/bootstrap/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('adminlte/plugins/jquery-ui/jquery-ui.css') }}">
    <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.css') }}">
    <link rel="stylesheet" href="{{ asset('adminlte/plugins/datatables-bs4/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('adminlte/plugins/select2/css/select2.css') }}"> --}}

    @vite('resources/css/app.css')

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

    <!-- !REQUIRED SCRIPTS -->
    @yield('styles')
</head>
<body class="hold-transition layout-fixed layout-navbar-fixed sidebar-mini">
<div class="wrapper">
    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand" style="background-color: #ad3029;">
        <!-- Left navbar links -->
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link text-white" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
            @if(str_contains(Request::path(), 'patients'))
                @if(session()->has('patient'))
                    <li class="nav-item">
                        <span class="nav-link selected-patient">
                            Selected Patient:
                            <span class="patient-name font-weight-bold">
                                {{ strtoupper(session('patient')->full_name) }}
                            <span>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a id="remove-btn" href="{{ route('patients.remove') }}" role="button" class="nav-link text-white px-2" data-toggle="tooltip" data-placement="bottom" data-title="Remove Selected Patient">
                            <i class="fas fa-times fa-1x"></i>
                        </a>
                    </li>
                @endif
            @endif
            
        </ul>


        <!-- Right navbar links -->
        <ul class="navbar-nav ml-auto top-navigation">
            @if(str_contains(Request::path(), 'patients'))
                @include('layouts.top-navigation')
            @endif

            <li class="nav-item dropdown user-menu">
                <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                    <img src="{{ asset('images/user-placeholder.png') }}" class="user-image rounded-circle shadow" alt="User Image">
                    <span class="d-none d-md-inline">{{ Auth::user()->username }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-lg">
                    <li class="user-header text-bg-light">
                        <img src="{{ asset('images/user-placeholder.png') }}" class="rounded-circle shadow" alt="User Image">
                        <p>
                            {{ Auth::user()->username }}
                            <small>Member since {{ Auth::user()->created_at->format('F d Y')}}</small>
                        </p>
                    </li>
                    <li class="user-footer">
                        <a href="{{ route('logout') }}" class="btn :hover text-white px-0 py-1 w-100" style="border-radius: 0; background: #ad3029;"
                            onclick="event.preventDefault(); document.querySelector('#logout-form').submit();">
                            Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>
    <!-- /.navbar -->

    <!-- Main Sidebar Container -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <!-- Brand Logo -->
        <a href="/" class="brand-link" style="background-color: #ad3029;">
            <img src="{{ asset('images/AlphamedLogo.png') }}" alt="Alphamed Logo"
                 class="brand-image img-circle elevation-4"
                 style="opacity: .8">
            <span class="brand-text font-weight-bold">{{ config('app.name') }}</span>
        </a>

        @include('layouts.sidebar')
    </aside>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        @yield('content')
    </div>

</div>

<!-- AdminLTE JS -->
<script src="{{ asset('adminlte/plugins/jquery/jquery.js') }}"></script>
<script type="module" src="{{ asset('adminlte/plugins/bootstrap/js/bootstrap.bundle.js') }}"></script>
<script src="{{ asset('adminlte/plugins/jquery-ui/jquery-ui.js') }}"></script>
<script src="{{ asset('adminlte/plugins/jquery-validation/jquery.validate.js') }}"></script>
<script src="{{ asset('adminlte/dist/js/adminlte.js') }}"></script>
<script src="{{ asset('adminlte/plugins/datatables/jquery.dataTables.js') }}"></script>
<script src="{{ asset('adminlte/plugins/datatables-bs4/js/dataTables.bootstrap4.js') }}"></script>
<script src="{{ asset('adminlte/plugins/select2/js/select2.full.js') }}"></script>
<script src="{{ asset('adminlte/plugins/fullcalendar/dist/index.global.js') }}"></script>
<script src="{{ asset('adminlte/plugins/fullcalendar/packages/bootstrap4/index.global.js') }}"></script>

@vite('resources/js/app.js')

@yield('scripts')
<script type="module">
    $(function() {
        $('li[data-toggle="tooltip"], #remove-btn').tooltip({
            container: '.navbar',
            trigger: 'hover'
        })

        $('button[data-toggle="tooltip"], a[data-toggle="tooltip"]').tooltip({
            container: '.table',
            trigger: 'hover'
        })
    })
</script>
<script>
    function noAccess() {
        Swal.fire({
            title: 'Error!',
            icon: 'error',
            text: 'You do not have permission to perform this action!',
            showConfirmButton: true,
            confirmButtonColor: '#ad3029',
            timer: 5000
        })
    }
</script>

<!-- Printing Script -->
<script type="module">
    $.fn.extend({
        print: function() {
            const style = document.createElement('style')
            style.innerHTML = `@page { margin-top: 15px; margin-bottom: 20px; }`

            var frameName = 'printIframe'
            var doc = window.frames[frameName]
            if (!doc) {
                $('<iframe>').hide().attr('name', frameName).appendTo(document.body)
                doc = window.frames[frameName]
            }
            doc.document.body.innerHTML = this.html()
            doc.document.head.appendChild(style)
            setTimeout(() => {
                doc.window.print()
            }, 500)
            return this
        }
    })
</script>
</body>
</html>


            {{-- <li class="nav-item dropdown user-menu">
                <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                    <img src="{{ asset('images/user-placeholder.png') }}" class="user-image rounded-circle shadow" alt="User Image">
                    <span class="d-none d-md-inline text-white">{{ Auth::user()->username }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                    <li class="user-header text-bg-light">
                        <img src="{{ asset('images/user-placeholder.png') }}" class="rounded-circle shadow" alt="User Image">
                        <p>
                            {{ Auth::user()->username }}
                            <small>Member since {{ Auth::user()->created_at->format('F d, Y')}}</small>
                        </p>
                    </li>
                    <li class="user-footer">
                        <a href="{{ route('logout') }}" class="btn logout-btn text-white px-0 py-1 w-100" style="border-radius: 0; background: #ad3029;"
                            onclick="event.preventDefault(); document.querySelector('#logout-form').submit();">
                            Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                </ul>
            </li> --}}