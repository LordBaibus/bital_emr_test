@extends('layouts.main')

@section('content')
<div class="content-header p-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="m-0 p-0 font-weight-bold"><i class="fas fa-cog px-2"></i>{{ __('Settings') }}</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">
                            {{ __('Dashboard') }}
                        </a>
                    </li>
                    <li class="breadcrumb-item {{ str_contains(Request::path(), 'settings') ? 'active' : ''}}">
                        {{ __('Settings') }}
                    </li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-outline card-alphamed">
                    <div class="card-header py-2">
                        <div class="row justify-content-end  p-0 m-0">
                            <button type="button" class="btn btn-success btn-sm w-auto py-1 mx-2 d-none">
                                <i class="fas fa-edit mx-1"></i>
                                Edit
                            </button>
                            <button type="button" class="btn btn-success btn-sm w-auto py-1 mx-2 d-none">
                                <i class="fas fa-check mx-1"></i>
                                Save
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection {{-- / content section --}}
