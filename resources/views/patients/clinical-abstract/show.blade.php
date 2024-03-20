@extends('layouts.main')

@section('content')
<div class="content-header p-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="m-0 p-0 font-weight-bold"><i class="fas fa-file-contract px-2"></i>{{ __('Clinical Abstract') }}</h3>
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
                    <li class="breadcrumb-item {{ str_contains(Request::path(), 'clinical-abstract/view') ? 'active' : ''}}">
                        {{ __('Patient Clinical Abstract') }}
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
                            @can('create', \App\Models\Patients\ClinicalAbstract::class) data-toggle="modal" data-target="#new-clinical-abstract-modal" @else onclick="noAccess()" @endcan>
                            <i class="fas fa-plus-circle mx-1"></i>
                            {{ __('Add New Record') }}
                        </button>
                        @can('create', \App\Models\Patients\ClinicalAbstract::class)
                            @include('patients.clinical-abstract.create')
                        @endcan
                        <a href="{{ session()->has('patient') ? route('patients.index') : route('clinical_abstract.index') }}" class="btn btn-light rounded-circle py-1 float-right">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                    <div class="card-body ">
                        <div class="row mb-4">
                            <div class="col-sm-12">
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
                                    <th>Abstract Number</th>
                                    <th>Chief Complaint</th>
                                    <th>Admitting Diagnosis</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($clinicalAbstracts as $record)
                                    <tr>
                                        <td>
                                            <i class="fas fa-print mx-2"></i>
                                            {{ $record->abstract_number }}
                                        </td>
                                        <td>{{ $record->chief_complaint }}</td>
                                        <td>{{ $record->admitting_diagnosis }}</td>
                                        <td class="text-center">
                                            <button data-toggle="tooltip" data-placement="bottom" data-title="View Record" type="button" class="btn btn-primary btn-sm" 
                                            onclick="@can('view', $record) viewClinicalAbstractModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            @can('view', $record) @include('patients.clinical-abstract.view') @endcan

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Edit Record" type="button" class="btn btn-success btn-sm" 
                                            onclick="@can('update', $record) editClinicalAbstractModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            @can('update', $record) @include('patients.clinical-abstract.edit') @endcan

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Delete Record" type="button" class="btn btn-danger btn-sm" 
                                            onclick="@can('delete', $record) deleteClinicalAbstractModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            @can('delete', $record) @include('patients.clinical-abstract.delete') @endcan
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
@if($errors->has('store'))
<script type="module">
    $(function() {
        $('#new-clinical-abstract-modal').modal('show')

        Toast.fire({
            icon: "error",
            title: "Update all invalid inputs!"
        })
    })
</script>
@elseif($errors->has('update'))
<script type="module">
    $(function() {
        const modalId = {{ $errors->first('update') }}
        $(`#edit-clinical-abstract-modal-${modalId}`).modal('show')

        Toast.fire({
            icon: "error",
            title: "Update all invalid inputs!"
        })
    })
</script>
@endif
<script type="module">
    $(function() {
        $('#recordList').DataTable({
            autoWidth: false,
            responsive: true,
            order: [],
            columnDefs: [{ orderable: false, targets: 3,}]
        })
    })

    $('#date_of_admission').datepicker()

    $('#date_of_discharge').datepicker()
</script>
<script>
    // function noAccess() {
    //     Swal.fire({
    //         title: 'Error!',
    //         icon: 'error',
    //         text: 'You do not have permission to perform this action!',
    //         showConfirmButton: true,
    //         confirmButtonColor: '#ad3029',
    //         timer: 5000
    //     })
    // }

    function sendNewClinicalAbstract() {
        const newOutPatientForm = $('#new-clinical-abstract-form')

        newOutPatientForm.validate({
            errorPlacement: $.noop
        })

        // const Toast = Swal.mixin({
        //     toast: true,
        //     position: "top-end",
        //     showConfirmButton: false,
        //     timer: 3000,
        //     timerProgressBar: true,
        //     didOpen: (toast) => {
        //         toast.onmouseenter = Swal.stopTimer;
        //         toast.onmouseleave = Swal.resumeTimer;
        //     }
        // })
        
        if(newOutPatientForm.valid()) {
            newOutPatientForm.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }

    function sendUpdateClinicalAbstract(recordId) {
        const updateClinicalAbstractForm = $(`#edit-clinical-abstract-form-${recordId}`)

        updateClinicalAbstractForm.validate({
            errorPlacement: $.noop
        })

        // const Toast = Swal.mixin({
        //     toast: true,
        //     position: "top-end",
        //     showConfirmButton: false,
        //     timer: 3000,
        //     timerProgressBar: true,
        //     didOpen: (toast) => {
        //         toast.onmouseenter = Swal.stopTimer;
        //         toast.onmouseleave = Swal.resumeTimer;
        //     }
        // })
        
        if(updateClinicalAbstractForm.valid()) {
            updateClinicalAbstractForm.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }

    function viewClinicalAbstractModal(recordId) {
        $(`#view-clinical-abstract-modal-${recordId}`).modal('show')
    }

    function editClinicalAbstractModal(recordId) {
        $(`#edit-clinical-abstract-modal-${recordId}`).modal('show')
    }

    function deleteClinicalAbstractModal(recordId) {
        Swal.fire({
            title: 'Delete Record?',
            icon: 'warning',
            text: 'Are you sure you want to delete this clinical abstract record?',
            allowOutsideClick: false,
            showConfirmButton: true,
            confirmButtonText: 'Delete',
            confirmButtonColor: '#dc3545',
            showCancelButton: true,
            focusCancel: true,
        }).then(result => {
            if(result.isConfirmed) {
                $(`#delete-clinical-abstract-form-${recordId}`).submit()
            }
        })
        
    }
</script>
@endsection
