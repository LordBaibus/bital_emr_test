@extends('layouts.main')

@section('content')
<div class="content-header p-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="m-0 p-0 font-weight-bold"><i class="fas fa-file-export px-2"></i>{{ __('Medical Certificates (Out-Patient)') }}</h3>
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
                    <li class="breadcrumb-item {{ str_contains(Request::path(), 'medical-certificates/out-patients') ? 'active' : ''}}">
                        {{ __('Medical Certificates (Out-Patient)') }}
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
                            @can('create', \App\Models\Patients\MedicalCertificateOutPatient::class) data-toggle="modal" data-target="#new-out-patient-modal" @else onclick="noAccess()" @endcan>
                            <i class="fas fa-plus-circle mx-1"></i>
                            {{ __('Add New Record') }}
                        </button>
                        @can('create', \App\Models\Patients\MedicalCertificateOutPatient::class)
                            @include('patients.medical-certificates.out-patients.create')
                        @endcan
                        <a href="{{ session()->has('patient') ? route('patients.index') : route('out_patients.index') }}" class="btn btn-light rounded-circle py-1 float-right">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                    <div class="card-body ">
                        <div class="row mb-4">
                            <div class="col-sm-12">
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
                                    <th>Date of Consult</th>
                                    <th>Diagnosis</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($medicalCertificates as $record)
                                    <tr>
                                        <td>
                                            <i class="fas fa-print mx-2"></i>
                                            {{ $record->certificate_number }}
                                        </td>
                                        <td>{{ $record->date_of_consult->format('m/d/Y') }}</td>
                                       
                                        <td style="width: 50%; word-wrap: break-word; overflow-wrap: break-word; white-space: normal;">
                                            {{ $record->diagnosis }}
                                        </td>
                                        <td class="text-center">
                                            <button data-toggle="tooltip" data-placement="bottom" data-title="View Record" type="button" class="btn btn-primary btn-sm" 
                                            onclick="@can('view', $record) viewOutPatientModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            @can('view', $record) @include('patients.medical-certificates.out-patients.view') @endcan

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Edit Record" type="button" class="btn btn-success btn-sm" 
                                            onclick="@can('update', $record) editOutPatientModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            @can('update', $record) @include('patients.medical-certificates.out-patients.edit') @endcan

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Delete Record" type="button" class="btn btn-danger btn-sm" 
                                            onclick="@can('delete', $record) deleteOutPatientModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            @can('delete', $record) @include('patients.medical-certificates.out-patients.delete') @endcan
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


<a id="billing-link" class="d-none" href="{{ route('billings.view', $patient) }}"></a>
<a id="prescription-link" class="d-none" href="{{ route('prescriptions.view', $patient) }}"></a>
<style>
    .line-container {
         /* Center the text and line container */
        margin: 10px 0;    /* Vertical spacing around the line */
        position: relative; /* Position context for the line */
    }
    
    .custom-line {
        display: inline-block; /* Treat the line as an inline-block to allow text centering */
        position: relative;    /* Position context for the text overlay */
        background-color: #212529; /* Line color */
        color: white;     
        width: 100%;
        padding: 10px 10px 10px 0;
        font-weight: bold;      /* Text color */
        padding: 10px;        /* Padding to increase the area of the line */
        margin: 0;            /* Remove default margin */
    }
    
    .custom-line::before {
        content: '';           /* Create an empty pseudo-element */
        display: block;        /* Make the pseudo-element a block-level element */
        height: 2px;           /* Line thickness */
        background-color: #212529; /* Line color */
        width: 100%;           /* Full width of the container */
        position: absolute;    /* Position relative to the .custom-line */
        top: 50%;              /* Center the line vertically */
        left: 0;               /* Align with the left edge */
        z-index: -1;           /* Place the line behind the text */
    }
    .button-grid {
        display: grid;               /* Use grid layout */
        grid-template-columns: repeat(2, 1fr); /* Create a 2-column layout */
        gap: 10px;                   /* Spacing between buttons */
        justify-content: center;     /* Center the grid within its container */
        margin: 20px;                /* Margin around the grid container */
    }
    
    .custom-button {
        background-color: #295F98; /* Background color */
        color: white;              /* Text color */
        padding: 10px 20px;        /* Padding inside the button */
        text-decoration: none;     /* Remove underline from links */
        border-radius: 5px;        /* Rounded corners */
        font-size: 14px;           /* Font size */
        text-align: center;        /* Center text horizontally */
        display: block;            /* Make button a block-level element */
        border: 1px solid #295F98; /* Border matching the background color */
        transition: background-color 0.3s; /* Smooth transition for hover effect */
    }
    
    .custom-button:hover {
        background-color: #ffffff; /* Darker background color on hover */
    }
    </style>

@endsection

@section('scripts')

