@extends('layouts.main')

@section('content')
<div class="content-header p-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="m-0 p-0 font-weight-bold"><i class="fas fa-file-medical px-2"></i>{{ __('Medical Clearances') }}</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">
                            {{ __('Dashboard') }}
                        </a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('patients.index') }}">
                            {{ __('Patients') }}
                        </a>
                    </li>
                    <li class="breadcrumb-item {{ str_contains(Request::path(), 'medical-clearances/view') ? 'active' : ''}}">
                        {{ __('Medical Clearances') }}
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
                        <button class="btn btn-sm btn-dark" 
                            @if(auth()->user()->can('create', \App\Models\Patients\MedicalClearance::class)) data-toggle="modal" data-target="#new-medical-clearance-modal" @else onclick="noAccess()" @endif>
                            <i class="fas fa-plus-circle mx-1"></i>
                            {{ __('Add New Record') }}
                        </button>
                        @if(auth()->user()->can('create', \App\Models\Patients\MedicalClearance::class))
                            @include('patients.medical-clearances.create')
                        @endif
                        <a href="{{ session()->has('patient') ? route('patients.index') : route('medical_clearances.index') }}" class="btn btn-light rounded-circle py-1 float-right">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                    <div class="card-body ">
                        <div class="row mb-4">
                            <div class="col-sm-6">
                                <span class="bg-alphamed text-white p-1 font-weight-bold" style="letter-spacing: 1px;">
                                    <span class="bg-dark p-1 text-uppercase">Patient:</span>
                                    {{ $patient->first_name . ' ' . $patient->middle_name . ' ' . $patient->last_name}}
                                    <span class="bg-dark p-1 text-uppercase">Age:</span>
                                    @if($patient->birthdate->age < 1)
                                        @if($patient->birthdate->diffInMonths() < 1)
                                            @if ($patient->birthdate->diffInDays() < 2)
                                                {{ number_format($patient->birthdate->diffInDays(), 0, '', '') . ' day old' }}
                                            @else
                                                {{ number_format($patient->birthdate->diffInDays(), 0, '', '') . ' days old' }}
                                            @endif
                                        @else
                                            @if ($patient->birthdate->diffInMonths() < 2)
                                                {{ number_format($patient->birthdate->diffInMonths(), 0, '', '') . ' month old' }}
                                            @else
                                                {{ number_format($patient->birthdate->diffInMonths(), 0, '', '') . ' months old' }}
                                            @endif
                                        @endif
                                    @else
                                        @if($patient->birthdate->age < 2)
                                            {{ $patient->birthdate->age . ' year old'}}
                                        @else
                                            {{ $patient->birthdate->age . ' years old'}}
                                        @endif
                                    @endif
                                </span>
                            </div>
                        </div>
                        <table id="recordList" class="table table-sm table-responsive-md table-responsive-sm table-striped table-bordered nowrap">
                            <thead class="table-dark">
                                <tr>
                                    <th>Document Number</th>
                                    <th>Date of Clearance</th>
                                    <th>Symptoms</th>
                                    <th>Diagnosis</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($medicalClearances as $record)
                                    <tr>
                                        <td>
                                            <i class="fas fa-print mx-2"></i>
                                            {{ $record->document_number }}
                                        </td>
                                        <td>{{ $record->date_of_clearance->format('m/d/Y') }}</td>
                                        <td>{{ $record->symptoms }}</td>
                                        <td>{{ $record->diagnosis }}</td>
                                        <td class="text-center">
                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Edit Record" type="button" class="btn btn-success btn-sm" 
                                            onclick="@can('update', $record) editRecordModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-edit"></i>
                                            </button>

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Delete Record" type="button" class="btn btn-danger btn-sm" 
                                            onclick="@can('delete', $record) deleteRecordModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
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
        $('#recordList').DataTable({
            autoWidth: false,
            responsive: true,
            order: [],
            columnDefs: [{ orderable: false, targets: 4,}]
        })
    })

    $('#date_of_clearance').datepicker()

    $('#visit-record-diagnosis-container').select2({
        dropdownParent: $('#new-medical-clearance-modal'),
        placeholder: 'Select visiting record assessment record',
    })

</script>
<script>
    function sendNewMedicalClearance() {
        const newVisitRecordForm = $('#new-medical-clearance-form')

        newVisitRecordForm.validate({
            errorPlacement: $.noop
        })
        
        if(newVisitRecordForm.valid()) {
            newVisitRecordForm.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }
</script>
@endsection
