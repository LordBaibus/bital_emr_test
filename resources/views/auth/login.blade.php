@extends('layouts.guest')

@section('content')
<div class="col-lg-5 col-md-12 col-sm-12">
    <div class="card bg-transparent shadow-none border-0 text-white">
        <div class="card-body pt-0">
            <div class="text-center">
                <h1 class="diffFont font-weight-bold">{{ $owner ? "{$owner->full_name}, {$owner->title}" : '' }}</h1>
                <h4 class="diffFont font-weight-bold">{{ $owner ? "{$owner->specialty}" : '' }}</h4>
            </div>
            <div class="col-md-12 col-sm-12">
                @if ($owner)
                    @foreach ($owner?->clinic as $index => $item)
                        <div class="card bg-transparent mb-0 border-0 shadow-none w-75 w-sm-100 ml-auto">
                            <div class="card-body py-1">
                                <span class="font-weight-bold">{{ $item }}</span><br>
                                <div class="ml-4">
                                    <span>{{ $owner?->room_number[$index] }}</span><br>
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
<div class="col-lg-3 col-md-12 col-sm-12">
    <div class="card bg-transparent text-white" id="login-form">
        <div class="card-body">
            <p class="diffFont font-weight-bold h4 py-3 text-center">{{ __('Sign in to Start your Session') }}</p>
    
            <form action="{{ route('login') }}" method="POST">
                @csrf
    
                <div class="input-group my-3">
                    <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" placeholder="{{ __('Username') }}" required autofocus>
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
    
                <div class="input-group mb-4">
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="{{ __('Password') }}" required>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>
                    @error('password')
                    <span class="error invalid-feedback font-weight-bold">
                        {{ $message }}
                    </span>
                    @enderror
                </div>
    
                <div class="row align-items-center justify-content-center">
                    {{-- <div class="col-12 mb-2">
                        <div class="icheck-primary">
                            <input type="checkbox" id="remember" name="remember">
                            <label for="remember">
                                {{ __('Remember Me') }}
                            </label>
                        </div>
                    </div> --}}
                    <div class="col-12">
                        <button type="submit" class="btn btn-block border-light text-white">{{ __('Login') }}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection