@extends('layouts.guest')

<!-- AMP Auto Ads Tag -->
<amp-auto-ads type="adsense"
        data-ad-client="ca-pub-7132655251537078">
</amp-auto-ads>

<!-- AdSense Script (for non-AMP pages, place in <head> or before ad code) -->
<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-7132655251537078"
     crossorigin="anonymous"></script>

<style>
    /* Custom media query for screens exactly 375px wide */
    .box{width: 40%; height: 100vh; display: flex; flex-direction: column; justify-content: center; align-items: center;}

    @media (max-width: 375px) {
        #title {
            display: none !important;
        }
        .box{width: 2000%; height: 100vh; display: flex; flex-direction: column; justify-content: center; align-items: center;}
    }
    @media (min-width: 376px) and (max-width: 768px) {
        #title {
            display: none !important;
        }
        .box {
            width: 2000%; /* Slightly wider for tablets */
            height: auto;
            padding: 20px;
        }
    }

    /* Media query for screens between 769px and 1024px (small laptops) */
    @media (min-width: 769px) and (max-width: 1024px) {
        #title {
            display: none !important;
        }
        .box {
            width: 2000%;
            height: auto;
            padding: 40px;
        }
    }

    /* Media query for screens larger than 1024px (larger screens like desktops) */
    @media (min-width: 1025px) {
        .box {
            width: 40%; /* Default width for larger screens */
            height: 100vh; /* Full height */
            padding: 40px;
        }
    }
</style>

@section('content')
<div class="">
    <div class="card bg-transparent shadow-none border-0 text-white" style="margin-top:-300px;">
        <div class="card-body" id="title">
            <div class="">
                <h1 class="diffFont font-weight-bold" style="text-decoration: underline;">
                    {{ $owner ? "{$owner->full_name}, {$owner->title}" : '' }}
                </h1>
                <h4 class="diffFont font-weight-bold ">{{ $owner ? "{$owner->specialty} / {$owner->specialty_fellowship}" : '' }}</h4>
            </div>
            <div class="col-md-12">
                @if ($owner)
                    @foreach ($owner?->clinic as $index => $item)
                        <div class="card bg-transparent mb-0 border-0 shadow-none">
                            <div class="card-body py-1">
                                <span class="font-weight-bold">{{ $item }}</span><br>
                                <div class="ml-4">
                                    <span>Room {{ $owner?->room_number[$index] }}</span><br>
                                    <span>{{ $owner?->schedule[$index] }}</span><br>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('contents')

<div class="bg-white box">
    <div class="text-center">
        <!-- Logo -->
        <img src="{{ asset('storage/' . $owner->left_logo) }}" alt="{{ $owner->left_logo }}" width="100" height="100" class="rounded-circle">

        <!-- Title and Subtitle -->
        <h3 class="mt-3" style="font-style: italic;">{{ data_get($owner, 'tag-name') }}</h3>
        <p style="font-weight: bold; color:{{ $owner->background }};">Electronic Medical Record Systems</p>
    </div>

    <!-- Google AdSense Code -->
    <div class="mb-3 text-center">
        <ins class="adsbygoogle"
             style="display:block"
             data-ad-client="ca-pub-xxxxxxxxxxxxxxxx"
             data-ad-slot="1234567890"
             data-ad-format="auto"></ins>
    </div>
    <script>
        (adsbygoogle = window.adsbygoogle || []).push({});
    </script>

    <!-- Login Form -->
    <div id="login-form" style="width: 90%; max-width: 400px; min-height: 300px; background-color:{{ $owner->background }}; color: white;">
        <div class="card-body">
            <p class="diffFont font-weight-bold h4 py-3 text-center">{{ __('Sign in to Start your Session') }}</p>

            <form action="{{ route('login') }}" method="POST" id="loginForm">
                @csrf

                <!-- Username Input -->
                <div class="input-group my-3">
                    <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" placeholder="{{ __('Username') }}" required autofocus value="{{ old('username') }}">
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-user"></span>
                        </div>
                    </div>
                    @error('username')
                    <span class="error invalid-feedback font-weight-bold">
                        {{ $message }}
                    </span>
                    @enderror
                </div>

                <!-- Password Input -->
                <div class="input-group mb-4">
                    <input type="password" 
                           name="password" 
                           class="form-control @error('password') is-invalid @enderror" 
                           placeholder="{{ __('Password') }}" 
                           required 
                           id="passwordField" 
                           value="{{ old('password') }}">
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock" id="password-toggle-icon"></span>
                        </div>
                    </div>
                    @error('password')
                    <span class="error invalid-feedback font-weight-bold">
                        {{ $message }}
                    </span>
                    @enderror
                </div>

                <!-- Submit Button -->
                <div class="row align-items-center justify-content-center">
                    <div class="col-12">
                       <button type="submit" class="btn btn-block border-light text-white">{{ __('Login') }}</button> 
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Password Visibility Toggle
    document.getElementById('password-toggle-icon').addEventListener('click', function() {
        var passwordField = document.getElementById('passwordField');
        var icon = document.getElementById('password-toggle-icon');
        
        // Toggle password visibility
        if (passwordField.type === 'password') {
            passwordField.type = 'text';
            icon.classList.remove('fa-lock');
            icon.classList.add('fa-eye');
        } else {
            passwordField.type = 'password';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-lock');
        }
    });
</script>


@endsection
