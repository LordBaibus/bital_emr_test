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
                            @include('patients.admitting-orders.new-create')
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
                                    <th>Order Number</th>
                                    <th>Date Created</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($admittingOrders as $record)
                                    <tr>
                                        <td>
                                            <i class="fas fa-print mx-2"></i>
                                            {{ $record->order_number }}
                                        </td>
                                        <td>{{ $record->date_created->format('m/d/Y') }}</td>
                                        <td class="text-center">
                                            <button data-toggle="tooltip" data-placement="bottom" data-title="View Record" type="button" class="btn btn-primary btn-sm" 
                                            onclick="@can('view', $record) viewAdmittingOrderModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            @can('view', $record) @include('patients.admitting-orders.new-view') @endcan

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Edit Record" type="button" class="btn btn-success btn-sm" 
                                            onclick="@can('update', $record) editAdmittingOrderModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            @can('update', $record) @include('patients.admitting-orders.new-edit') @endcan

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Delete Record" type="button" class="btn btn-danger btn-sm" 
                                            onclick="@can('delete', $record) deleteAdmittingOrderModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            @can('delete', $record) @include('patients.admitting-orders.delete') @endcan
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
                <button onclick="$('#admitting-order-document-{{$admitting->id}}').print()" 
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
            text: 'Admitting order has been updated!'
        })
    })
</script>
@elseif (session('status') === 'deleted')
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Admitting order has been deleted!'
        })
    })
</script>
@endif

@if($errors->has('store'))
<script type="module">
    $(function() {
        $('#new-admitting-order-modal').modal('show')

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
        $(`#edit-admitting-order-modal-${userId}`).modal('show')
        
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
        $('#date_created').datepicker()
    })
