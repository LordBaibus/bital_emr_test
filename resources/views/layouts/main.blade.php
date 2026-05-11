<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
<title>{{ data_get($owner, 'tag-name') }}</title>
    
<link rel="icon" type="image/x-icon" href="{{ asset('storage/' . $owner->left_logo) }}">
       <!--<link rel="icon" type="image/x-icon" href="{{ asset('images/AlphamedLogo.png') }}">-->
 

    <!-- AdminLTE CSS -->
    {{-- <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.css') }}">
    <link rel="stylesheet" href="{{ asset('adminlte/plugins/bootstrap/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('adminlte/plugins/jquery-ui/jquery-ui.css') }}">
    <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.css') }}">
    <link rel="stylesheet" href="{{ asset('adminlte/plugins/datatables-bs4/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" href="{{ asset('adminlte/plugins/select2/css/select2.css') }}"> --}}

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.13.2/themes/base/jquery-ui.min.css" integrity="sha512-ELV+xyi8IhEApPS/pSj66+Jiw+sOT1Mqkzlh8ExXihe4zfqbWkxPRi8wptXIO9g73FSlhmquFlUOuMSoXz5IRw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/datatables/1.10.21/css/dataTables.bootstrap4.min.css" integrity="sha512-PT0RvABaDhDQugEbpNMwgYBCnGCiTZMh9yOzUsJHDgl/dMhD9yjHAwoumnUk3JydV3QTcIkNDuN40CJxik5+WQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" integrity="sha512-nMNlpuaDPrqlEls3IX/Q56H36qvBASwb3ipuo3MxeWbsQB1881ox0cRv7UPTgBlriqoynt35KjEwgGUeUXIPnw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.10.7/sweetalert2.min.css" integrity="sha512-OWGg8FcHstyYFwtjfkiCoYHW2hG3PDWwdtczPAPUcETobBJOVCouKig8rqED0NMLcT9GtE4jw6IT1CSrwY87uw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    {{-- <link href="https://cdn.datatables.net/buttons/2.0.0/css/buttons.bootstrap4.min.css" rel="stylesheet"> --}}
    
    @vite('resources/css/app.css')

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

    <!-- !REQUIRED SCRIPTS -->
    @yield('styles')
</head>
<body class="hold-transition layout-fixed layout-navbar-fixed sidebar-mini">
<div class="wrapper">
    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand" style="background-color:{{ $owner->background}};">
        <!-- Left navbar links -->
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link text-white" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
          
            
        </ul>


        <!-- Right navbar links -->
        <ul class="navbar-nav ml-auto top-navigation">
            @if(str_contains(Request::path(), 'patients'))
                @include('layouts.top-navigation')
            @endif
            

            <li class="nav-item dropdown user-menu">
                <a href="#" class=" dropdown-toggle" style="color: white;"style=font-size:20px data-toggle="dropdown">
                    <img src="{{ asset('images/user-placeholder.png') }}" class="user-image rounded-circle shadow-none" alt="User Image">
                    <span class="d-none d-md-inline" style="font-size: 17px ">{{ Auth::user()->username }}</span>

                   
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
                        <a href="{{ route('logout') }}" class="btn :hover text-white px-0 py-1 w-100" style="border-radius: 0; background-color: {{ $owner->background}};"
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
    <nav class="main-header navbar navbar-expand" style="background-color: none; {{ $owner->background}}; margin-top: 40px; height: 20px;">
        @if(str_contains(Request::path(), 'patients'))
            @if(session()->has('patient'))
                <div class="d-flex justify-content-between align-items-center w-100">
                    <!-- Patient Name Section (Right-aligned) -->
                    <span class="nav-link selected-patient text-white" style="margin-left: auto; display: flex; margin-right: 20px;">
                        <span class="patient-name font-weight-bold">
                            {{ strtoupper(session('patient')->full_name) }}
                        </span>
                    </span>
    
                    <!-- Remove Button Section (Right-aligned) -->
                    <a id="remove-btn" href="{{ route('patients.remove') }}" role="button" class="nav-link text-white px-2" data-toggle="tooltip" data-placement="bottom" data-title="Remove Selected Patient" style="position: absolute; right: 10px;">
                        <i class="fas fa-times fa-1x"></i>
                    </a>
                </div>
            @endif
        @endif
    </nav>
    

    
    
    
    <!-- /.navbar -->

    <!-- Main Sidebar Container -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <!-- Brand Logo -->
        <a href="/" class="brand-link" style="background-color: {{ $owner->background}};">
            <img src="{{ asset('storage/' . $owner->left_logo) }}" alt="Alphamed Logo"
                 class="brand-image img-circle elevation-4"
                 style="opacity: .8">
                
          <span class="brand-text font-weight-bold">{{ data_get($owner, 'tag-name') }}</span>

        </a>

        @include('layouts.sidebar')
    </aside>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        @yield('content')
    </div>

</div>

