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
                            @if(auth()->user()->can('create', \App\Models\Patients\Prescription::class)) data-toggle="modal" data-target="#new-prescription-modal" @else onclick="noAccess()" @endif>
                            <i class="fas fa-plus-circle mx-1"></i>
                            {{ __('Add New Record') }}
                        </button>
                        @if(auth()->user()->can('create', \App\Models\Patients\Prescription::class))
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
                                            onclick="@can('update', $record) editRecordModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-eye"></i>
                                            </button>

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Edit Record" type="button" class="btn btn-success btn-sm" 
                                            onclick="@can('update', $record) editRecordModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-edit"></i>
                                            </button>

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

@endsection

@section('scripts')
<script type="module">
    $(function() {
        $('#recordList').DataTable({
            autoWidth: true,
            responsive: true,
            order: [],
            columnDefs: [{ orderable: false, targets: 3,}]
        })
    })

    $('#date_prescribed').datepicker()
    $('#appointment_date').datepicker()

</script>
<script>

    function sendNewPrescription(recordId) {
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
            }
            if(quantity[index].value !== '') {
                qty.push(quantity[index].value)
            }
            if(am[index].value !== '') {
                amArray.push(am[index].value)
            }
            if(nn[index].value !== '') {
                nnArray.push(nn[index].value)
            }
            if(pm[index].value !== '') {
                pmArray.push(pm[index].value)
            }
            if(bedtime[index].value !== '') {
                bedArray.push(bedtime[index].value)
            }
            if(remarks[index].value !== '') {
                remarkArray.push(remarks[index].value)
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
</script>
@endsection
