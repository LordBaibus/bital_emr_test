@extends('layouts.main')
    
@section('content')
<div class="content-header p-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="m-0 p-0 font-weight-bold"><i class="fas fa-user-md px-2"></i>{{ __('Owner\'s Profile') }}</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">
                            {{ __('Dashboard') }}
                        </a>
                    </li>
                    <li class="breadcrumb-item">
                        {{ __('Users') }}
                    </li>
                    <li class="breadcrumb-item {{ str_contains(Request::path(), 'users/profile') ? 'active' : ''}}">
                        {{ __('Owner\'s Profile') }}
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
                    <div class="card-body">
                        <div class="row">
                            <div class="col-5 col-sm-3">
                                <div class="nav flex-column nav-tabs h-100" id="vert-tabs-tab" role="tablist" aria-orientation="vertical">
                                    <a class="nav-link text-dark" id="vert-tabs-overview-tab" data-toggle="pill" 
                                    href="#vert-tabs-overview" role="tab" aria-controls="vert-tabs-overview" aria-selected="false">
                                        <b>Overview</b>
                                    </a>
                                    <a class="nav-link text-dark active" id="vert-tabs-edit-details-tab" data-toggle="pill" 
                                    href="#vert-tabs-edit-details" role="tab" aria-controls="vert-tabs-edit-details" aria-selected="false">
                                        <b>Edit Details</b>
                                    </a>
                                    <a class="nav-link text-dark" id="vert-tabs-bir-form-tab" data-toggle="pill" 
                                    href="#vert-tabs-bir-form" role="tab" aria-controls="vert-tabs-bir-form" aria-selected="false">
                                        <b>BIR Form 2303</b>
                                    </a>
                                    <a class="nav-link text-dark" id="vert-tabs-social-media-tab" data-toggle="pill" 
                                    href="#vert-tabs-social-media" role="tab" aria-controls="vert-tabs-social-media" aria-selected="true">
                                        <b>Social Media</b>
                                    </a>
                                </div>
                            </div>
                            <div class="col-7 col-sm-9">
                                <div class="tab-content" id="vert-tabs-tabContent">
                                    <div class="tab-pane text-left fade" id="vert-tabs-overview" role="tabpanel" aria-labelledby="vert-tabs-overview-tab">
                                        @include('users.owner.overview')
                                    </div>
                                    <div class="tab-pane fade active show" id="vert-tabs-edit-details" role="tabpanel" aria-labelledby="vert-tabs-edit-details-tab">
                                        @include('users.owner.edit-details')
                                    </div>
                                    <div class="tab-pane fade" id="vert-tabs-bir-form" role="tabpanel" aria-labelledby="vert-tabs-bir-form-tab">
                                        @include('users.owner.bir-form')
                                    </div>
                                    <div class="tab-pane fade" id="vert-tabs-social-media" role="tabpanel" aria-labelledby="vert-tabs-social-media-tab">
                                        <div class="container-fluid">
                                            <div class="row">
                                                <h3>Social Media</h3>

                                                <div class="container-fluid border-dark border-bottom" style="max-height: 400px; overflow-y: auto;">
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
</div>

@endsection

@section('scripts')
<script type="module">
    $(function() {
        bsCustomFileInput.init()

        $( [
            '#date_of_birth', 
            '#date_of_issuance', 
            '#date_of_validity',
            '#philhealth_date_of_issuance',
            '#philhealth_date_of_validity',
            '#s2_date_of_issuance',
            '#s2_date_of_validity'
        ].toString() ).datepicker({
            changeYear: true,
            changeMonth: true,
        })
        
        $( [
            '#specialty_year_completed', 
            '#specialty_fellowship_year_completed'
        ].toString() ).datepicker({
            changeYear: true,
            changeMonth: true,
            dateFormat: 'yy'
        });
    })
</script>

<script>
    function submitForm(form) {
        if(form == 'personal-information') {
            $('#personal-information-form').submit()
        } else if(form == 'bir-form') {
            $('#bir-form').submit()
        }
    }

    function editButton(form) {
        if(form == 'personal-information') {
            const personalInformationBtn = document.querySelector('#personal-information-edit-btn')
            if(personalInformationBtn.innerText === 'Edit') {
                document.querySelectorAll('#personal-information-form input').forEach(element => {
                    element.removeAttribute('disabled')
                })
                personalInformationBtn.parentNode.classList.remove('btn-dark')
                personalInformationBtn.parentNode.classList.add('btn-danger')
                personalInformationBtn.parentNode.firstElementChild.classList.remove('fa-edit')
                personalInformationBtn.parentNode.firstElementChild.classList.add('fa-times')
                personalInformationBtn.innerText = 'Cancel'
            } else {
                document.querySelectorAll('#personal-information-form input').forEach(element => {
                    element.setAttribute('disabled', '')
                })
                personalInformationBtn.parentNode.classList.remove('btn-danger')
                personalInformationBtn.parentNode.classList.add('btn-dark')
                personalInformationBtn.parentNode.firstElementChild.classList.add('fa-edit')
                personalInformationBtn.parentNode.firstElementChild.classList.remove('fa-times')
                personalInformationBtn.innerText = 'Edit'
            }
        } else if(form == 'bir-form') {
            const birBtn = document.querySelector('#bir-edit-btn')
            if(birBtn.innerText === 'Edit') {
                document.querySelectorAll('#bir-form input').forEach(element => {
                    element.removeAttribute('disabled')
                })
                birBtn.parentNode.classList.remove('btn-dark')
                birBtn.parentNode.classList.add('btn-danger')
                birBtn.parentNode.firstElementChild.classList.remove('fa-edit')
                birBtn.parentNode.firstElementChild.classList.add('fa-times')
                birBtn.innerText = 'Cancel'
            } else {
                document.querySelectorAll('#bir-form input').forEach(element => {
                    element.setAttribute('disabled', '')
                })
                birBtn.parentNode.classList.remove('btn-danger')
                birBtn.parentNode.classList.add('btn-dark')
                birBtn.parentNode.firstElementChild.classList.add('fa-edit')
                birBtn.parentNode.firstElementChild.classList.remove('fa-times')
                birBtn.innerText = 'Edit'
            }
        }
    }
</script>
@endsection