</script>
<script>
    function sendNewAdmittingOrder() {
        const newAdmittingOrderForm = $('#new-admitting-order-form')

        newAdmittingOrderForm.validate({
            errorPlacement: $.noop
        })
        
        if(newAdmittingOrderForm.valid()) {
            setNewValue()
            newAdmittingOrderForm.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }

    function sendUpdateAdmittingOrder(recordId) {
        const updateAdmittingOrderForm = $(`#edit-admitting-order-form-${recordId}`)

        updateAdmittingOrderForm.validate({
            errorPlacement: $.noop
        })
        
        if(updateAdmittingOrderForm.valid()) {
            setUpdateValue(recordId)
            updateAdmittingOrderForm.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }

    function viewAdmittingOrderModal(recordId) {
        $(`#view-admitting-order-modal-${recordId}`).modal('show')
    }

    function editAdmittingOrderModal(recordId) {
        $(`#edit-admitting-order-modal-${recordId}`).modal('show')
        $(`#date_created_${recordId}`).datepicker()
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

    function toggleOthersInput(elementId) {
        document.querySelector(`#${elementId}-input`).toggleAttribute('disabled')
        document.querySelector(`#${elementId}-input`).focus()
        document.querySelector(`#${elementId}-input`).value = ''
        document.querySelector(`#${elementId}`).value = ''
    }

    function toggleUpdateOthersInput(elementId, recordId) {
        document.querySelector(`#${elementId}-input-${recordId}`).toggleAttribute('disabled')
        document.querySelector(`#${elementId}-input-${recordId}`).focus()
        document.querySelector(`#${elementId}-input-${recordId}`).value = ''
        document.querySelector(`#${elementId}-${recordId}`).value = ''
    }

    function setOthersCheckboxValue(element) {
        const checkboxInput = document.querySelector(`#${element.id.replace('-input', '')}`)
        checkboxInput.value = element.value
    }

    function setUpdateOthersCheckboxValue(element) {
        const checkboxInput = document.querySelector(`#${element.id.replace('-input', '')}`)
        checkboxInput.value = element.value
    }

    function openAddMedicationModal() {
        $('#add-medications-modal').modal('show')
        $('#new-admitting-order-modal').css('z-index', '1040')

        $('#add-medications-modal').on('shown.bs.modal', () => {  
            $('#add-medication').focus()
        })

        $('#add-medications-modal').on('hidden.bs.modal', () => {  
            $('#new-admitting-order-modal').css('z-index', '1050')
        })

    }

    function openUpdateAddMedicationModal(recordId) {
        $(`#add-medications-modal-${recordId}`).modal('show')
        $(`#edit-admitting-order-modal-${recordId}`).css('z-index', '1040')

        $(`#add-medications-modal-${recordId}`).on('shown.bs.modal', () => {  
            $(`#add-medication-${recordId}`).focus()
        })

        $(`#add-medications-modal-${recordId}`).on('hidden.bs.modal', () => {  
            $(`#edit-admitting-order-modal-${recordId}`).css('z-index', '1050')
        })
    }

   

    function setNewValue() {
    let dietData = {};
    const dietCheckbox = document.querySelectorAll('#diet-fieldset input[type="checkbox"]');
    const dietInput = document.querySelector('#diet-input-field');
    dietCheckbox.forEach((element) => {
        if (element.checked && element.value != '') {
            dietData[element.id] = element.value;
        }
    });
    dietInput.value = JSON.stringify(dietData);

    let monitorData = {};
    const monitorCheckbox = document.querySelectorAll('#monitor-fieldset input[type="checkbox"]');
    const monitorInput = document.querySelector('#monitor-input-field');
    monitorCheckbox.forEach((element) => {
        if (element.checked && element.value != '') {
            monitorData[element.id] = element.value;
        }
    });
    monitorInput.value = JSON.stringify(monitorData);

    let ivFluidData = { start: {}, at: {} };
    const ivFluidStartCheckbox = document.querySelectorAll('#iv-fluid-start input[type="checkbox"]');
    const ivFluidInfuseAtCheckbox = document.querySelectorAll('#iv-fluid-infuse-at input[type="checkbox"]');
    const ivFluidInput = document.querySelector('#iv-fluid-input-field');
    ivFluidStartCheckbox.forEach((element) => {
        if (element.checked && element.value != '') {
            ivFluidData['start'][element.id] = element.value;
        }
    });
    ivFluidInfuseAtCheckbox.forEach((element) => {
        if (element.checked && element.value != '') {
            ivFluidData['at'][element.id] = element.value;
        }
    });
    ivFluidInput.value = JSON.stringify(ivFluidData);

    let hematologyData = {};
    const hematologyCheckbox = document.querySelectorAll('#hematology-fieldset input[type="checkbox"]');
    const hematologyInput = document.querySelector('#hematology-input-field');
    hematologyCheckbox.forEach((element) => {
        if (element.checked && element.value != '') {
            hematologyData[element.id] = element.value;
        }
    });
    hematologyInput.value = JSON.stringify(hematologyData);

    let chemistryData = {};
    const chemistryCheckbox = document.querySelectorAll('#chemistry-fieldset input[type="checkbox"]');
    const chemistryInput = document.querySelector('#chemistry-input-field');
    chemistryCheckbox.forEach((element) => {
        if (element.checked && element.value != '') {
            chemistryData[element.id] = element.value;
        }
    });
    chemistryInput.value = JSON.stringify(chemistryData);

    let imagingStudiesData = {};
    const imagingStudiesCheckbox = document.querySelectorAll('#imaging-studies-fieldset input[type="checkbox"]');
    const imagingStudiesInput = document.querySelector('#imaging-studies-input-field');
    imagingStudiesCheckbox.forEach((element) => {
        if (element.checked && element.value != '') {
            imagingStudiesData[element.id] = element.value;
        }
    });
    imagingStudiesInput.value = JSON.stringify(imagingStudiesData);

    let microscopyData = {};
    const microscopyCheckbox = document.querySelectorAll('#microscopy-fieldset input[type="checkbox"]');
    const microscopyInput = document.querySelector('#microscopy-input-field');
    microscopyCheckbox.forEach((element) => {
        if (element.checked && element.value != '') {
            microscopyData[element.id] = element.value;
        }
    });
    microscopyInput.value = JSON.stringify(microscopyData);

    let othersData = {};
    const othersCheckbox = document.querySelectorAll('#others-fieldset input[type="checkbox"]');
    const othersInput = document.querySelector('#others-input-field');
    othersCheckbox.forEach((element) => {
        if (element.checked && element.value != '') {
            othersData[element.id] = element.value;
        }
    });
    othersInput.value = JSON.stringify(othersData);



    let oxygenationData = { start: {}, at: {}, 'flow-rate': {} };
    const oxygenationStartCheckbox = document.querySelectorAll('#oxygenation-start-fieldset input[type="checkbox"]');
    const oxygenationAtCheckbox = document.querySelectorAll('#oxygenation-at-fieldset input[type="checkbox"]');
    const oxygenationFlowRateCheckbox = document.querySelectorAll('#oxygenation-flow-rate-fieldset input[type="checkbox"]');
    const oxygenationInput = document.querySelector('#oxygenation-input-field');
    oxygenationStartCheckbox.forEach((element) => {
        if (element.checked && element.value != '') {
            oxygenationData['start'][element.id] = element.value;
        }
    });
    oxygenationAtCheckbox.forEach((element) => {
        if (element.checked && element.value != '') {
            oxygenationData['at'][element.id] = element.value;
        }
    });
    oxygenationFlowRateCheckbox.forEach((element) => {
        if (element.checked && element.value != '') {
            oxygenationData['flow-rate'][element.id] = element.value;
        }
    });
    oxygenationInput.value = JSON.stringify(oxygenationData);

    let proceduresData = [];
    const proceduresInputField = document.querySelectorAll('#procedures-fieldset input');
    const proceduresInput = document.querySelector('#procedures-input-field');
    proceduresInputField.forEach((element) => {
        if (element.value != '') {
            proceduresData.push(element.value);
        }
    });
    proceduresInput.value = JSON.stringify(proceduresData);

    let forConsultData = [];
    const forConsultInputField = document.querySelectorAll('#referral-for-consult-fieldset input');
    const forConsultInput = document.querySelector('#referral-for-consult-input-field');
    forConsultInputField.forEach((element) => {
        if (element.value != '') {
            forConsultData.push(element.value);
        }
    });
    forConsultInput.value = JSON.stringify(forConsultData);

    let forComanagementData = [];
    const forComanagementInputField = document.querySelectorAll('#referral-for-comanagement-fieldset input');
    const forComanagementInput = document.querySelector('#referral-for-comanagement-input-field');
    forComanagementInputField.forEach((element) => {
        if (element.value != '') {
            forComanagementData.push(element.value);
        }
    });
    forComanagementInput.value = JSON.stringify(forComanagementData);

    let meds = [];

const medication = document.querySelectorAll('input[id*="medications"]');
medication.forEach((element) => {
    if (element.value !== '') {
        meds.push(element.value); // Push non-empty values
    } else {
        meds.push(''); // Push empty string if value is empty
    }
});

console.log(meds); // Logs the array of medications

const medicationInputField = document.querySelector('#input-meds');
medicationInputField.value = JSON.stringify(meds);


let remarkArray = [];
const medicationremark = document.querySelectorAll('input[id*="medicationremark"]');
medicationremark.forEach((element, index) => {
    if (element.value !== '') {
        remarkArray.push(element.value);
    } else {
        remarkArray.push('');
    }

    // Ensure remarks are not null or empty

});
const medicationremarksInputField = document.querySelector('#input-medremark');
medicationremarksInputField.value = JSON.stringify(remarkArray);

let secondOthersArray = [];
const secondOthers = document.querySelectorAll('input[id*="second_others"]');
secondOthers.forEach((element, index) => {
    if (element.value !== '') {
        secondOthersArray.push(element.value);
    } else {
        secondOthersArray.push('');
    }

    // Ensure remarks are not null or empty

});

const secondOthersInputField = document.querySelector('#second-others-input-field');
secondOthersInputField.value = JSON.stringify(secondOthersArray);



}
       

    function setUpdateValue(recordId) {
        let dietData = {}
        const dietCheckbox = document.querySelectorAll(`#diet-fieldset-${recordId} input[type="checkbox"]`)
        const dietInput = document.querySelector(`#diet-input-field-${recordId}`)
        dietCheckbox.forEach((element) => {
            if(element.checked && element.value != '') {
                dietData[element.id.replace(`-${recordId}`, '')] = element.value
            }
        })
        dietInput.value = JSON.stringify(dietData)

        let monitorData = {}
        const monitorCheckbox = document.querySelectorAll(`#monitor-fieldset-${recordId} input[type="checkbox"]`)
        const monitorInput = document.querySelector(`#monitor-input-field-${recordId}`)
        monitorCheckbox.forEach((element) => {
            if(element.checked && element.value != '') {
                monitorData[element.id.replace(`-${recordId}`, '')] = element.value
            }
        })
        monitorInput.value = JSON.stringify(monitorData)

        let ivFluidData = {
            start: {},
            at: {}
        }
        const ivFluidStartCheckbox = document.querySelectorAll(`#iv-fluid-start-${recordId} input[type="checkbox"]`)
        const ivFluidInfuseAtCheckbox = document.querySelectorAll(`#iv-fluid-infuse-at-${recordId} input[type="checkbox"]`)
        const ivFluidInput = document.querySelector(`#iv-fluid-input-field-${recordId}`)
        ivFluidStartCheckbox.forEach((element) => {
            if(element.checked && element.value != '') {
                ivFluidData['start'][element.id.replace(`-${recordId}`, '')] = element.value 
            }
        })
        ivFluidInfuseAtCheckbox.forEach((element) => {
            if(element.checked && element.value != '') {
                ivFluidData['at'][element.id.replace(`-${recordId}`, '')] = element.value
            }
        })
        ivFluidInput.value = JSON.stringify(ivFluidData)


        let hematologyData = {}
        const hematologyCheckbox = document.querySelectorAll(`#hematology-fieldset-${recordId} input[type="checkbox"]`)
        const hematologyInput = document.querySelector(`#hematology-input-field-${recordId}`)
        hematologyCheckbox.forEach((element) => {
            if(element.checked && element.value != '') {
                hematologyData[element.id.replace(`-${recordId}`, '')] = element.value
            }
        })
        hematologyInput.value = JSON.stringify(hematologyData)

        let chemistryData = {}
        const chemistryCheckbox = document.querySelectorAll(`#chemistry-fieldset-${recordId} input[type="checkbox"]`)
        const chemistryInput = document.querySelector(`#chemistry-input-field-${recordId}`)
        chemistryCheckbox.forEach((element) => {
            if(element.checked && element.value != '') {
                chemistryData[element.id.replace(`-${recordId}`, '')] = element.value
            }
        })
        chemistryInput.value = JSON.stringify(chemistryData)

        let imagingStudiesData = {}
        const imagingStudiesCheckbox = document.querySelectorAll(`#imaging-studies-fieldset-${recordId} input[type="checkbox"]`)
        const imagingStudiesInput = document.querySelector(`#imaging-studies-input-field-${recordId}`)
        imagingStudiesCheckbox.forEach((element) => {
            if(element.checked && element.value != '') {
                imagingStudiesData[element.id.replace(`-${recordId}`, '')] = element.value
            }
        })
        imagingStudiesInput.value = JSON.stringify(imagingStudiesData)

        let microscopyData = {}
        const microscopyCheckbox = document.querySelectorAll(`#microscopy-fieldset-${recordId} input[type="checkbox"]`)
        const microscopyInput = document.querySelector(`#microscopy-input-field-${recordId}`)
        microscopyCheckbox.forEach((element) => {
            if(element.checked && element.value != '') {
                microscopyData[element.id.replace(`-${recordId}`, '')] = element.value
            }
        })
        microscopyInput.value = JSON.stringify(microscopyData)

        let othersData = {}
        const othersCheckbox = document.querySelectorAll(`#others-fieldset-${recordId} input[type=checkbox]`)
        const othersInput = document.querySelector(`#others-input-field-${recordId}`)
        othersCheckbox.forEach((element) => {
            if(element.checked && element.value != '') {
                othersData[element.id.replace(`-${recordId}`, '')] = element.value
            }
        })
        othersInput.value = JSON.stringify(othersData)

      

        let oxygenationData = {
            start: {},
            at: {},
            'flow-rate': {}
        }
        const oxygenationStartCheckbox = document.querySelectorAll(`#oxygenation-start-fieldset-${recordId} input[type="checkbox"]`)
        const oxygenationAtCheckbox = document.querySelectorAll(`#oxygenation-at-fieldset-${recordId} input[type="checkbox"]`)
        const oxygenationFlowRateCheckbox = document.querySelectorAll(`#oxygenation-flow-rate-fieldset-${recordId} input[type="checkbox"]`)
        const oxygenationInput = document.querySelector(`#oxygenation-input-field-${recordId}`)
        oxygenationStartCheckbox.forEach((element) => {
            if(element.checked && element.value != '') {
                oxygenationData['start'][element.id.replace(`-${recordId}`, '')] = element.value
            }
        })
        oxygenationAtCheckbox.forEach((element) => {
            if(element.checked && element.value != '') {
                oxygenationData['at'][element.id.replace(`-${recordId}`, '')] = element.value
            }
        })
        oxygenationFlowRateCheckbox.forEach((element) => {
            if(element.checked && element.value != '') {
                oxygenationData['flow-rate'][element.id.replace(`-${recordId}`, '')] = element.value
            }
        })
        oxygenationInput.value = JSON.stringify(oxygenationData)

        let proceduresData = []
        const proceduresInputField = document.querySelectorAll(`#procedures-fieldset-${recordId} input`)
        const proceduresInput = document.querySelector(`#procedures-input-field-${recordId}`)
        proceduresInputField.forEach((element) => {
            if(element.value != '') {
                proceduresData.push(element.value)
            }
        })
        proceduresInput.value = JSON.stringify(proceduresData)

        let forConsultData = []
        const forConsultInputField = document.querySelectorAll(`#referral-for-consult-fieldset-${recordId} input`)
        const forConstulInput = document.querySelector(`#referral-for-consult-input-field-${recordId}`)
        forConsultInputField.forEach((element) => {
            if(element.value != '') {
                forConsultData.push(element.value)
            }
        })
        forConstulInput.value = JSON.stringify(forConsultData)

        let forComanagementData = []
        const forComanagementInputField = document.querySelectorAll(`#referral-for-comanagement-fieldset-${recordId} input`)
        const forComanagementInput = document.querySelector(`#referral-for-comanagement-input-field-${recordId}`)
        forComanagementInputField.forEach((element) => {
            if(element.value != '') {
                forComanagementData.push(element.value)
            }
        })
        forComanagementInput.value = JSON.stringify(forComanagementData)

        
    let meds = [];
  
const medication =  document.querySelector('#admitting-table-' + recordId).querySelectorAll('input[id*="medications"]');
medication.forEach((element) => {
            if(element.value != '') {
                meds.push(element.value)
            } else {
                meds.push('')
            }
        })
      
        document.querySelector(`#input-meds-${recordId}`).value = JSON.stringify(meds)





let remarkArray = [];


const medicationremark =document.querySelector('#admitting-table-' + recordId).querySelectorAll('input[id*="medicationremark"]');
medicationremark.forEach((element) => {
    if (element.value !== '') {
        remarkArray.push(element.value);
    }
    else {
        remarkArray.push('')
    }
});

document.querySelector(`#input-medremark-${recordId}`).value = JSON.stringify(remarkArray)




let secondOthersData = [];
const secondOthersInput = document.querySelector(`#second-others-input-field-${recordId}`);
const secondOthers = document.querySelectorAll('input[id*="second_others"]');

// Ensure secondOthersInput exists
if (secondOthersInput) {
    secondOthers.forEach((element) => {
        // Trim the value to avoid leading/trailing spaces in the value
        const value = element.value.trim();
        if (value !== '') {
            secondOthersData.push(value);
        }
    });

    // Set the value of secondOthersInput to the stringified data
    secondOthersInput.value = JSON.stringify(secondOthersData);
} else {
    console.error('second-others-input-field not found');
}

    }

</script>
@endsection
