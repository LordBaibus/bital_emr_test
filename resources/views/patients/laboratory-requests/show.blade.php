@extends('layouts.main')

@section('content')
<div class="content-header p-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="m-0 p-0 font-weight-bold"><i class="fas fa-flask px-2"></i>{{ __('Laboratory Requests') }}</h3>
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
                    <li class="breadcrumb-item {{ str_contains(Request::path(), 'laboratory-requests/view') ? 'active' : ''}}">
                        {{ __('Laboratory Requests') }}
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
                            @can('create', \App\Models\Patients\LaboratoryRequest::class) data-toggle="modal" data-target="#new-laboratory-request-modal" @else onclick="noAccess()" @endcan>
                            <i class="fas fa-plus-circle mx-1"></i>
                            {{ __('Add New Record') }}
                        </button>
                        @can('create', \App\Models\Patients\LaboratoryRequest::class)
                            @include('patients.laboratory-requests.create')
                        @endcan
                        <a href="{{ session()->has('patient') ? route('patients.index') : route('laboratory_requests.index') }}" class="btn btn-light rounded-circle py-1 float-right">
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
                                    <th>Request Number</th>
                                    <th>Diagnostic Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($laboratoryRequests as $record)
                                    <tr>
                                        <td>
                                            <i class="fas fa-print mx-2"></i>
                                            {{ $record->request_number }}
                                        </td>
                                        <td>{{ $record->diagnostic_date->format('m/d/Y') }}</td>
                                        <td class="text-center">
                                            <button data-toggle="tooltip" data-placement="bottom" data-title="View Record" type="button" class="btn btn-primary btn-sm" 
                                            onclick="@can('view', $record) viewRequestModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            @can('view', $record) @include('patients.laboratory-requests.view') @endcan

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Edit Record" type="button" class="btn btn-success btn-sm" 
                                            onclick="@can('update', $record) editRequestModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            @can('update', $record) @include('patients.laboratory-requests.edit') @endcan

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Delete Record" type="button" class="btn btn-danger btn-sm" 
                                            onclick="@can('delete', $record) deleteRequestModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            @can('delete', $record) @include('patients.laboratory-requests.delete') @endcan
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
            text: 'New laboratory request has been saved!'
        })
    })
</script>
@elseif (session('status') === 'updated')
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Laboratory request has been updated!'
        })
    })
</script>
@elseif (session('status') === 'deleted')
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Laboratory request has been deleted!'
        })
    })
</script>
@endif

@if($errors->has('store'))
<script type="module">
    $(function() {
        $('#new-laboratory-request-modal').modal('show')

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
        $(`#edit-laboratory-request-modal-${userId}`).modal('show')
        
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
            columnDefs: [{ orderable: false, targets: 2,}]
        })
    })

    $('#diagnostic-date').datepicker({
        changeYear: true,
        changeMonth: true,
    })

