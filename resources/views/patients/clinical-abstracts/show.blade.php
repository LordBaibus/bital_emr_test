@extends('layouts.main')

@section('content')
<div class="content-header p-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="m-0 p-0 font-weight-bold"><i class="fas fa-file-contract px-2"></i>{{ __('Clinical Abstracts') }}</h3>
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
                    <li class="breadcrumb-item {{ str_contains(Request::path(), 'clinical-abstracts/view') ? 'active' : ''}}">
                        {{ __('Clinical Abstracts') }}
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
                            @include('patients.clinical-abstracts.create')
                        @endcan
                        <a href="{{ session()->has('patient') ? route('patients.index') : route('clinical_abstracts.index') }}" class="btn btn-light rounded-circle py-1 float-right">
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
                                      
                                        <td style="width: 50%; word-wrap: break-word; overflow-wrap: break-word; white-space: normal;">
                                            {{  $record->admitting_diagnosis }}
                                        </td>
                                        <td class="text-center">
                                            <button data-toggle="tooltip" data-placement="bottom" data-title="View Record" type="button" class="btn btn-primary btn-sm" 
                                            onclick="@can('view', $record) viewClinicalAbstractModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            @can('view', $record) @include('patients.clinical-abstracts.view') @endcan

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Edit Record" type="button" class="btn btn-success btn-sm" 
                                            onclick="@can('update', $record) editClinicalAbstractModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            @can('update', $record) @include('patients.clinical-abstracts.edit') @endcan

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Delete Record" type="button" class="btn btn-danger btn-sm" 
                                            onclick="@can('delete', $record) deleteClinicalAbstractModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            @can('delete', $record) @include('patients.clinical-abstracts.delete') @endcan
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
                <button onclick="$('#clinical-abstract-document-{{$clinic->id}}').print()" 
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
                // Redirect to the previous page or a specific route
                window.history.back(); // This will take the user back to the previous page
                // Alternatively, you can use:
                // window.location.href = 'YOUR_DESIRED_ROUTE'; // Replace with the route you want to redirect to
            }
        });
    });
</script>
@elseif (session('status') === 'updated')
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Clinical abstract has been updated!'
        })
    })
</script>
@elseif (session('status') === 'deleted')
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Clinical abstract has been deleted!'
        })
    })
</script>
@endif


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
        const userId = {{ $errors->first('update')}}
        $(`#edit-clinical-abstract-modal-${userId}`).modal('show')
        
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

    $('#date_of_admission').datepicker({
        changeYear: true,
        changeMonth: true,
    })

    $('#date_of_discharge').datepicker({
        changeYear: true,
        changeMonth: true,
    })
</script>
<script>

    function sendNewClinicalAbstract() {
        const newOutPatientForm = $('#new-clinical-abstract-form')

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

    function sendUpdateClinicalAbstract(recordId) {
        const updateClinicalAbstractForm = $(`#edit-clinical-abstract-form-${recordId}`)

        updateClinicalAbstractForm.validate({
            errorPlacement: $.noop
        })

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
    function addDiagnosis() {
        const diagnosisSelect = document.querySelector('#diagnosis1')
        let diagnosisInput = document.querySelector('#diagnosis')

        diagnosisInput.value += `${diagnosisSelect.value}; `
    }

    function addMedications() {
        const medicationSelect = document.querySelector('#medications1')
        let medicationInput = document.querySelector('#medications')

        medicationInput.value += `${medicationSelect.value}; `
    }

    function addUpdateDiagnosis(recordId) {
        const diagnosisSelect = document.querySelector(`#diagnosis1-${recordId}`)
        let diagnosisInput = document.querySelector(`#diagnosis-${recordId}`)

        diagnosisInput.value += `${diagnosisSelect.value}; `
    }

    function addUpdateMedications(recordId) {
        const medicationSelect = document.querySelector(`#medications1-${recordId}`)
        let medicationInput = document.querySelector(`#medications-${recordId}`)

        medicationInput.value += `${medicationSelect.value}; `
    }
</script>
@endsection
