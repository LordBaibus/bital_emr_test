@extends('layouts.main')

@section('content')
<div class="content-header p-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="m-0 p-0 font-weight-bold"><i class="fas fa-file-download px-2"></i>{{ __('Admitting Orders') }}</h3>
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
                    <li class="breadcrumb-item {{ str_contains(Request::path(), 'admitting-orders/view') ? 'active' : ''}}">
                        {{ __('Admitting Orders') }}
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
                            @can('create', \App\Models\Patients\AdmittingOrder::class) data-toggle="modal" data-target="#new-admitting-order-modal" @else onclick="noAccess()" @endcan>
                            <i class="fas fa-plus-circle mx-1"></i>
                            {{ __('Add New Record') }}
                        </button>
                        @can('create', \App\Models\Patients\AdmittingOrder::class)
                            @include('patients.admitting-orders.create')
                        @endcan
                        <a href="{{ session()->has('patient') ? route('patients.index') : route('admitting_orders.index') }}" class="btn btn-light rounded-circle py-1 float-right">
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
                                    <th>Record Number</th>
                                    <th>Visit Date</th>
                                    <th>Assessment</th>
                                    <th>Remarks</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($admittingOrders as $record)
                                    <tr>
                                        <td>
                                            <i class="fas fa-print mx-2"></i>
                                            {{ $record->visit_number }}
                                        </td>
                                        <td>{{ $record->visit_date->format('m/d/Y') }}</td>
                                        <td>{{ $record->assessment }}</td>
                                        <td>{{ $record->remarks }}</td>
                                        <td class="text-center">
                                            <button data-toggle="tooltip" data-placement="bottom" data-title="View Record" type="button" class="btn btn-primary btn-sm" 
                                            onclick="@can('view', $record) viewAdmittingOrderModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            @can('view') @include('patients.admitting-orders.view') @endcan

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Edit Record" type="button" class="btn btn-success btn-sm" 
                                            onclick="@can('update', $record) editAdmittingOrderModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            @can('update') @include('patients.admitting-orders.edit') @endcan

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Delete Record" type="button" class="btn btn-danger btn-sm" 
                                            onclick="@can('delete', $record) deleteAdmittingOrderModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            @can('delete') @include('patients.admitting-orders.delete') @endcan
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
            columnDefs: [{ orderable: false, targets: 3,}]
        })
    })

    $('#visit_date').datepicker()
    $('#next-visit').datepicker()