</script>
<script>

    function sendNewLaboratoryRequest() {
        const newLaboratoryRequestForm = $('#new-laboratory-request-form')

        newLaboratoryRequestForm.validate({
            errorPlacement: $.noop
        })
        
        if(newLaboratoryRequestForm.valid()) {
            setInputValue()
            newLaboratoryRequestForm.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }

    function sendUpdateLaboratoryRequest(recordId) {
        const updateLaboratoryRequestForm = $(`#edit-laboratory-request-form-${recordId}`)

        updateLaboratoryRequestForm.validate({
            errorPlacement: $.noop
        })
        
        if(updateLaboratoryRequestForm.valid()) {
            setUpdateInputValue(recordId)
            updateLaboratoryRequestForm.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }

    function viewRequestModal(recordId) {
        $(`#view-laboratory-request-modal-${recordId}`).modal('show')
    }

    function editRequestModal(recordId) {
        $(`#edit-laboratory-request-modal-${recordId}`).modal('show')
        $(`#diagnostic-date-${recordId}`).datepicker({
            changeYear: true,
            changeMonth: true,
        })
    }

    function deleteRequestModal(recordId) {
        Swal.fire({
            title: 'Delete Record?',
            icon: 'warning',
            text: 'Are you sure you want to delete this laboratory request record?',
            allowOutsideClick: false,
            showConfirmButton: true,
            confirmButtonText: 'Delete',
            confirmButtonColor: '#dc3545',
            showCancelButton: true,
            focusCancel: true,
        }).then(result => {
            if(result.isConfirmed) {
                $(`#delete-laboratory-request-form-${recordId}`).submit()
            }
        })
    }

    function setInputValue() {
        let hematologyArray = []
        let chemistryArray = {}
        let imagingArray = {}
        let renalFunctionArray = []
        let urineExamArray = []
        let instructionString = ''
        
        const hematologyCheckbox =  document.querySelectorAll('#hematology input')
        const hematologyInput = document.querySelector('#hematology-input')
        const chemistryCheckbox = document.querySelectorAll('#chemistry input, textarea')
        const chemistryInput = document.querySelector('#chemistry-input')
        const imagingCheckbox = document.querySelectorAll('#imaging-studies input')
        const imagingInput = document.querySelector('#imaging-studies-input')
        const renalFunctionCheckbox = document.querySelectorAll('#renal-function-test input')
        const renalFunctionInput = document.querySelector('#renal-function-test-input')
        const urineExamCheckbox = document.querySelectorAll('#urine-exam input')
        const urineExamInput = document.querySelector('#urine-exam-input')
        const instructionCheckbox = document.querySelectorAll('#instruction input')
        const instructionInput = document.querySelector('#instruction-input')

        hematologyCheckbox.forEach(element => {
            if(element.checked) {
                hematologyArray.push(element.value)
            }
        })

        chemistryCheckbox.forEach((element, index) => {
            if (element.id.includes('others')) {  
                if(element.checked) {
                    chemistryArray['others'] = element.value
                }
            } else {   
                if(element.checked) {
                    chemistryArray[index] = element.value
                }
            }
        })

        imagingCheckbox.forEach((element, index) => {
            if (element.id.includes('others')) {  
                if(element.checked) {
                    imagingArray['others'] = element.value
                }
            } else {   
                if(element.checked) {
                    imagingArray[index] = element.value
                }
            }
        })

        renalFunctionCheckbox.forEach(element => {
            if(element.checked) {
                renalFunctionArray.push(element.value)
            }
        })

        urineExamCheckbox.forEach(element => {
            if(element.checked) {
                urineExamArray.push(element.value)
            }
        })

        instructionCheckbox.forEach(element => {
            if(element.checked) {
                if(element.id === 'fasting-checkbox') {
                    instructionString += element.value + ' '
                } else {
                    instructionString += element.value
                }
            }
        })

        hematologyInput.value = JSON.stringify(hematologyArray)
        chemistryInput.value = JSON.stringify(chemistryArray)
        imagingInput.value = JSON.stringify(imagingArray)
        renalFunctionInput.value = JSON.stringify(renalFunctionArray)
        urineExamInput.value = JSON.stringify(urineExamArray)
        instructionInput.value = instructionString
    }

    function setUpdateInputValue(recordId) {
        let hematologyArray = []
        let chemistryArray = {}
        let imagingArray = {}
        let renalFunctionArray = []
        let urineExamArray = []
        let instructionString = ''
        
        const hematologyCheckbox =  document.querySelectorAll(`#hematology-${recordId} input`)
        const hematologyInput = document.querySelector(`#hematology-input-${recordId}`)
        const chemistryCheckbox = document.querySelectorAll(`#chemistry-${recordId} input`)
        const chemistryInput = document.querySelector(`#chemistry-input-${recordId}`)
        const imagingCheckbox = document.querySelectorAll(`#imaging-studies-${recordId} input`)
        const imagingInput = document.querySelector(`#imaging-studies-input-${recordId}`)
        const renalFunctionCheckbox = document.querySelectorAll(`#renal-function-test-${recordId} input`)
        const renalFunctionInput = document.querySelector(`#renal-function-test-input-${recordId}`)
        const urineExamCheckbox = document.querySelectorAll(`#urine-exam-${recordId} input`)
        const urineExamInput = document.querySelector(`#urine-exam-input-${recordId}`)
        const instructionCheckbox = document.querySelectorAll(`#instruction-${recordId} input`)
        const instructionInput = document.querySelector(`#instruction-input-${recordId}`)

        hematologyCheckbox.forEach(element => {
            if(element.checked) {
                hematologyArray.push(element.value)
            }
        })

        chemistryCheckbox.forEach((element, index) => {
            if (element.id.includes('others')) {  
                if(element.checked) {
                    chemistryArray['others'] = element.value
                }
            } else {   
                if(element.checked) {
                    chemistryArray[index] = element.value
                }
            }
        })

        imagingCheckbox.forEach((element, index) => {
            if (element.id.includes('others')) {  
                if(element.checked) {
                    imagingArray['others'] = element.value
                }
            } else {   
                if(element.checked) {
                    imagingArray[index] = element.value
                }
            }
        })

        renalFunctionCheckbox.forEach(element => {
            if(element.checked) {
                renalFunctionArray.push(element.value)
            }
        })

        urineExamCheckbox.forEach(element => {
            if(element.checked) {
                urineExamArray.push(element.value)
            }
        })

        instructionCheckbox.forEach(element => {
            if(element.checked) {
                if(element.id === `fasting-checkbox-${recordId}`) {
                    instructionString += element.value + ' '
                } else {
                    instructionString += element.value
                }
            }
        })

        hematologyInput.value = JSON.stringify(hematologyArray)
        chemistryInput.value = JSON.stringify(chemistryArray)
        imagingInput.value = JSON.stringify(imagingArray)
        renalFunctionInput.value = JSON.stringify(renalFunctionArray)
        urineExamInput.value = JSON.stringify(urineExamArray)
        instructionInput.value = instructionString
    }

    function newChemistryOther() {
        document.querySelector('#chemistry-others-textarea').toggleAttribute('disabled')
        document.querySelector('#chemistry-others-textarea').focus()
        document.querySelector('#chemistry-others-textarea').value = ''
    }

    function newImagingOther() {
        document.querySelector('#imaging-studies-others-input').toggleAttribute('disabled')
        document.querySelector('#imaging-studies-others-input').focus()
        document.querySelector('#imaging-studies-others-input').value = ''
    }

    function newForInstruction(checkbox) {
        document.querySelectorAll('#instruction input').forEach((element) => {
            if (element !== checkbox) {
                element.checked = false
            }
        })
    }

    function newInstructionChecks(checkbox) {
        if(checkbox.id.includes('others')) {
            if (checkbox.checked) {
                document.querySelector('#instructions-others-input').toggleAttribute('disabled')
                document.querySelector('#instructions-others-input').focus()
            } else {
                document.querySelector('#instructions-others-input').toggleAttribute('disabled')
                document.querySelector('#instructions-others-input').value = ''
            }
            
        } else if(checkbox.id === 'fasting-checkbox') {
            if (checkbox.checked) {
                document.querySelector('#fasting').toggleAttribute('disabled')
            } else {
                document.querySelector('#fasting').toggleAttribute('disabled')
                document.querySelectorAll('#fasting input').forEach((element) => {
                    element.checked = false
                })
            }
            
        }
    }

    function newForFasting(checkbox) {
        document.querySelectorAll('#fasting input').forEach((element) => {
            if (element !== checkbox) {
                element.checked = false
            }
        })
    }

    function setNewChemistryOtherValue(textarea) {
        document.querySelector('#chemistry-others').value = textarea.value 
    }

    function setNewImagingStudyOtherValue(input) {
        document.querySelector('#imaging-studies-others').value = input.value
    }

    function setNewInstructionOtherValue(input) {
        document.querySelector('#instructions-others').value = input.value
    }


    function updateChemistryOther(recordId) {
        document.querySelector(`#chemistry-others-textarea-${recordId}`).toggleAttribute('disabled')
        document.querySelector(`#chemistry-others-textarea-${recordId}`).focus()
        document.querySelector(`#chemistry-others-textarea-${recordId}`).value = ''
    }

    function updateImagingOther(recordId) {
        document.querySelector(`#imaging-studies-others-input-${recordId}`).toggleAttribute('disabled')
        document.querySelector(`#imaging-studies-others-input-${recordId}`).focus()
        document.querySelector(`#imaging-studies-others-input-${recordId}`).value = ''
    }

    function updateForInstruction(checkbox, recordId) {
        document.querySelectorAll(`#instruction-${recordId} input`).forEach((element) => {
            if (element !== checkbox) {
                element.checked = false
            }
        })
    }

    function updateInstructionChecks(checkbox, recordId) {
        if(checkbox.id.includes('others')) {
            if (checkbox.checked) {
                document.querySelector(`#instructions-others-input-${recordId}`).toggleAttribute('disabled')
                document.querySelector(`#instructions-others-input-${recordId}`).focus()
            } else {
                document.querySelector(`#instructions-others-input-${recordId}`).toggleAttribute('disabled')
                document.querySelector(`#instructions-others-input-${recordId}`).value = ''
            }
            
        } else if(checkbox.id === `fasting-checkbox-${recordId}`) {
            if (checkbox.checked) {
                document.querySelector(`#fasting-${recordId}`).toggleAttribute('disabled')
            } else {
                document.querySelector(`#fasting-${recordId}`).toggleAttribute('disabled')
                document.querySelectorAll(`#fasting-${recordId} input`).forEach((element) => {
                    element.checked = false
                })
            }
            
        }
    }

    function updateForFasting(checkbox, recordId) {
        document.querySelectorAll(`#fasting-${recordId} input`).forEach((element) => {
            if (element !== checkbox) {
                element.checked = false
            }
        })
    }

    function setUpdateChemistryOtherValue(textarea, recordId) {
        document.querySelector(`#chemistry-others-${recordId}`).value = textarea.value 
    }

    function setUpdateImagingStudyOtherValue(input, recordId) {
        document.querySelector(`#imaging-studies-others-${recordId}`).value = input.value
    }

    function setUpdateInstructionOtherValue(input, recordId) {
        document.querySelector(`#instructions-others-${recordId}`).value = input.value
    }

    
</script>
@endsection
