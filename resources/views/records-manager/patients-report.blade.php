@extends('layouts.main')

@section('content')

<div class="content-header p-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="m-0 p-0 font-weight-bold"><i class="fas fa-file px-2"></i>{{ __('Patient Information') }}</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">
                            {{ __('Dashboard') }}
                        </a>
                    </li>
                    <li class="breadcrumb-item {{ str_contains(Request::path(), 'records-manager') ? 'active' : ''}}">
                        {{ __('Records Manager') }}
                    </li>
                    <li class="breadcrumb-item {{ str_contains(Request::path(), 'patients-report') ? 'active' : ''}}">
                        {{ __('Patient Information') }}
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
                <div class="card">
                    <div class="card-header bg-alphamed text-white">
                        <h3 class="card-title font-weight-bold">Patient Filter</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool text-white" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="d-flex flex-wrap">
                            <div class="dropdown d-inline-block mr-3">
                                <button class="btn btn-secondary dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false">
                                    List of Patient General Information Filter
                                </button>
                                <div class="dropdown-menu w-100 dropdown-menu-right">
                                    <form action="{{ route('records_manager.patient_filter') }}" method="GET">
                                        @csrf

                                        <input type="hidden" name="form" value="patient-general-information">
                                        <div class="form-group row mx-2 mb-1">
                                            <label for="patient-first-name" class="col-form-label col-form-label-sm col-lg-6 col-sm-12 p-0 align-self-center">Patient First Name:</label>
                                            <input type="text" id="patient-first-name" name="patient_first_name" class="form-control form-control-sm col-lg-6 col-sm-12"
                                                value="{{old('patient_first_name')}}" placeholder="Patient First Name">
                                        </div>
                                        <div class="form-group row mx-2 mb-1">
                                            <label for="patient-last-name" class="col-form-label col-form-label-sm col-lg-6 col-sm-12 p-0 align-self-center">Patient Last Name:</label>
                                            <input type="text" id="patient-last-name" name="patient_last_name" class="form-control form-control-sm col-lg-6 col-sm-12"
                                                value="{{old('patient_last_name')}}" placeholder="Patient Last Name">
                                        </div>
                                        <div class="form-group row mx-2 mb-1">
                                            <div class="col-lg-4 col-sm-12 p-0">
                                                <label for="gender_all" class="col-form-label col-form-label-sm p-0">Gender:</label>
                                            </div>
                                            <div class="col-lg-8 col-sm-12" id="gender-checkbox-container">
                                                <div class="form-check form-check-inline mr-1">
                                                    <input class="form-check-input" type="checkbox" id="gender_all" name="gender" value="All" @checked(old('gender') === 'All') onchange="genderCheckbox(this)">
                                                    <label class="form-check-label" for="gender_all">All</label>
                                                </div>
                                                <div class="form-check form-check-inline mr-1">
                                                    <input class="form-check-input" type="checkbox" id="male" name="gender" value="Male" @checked(old('gender') === 'Male') onchange="genderCheckbox(this)">
                                                    <label class="form-check-label" for="male">Male</label>
                                                </div>
                                                <div class="form-check form-check-inline mr-1">
                                                    <input class="form-check-input" type="checkbox" id="female" name="gender" value="Female" @checked(old('gender') === 'Female') onchange="genderCheckbox(this)">
                                                    <label class="form-check-label" for="female">Female</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row mx-2 mb-1">
                                            <label for="town" class="col-form-label col-form-label-sm col-lg-6 col-sm-12 p-0 align-self-center">Town:</label>
                                            <select name="town" id="town" class="form-control form-control-sm col-lg-6 col-sm-12">
                                                <option disabled selected>Select the town</option>
                                                <option @selected(old('town') === 'All') value="All">All</option>
                                                @foreach ($patientData['addresses'] as $item)
                                                    <option @selected(old('town') === $item) value="{{$item}}">{{$item}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group row mx-2 mb-1">
                                            <label for="type_of_transaction" class="col-form-label col-form-label-sm col-lg-6 col-sm-12 p-0 align-self-center">Type of Transaction:</label>
                                            <select name="type_of_transaction" id="type_of_transaction" class="form-control form-control-sm col-lg-6 col-sm-12">
                                                <option disabled selected>Select the type of transaction</option>
                                                <option @selected(old('type_of_transaction') === 'NC') value="NC">NC</option>
                                                <option @selected(old('type_of_transaction') === 'Cash') value="Cash">Cash</option>
                                                <option @selected(old('type_of_transaction') === 'GCash') value="GCash">GCash</option>
                                                @if (!$patientData['typeOfTransaction']->isEmpty())
                                                    <option @selected(old('type_of_transaction') === 'All HMO') value="All HMO">All HMO</option>
                                                    @foreach ($patientData['typeOfTransaction'] as $item)
                                                        <option @selected(old('type_of_transaction') === $item) value="{{$item}}">{{$item}}</option>
                                                    @endforeach
                                                @else
                                                    <option disabled >No Particular HMO record yet</option>
                                                @endif
                                            </select>
                                        </div>
                                        <div class="form-group row mx-2 mb-1">
                                            <label for="assessment" class="col-form-label col-form-label-sm col-lg-6 col-sm-12 p-0 align-self-center">Type of Assessment:</label>
                                            <select name="assessment" id="assessment" class="form-control form-control-sm col-lg-6 col-sm-12">
                                                <option disabled selected>Select the type of assessment</option>
                                                @if (!$patientData['typeOfAssessment']->isEmpty())
                                                    <option @selected(old('typeOfAssessment') === 'All Assessment') value="All Assessment">All Assessment</option>
                                                    @foreach ($patientData['typeOfAssessment'] as $item)
                                                        <option @selected(old('assessment') === $item) value="{{$item}}">{{$item}}</option>
                                                    @endforeach
                                                @else
                                                    <option disabled >No Particular Assessment record yet</option>
                                                @endif
                                            </select>
                                        </div>
                                        <div class="form-group row mx-2 mb-1">
                                            <label for="clinic" class="col-form-label col-form-label-sm col-lg-6 col-sm-12 p-0 align-self-center">Place of Clinic:</label>
                                            <select name="clinic" id="clinic" class="form-control form-control-sm col-lg-6 col-sm-12">
                                                <option disabled selected>Select the place of clinic</option>
                                                @if ($owner)
                                                    @foreach ($owner->clinic as $item)
                                                        <option @selected(old('clinic') === $item) value="{{$item}}">{{$item}}</option>
                                                    @endforeach
                                                @else
                                                    <option disabled>No clinic details yet. please add in owner's profile</option>
                                                @endif
                                            </select>
                                        </div>
                                        <div class="form-group row justify-content-end mx-2 my-2">
                                            <button type="button" class="btn btn-sm btn-danger mr-2" onclick="document.location = `{{ route('records_manager.patients') }}`">
                                                Reset Filter
                                            </button>
                                            <button type="submit" class="btn btn-sm btn-primary">
                                                Apply Filter
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <div class="dropdown d-inline-block mr-3">
                                <button class="btn btn-secondary dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false">
                                    List of Patient Seen per Clinic Filter
                                </button>
                                <div class="dropdown-menu w-100 dropdown-menu-right">
                                    <form action="{{ route('records_manager.patient_filter') }}" method="GET">
                                        @csrf

                                        <input type="hidden" name="form" value="patient-per-clinic">
                                        <div class="form-group row mx-2 mb-1">
                                            <div class="col-lg-6 col-sm-12 px-0">
                                                <label for="patient_per_clinic_from" class="col-form-label col-form-label-sm align-self-center">From:</label>
                                                <input type="text" id="patient_per_clinic_from" name="patient_per_clinic_from" class="form-control form-control-sm" 
                                                    value="{{ old('patient_per_clinic_from') }}" placeholder="mm/dd/yyyy" autocomplete="off">
                                            </div>
                                            <div class="col-lg-6 col-sm-12 px-0">
                                                <label for="patient_per_clinic_to" class="col-form-label col-form-label-sm align-self-center">To:</label>
                                                <input type="text" id="patient_per_clinic_to" name="patient_per_clinic_to" class="form-control form-control-sm" 
                                                    value="{{ old('patient_per_clinic_to') }}" placeholder="mm/dd/yyyy" autocomplete="off">
                                            </div>
                                        </div>
                                        <div class="form-group row mx-2 mb-1">
                                            <label for="patient_per_clinic" class="col-form-label col-form-label-sm p-0 align-self-center">Place of Clinic:</label>
                                            <select name="patient_per_clinic" id="patient_per_clinic" class="form-control form-control-sm ">
                                                <option disabled selected>Select the place of clinic</option>
                                                @if ($owner)
                                                    @foreach ($owner->clinic as $item)
                                                        <option @selected(old('patient_per_clinic') === $item) value="{{$item}}">{{$item}}</option>
                                                    @endforeach
                                                @else
                                                    <option disabled>No clinic details yet. please add in owner's profile</option>
                                                @endif
                                            </select>
                                        </div>

                                        <div class="form-group row justify-content-end mx-2 my-2">
                                            <button type="button" class="btn btn-sm btn-danger mr-2" onclick="document.location = `{{ route('records_manager.patients') }}`">
                                                Reset Filter
                                            </button>
                                            <button type="submit" class="btn btn-sm btn-primary">
                                                Apply Filter
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <div class="dropdown d-inline-block mr-3">
                                <button class="btn btn-secondary dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false">
                                    List of HMO Patient Seen per Clinic Filter
                                </button>
                                <div class="dropdown-menu w-100 dropdown-menu-right">
                                    <form action="{{ route('records_manager.patient_filter') }}" method="GET">
                                        @csrf

                                        <input type="hidden" name="form" value="hmo-patient-per-clinic">
                                        <div class="form-group row mx-2 mb-1">
                                            <div class="col-lg-6 col-sm-12 px-0">
                                                <label for="hmo_patient_per_clinic_from" class="col-form-label col-form-label-sm align-self-center">From:</label>
                                                <input type="text" id="hmo_patient_per_clinic_from" name="hmo_patient_per_clinic_from" class="form-control form-control-sm" 
                                                    value="{{ old('hmo_patient_per_clinic_from') }}" placeholder="mm/dd/yyyy" autocomplete="off">
                                            </div>
                                            <div class="col-lg-6 col-sm-12 px-0">
                                                <label for="hmo_patient_per_clinic_to" class="col-form-label col-form-label-sm align-self-center">To:</label>
                                                <input type="text" id="hmo_patient_per_clinic_to" name="hmo_patient_per_clinic_to" class="form-control form-control-sm" 
                                                    value="{{ old('hmo_patient_per_clinic_to') }}" placeholder="mm/dd/yyyy" autocomplete="off">
                                            </div>
                                        </div>
                                        <div class="form-group row mx-2 mb-1">
                                            <label for="clinic" class="col-form-label col-form-label-sm p-0 align-self-center">Place of Clinic:</label>
                                            <select name="clinic" id="clinic" class="form-control form-control-sm ">
                                                <option disabled selected>Select the place of clinic</option>
                                                @if ($owner)
                                                    @foreach ($owner->clinic as $item)
                                                        <option @selected(old('clinic') === $item) value="{{$item}}">{{$item}}</option>
                                                    @endforeach
                                                @else
                                                    <option disabled>No clinic details yet. please add in owner's profile</option>
                                                @endif
                                            </select>
                                        </div>

                                        <div class="form-group row mx-2 mb-1">
                                            <label for="type_of_transaction" class="col-form-label col-form-label-sm p-0 align-self-center">Type of HMO:</label>
                                            <select name="type_of_transaction" id="type_of_transaction" class="form-control form-control-sm">
                                                <option disabled selected>Select the type of HMO</option>
                                                @if (!$patientData['typeOfTransaction']->isEmpty())
                                                    <option @selected(old('type_of_transaction') === 'All HMO') value="All HMO">All HMO</option>
                                                    @foreach ($patientData['typeOfTransaction'] as $item)
                                                        <option @selected(old('type_of_transaction') === $item) value="{{$item}}">{{$item}}</option>
                                                    @endforeach
                                                @else
                                                    <option disabled >No Particular HMO record yet</option>
                                                @endif
                                            </select>
                                        </div>

                                        <div class="form-group row justify-content-end mx-2 my-2">
                                            <button type="button" class="btn btn-sm btn-danger mr-2" onclick="document.location = `{{ route('records_manager.patients') }}`">
                                                Reset Filter
                                            </button>
                                            <button type="submit" class="btn btn-sm btn-primary">
                                                Apply Filter
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <button class="btn btn-danger ml-auto" type="button" onclick="document.location = `{{ route('records_manager.patients') }}`">
                                Reset Filter
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header bg-alphamed text-white">
                        <h3 class="card-title font-weight-bold">Patient Filter Result</h3>
                    </div>
                        
                    <div class="card-body">
                        <div class="row mb-2 justify-content-end">
                            <button type="button" class="btn btn-sm btn-primary" onclick="$('#reports-template').print('reports')">
                                <i class="fas fa-print mr-2"></i>
                                Print
                            </button>
                        </div>

                        @include('records-manager.partials.patient')
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@include('records-manager.partials.patient-template')

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        $('#patient_per_clinic_from, #patient_per_clinic_to, #hmo_patient_per_clinic_from, #hmo_patient_per_clinic_to').datepicker()

        $('#records-table').DataTable({
            searching: false,
            lengthChange: false,
            ordering: false
        })
    })

    function genderCheckbox(checkbox) {
        const checkboxes = document.querySelectorAll('#gender-checkbox-container input')

        checkboxes.forEach(element => {
            if( element !== checkbox) {
                element.checked = false
            }
        });
    }
</script>

@endsection