@extends('layouts.main')

@section('content')
<div class="content-header p-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="m-0 p-0 font-weight-bold"><i class="fas fa-file-alt px-2"></i>{{ __('Visiting Records') }}</h3>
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
                    <li class="breadcrumb-item {{ str_contains(Request::path(), 'visiting-records/view') ? 'active' : ''}}">
                        {{ __('Visiting Records') }}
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
                            @can('create', \App\Models\Patients\VisitingRecord::class) data-toggle="modal" data-target="#new-visiting-record-modal" @else onclick="noAccess()" @endcan>
                            <i class="fas fa-plus-circle mx-1"></i>
                            {{ __('Add New Record') }}
                        </button>
                        @can('create', \App\Models\Patients\VisitingRecord::class)
                            @include('patients.visiting-records.create')
                        @endcan
                        <a href="{{ session()->has('patient') ? route('patients.index') : route('visiting_records.index') }}" class="btn btn-light rounded-circle py-1 float-right">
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
                                    <th>Visit Number</th>
                                    <th>Visit Date</th>
                                    <th>Assessment</th>
                                    <th>Remarks</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($visitingRecords as $record)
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
                                            onclick="@can('view', $record) viewRecordModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            @can('view', $record) @include('patients.visiting-records.view') @endcan

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Edit Record" type="button" class="btn btn-success btn-sm" 
                                            onclick="@can('update', $record) editRecordModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            @can('update', $record) @include('patients.visiting-records.edit') @endcan

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Delete Record" type="button" class="btn btn-danger btn-sm" 
                                            onclick="@can('delete', $record) deleteRecordModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            @can('delete', $record) @include('patients.visiting-records.delete') @endcan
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
@endif

@if($errors->has('store'))
<script type="module">
    $(function() {
        $('#new-visiting-record-modal').modal('show')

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
        $(`#edit-visiting-record-modal-${userId}`).modal('show')
        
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

    $('#visit-date').datepicker({
        changeYear: true,
        changeMonth: true,
    })
    $('#next-visit').datepicker({
        changeYear: true,
        changeMonth: true,
    })
    
    $('#diagnosis-select').select2({
        dropdownParent: $('#new-visiting-record-modal'),
        width: 250,
        placeholder: 'Add diagnosis',
        ajax: {
            url: "/get-icd-10-descriptions",
            dataType: 'json',
            delay: 250,
            processResults: function (data) {
                return {
                    results: $.map(data, function (item) {
                        return {
                            text: item.description,
                            id: item.description
                        }
                    })
                };
            },
            cache: true
        }
    })

    $('#icd-10-select').select2({
        dropdownParent: $('#new-visiting-record-modal'),
        width: 250,
        placeholder: 'Add ICD-10',
        ajax: {
            url: "/get-icd-10-codes",
            dataType: 'json',
            delay: 250,
            processResults: function (data) {
                return {
                    results: $.map(data, function (item) {
                        return {
                            text: item.code,
                            id: item.code
                        }
                    })
                };
            },
            cache: true
        }
    })

</script>
<script>

    function sendNewVisitingRecord() {
        const newVisitRecordForm = $('#new-visiting-record-form')

        newVisitRecordForm.validate({
            errorPlacement: $.noop
        })
        
        if(newVisitRecordForm.valid()) {
            newVisitRecordForm.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }

    function sendUpdateVisitingRecord(recordId) {
        const updateVisitRecordForm = $(`#edit-visiting-record-form-${recordId}`)
        
        updateVisitRecordForm.validate({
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
                $(`#saving-option-${recordId}`).val('new')

                if(updateVisitRecordForm.valid()) {
                    updateVisitRecordForm.submit()
                } else {
                    Toast.fire({
                        icon: "error",
                        title: "Please fill the necessary information!"
                    })
                }
            } else if (result.isDenied) {
                $(`#saving-option-${recordId}`).val('update')

                if(updateVisitRecordForm.valid()) {
                    updateVisitRecordForm.submit()
                } else {
                    Toast.fire({
                        icon: "error",
                        title: "Please fill the necessary information!"
                    })
                }
            }
        })
    }

    function viewRecordModal(recordId) {
        $(`#view-visiting-record-modal-${recordId}`).modal('show')
    }

    function editRecordModal(recordId) {
        $(`#edit-visiting-record-modal-${recordId}`).modal('show')
        $(`#visit-date-${recordId}`).datepicker({
            changeYear: true,
            changeMonth: true,
        })
        $(`#next-visit-${recordId}`).datepicker({
            changeYear: true,
            changeMonth: true,
        })

        $(`#diagnosis-select-${recordId}`).select2({
            dropdownParent: $(`#edit-visiting-record-modal-${recordId}`),
            width: 250,
            placeholder: 'Add diagnosis',
            ajax: {
                url: "/get-icd-10-descriptions",
                dataType: 'json',
                delay: 250,
                processResults: function (data) {
                    return {
                        results: $.map(data, function (item) {
                            return {
                                text: item.description,
                                id: item.description
                            }
                        })
                    };
                },
                cache: true
            }
        })

        $(`#icd-10-select-${recordId}`).select2({
            dropdownParent: $(`#edit-visiting-record-modal-${recordId}`),
            width: 250,
            placeholder: 'Add ICD-10',
            ajax: {
                url: "/get-icd-10-codes",
                dataType: 'json',
                delay: 250,
                processResults: function (data) {
                    return {
                        results: $.map(data, function (item) {
                            return {
                                text: item.code,
                                id: item.code
                            }
                        })
                    };
                },
                cache: true
            }
        })
    }

    function deleteRecordModal(recordId) {
        Swal.fire({
            title: 'Delete Record?',
            icon: 'warning',
            text: 'Are you sure you want to delete this visiting record?',
            allowOutsideClick: false,
            showConfirmButton: true,
            confirmButtonText: 'Delete',
            confirmButtonColor: '#dc3545',
            showCancelButton: true,
            focusCancel: true,
        }).then(result => {
            if(result.isConfirmed) {
                $(`#delete-visiting-record-form-${recordId}`).submit()
            }
        })
    }

    function addDiagnosis() {
        const diagnosis = document.querySelector('#diagnosis-select')
        let assessment = document.querySelector('#assessment')

        assessment.value += diagnosis.value
    }

    function addIcd10() {
        const icd10 = document.querySelector('#icd-10-select')
        let assessment = document.querySelector('#assessment')

        assessment.value += icd10.value
    }

    function addUpdateDiagnosis(recordId) {
        const diagnosis = document.querySelector(`#diagnosis-select-${recordId}`)
        let assessment = document.querySelector(`#assessment-${recordId}`)

        assessment.value += diagnosis.value
    }

    function addUpdateIcd10(recordId) {
        const icd10 = document.querySelector(`#icd-10-select-${recordId}`)
        let assessment = document.querySelector(`#assessment-${recordId}`)

        assessment.value += icd10.value
    }
</script>

@if (session('status') === 'updated')
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Visiting record has been updated!'
        })
    })
</script>
@elseif (session('status') === 'deleted')
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Visiting record has been deleted!'
        })
    })
</script>
@endif

@endsection
