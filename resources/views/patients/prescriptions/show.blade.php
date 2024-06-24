@extends('layouts.main')

@section('content')
<div class="content-header p-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="m-0 p-0 font-weight-bold"><i class="fas fa-prescription px-2"></i>{{ __('Prescriptions') }}</h3>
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
                    <li class="breadcrumb-item {{ str_contains(Request::path(), 'prescriptions/view') ? 'active' : ''}}">
                        {{ __('Prescriptions') }}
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
                            @can('create', \App\Models\Patients\Prescription::class) data-toggle="modal" data-target="#new-prescription-modal" @else onclick="noAccess()" @endcan>
                            <i class="fas fa-plus-circle mx-1"></i>
                            {{ __('Add New Record') }}
                        </button>
                        @can('create', \App\Models\Patients\Prescription::class)
                            @include('patients.prescriptions.create')
                        @endif
                        <a href="{{ session()->has('patient') ? route('patients.index') : route('prescriptions.index') }}" class="btn btn-light rounded-circle py-1 float-right">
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
                                    <th>Prescription Number</th>
                                    <th>Date Prescribed</th>
                                    <th>Appointment Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($prescriptions as $record)
                                    <tr>
                                        <td>
                                            <i class="fas fa-print mx-2"></i>
                                            {{ $record->prescription_number }}
                                        </td>
                                        <td>{{ $record->date_prescribed->format('m/d/Y') }}</td>
                                        <td>{{ $record->appointment_date ? $record->appointment_date->format('m/d/Y') : '' }}</td>
                                        <td class="text-center">
                                            <button data-toggle="tooltip" data-placement="bottom" data-title="View Record" type="button" class="btn btn-primary btn-sm" 
                                            onclick="@can('update', $record) viewPrescriptionModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            @can('view', $record) @include('patients.prescriptions.view')  @endcan

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Edit Record" type="button" class="btn btn-success btn-sm" 
                                            onclick="@can('update', $record) editPrescriptionModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            @can('update', $record) @include('patients.prescriptions.edit') @endcan

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Delete Record" type="button" class="btn btn-danger btn-sm" 
                                            onclick="@can('delete', $record) deletePrescriptionModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            @can('delete', $record) @include('patients.prescriptions.delete') @endcan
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

@endsection

@section('scripts')

@if(session()->has('newly-saved'))
<script type="module">
    Swal.fire({
        title: 'Billing',
        text: 'Shall we bill the patient now ?',
        icon: 'question',
        showConfirmButton: true,
        showCancelButton: true,
        confirmButtonText: 'Yes',
        confirmButtonColor: '#28a745',
        cancelButtonText: 'No',
        cancelButtonColor: '#dc3545',
        allowOutsideClick: false,
        focusCancel: true,
    }).then((result) => {
        if (result.isConfirmed) {
            document.querySelector('#billing-link').click()
        }
    })
</script>
@elseif (session('status') === 'updated')
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Prescription record has been updated!'
        })
    })
</script>
@elseif (session('status') === 'deleted')
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Prescription record has been deleted!'
        })
    })
</script>
@endif

@if($errors->has('store'))
<script type="module">
    $(function() {
        $('#new-prescription-modal').modal('show')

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
        $(`#edit-prescription-modal-${userId}`).modal('show')
        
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
            autoWidth: true,
            responsive: true,
            order: [],
            columnDefs: [{ orderable: false, targets: 3,}]
        })
    })

    $('#date_prescribed').datepicker({
        changeYear: true,
        changeMonth: true,
    })
    $('#appointment_date').datepicker({
        changeYear: true,
        changeMonth: true,
    })