</script>
<script>
    function sendNewAdmittingOrder() {
        const newAdmittingOrderForm = $('#new-admitting-order-form')

        newAdmittingOrderForm.validate({
            errorPlacement: $.noop
        })
        
        if(newAdmittingOrderForm.valid()) {
            setNewValue()
            //newAdmittingOrderForm.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }

    function viewAdmittingOrderModal(recordId) {

    }

    function editAdmittingOrderModal(recordId) {

    }

    function deleteAdmittingOrderModal(recordId) {
        Swal.fire({
            title: 'Delete Record?',
            icon: 'warning',
            text: 'Are you sure you want to delete this admitting order record?',
            allowOutsideClick: false,
            showConfirmButton: true,
            confirmButtonText: 'Delete',
            confirmButtonColor: '#dc3545',
            showCancelButton: true,
            focusCancel: true,
        }).then(result => {
            if(result.isConfirmed) {
                $(`#delete-admitting-order-form-${recordId}`).submit()
            }
        })
    }

    function sendUpdateAdmittingOrder(recordId) {

    }

    function setNewValue() {
        let hematologyArray = []
        let chemistryArray = []
        let imagingArray = []
        let renalFunctionArray = []
        let urineExamArray = []
        let therapeuticArray = []
        let ivFluidArray = []
        let oralMedicationArray = []
        let doctorReferralArray = []
        let emergencyDialysisArray = []
        let anticoagulantArray = []
        let lowFluxArray = []
        let hiFluxArray = []
        let otherDataArray = []

        const hematologyCheckbox =  document.querySelectorAll('#hematology input')
        const chemistryCheckbox = document.querySelectorAll('#chemistry input, textarea')
        const imagingCheckbox = document.querySelectorAll('#imaging-studies input')
        const renalFunctionCheckbox = document.querySelectorAll('#renal-function-test input')
        const urineExamCheckbox = document.querySelectorAll('#urine-exam input')
        const therapeuticCheckbox = document.querySelectorAll('#therapeutic input')
        const ivFluidCheckbox = document.querySelectorAll('#iv-fluid input')
        const oralMedicationCheckbox = document.querySelectorAll('#oral-medication input')
        const doctorReferralCheckbox = document.querySelectorAll('#doctor-referral input')
        const emergencyDialysisCheckbox = document.querySelectorAll('#emergency-dialysis-prescription input')
        const anticoagulantCheckbox = document.querySelectorAll('#anticoagulant-fieldset input')
        const lowFluxDialyzerCheckbox = document.querySelectorAll('#lowflux-dialyzer-fieldset input')
        const hiFluxCheckbox = document.querySelectorAll('#hiflux-dialyzer-fieldset input')
        const otherDataCheckbox = document.querySelectorAll('#other-data-fieldset input')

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

        therapeuticCheckbox.forEach(element => {
            if(element.checked) {
                if(element.id !== 'lpm' && element.id !== 'others') {
                    therapeuticArray.push(element.value)
                }
            } else {
                if(element.id === 'inhalation-via' && element.value !== '') {
                    therapeuticArray['inahalation'] = 'Inhalation via ' + element.value
                } else if(element.id === 'for-lpm' && element.value !== '') {
                    therapeuticArray['lpm'] = element.value + ' Lpm'
                } else if(element.id === 'for-others' && element.value !== '') {
                    therapeuticArray['others'] = element.value
                }
            }
        })

        console.log(therapeuticArray)

    }

    function setUpdateValue(recordId) {

    }

</script>
<script>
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

    function setNewChemistryOtherValue(textarea) {
        document.querySelector('#chemistry-others').value = textarea.value 
    }

    function setNewImagingStudyOtherValue(input) {
        document.querySelector('#imaging-studies-others').value = input.value
    }

    function setNewInstructionOtherValue(input) {
        document.querySelector('#instructions-others').value = input.value
    }

    function selectDoctorReferral(checkbox) {
        document.querySelectorAll('#doctor-referral input').forEach((element) => {
            if(element !== checkbox) {
                element.checked = false
            }
        })
    }

    function selectOdBidTid(checkbox) {
        if(checkbox.id.includes('calcium-carbonate-500mg')) {
            document.querySelectorAll('#for-calcium-carbonate-fieldset input').forEach((element) => {
                if (element !== checkbox) {
                    element.checked = false
                }
            })
        } else if(checkbox.id.includes('sevelamer-carbonate-500mg')) {
            document.querySelectorAll('#for-sevelamer-carbonate-fieldset input').forEach((element) => {
                if (element !== checkbox) {
                    element.checked = false
                }
            })
        } else if(checkbox.id.includes('calcitrol')) {
            document.querySelectorAll('#for-calcitrol-fieldset input').forEach((element) => {
                if (element !== checkbox) {
                    element.checked = false
                }
            })
        } else if(checkbox.id.includes('clopidogrel')) {
            document.querySelectorAll('#for-clopidogrel-fieldset input').forEach((element) => {
                if (element !== checkbox) {
                    element.checked = false
                }
            })
        } else if(checkbox.id.includes('ferrous-sulfate')) {
            document.querySelectorAll('#for-ferrous-sulfate-fieldset input').forEach((element) => {
                if (element !== checkbox) {
                    element.checked = false
                }
            })
        } else if(checkbox.id.includes('folic-acid')) {
            document.querySelectorAll('#for-folic-acid-fieldset input').forEach((element) => {
                if (element !== checkbox) {
                    element.checked = false
                }
            })
        } else if(checkbox.id.includes('vitamin-c')) {
            document.querySelectorAll('#for-vitamin-c-fieldset input').forEach((element) => {
                if (element !== checkbox) {
                    element.checked = false
                }
            })
        } else if(checkbox.id.includes('vitamin-b-complex')) {
            document.querySelectorAll('#for-vitamin-b-complex-fieldset input').forEach((element) => {
                if (element !== checkbox) {
                    element.checked = false
                }
            })
        } else if(checkbox.id.includes('amlodipine')) {
            document.querySelectorAll('#for-amlodipine-fieldset input').forEach((element) => {
                if (element !== checkbox) {
                    element.checked = false
                }
            })
        } else if(checkbox.id.includes('felodipine')) {
            document.querySelectorAll('#for-felodipine-fieldset input').forEach((element) => {
                if (element !== checkbox) {
                    element.checked = false
                }
            })
        } else if(checkbox.id.includes('nifedipine')) {
            document.querySelectorAll('#for-nifedipine-fieldset input').forEach((element) => {
                if (element !== checkbox) {
                    element.checked = false
                }
            })
        } else if(checkbox.id.includes('diltiazem')) {
            document.querySelectorAll('#for-diltiazem-fieldset input').forEach((element) => {
                if (element !== checkbox) {
                    element.checked = false
                }
            })
        } else if(checkbox.id.includes('irbesartan')) {
            document.querySelectorAll('#for-irbesartan-fieldset input').forEach((element) => {
                if (element !== checkbox) {
                    element.checked = false
                }
            })
        } else if(checkbox.id.includes('losartan')) {
            document.querySelectorAll('#for-losartan-fieldset input').forEach((element) => {
                if (element !== checkbox) {
                    element.checked = false
                }
            })
        } else if(checkbox.id.includes('telmisartan')) {
            document.querySelectorAll('#for-telmisartan-fieldset input').forEach((element) => {
                if (element !== checkbox) {
                    element.checked = false
                }
            })
        } else if(checkbox.id.includes('valsartan')) {
            document.querySelectorAll('#for-valsartan-fieldset input').forEach((element) => {
                if (element !== checkbox) {
                    element.checked = false
                }
            })
        } else if(checkbox.id.includes('ketosteril')) {
            document.querySelectorAll('#for-ketosteril-fieldset input').forEach((element) => {
                if (element !== checkbox) {
                    element.checked = false
                }
            })
        } else if(checkbox.id.includes('kremezine')) {
            document.querySelectorAll('#for-kremezine-fieldset input').forEach((element) => {
                if (element !== checkbox) {
                    element.checked = false
                }
            })
        } else if(checkbox.id.includes('perindopril')) {
            document.querySelectorAll('#for-perindopril-fieldset input').forEach((element) => {
                if (element !== checkbox) {
                    element.checked = false
                }
            })
        } else if(checkbox.id.includes('atenolol')) {
            document.querySelectorAll('#for-atenolol-fieldset input').forEach((element) => {
                if (element !== checkbox) {
                    element.checked = false
                }
            })
        } else if(checkbox.id.includes('carvedilol')) {
            document.querySelectorAll('#for-carvedilol-fieldset input').forEach((element) => {
                if (element !== checkbox) {
                    element.checked = false
                }
            })
        } else if(checkbox.id.includes('metoprolol')) {
            document.querySelectorAll('#for-metoprolol-fieldset input').forEach((element) => {
                if (element !== checkbox) {
                    element.checked = false
                }
            })
        } else if(checkbox.id.includes('clonidine')) {
            document.querySelectorAll('#for-clonidine-fieldset input').forEach((element) => {
                if (element !== checkbox) {
                    element.checked = false
                }
            })
        } else if(checkbox.id.includes('atorvastatin')) {
            document.querySelectorAll('#for-atorvastatin-fieldset input').forEach((element) => {
                if (element !== checkbox) {
                    element.checked = false
                }
            })
        } else if(checkbox.id.includes('fluvastatin')) {
            document.querySelectorAll('#for-fluvastatin-fieldset input').forEach((element) => {
                if (element !== checkbox) {
                    element.checked = false
                }
            })
        } else if(checkbox.id.includes('simvastatin')) {
            document.querySelectorAll('#for-simvastatin-fieldset input').forEach((element) => {
                if (element !== checkbox) {
                    element.checked = false
                }
            })
        } else if(checkbox.id.includes('lanoxin')) {
            document.querySelectorAll('#for-lanoxin-fieldset input').forEach((element) => {
                if (element !== checkbox) {
                    element.checked = false
                }
            })
        } else if(checkbox.id.includes('allopurinol')) {
            document.querySelectorAll('#for-allopurinol-fieldset input').forEach((element) => {
                if (element !== checkbox) {
                    element.checked = false
                }
            })
        } else if(checkbox.id.includes('gliclazide')) {
            document.querySelectorAll('#for-gliclazide-fieldset input').forEach((element) => {
                if (element !== checkbox) {
                    element.checked = false
                }
            })
        } else if(checkbox.id.includes('metformin')) {
            document.querySelectorAll('#for-metformin-fieldset input').forEach((element) => {
                if (element !== checkbox) {
                    element.checked = false
                }
            })
        } else if(checkbox.id.includes('renvela')) {
            document.querySelectorAll('#for-renvela-fieldset input').forEach((element) => {
                if (element !== checkbox) {
                    element.checked = false
                }
            })
        } else if(checkbox.id.includes('exforge')) {
            document.querySelectorAll('#for-exforge-fieldset input').forEach((element) => {
                if (element !== checkbox) {
                    element.checked = false
                }
            })
        } else if(checkbox.id.includes('twynsta')) {
            document.querySelectorAll('#for-twynsta-fieldset input').forEach((element) => {
                if (element !== checkbox) {
                    element.checked = false
                }
            })
        } else if(checkbox.id.includes('lacipil')) {
            document.querySelectorAll('#for-lacipil-fieldset input').forEach((element) => {
                if (element !== checkbox) {
                    element.checked = false
                }
            })
        } else if(checkbox.id.includes('insulin-glargine')) {
            document.querySelectorAll('#for-insulin-glargine-fieldset input').forEach((element) => {
                if (element !== checkbox) {
                    element.checked = false
                }
            })
        } else if(checkbox.id.includes('linagliptin')) {
            document.querySelectorAll('#for-linagliptin-fieldset input').forEach((element) => {
                if (element !== checkbox) {
                    element.checked = false
                }
            })
        } else if(checkbox.id.includes('vildagliptin')) {
            document.querySelectorAll('#for-vildagliptin-fieldset input').forEach((element) => {
                if (element !== checkbox) {
                    element.checked = false
                }
            })
        } else if(checkbox.id.includes('glipizide')) {
            document.querySelectorAll('#for-glipizide-fieldset input').forEach((element) => {
                if (element !== checkbox) {
                    element.checked = false
                }
            })
        }
    }
</script>
@endsection
