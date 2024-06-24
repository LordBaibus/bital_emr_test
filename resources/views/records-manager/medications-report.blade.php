@extends('layouts.main')

@section('content')

<div class="content-header p-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="m-0 p-0 font-weight-bold"><i class="fas fa-file px-2"></i>{{ __('Medications') }}</h3>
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
                    <li class="breadcrumb-item {{ str_contains(Request::path(), 'medications-report') ? 'active' : ''}}">
                        {{ __('Medications') }}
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
                        <h3 class="card-title font-weight-bold">Medications Filter</h3>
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
                                    List of Medications Filter
                                </button>
                                <div class="dropdown-menu w-100 dropdown-menu-right">
                                    <form action="{{ route('records_manager.medication_filter') }}" method="GET">
                                        @csrf

                                        <input type="hidden" name="form" value="general-medications">
                                        <div class="form-group row mx-2 mb-1">
                                            <label for="patient-first-name" class="col-form-label col-form-label-sm p-0 align-self-center">Patient First Name:</label>
                                            <input type="text" id="patient-first-name" name="patient_first_name" class="form-control form-control-sm"
                                                value="{{old('patient_first_name')}}" placeholder="Patient First Name">
                                        </div>
                                        <div class="form-group row mx-2 mb-1">
                                            <label for="patient-last-name" class="col-form-label col-form-label-sm p-0 align-self-center">Patient Last Name:</label>
                                            <input type="text" id="patient-last-name" name="patient_last_name" class="form-control form-control-sm"
                                                value="{{old('patient_last_name')}}" placeholder="Patient Last Name">
                                        </div>
                                        <div class="form-group row mx-2 mb-1">
                                            <label for="clinic" class="col-form-label col-form-label-sm p-0 align-self-center">Place of Clinic:</label>
                                            <select name="clinic" id="clinic" class="form-control form-control-sm">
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
                                            <button type="button" class="btn btn-sm btn-danger mr-2" onclick="document.location = `{{ route('records_manager.medications') }}`">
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
                                    List of Patient Seen with Medicine Filter
                                </button>
                                <div class="dropdown-menu w-100 dropdown-menu-right">
                                    <form action="{{ route('records_manager.medication_filter') }}" method="GET">
                                        @csrf

                                        <input type="hidden" name="form" value="patient-per-medication">
                                        <div class="form-group row mx-2 mb-1">
                                            <label for="medication" class="col-form-label col-form-label-sm p-0 align-self-center">Type of Medication:</label>
                                            <select name="medication" id="medication" class="form-control form-control-sm" required>
                                                <option disabled selected value="">Select the type of medication</option>
                                                @if ($patientData['medications'])
                                                    @foreach ($patientData['medications'] as $item)
                                                        <option @selected(old('medication') === $item) value="{{$item}}">{{$item}}</option>
                                                    @endforeach
                                                @else
                                                    <option disabled>No clinic details yet. please add in owner's profile</option>
                                                @endif
                                            </select>
                                        </div>
                                        

                                        <div class="form-group row justify-content-end mx-2 my-2">
                                            <button type="button" class="btn btn-sm btn-danger mr-2" onclick="document.location = `{{ route('records_manager.medications') }}`">
                                                Reset Filter
                                            </button>
                                            <button type="submit" class="btn btn-sm btn-primary">
                                                Apply Filter
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <button class="btn btn-danger ml-auto" type="button" onclick="document.location = `{{ route('records_manager.medications') }}`">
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
                        <h3 class="card-title font-weight-bold">Medications Filter Result</h3>
                    </div>
                        
                    <div class="card-body">
                        <div class="row mb-2 justify-content-end">
                            <button type="button" class="btn btn-sm btn-primary" onclick="$('#medication-template').print('reports')">
                                <i class="fas fa-print mr-2"></i>
                                Print
                            </button>
                        </div>

                        @include('records-manager.partials.medication')
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@include('records-manager.partials.medication-template')

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        $('#records-table').DataTable({
            searching: false,
            lengthChange: false,
            ordering: false
        })
    })
</script>
@endsection