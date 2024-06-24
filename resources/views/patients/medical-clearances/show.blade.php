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
                            @can('create', \App\Models\Patients\MedicalClearance::class) data-toggle="modal" data-target="#new-medical-clearance-modal" @else onclick="noAccess()" @endcan>
                            <i class="fas fa-plus-circle mx-1"></i>
                            {{ __('Add New Record') }}
                        </button>
                        @can('create', \App\Models\Patients\MedicalClearance::class)
                            @include('patients.medical-clearances.create')
                        @endcan
                        <a href="{{ session()->has('patient') ? route('patients.index') : route('medical_clearances.index') }}" class="btn btn-light rounded-circle py-1 float-right">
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
                                    <th>Clearance Number</th>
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
                                            {{ $record->clearance_number }}
                                        </td>
                                        <td>{{ $record->date_of_clearance->format('m/d/Y') }}</td>
                                        <td>{{ $record->symptoms }}</td>
                                        <td>{{ $record->diagnosis }}</td>
                                        <td class="text-center">
                                            <button data-toggle="tooltip" data-placement="bottom" data-title="View Record" type="button" class="btn btn-primary btn-sm" 
                                            onclick="@can('view', $record) viewMedicalClearanceModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            @can('view', $record) @include('patients.medical-clearances.view') @endcan

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Edit Record" type="button" class="btn btn-success btn-sm" 
                                            onclick="@can('update', $record) editMedicalClearanceModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            @can('view', $record) @include('patients.medical-clearances.edit') @endcan

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Delete Record" type="button" class="btn btn-danger btn-sm" 
                                            onclick="@can('delete', $record) deleteMedicalClearanceModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            @can('view', $record) @include('patients.medical-clearances.delete') @endcan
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
            text: 'New medical clearance has been saved!'
        })
    })
</script>
@elseif (session('status') === 'updated')
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Medical clearance has been updated!'
        })
    })
</script>
@elseif (session('status') === 'deleted')
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Medical clearance has been deleted!'
        })
    })
</script>
@endif