</script>
<script>

    function sendNewPrescription() {
        const newPrescriptionForm = $('#new-prescription-form')

        newPrescriptionForm.validate({
            errorPlacement: $.noop
        })
        
        if(newPrescriptionForm.valid()) {
            setValue()
            newPrescriptionForm.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }

    function sendUpdatePrescription(recordId) {
        const updatePrescriptionForm = $(`#edit-prescription-form-${recordId}`)
        
        updatePrescriptionForm.validate({
            errorPlacement: $.noop
        })

        Swal.fire({
            title: "Save as New or Update ?",
            text: 'Do you want to save this record as new or update only ?',
            icon: 'question',
            showDenyButton: true,
            showConfirmButton: true,
            showCancelButton: true,
            confirmButtonText: 'Save as New',
            denyButtonText: 'Update',
            confirmButtonColor: '#28a745',
            denyButtonColor: '#007bff',
            cancelButtonColor: '#dc3545',
            allowOutsideClick: false,
            focusCancel: true,
        }).then((result) => {
            if (result.isConfirmed) {
                $(`#update-option-${recordId}`).val('new')
                setUpdateValue(recordId)

                if(updatePrescriptionForm.valid()) {
                    updatePrescriptionForm.submit()
                } else {
                    Toast.fire({
                        icon: "error",
                        title: "Please fill the necessary information!"
                    })
                }
            } else if (result.isDenied) {
                $(`#update-option-${recordId}`).val('update')
                setUpdateValue(recordId)
                
                if(updatePrescriptionForm.valid()) {
                    updatePrescriptionForm.submit()
                } else {
                    Toast.fire({
                        icon: "error",
                        title: "Please fill the necessary information!"
                    })
                }
            }
        })
    }

    function viewPrescriptionModal(recordId) {
        $(`#view-prescription-modal-${recordId}`).modal('show')
    }

    function editPrescriptionModal(recordId) {
        $(`#edit-prescription-modal-${recordId}`).modal('show')
        $(`#date_prescribed_${recordId}`).datepicker({
            changeYear: true,
            changeMonth: true,
        })
        $(`#appointment_date_${recordId}`).datepicker({
            changeYear: true,
            changeMonth: true,
        })
    }

    function deletePrescriptionModal(recordId) {
        Swal.fire({
            title: 'Delete Record?',
            icon: 'warning',
            text: 'Are you sure you want to delete this prescription record?',
            allowOutsideClick: false,
            showConfirmButton: true,
            confirmButtonText: 'Delete',
            confirmButtonColor: '#dc3545',
            showCancelButton: true,
            focusCancel: true,
        }).then(result => {
            if(result.isConfirmed) {
                $(`#delete-prescription-form-${recordId}`).submit()
            }
        })
    }

    function setValue() {
        let meds = []
        let qty = []
        let amArray = []
        let nnArray = []
        let pmArray = []
        let bedArray = []
        let remarkArray = []

        const medication = document.querySelectorAll('input[id*="medication"]');
        const quantity = document.querySelectorAll('input[id*="quantity"]');
        const am = document.querySelectorAll('input[id*="am"]');
        const nn = document.querySelectorAll('input[id*="nn"]');
        const pm = document.querySelectorAll('input[id*="pm"]');
        const bedtime = document.querySelectorAll('input[id*="bedtime"]');
        const remarks = document.querySelectorAll('input[id*="remarks"]');

        medication.forEach((element, index) => {
            if(element.value !== '') {
                meds.push(element.value)
            } else {
                meds.push('')
            }
            if(quantity[index].value !== '') {
                qty.push(quantity[index].value)
            } else {
                qty.push('')
            }
            if(am[index].value !== '') {
                amArray.push(am[index].value)
            } else {
                amArray.push('')
            }
            if(nn[index].value !== '') {
                nnArray.push(nn[index].value)
            } else {
                nnArray.push('')
            }
            if(pm[index].value !== '') {
                pmArray.push(pm[index].value)
            } else {
                pmArray.push('')
            }
            if(bedtime[index].value !== '') {
                bedArray.push(bedtime[index].value)
            } else {
                bedArray.push('')
            }
            if(remarks[index].value !== '') {
                remarkArray.push(remarks[index].value)
            } else {
                remarkArray.push('')
            }
        })

        document.querySelector('#input-meds').value = JSON.stringify(meds)
        document.querySelector('#input-qty').value = JSON.stringify(qty)
        document.querySelector('#input-morning').value = JSON.stringify(amArray)
        document.querySelector('#input-noon').value = JSON.stringify(nnArray)
        document.querySelector('#input-eve').value = JSON.stringify(pmArray)
        document.querySelector('#input-sleep').value = JSON.stringify(bedArray)
        document.querySelector('#input-rems').value = JSON.stringify(remarkArray)
    }

    function setUpdateValue(id) {
        let meds = []
        let qty = []
        let amArray = []
        let nnArray = []
        let pmArray = []
        let bedArray = []
        let remarkArray = []

        const newMeds = document.querySelector('#prescription-table-' + id).querySelectorAll('input[id*="meds"]');
        const newQty = document.querySelector('#prescription-table-' + id).querySelectorAll('input[id*="qty"]');
        const newAM = document.querySelector('#prescription-table-' + id).querySelectorAll('input[id*="editAM"]');
        const newNN = document.querySelector('#prescription-table-' + id).querySelectorAll('input[id*="editNN"]');
        const newPM = document.querySelector('#prescription-table-' + id).querySelectorAll('input[id*="editPM"]');
        const newBedtime = document.querySelector('#prescription-table-' + id).querySelectorAll('input[id*="editBed"]');
        const newRemarks = document.querySelector('#prescription-table-' + id).querySelectorAll('input[id*="editRemarks"]');

        newMeds.forEach((element, index) => {
            if(element.value !== '') {
                meds.push(element.value)
            } else {
                meds.push('')
            }
            if(newQty[index].value !== '') {
                qty.push(newQty[index].value)
            } else {
                qty.push('')
            }
            if(newAM[index].value !== '') {
                amArray.push(newAM[index].value)
            } else {
                amArray.push('')
            }
            if(newNN[index].value !== '') {
                nnArray.push(newNN[index].value)
            } else {
                nnArray.push('')
            }
            if(newPM[index].value !== '') {
                pmArray.push(newPM[index].value)
            } else {
                pmArray.push('')
            }
            if(newBedtime[index].value !== '') {
                bedArray.push(newBedtime[index].value)
            } else {
                bedArray.push('')
            }
            if(newRemarks[index].value !== '') {
                remarkArray.push(newRemarks[index].value)
            } else {
                remarkArray.push('')
            }
        });

        document.querySelector('#input-meds-'+id).value = JSON.stringify(meds)
        document.querySelector('#input-qty-'+id).value = JSON.stringify(qty)
        document.querySelector('#input-morning-'+id).value = JSON.stringify(amArray)
        document.querySelector('#input-noon-'+id).value = JSON.stringify(nnArray)
        document.querySelector('#input-eve-'+id).value = JSON.stringify(pmArray)
        document.querySelector('#input-sleep-'+id).value = JSON.stringify(bedArray)
        document.querySelector('#input-rems-'+id).value = JSON.stringify(remarkArray)
    }

    let rowNumber = 2;

    function addNewRow() {
        const table = document.querySelector('#prescription-table').getElementsByTagName('tbody')[0]
        
        let newRow = table.insertRow(table.rows.length)
        newRow.setAttribute('id', 'row' + rowNumber)

        let icon = document.createElement('i')
        icon.setAttribute('class', 'fas fa-trash')

        let medication = document.createElement('input')
        medication.setAttribute('class', 'form-control form-control-sm')
        medication.setAttribute('type', 'text')
        medication.setAttribute('id', `medication${rowNumber}`)
        medication.setAttribute('oninput', 'this.value = this.value.toUpperCase()')

        let quantity = document.createElement('input')
        quantity.setAttribute('class', 'form-control form-control-sm')
        quantity.setAttribute('type', 'text')
        quantity.setAttribute('id', `quantity${rowNumber}`)
        quantity.setAttribute('oninput', 'this.value = this.value.toUpperCase()')
        
        let am = document.createElement('input')
        am.setAttribute('class', 'form-control form-control-sm')
        am.setAttribute('type', 'text')
        am.setAttribute('id', `am${rowNumber}`)
        am.setAttribute('oninput', 'this.value = this.value.toUpperCase()')
        
        let nn = document.createElement('input')
        nn.setAttribute('class', 'form-control form-control-sm')
        nn.setAttribute('type', 'text')
        nn.setAttribute('id', `nn${rowNumber}`)
        nn.setAttribute('oninput', 'this.value = this.value.toUpperCase()')
        
        let pm = document.createElement('input')
        pm.setAttribute('class', 'form-control form-control-sm')
        pm.setAttribute('type', 'text')
        pm.setAttribute('id', `pm${rowNumber}`)
        pm.setAttribute('oninput', 'this.value = this.value.toUpperCase()')

        let bedtime = document.createElement('input')
        bedtime.setAttribute('class', 'form-control form-control-sm')
        bedtime.setAttribute('type', 'text')
        bedtime.setAttribute('id', `bedtime${rowNumber}`)
        bedtime.setAttribute('oninput', 'this.value = this.value.toUpperCase()')
        
        let remarks = document.createElement('input')
        remarks.setAttribute('class', 'form-control form-control-sm')
        remarks.setAttribute('type', 'text')
        remarks.setAttribute('id', `remarks${rowNumber}`)
        remarks.setAttribute('oninput', 'this.value = this.value.toUpperCase()')

        let action = document.createElement('button')
        action.setAttribute('class', 'btn btn-sm btn-danger')
        action.setAttribute('type', 'button')
        action.setAttribute('onclick', `deleteRow('row${rowNumber}')`)
        action.appendChild(icon);
        
        let currentCell = newRow.insertCell(-1)
        currentCell.appendChild(medication)

        currentCell = newRow.insertCell(-1)
        currentCell.appendChild(quantity);

        currentCell = newRow.insertCell(-1)
        currentCell.appendChild(am);

        currentCell = newRow.insertCell(-1)
        currentCell.appendChild(nn);

        currentCell = newRow.insertCell(-1)
        currentCell.appendChild(pm);

        currentCell = newRow.insertCell(-1)
        currentCell.appendChild(bedtime)

        currentCell = newRow.insertCell(-1)
        currentCell.appendChild(remarks)

        currentCell = newRow.insertCell(-1)
        currentCell.appendChild(action)

        rowNumber++

    }

    function deleteRow(rowId) {
        const row = document.querySelector('#' + rowId);
        row.parentNode.removeChild(row);
    }

    function addUpdateRow(id) {
        const table = document.querySelector('#prescription-table-' + id).getElementsByTagName('tbody')[0];
        let rowNum = table.rows.length;
        let lastRow = Number(table.lastElementChild.id.replace('edited_row', ''))

        let newRow = table.insertRow(rowNum);
        newRow.setAttribute('id', 'edited_row' + (lastRow + 1));

        let icon = document.createElement('i');
        icon.setAttribute('class', 'fas fa-trash');

        let medication = document.createElement('input');
        medication.setAttribute('class', 'form-control form-control-sm');
        medication.setAttribute('type', 'text');
        medication.setAttribute('id', 'meds' + (lastRow + 1));
        medication.setAttribute('oninput', 'this.value = this.value.toUpperCase()');

        let quantity = document.createElement('input');
        quantity.setAttribute('class', 'form-control form-control-sm');
        quantity.setAttribute('type', 'text');
        quantity.setAttribute('id', 'qty' + (lastRow + 1));
        quantity.setAttribute('oninput', 'this.value = this.value.toUpperCase()');
        
        let am = document.createElement('input');
        am.setAttribute('class', 'form-control form-control-sm');
        am.setAttribute('type', 'text');
        am.setAttribute('id', 'editAM' + (lastRow + 1));
        am.setAttribute('oninput', 'this.value = this.value.toUpperCase()');
        
        let nn = document.createElement('input');
        nn.setAttribute('class', 'form-control form-control-sm');
        nn.setAttribute('type', 'text');
        nn.setAttribute('id', 'editNN' + (lastRow + 1));
        nn.setAttribute('oninput', 'this.value = this.value.toUpperCase()');
        
        let pm = document.createElement('input');
        pm.setAttribute('class', 'form-control form-control-sm');
        pm.setAttribute('type', 'text');
        pm.setAttribute('id', 'editPM' + (lastRow + 1));
        pm.setAttribute('oninput', 'this.value = this.value.toUpperCase()');
        

        let bedtime = document.createElement('input');
        bedtime.setAttribute('class', 'form-control form-control-sm');
        bedtime.setAttribute('type', 'text');
        bedtime.setAttribute('id', 'editBed' + (lastRow + 1));
        bedtime.setAttribute('oninput', 'this.value = this.value.toUpperCase()');
        
        let remarks = document.createElement('input');
        remarks.setAttribute('class', 'form-control form-control-sm');
        remarks.setAttribute('type', 'text');
        remarks.setAttribute('id', 'editRemarks' + (lastRow + 1));
        remarks.setAttribute('oninput', 'this.value = this.value.toUpperCase()');

        let action = document.createElement('button');
        action.setAttribute('class', 'btn btn-sm btn-danger');
        action.setAttribute('type', 'button');
        action.setAttribute('onclick', "deleteUpdateRow('edited_row" + (lastRow + 1) + "', " + id + ")");
        action.appendChild(icon);
        
        let currentCell = newRow.insertCell(-1);
        currentCell.appendChild(medication);

        currentCell = newRow.insertCell(-1);
        currentCell.appendChild(quantity);

        currentCell = newRow.insertCell(-1);
        currentCell.appendChild(am);

        currentCell = newRow.insertCell(-1);
        currentCell.appendChild(nn);

        currentCell = newRow.insertCell(-1);
        currentCell.appendChild(pm);

        currentCell = newRow.insertCell(-1);
        currentCell.appendChild(bedtime);

        currentCell = newRow.insertCell(-1);
        currentCell.appendChild(remarks);

        currentCell = newRow.insertCell(-1);
        currentCell.appendChild(action);

    }

    function deleteUpdateRow(rowId, tableId) {
        const tableRow = document.querySelector('#prescription-table-' + tableId + ' tr[id="'+rowId+'"]');
        tableRow.remove();
    }
</script>
@endsection
