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
                            <button type="button" class="btn btn-success btn-sm w-auto py-1 mx-2">
                                <i class="fas fa-edit mx-1"></i>
                                Edit
                            </button>
                            <button type="button" class="btn btn-success btn-sm w-auto py-1 mx-2">
                                <i class="fas fa-check mx-1"></i>
                                Save
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-6 col-md-12 col-sm-12">
                                <div class="card">
                                    <div class="card-header py-1 bg-light">
                                        <i class="fas fa-credit-card mr-2"></i>
                                        <span class="font-weight-bold">Stamp Information</span>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group row mb-1">
                                            <label for="stamp_title" class="col-sm-4 col-form-label col-form-label-sm">Stamp Title:</label>
                                            <div class="col-sm-8 input-group input-group-sm">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-credit-card"></i></span>
                                                </div>
                                                <input type="text" id="stamp_title" name="stamp_title" 
                                                    class="form-control @if($errors->has('store')) @error('stamp_title') is-invalid @enderror @endif" 
                                                    placeholder="Stamp Title" value="{{ $errors->has('store') ? old('stamp_title') : '' }}">
                                            </div>
                                        </div>
                                        <div class="form-group row mb-1">
                                            <label for="stamp_info" class="col-sm-4 col-form-label col-form-label-sm">Stamp Info:</label>
                                            <div class="col-sm-8 input-group input-group-sm">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-credit-card"></i></span>
                                                </div>
                                                <input type="text" id="stamp_info" name="stamp_info" 
                                                    class="form-control @if($errors->has('store')) @error('stamp_info') is-invalid @enderror @endif" 
                                                    placeholder="Stamp Info" value="{{ $errors->has('store') ? old('stamp_info') : '' }}">
                                            </div>
                                        </div>
                                        <div class="form-group row mb-1">
                                            <label for="prc_license" class="col-sm-4 col-form-label col-form-label-sm">PRC License:</label>
                                            <div class="col-sm-8 input-group input-group-sm">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-credit-card"></i></span>
                                                </div>
                                                <input type="text" id="prc_license" name="prc_license" 
                                                    class="form-control @if($errors->has('store')) @error('prc_license') is-invalid @enderror @endif" 
                                                    placeholder="PRC License" value="{{ $errors->has('store') ? old('prc_license') : '' }}">
                                            </div>
                                        </div>
                                        <div class="form-group row mb-1">
                                            <label for="phic_accreditation" class="col-sm-4 col-form-label col-form-label-sm">PHIC Accreditation:</label>
                                            <div class="col-sm-8 input-group input-group-sm">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-credit-card"></i></span>
                                                </div>
                                                <input type="text" id="phic_accreditation" name="phic_accreditation" 
                                                    class="form-control @if($errors->has('store')) @error('phic_accreditation') is-invalid @enderror @endif" 
                                                    placeholder="PHIC Accreditation" value="{{ $errors->has('store') ? old('phic_accreditation') : '' }}">
                                            </div>
                                        </div>
                                        <div class="form-group row mb-1">
                                            <label for="ptr" class="col-sm-4 col-form-label col-form-label-sm">PTR:</label>
                                            <div class="col-sm-8 input-group input-group-sm">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-credit-card"></i></span>
                                                </div>
                                                <input type="text" id="ptr" name="ptr" 
                                                    class="form-control @if($errors->has('store')) @error('ptr') is-invalid @enderror @endif" 
                                                    placeholder="PTR" value="{{ $errors->has('store') ? old('ptr') : '' }}">
                                            </div>
                                        </div>
                                        <div class="form-group row mb-1">
                                            <label for="s2" class="col-sm-4 col-form-label col-form-label-sm">S2:</label>
                                            <div class="col-sm-8 input-group input-group-sm">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-credit-card"></i></span>
                                                </div>
                                                <input type="text" id="s2" name="s2" 
                                                    class="form-control @if($errors->has('store')) @error('s2') is-invalid @enderror @endif" 
                                                    placeholder="S2" value="{{ $errors->has('store') ? old('s2') : '' }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6">
                                <div class="card">
                                    <div class="card-header py-1 bg-light">
                                        <i class="fas fa-image mr-2"></i>
                                        <span class="font-weight-bold">Logo 1</span>
                                    </div>
                                    <div class="card-body">
                                        <input id="logo1-img" name="logo1_image" type="file" style="opacity: 0; position: absolute; height: 0; width: 0;" accept="image/*">
                                        <div class="container d-flex justify-content-center align-items-center p-0" style="width: 180px; height: 173px;">
                                            <img id="logo1-preview" src="" width="150" height="150" style="display: none;">
                                        </div>
                                    </div>
                                    <div class="card-footer py-1">
                                        <div class="row g-2 justify-content-center">
                                            <div class="col text-center">
                                                <button onclick="document.querySelector('#logo1-img').click()" type="button" class="btn btn-sm btn-light px-3" style="border: 1px solid lightgray!important; font-size: 0.8rem;">
                                                    <span>
                                                        <i class="fas fa-upload mx-1"></i> 
                                                        Browse
                                                    </span>
                                                </button>
                                            </div>
                                            <div class="col text-center">
                                                <button onclick="removeLogo1()" type="button" class="btn btn-sm btn-danger px-3" style="font-size: 0.8rem;">
                                                    <span>
                                                        <i class="fas fa-times-circle mx-1"></i> 
                                                        Remove
                                                    </span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6">
                                <div class="card">
                                    <div class="card-header py-1 bg-light">
                                        <i class="fas fa-image mr-2"></i>
                                        <span class="font-weight-bold">Logo 2</span>
                                    </div>
                                    <div class="card-body">
                                        <input id="logo2-img" name="logo2_image" type="file" style="opacity: 0; position: absolute; height: 0; width: 0;" accept="image/*">
                                        <div class="container d-flex justify-content-center align-items-center p-0" style="width: 180px; height: 173px;">
                                            <img id="logo2-preview" src="" width="150" height="150" style="display: none;">
                                        </div>
                                    </div>
                                    <div class="card-footer py-1">
                                        <div class="row g-2 justify-content-center">
                                            <div class="col text-center">
                                                <button onclick="document.querySelector('#logo2-img').click()" type="button" class="btn btn-sm btn-light px-3" style="border: 1px solid lightgray!important; font-size: 0.8rem;">
                                                    <span>
                                                        <i class="fas fa-upload mx-1"></i> 
                                                        Browse
                                                    </span>
                                                </button>
                                            </div>
                                            <div class="col text-center">
                                                <button onclick="removeLogo2()" type="button" class="btn btn-sm btn-danger px-3" style="font-size: 0.8rem;">
                                                    <span>
                                                        <i class="fas fa-times-circle mx-1"></i> 
                                                        Remove
                                                    </span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row justify-content-center">
                            <div class="col-lg-6 col-md-8 col-sm-12">
                                <div class="card">
                                    <div class="card-header py-1 bg-light">
                                        <i class="fas fa-credit-card mr-2"></i>
                                        <span class="font-weight-bold">Default Header Report</span>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group row mb-1">
                                            <label for="header_title" class="col-sm-4 col-form-label col-form-label-sm">Header Title:</label>
                                            <div class="col-sm-8 input-group input-group-sm">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-credit-card"></i></span>
                                                </div>
                                                <input type="text" id="header_title" name="header_title" 
                                                    class="form-control @if($errors->has('store')) @error('header_title') is-invalid @enderror @endif" 
                                                    placeholder="Header Title" value="{{ $errors->has('store') ? old('header_title') : '' }}">
                                            </div>
                                        </div>
                                        <div class="form-group row mb-1">
                                            <label for="header_info" class="col-sm-4 col-form-label col-form-label-sm">Header Sub Info:</label>
                                            <div class="col-sm-8 input-group input-group-sm">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-credit-card"></i></span>
                                                </div>
                                                <input type="text" id="header_info" name="header_info" 
                                                    class="form-control @if($errors->has('store')) @error('header_info') is-invalid @enderror @endif" 
                                                    placeholder="Header Sub Info" value="{{ $errors->has('store') ? old('header_info') : '' }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection {{-- / content section --}}