@if($errors->has('store'))
<script type="module">
    $(function() {
        $('#new-medical-clearance-modal').modal('show')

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
        $(`#edit-medical-clearance-modal-${userId}`).modal('show')
        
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

    $('#date_of_clearance').datepicker({
        changeYear: true,
        changeMonth: true,
    })

    $('#visit-record-diagnosis-container').select2({
        width: 'resolve',
        dropdownParent: $('#new-medical-clearance-modal'),
        placeholder: 'Select visiting record assessment record',
    })

</script>
<script>
    function sendNewMedicalClearance() {
        const newMedicalClearanceForm = $('#new-medical-clearance-form')

        newMedicalClearanceForm.validate({
            errorPlacement: $.noop
        })
        
        if(newMedicalClearanceForm.valid()) {
            setValue()
            newMedicalClearanceForm.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }

    function sendUpdateMedicalClearance(recordId) {
        const updateMedicalClearanceForm = $(`#edit-medical-clearance-form-${recordId}`)

        updateMedicalClearanceForm.validate({
            errorPlacement: $.noop
        })
        
        if(updateMedicalClearanceForm.valid()) {
            setUpdateValue(recordId)
            updateMedicalClearanceForm.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }

    function viewMedicalClearanceModal(recordId) {
        $(`#view-medical-clearance-modal-${recordId}`).modal('show')
    }

    function editMedicalClearanceModal(recordId) {
        $(`#edit-medical-clearance-modal-${recordId}`).modal('show')

        $(`#date_of_clearance_${recordId}`).datepicker({
            changeYear: true,
            changeMonth: true,
        })

        $(`#visit-record-diagnosis-container-${recordId}`).select2({
            width: 'resolve',
            dropdownParent: $(`#edit-medical-clearance-modal-${recordId}`),
            placeholder: 'Select visiting record assessment record',
        })
    }

    function deleteMedicalClearanceModal(recordId) {
        Swal.fire({
            title: 'Delete Record?',
            icon: 'warning',
            text: 'Are you sure you want to delete this medical clearance record?',
            allowOutsideClick: false,
            showConfirmButton: true,
            confirmButtonText: 'Delete',
            confirmButtonColor: '#dc3545',
            showCancelButton: true,
            focusCancel: true,
        }).then(result => {
            if(result.isConfirmed) {
                $(`#delete-medical-clearance-form-${recordId}`).submit()
            }
        })
    }

    function addAssessment() {
        const assessmentSelect = document.querySelector('#visit-record-diagnosis-container')
        let assessmentInput = document.querySelector('#diagnosis')

        assessmentInput.value += assessmentSelect.value
    }

    function addUpdateAssessment(recordId) {
        const assessmentSelect = document.querySelector(`#visit-record-diagnosis-container-${recordId}`)
        let assessmentInput = document.querySelector(`#diagnosis_${recordId}`)

        assessmentInput.value += assessmentSelect.value
    }

    function setValue() {
        let recommendationString = ''

        const firstInputCheckbox = document.querySelector('#first')
        const secondInputCheckbox = document.querySelector('#second')

        const firstInputCheckboxFieldset = document.querySelectorAll('#first-fieldset input')
        const secondInputCheckboxFieldset = document.querySelectorAll('#second-fieldset input')

        if(firstInputCheckbox.checked) {
            recommendationString += firstInputCheckbox.value
            firstInputCheckboxFieldset.forEach(element => {
                if (element.checked) {
                    recommendationString += ', ' + element.value
                }
            });
        }

        if(secondInputCheckbox.checked) {
            recommendationString += ', ' + secondInputCheckbox.value
            secondInputCheckboxFieldset.forEach(element => {
                if (element.checked) {
                    recommendationString += ', ' + element.value
                }
            });
        }

        document.querySelector('#recommendation-input').value = recommendationString
    }

    function setUpdateValue(recordId) {
        let recommendationString = ''

        const firstUpdateInputCheckbox = document.querySelector(`#first_${recordId}`)
        const secondUpdateInputCheckbox = document.querySelector(`#second_${recordId}`)

        const firstUpdateInputCheckboxFieldset = document.querySelectorAll(`#first-fieldset-${recordId} input`)
        const secondUpdateInputCheckboxFieldset = document.querySelectorAll(`#second-fieldset-${recordId} input`)

        if(firstUpdateInputCheckbox.checked) {
            recommendationString += firstUpdateInputCheckbox.value
            firstUpdateInputCheckboxFieldset.forEach(element => {
                if (element.checked) {
                    recommendationString += ', ' + element.value
                }
            });
        }

        if(secondUpdateInputCheckbox.checked) {
            recommendationString += ', ' + secondUpdateInputCheckbox.value
            secondUpdateInputCheckboxFieldset.forEach(element => {
                if (element.checked) {
                    recommendationString += ', ' + element.value
                }
            });
        }

        document.querySelector(`#recommendation-input-${recordId}`).value = recommendationString
    }

    function firstCheckbox() {
        if(document.querySelector('#first').checked) {
            document.querySelector('#first-fieldset').toggleAttribute('disabled')
        } else {
            document.querySelector('#first-fieldset').toggleAttribute('disabled')
            document.querySelectorAll('#first-fieldset input').forEach(element => {
                if(element.checked) {
                    element.checked  = false
                }
            })
        }
    }

    function secondCheckbox() {
        if(document.querySelector('#second').checked) {
            document.querySelector('#second-fieldset').toggleAttribute('disabled')
        } else {
            document.querySelector('#second-fieldset').toggleAttribute('disabled')
            document.querySelectorAll('#second-fieldset input').forEach(element => {
                if(element.checked) {
                    element.checked  = false
                }
            })
        }
    }

    function firstUpdateCheckbox(recordId) {
        if(document.querySelector(`#first_${recordId}`).checked) {
            document.querySelector(`#first-fieldset-${recordId}`).toggleAttribute('disabled')
        } else {
            document.querySelector(`#first-fieldset-${recordId}`).toggleAttribute('disabled')
            document.querySelectorAll(`#first-fieldset-${recordId} input`).forEach(element => {
                if(element.checked) {
                    element.checked = false
                }
            })
        }
    }

    function secondUpdateCheckbox(recordId) {
        if(document.querySelector(`#second_${recordId}`).checked) {
            document.querySelector(`#second-fieldset-${recordId}`).toggleAttribute('disabled')
        } else {
            document.querySelector(`#second-fieldset-${recordId}`).toggleAttribute('disabled')
            document.querySelectorAll(`#second-fieldset-${recordId} input`).forEach(element => {
                if(element.checked) {
                    element.checked = false
                }
            })
        }
    }
</script>
@endsection
