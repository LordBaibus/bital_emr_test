@extends('layouts.main')

@section('content')
<div class="content-header p-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="m-0 p-0 font-weight-bold"><i class="fas fa-file-import px-2"></i>{{ __('Medical Certificates (In-Patient)') }}</h3>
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
                    <li class="breadcrumb-item {{ str_contains(Request::path(), 'medical-certificates/in-patients') ? 'active' : ''}}">
                        {{ __('Medical Certificates (In-Patient)') }}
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
                            @can('create', \App\Models\Patients\MedicalCertificateInPatient::class) data-toggle="modal" data-target="#new-in-patient-modal" @else onclick="noAccess()" @endcan>
                            <i class="fas fa-plus-circle mx-1"></i>
                            {{ __('Add New Record') }}
                        </button>
                        @can('create', \App\Models\Patients\MedicalCertificateInPatient::class)
                            @include('patients.medical-certificates.in-patients.create')
                        @endcan
                        <a href="{{ session()->has('patient') ? route('patients.index') : route('in_patients.index') }}" class="btn btn-light rounded-circle py-1 float-right">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                    <div class="card-body ">
                        <div class="row mb-4">
                            <div class="col-sm-6">
                                <span class="bg-alphamed text-white p-1 font-weight-bold" style="letter-spacing: 1px;">
                                    <span class="bg-dark p-1 text-uppercase">Patient:</span>
                                    {{ $patient->full_name }}
                                    <span class="bg-dark p-1 text-uppercase">Age:</span>
                                    {{ $patient->age }}
                                </span>
                            </div>
                        </div>
                        <table id="recordList" class="table table-sm table-responsive-md table-responsive-sm table-striped table-bordered nowrap">
                            <thead class="table-dark">
                                <tr>
                                    <th>Certificate Number</th>
                                    <th>Date of Admission</th>
                                    <th>Date of Discharge</th>
                                    <th>Diagnosis</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($medicalCertificateInPatients as $record)
                                    <tr>
                                        <td>
                                            <i class="fas fa-print mx-2"></i>
                                            {{ $record->certificate_number }}
                                        </td>
                                        <td>{{ $record->date_of_admission->format('m/d/Y') }}</td>
                                        <td>{{ $record->date_of_discharge->format('m/d/Y') }}</td>
                                        <td>{{ $record->remarks }}</td>
                                        <td class="text-center">
                                            <button data-toggle="tooltip" data-placement="bottom" data-title="View Record" type="button" class="btn btn-primary btn-sm" 
                                            onclick="@can('view', $record) viewInPatientModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            @can('view', $record) @include('patients.medical-certificates.in-patients.view') @endcan

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Edit Record" type="button" class="btn btn-success btn-sm" 
                                            onclick="@can('update', $record) editInPatientModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            @can('update', $record) @include('patients.medical-certificates.in-patients.edit') @endcan

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Delete Record" type="button" class="btn btn-danger btn-sm" 
                                            onclick="@can('delete', $record) deleteInPatientModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            @can('delete', $record) @include('patients.medical-certificates.in-patients.delete') @endcan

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

@if (session('status') === 'saved')
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'New medical certificate has been saved!'
        })
    })
</script>
@elseif (session('status') === 'updated')
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Medical certificate has been updated!'
        })
    })
</script>
@elseif (session('status') === 'deleted')
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Medical certificate has been deleted!'
        })
    })
</script>
@endif

@if($errors->has('store'))
<script type="module">
    $(function() {
        $('#new-in-patient-modal').modal('show')

        Toast.fire({
            icon: "error",
            title: "Update all invalid inputs!"
        })
    })
</script>

@elseif($errors->has('update'))
<script type="module">
    $(function() {
        const userId = {{ $errors->first('update')}}
        $(`#edit-in-patient-modal-${userId}`).modal('show')
        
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
            columnDefs: [{ orderable: false, targets: 4,}]
        })
    })

    $('#date_of_admission').datepicker({
        changeYear: true,
        changeMonth: true,
    })
    $('#date_of_discharge').datepicker({
        changeYear: true,
        changeMonth: true,
    })

    $('#visit-record-diagnosis-container').select2({
        width: 'resolve',
        dropdownParent: $('#new-in-patient-modal'),
        placeholder: 'Select record to retrieve assessment'
    })

    $('#visit-record-remarks-container').select2({
        width: 'resolve',
        dropdownParent: $('#new-in-patient-modal'),
        placeholder: 'Select record to retrieve remarks'
    })
</script>
<script>

    function sendNewInPatient() {
        const newInPatientForm = $('#new-in-patient-form')

        newInPatientForm.validate({
            errorPlacement: $.noop
        })
        
        if(newInPatientForm.valid()) {
            newInPatientForm.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }

    function sendUpdateInPatient(recordId) {
        const updateInPatientForm = $(`#edit-in-patient-form-${recordId}`)

        updateInPatientForm.validate({
            errorPlacement: $.noop
        })
        
        if(updateInPatientForm.valid()) {
            updateInPatientForm.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }

    function viewInPatientModal(recordId) {
        $(`#view-in-patient-modal-${recordId}`).modal('show')
    }

    function editInPatientModal(recordId) {
        $(`#edit-in-patient-modal-${recordId}`).modal('show')
        $(`#date_of_admission_${recordId}`).datepicker({
            changeYear: true,
            changeMonth: true,
        })
        $(`#date_of_discharge_${recordId}`).datepicker({
            changeYear: true,
            changeMonth: true,
        })

        $(`#visit-record-diagnosis-container-${recordId}`).select2({
            width: 'resolve',
            dropdownParent: $(`#edit-in-patient-modal-${recordId}`),
            placeholder: 'Select record to retrieve assessment'
        })

        $(`#visit-record-remarks-container-${recordId}`).select2({
            width: 'resolve',
            dropdownParent: $(`#edit-in-patient-modal-${recordId}`),
            placeholder: 'Select record to retrieve remarks'
        })
    }

    function deleteInPatientModal(recordId) {
        Swal.fire({
            title: 'Delete Record?',
            icon: 'warning',
            text: 'Are you sure you want to delete this medical certificate record?',
            allowOutsideClick: false,
            showConfirmButton: true,
            confirmButtonText: 'Delete',
            confirmButtonColor: '#dc3545',
            showCancelButton: true,
            focusCancel: true,
        }).then(result => {
            if(result.isConfirmed) {
                $(`#delete-in-patient-form-${recordId}`).submit()
            }
        })
    }

    function addDiagnosis() {
        const diagnosisSelect = document.querySelector('#visit-record-diagnosis-container')
        let diagnosisInput = document.querySelector('#diagnosis')

        diagnosisInput.value += diagnosisSelect.value
    }

    function addRemarks() {
        const remarksSelect = document.querySelector('#visit-record-remarks-container')
        let remarksInput = document.querySelector('#remarks')

        remarksInput.value += remarksSelect.value
    }

    function addUpdateDiagnosis(recordId) {
        const diagnosisSelect = document.querySelector(`#visit-record-diagnosis-container-${recordId}`)
        let diagnosisInput = document.querySelector(`#diagnosis_${recordId}`)

        diagnosisInput.value += diagnosisSelect.value
    }

    function addUpdateRemarks(recordId) {
        const remarksSelect = document.querySelector(`#visit-record-remarks-container-${recordId}`)
        let remarksInput = document.querySelector(`#remarks_${recordId}`)

        remarksInput.value += remarksSelect.value
    }
</script>
@endsection