@section('scripts')

<script>
    const logo1 = document.querySelector('#logo1-img');
    const logo1Prev = document.querySelector('#logo1-preview');
    const logo2 = document.querySelector('#logo2-img');
    const logo2Prev = document.querySelector('#logo2-preview');

    logo1.onchange = evnt => {
        const [file] = logo1.files 
        if (file) {
            logo1Prev.src = URL.createObjectURL(file)
            logo1Prev.style.display = 'block'
        }
    }

    logo2.onchange = evnt => {
        const [file] = logo2.files 
        if (file) {
            logo2Prev.src = URL.createObjectURL(file)
            logo2Prev.style.display = 'block'
        }
    }

    function removeLogo1() {
        const [file] = logo1.files 
        if (file) {
            logo1.value = ''
            logo1Prev.src = ''
            logo1Prev.style.display = 'none'
        } else {
            if(logo1Prev.src != '') {
                logo1Prev.src = ''
                logo1Prev.style.display = 'none'
            }
        }
    }

    function removeLogo2() {
        const [file] = logo2.files 
        if (file) {
            logo2.value = ''
            logo2Prev.src = ''
            logo2Prev.style.display = 'none'
        } else {
            if(logo2Prev.src != '') {
                logo2Prev.src = ''
                logo2Prev.style.display = 'none'
            }
        }
    }
</script>
@endsection