{{-- <!-- AdminLTE JS -->
<script src="{{ asset('adminlte/plugins/jquery/jquery.js') }}"></script>
<script type="module" src="{{ asset('adminlte/plugins/bootstrap/js/bootstrap.bundle.js') }}"></script>
<script src="{{ asset('adminlte/plugins/jquery-ui/jquery-ui.js') }}"></script>
<script src="{{ asset('adminlte/plugins/jquery-validation/jquery.validate.js') }}"></script>
<script src="{{ asset('adminlte/dist/js/adminlte.js') }}"></script>
<script src="{{ asset('adminlte/plugins/datatables/jquery.dataTables.js') }}"></script>
<script src="{{ asset('adminlte/plugins/datatables-bs4/js/dataTables.bootstrap4.js') }}"></script>
<script src="{{ asset('adminlte/plugins/select2/js/select2.full.js') }}"></script>
<script src="{{ asset('adminlte/plugins/fullcalendar/dist/index.global.js') }}"></script>
<script src="{{ asset('adminlte/plugins/fullcalendar/packages/bootstrap4/index.global.js') }}"></script> --}}

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js" integrity="sha512-aVKKRRi/Q/YV+4mjoKBsE4x3H+BkegoM/em46NNlCqNTmUYADjBbeNefNxYV7giUp0VxICtqdrbqU7iVaeZNXA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.13.2/jquery-ui.min.js" integrity="sha512-57oZ/vW8ANMjR/KQ6Be9v/+/h6bq9/l3f0Oc7vn6qMqyhvPd1cvKBRWWpzu0QoneImqr2SkmO4MSqU+RpHom3Q==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.20.0/jquery.validate.min.js" integrity="sha512-WMEKGZ7L5LWgaPeJtw9MBM4i5w5OSBlSjTjCtSnvFJGSVD26gE5+Td12qN5pvWXhuWaWcVwF++F7aqu9cvqP0A==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/datatables/1.10.21/js/jquery.dataTables.min.js" integrity="sha512-BkpSL20WETFylMrcirBahHfSnY++H2O1W+UnEEO4yNIl+jI2+zowyoGJpbtk6bx97fBXf++WJHSSK2MV4ghPcg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/datatables/1.10.21/js/dataTables.bootstrap4.min.js" integrity="sha512-OQlawZneA7zzfI6B1n1tjUuo3C5mtYuAWpQdg+iI9mkDoo7iFzTqnQHf+K5ThOWNJ9AbXL4+ZDwH7ykySPQc+A==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.full.min.js" integrity="sha512-RtZU3AyMVArmHLiW0suEZ9McadTdegwbgtiQl5Qqo9kunkVg1ofwueXD8/8wv3Af8jkME3DDe3yLfR8HSJfT2g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.10.7/sweetalert2.min.js" integrity="sha512-csaTzpLFmF+Zl81hRtaZMsMhaeQDHO8E3gBkN3y3sCX9B1QSut68NxqcrxXH60BXPUQ/GB3LZzzIq9ZrxPAMTg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/6.1.11/index.global.min.js" integrity="sha512-WPqMaM2rVif8hal2KZZSvINefPKQa8et3Q9GOK02jzNL51nt48n+d3RYeBCfU/pfYpb62BeeDf/kybRY4SJyyw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

{{-- 
<script type="module" src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
<script type="module" src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.bootstrap4.min.js"></script>
<script type="module" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script type="module" src="https://cdn.datatables.net/buttons/2.0.0/js/buttons.colVis.min.js"></script>
<script type="module" src="https://cdn.datatables.net/buttons/2.0.0/js/buttons.print.min.js"></script>
<script type="module" src="https://cdn.datatables.net/buttons/2.0.0/js/buttons.html5.min.js"></script>
<script type="module" src="https://cdn.datatables.net/buttons/2.0.0/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script> --}}

<script src="https://cdn.sheetjs.com/xlsx-0.20.2/package/dist/xlsx.full.min.js"></script>

<script src="{{ asset('js/bs-custom-file-input.js') }}"></script>

@vite('resources/js/app.js')

<script>
    const formatter = new Intl.NumberFormat('fil-PH', {
        style: 'currency',
        currency: 'PHP',
    })
</script>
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
    const Toast = Swal.mixin({
        toast: true,
        position: "top-end",
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.onmouseenter = Swal.stopTimer;
            toast.onmouseleave = Swal.resumeTimer;
        }
    })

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
        print: function(data) {
            const style = document.createElement('style')

            const link = document.createElement('link')
            link.rel = 'stylesheet'
            link.href = 'https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css'

            var frameName = 'printIframe'
            var doc = window.frames[frameName]
            
            if (!doc) {
                $('<iframe>').hide().attr('name', frameName).appendTo(document.body)
                doc = window.frames[frameName]
            }

            if(data === 'billing' || data === 'reports') {
                doc.document.head.appendChild(link)
                style.innerHTML = `@page { size: landscape; }`
            } else {
                style.innerHTML = `@page { margin-top: 15px; margin-bottom: 20px; }`
            }

            doc.document.body.innerHTML = this.html()
            doc.document.head.appendChild(style)

            setTimeout(() => {
                doc.window.print()
            }, 700)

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