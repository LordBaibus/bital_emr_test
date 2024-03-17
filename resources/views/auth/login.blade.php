@extends('layouts.guest')

@section('content')
<div class="col-lg-5 col-md-12 col-sm-12">
    <div class="card bg-transparent shadow-none border-0 text-white">
        <div class="card-body pt-0">
            <div class="text-center">
                <h2 class="diffFont font-weight-bold">ALVIN G. PENAFIEL MD, FPCP, FPCCP</h2>
                <h3 class="diffFont font-weight-bold">Pulmonary Care / Critical Care</h3>
            </div>
            <div class="col-md-12 col-sm-12">
                <div class="card bg-transparent mb-0 border-0 shadow-none w-sm-100" style="width: 75%; margin-left: auto;">
                    <div class="card-body py-1">
                        <span class="font-weight-bold">GREENCITY MEDICAL CENTER</span><br>
                        <div class="ml-4">
                            <span>Room 29, City of San Fernando, Pampanga</span><br>
                            <span>Mon, Wed, Fri (except first friday)</span><br>
                            <span>4 - 6 pm</span><br>
                            <span>Tel : 09429744142</span>
                        </div>
                    </div>
                </div>
                <div class="card bg-transparent mb-0 border-0 shadow-none w-sm-100" style="width: 75%; margin-left: auto;">
                    <div class="card-body py-1">
                        <span class="font-weight-bold">ST. JOHN PAU II MEDICAL CENTER</span><br>
                        <div class="ml-4">
                            <span>Magalang, Pampanga</span><br>
                            <span>Every Thursday</span><br>
                            <span>4 - 6 pm</span><br>
                            <span>Tel : 09058678902</span>
                        </div>
                    </div>
                </div>
                <div class="ml-auto card bg-transparent mb-0 border-0 shadow-none w-sm-100" style="width: 75%; margin-left: auto;">
                    <div class="card-body py-1">
                        <span class="font-weight-bold">ALPHAMED LABORATORY</span><br>
                        <div class="ml-4">
                            <span>First floor, Brgy San Isidro, City of San Fernando, Pampanga</span><br>
                            <span>(beside San Miguel brewery)</span><br>
                            <span>Tel : 09429744142</span>
                        </div>
                    </div>
                </div>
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