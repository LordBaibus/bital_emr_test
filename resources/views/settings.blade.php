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
                            <button id="edit-button" type="button" onclick="editSettings()" class="btn btn-success btn-sm w-auto py-1 mx-2" {{ $settings ? '' : 'invisible' }}>
                                <i class="fas fa-edit mx-1"></i>
                                Edit
                            </button>
                            <button id="save-button" type="button" onclick="sendSettings()" class="btn btn-success btn-sm w-auto py-1 mx-2 {{ $settings ? 'invisible' : ''}}">
                                <i class="fas fa-check mx-1"></i>
                                Save
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <fieldset id="settings-fieldset" {{ $settings ? 'disabled' : '' }}>
                            <form id="settings-form" method="POST" action="{{ route('settings.save', $settings) }}" enctype="multipart/form-data">
                                @csrf

                                <input type="hidden" id="stamp_information" name="stamp_information" value="">
                                <input type="hidden" id="header_report" name="header_report" value="">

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
                                                        <input type="text" id="stamp_title" class="form-control @if($errors->any()) @error('stamp_title') is-invalid @enderror @endif" 
                                                            placeholder="Stamp Title" value="{{ $errors->any() ? old('stamp_title') : $settings->stamp_information['stamp_title'] }}">
                                                    </div>
                                                </div>
                                                <div class="form-group row mb-1">
                                                    <label for="stamp_info" class="col-sm-4 col-form-label col-form-label-sm">Stamp Info:</label>
                                                    <div class="col-sm-8 input-group input-group-sm">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text"><i class="fas fa-credit-card"></i></span>
                                                        </div>
                                                        <input type="text" id="stamp_info" class="form-control @if($errors->any()) @error('stamp_info') is-invalid @enderror @endif" 
                                                            placeholder="Stamp Info" value="{{ $errors->any() ? old('stamp_info') : $settings->stamp_information['stamp_info'] }}">
                                                    </div>
                                                </div>
                                                <div class="form-group row mb-1">
                                                    <label for="prc_license" class="col-sm-4 col-form-label col-form-label-sm">PRC License:</label>
                                                    <div class="col-sm-8 input-group input-group-sm">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text"><i class="fas fa-credit-card"></i></span>
                                                        </div>
                                                        <input type="text" id="prc_license" class="form-control @if($errors->any()) @error('prc_license') is-invalid @enderror @endif" 
                                                            placeholder="PRC License" value="{{ $errors->any() ? old('prc_license') : $settings->stamp_information['prc_license'] }}">
                                                    </div>
                                                </div>
                                                <div class="form-group row mb-1">
                                                    <label for="phic_accreditation" class="col-sm-4 col-form-label col-form-label-sm">PHIC Accreditation:</label>
                                                    <div class="col-sm-8 input-group input-group-sm">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text"><i class="fas fa-credit-card"></i></span>
                                                        </div>
                                                        <input type="text" id="phic_accreditation" class="form-control @if($errors->any()) @error('phic_accreditation') is-invalid @enderror @endif" 
                                                            placeholder="PHIC Accreditation" value="{{ $errors->any() ? old('phic_accreditation') : $settings->stamp_information['phic_accreditation'] }}">
                                                    </div>
                                                </div>
                                                <div class="form-group row mb-1">
                                                    <label for="ptr" class="col-sm-4 col-form-label col-form-label-sm">PTR:</label>
                                                    <div class="col-sm-8 input-group input-group-sm">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text"><i class="fas fa-credit-card"></i></span>
                                                        </div>
                                                        <input type="text" id="ptr" class="form-control @if($errors->any()) @error('ptr') is-invalid @enderror @endif" 
                                                            placeholder="PTR" value="{{ $errors->any() ? old('ptr') : $settings->stamp_information['ptr'] }}">
                                                    </div>
                                                </div>
                                                <div class="form-group row mb-1">
                                                    <label for="s2" class="col-sm-4 col-form-label col-form-label-sm">S2:</label>
                                                    <div class="col-sm-8 input-group input-group-sm">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text"><i class="fas fa-credit-card"></i></span>
                                                        </div>
                                                        <input type="text" id="s2" class="form-control @if($errors->any()) @error('s2') is-invalid @enderror @endif" 
                                                            placeholder="S2" value="{{ $errors->any() ? old('s2') : $settings->stamp_information['s2'] }}">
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
                                                    <img id="logo1-preview" src="{{ $settings->logo1_image }}" width="150" height="150" style="display: block;">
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
                                                    <img id="logo2-preview" src="{{ $settings->logo2_image }}" width="150" height="150" style="display: block;">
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
                                                        <input type="text" id="header_title" class="form-control @if($errors->any()) @error('header_title') is-invalid @enderror @endif" 
                                                            placeholder="Header Title" value="{{ $errors->any() ? old('header_title') : $settings->header_report['header_title'] }}">
                                                    </div>
                                                </div>
                                                <div class="form-group row mb-1">
                                                    <label for="header_info" class="col-sm-4 col-form-label col-form-label-sm">Header Sub Info:</label>
                                                    <div class="col-sm-8 input-group input-group-sm">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text"><i class="fas fa-credit-card"></i></span>
                                                        </div>
                                                        <input type="text" id="header_info" class="form-control @if($errors->any()) @error('header_info') is-invalid @enderror @endif" 
                                                            placeholder="Header Sub Info" value="{{ $errors->any() ? old('header_info') : $settings->header_report['header_sub'] }}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </fieldset>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection {{-- / content section --}}