@if (session('status') === 'saved')
<script type="module">
    Swal.fire({
        title: 'Billing, Laboratory or Prescription',
        text: 'Shall we bill the patient now or go to Laboratory or Prescriptions?',
        icon: 'question',
        showConfirmButton: false, // Hide default confirm button
        allowOutsideClick: false,
        footer: `
            <div style="display: flex; justify-content: space-between; flex-wrap: wrap;">
                <a href="{{ session()->has('patient') ? route('billings.view', session('patient')) : route('billings.index') }}"
                   id="billing-button"
                   class="custom-button"
                   style="background-color: #28a745; color: white; margin: 1px; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-size: 14px; text-align: center;">
                   Billing
                </a>
                <a href="{{ session()->has('patient') ? route('prescriptions.view', session('patient')) : route('prescriptions.index') }}"
                   id="prescription-button"
                   class="custom-button"
                   style="background-color: #007bff; color: white; margin: 1px; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-size: 14px; text-align: center;">
                   Prescription
                </a>
                <button onclick="$('#in-patient-document-{{$medical->id}}').print()" 
                        style="background-color: #295F98; color: white; margin: 1px; padding: 10px 8px; text-decoration: none; border-radius: 5px; font-size: 14px; text-align: center;">
                    <i class="fas fa-print px-1"></i>
                    Print
                </button>
              <a href=""
                   id="close-button"
                   class="custom-button"
                   style="background-color: #EE4E4E; color: white; margin: 5px; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-size: 14px; text-align: center;">
                   Close
                </a>
            </div>
        `,
    }).then(() => {
        // Handle button clicks within the footer
        document.querySelector('#swal2-footer').addEventListener('click', (event) => {
            const target = event.target;
            if (target.id === 'close-button') {
                Swal.close(); // Close the Swal dialog
            }
            // You can add more conditions for other buttons if needed
        });
    });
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
        $('#new-out-patient-modal').modal('show')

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
        $(`#edit-out-patient-modal-${userId}`).modal('show')
        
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
    $('#date_of_consult').datepicker({
        changeYear: true,
        changeMonth: true,
    })
    $('#date_of_med').datepicker({
        changeYear: true,
        changeMonth: true,
    })

    $('#visit-record-diagnosis-container').select2({
        width: 'resolve',
        dropdownParent: $('#new-out-patient-modal'),
        placeholder: 'Select record to retrieve assessment'
    })

    $('#visit-record-remarks-container').select2({
        width: 'resolve',
        dropdownParent: $('#new-out-patient-modal'),
        placeholder: 'Select record to retrieve remarks'
    })
</script>
<script>

    function sendNewOutPatient() {
        const newOutPatientForm = $('#new-out-patient-form')

        newOutPatientForm.validate({
            errorPlacement: $.noop
        })
        
        if(newOutPatientForm.valid()) {
            newOutPatientForm.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }

    function sendUpdateOutPatient(recordId) {
        const updateOutPatientForm = $(`#edit-out-patient-form-${recordId}`)

        updateOutPatientForm.validate({
            errorPlacement: $.noop
        })

        
        if(updateOutPatientForm.valid()) {
            updateOutPatientForm.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }

    function viewOutPatientModal(recordId) {
        $(`#view-out-patient-modal-${recordId}`).modal('show')
    }

    function editOutPatientModal(recordId) {
        $(`#edit-out-patient-modal-${recordId}`).modal('show')

        $(`#date_of_consult_${recordId}`).datepicker({
            changeYear: true,
            changeMonth: true,
        })
        $(`#date_of_med_${recordId}`).datepicker({
            changeYear: true,
            changeMonth: true,
        })

        $(`#visit-record-diagnosis-container-${recordId}`).select2({
            width: 'resolve',
            dropdownParent: $(`#edit-out-patient-modal-${recordId}`),
            placeholder: 'Select record to retrieve assessment'
        })
        $(`#visit-record-remarks-container-${recordId}`).select2({
            width: 'resolve',
            dropdownParent: $(`#edit-out-patient-modal-${recordId}`),
            placeholder: 'Select record to retrieve remarks'
        })
    }

    function deleteOutPatientModal(recordId) {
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
                $(`#delete-out-patient-form-${recordId}`).submit()
            }
        })
        
    }
    function addDiagnosis() {
        const diagnosisSelect = document.querySelector('#diagnosis1')
        let diagnosisInput = document.querySelector('#diagnosis')

        diagnosisInput.value += `${diagnosisSelect.value}; `
    }

    function addRemarks() {
        const remarksSelect = document.querySelector('#remarks1')
        let remarksInput = document.querySelector('#remarks')

        remarksInput.value += `${remarksSelect.value}; `
    }

    function addUpdateDiagnosis(recordId) {
        const diagnosisSelect = document.querySelector(`#diagnosis1-${recordId}`)
        let diagnosisInput = document.querySelector(`#diagnosis_${recordId}`)

        diagnosisInput.value += `${diagnosisSelect.value}; `
    }

    function addUpdateRemarks(recordId) {
        const remarksSelect = document.querySelector(`#remarks1-${recordId}`)
        let remarksInput = document.querySelector(`#remarks_${recordId}`)

        remarksInput.value += `${remarksSelect.value}; `
    }

    
</script>
@endsection