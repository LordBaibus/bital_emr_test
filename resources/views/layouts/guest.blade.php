<!DOCTYPE html>
<html lang="en" class="guest-html">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('images/AlphamedLogo.png') }}">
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

    {{-- @vite('resources/js/app.js') --}}

    <script src="{{ resource_path('adminlte\plugins\popper\popper.js') }}"></script>
    <script src="{{ resource_path('adminlte\plugins\jquery\jquery.js') }}"></script>

</body>
</html>