@section('scripts')

@if (session('status') === 'saved')
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Settings has been saved!'
        })
    })
</script>
@endif

<script type="module">
    $(function() {
        logoOne("{{$settings->logo1_image}}")
        logoTwo("{{$settings->logo2_image}}")
    })
</script>

<script>
    function sendSettings() {

        let stampArray = []
        let headerArray = []

        // stampArray['stamp_title'] = document.querySelector('#stamp_title').value
        // stampArray['stamp_info'] = document.querySelector('#stamp_info').value
        // stampArray['prc_license'] = document.querySelector('#prc_license').value
        // stampArray['phic_accreditation'] = document.querySelector('#phic_accreditation').value
        // stampArray['ptr'] = document.querySelector('#ptr').value
        // stampArray['s2'] = document.querySelector('#s2').value
        // headerArray['header_title'] = document.querySelector('#header_title').value
        // headerArray['header_sub'] = document.querySelector('#header_info').value

        stampArray = {
            'stamp_title': document.querySelector('#stamp_title').value,
            'stamp_info': document.querySelector('#stamp_info').value,
            'prc_license': document.querySelector('#prc_license').value,
            'phic_accreditation': document.querySelector('#phic_accreditation').value,
            'ptr': document.querySelector('#ptr').value,
            's2': document.querySelector('#s2').value
        }

        headerArray = {
            'header_title': document.querySelector('#header_title').value,
            'header_sub': document.querySelector('#header_info').value
        }

        document.querySelector('#stamp_information').value = JSON.stringify(stampArray)
        document.querySelector('#header_report').value = JSON.stringify(headerArray)

        const settingsForm = $('#settings-form')
        settingsForm.submit()
    }

    function editSettings() {
        const saveBtn = document.querySelector('#save-button')
        const fieldset = document.querySelector('#settings-fieldset')
        const editBtn = document.querySelector('#edit-button')

        saveBtn.classList.remove('invisible')
        fieldset.hasAttribute('disabled') 
                ? fieldset.removeAttribute('disabled')
                : ''
        editBtn.classList.add('invisible')
    }

    const logo1 = document.querySelector('#logo1-img')
    const logo1Prev = document.querySelector('#logo1-preview')
    const logo2 = document.querySelector('#logo2-img')
    const logo2Prev = document.querySelector('#logo2-preview')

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

    function dataURLtoFile(dataurl, filename) {

        var arr = dataurl.split(','),
            mime = arr[0].match(/:(.*?);/)[1],
            bstr = atob(arr[1]),
            n = bstr.length,
            u8arr = new Uint8Array(n);

        while (n--) {
            u8arr[n] = bstr.charCodeAt(n)
        }

        return new File([u8arr], filename, { type: mime });
    }

    function logoOne(base64url) {
        let file = dataURLtoFile(base64url, "test.png");
        let container = new DataTransfer();
        container.items.add(file);
        document.querySelector('#logo1-img').files = container.files;
        let newfile = document.querySelector('#logo1-img').files[0];
    }

    function logoTwo(base64url) {
        let file = dataURLtoFile(base64url, "test.png");
        let container = new DataTransfer();
        container.items.add(file);
        document.querySelector('#logo2-img').files = container.files;
        let newfile = document.querySelector('#logo2-img').files[0];
    }
</script>
@endsection