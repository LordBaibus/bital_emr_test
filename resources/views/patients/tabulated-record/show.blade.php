@extends('layouts.main')
<style>
    .short-paragraph {
        display: -webkit-box;
        -webkit-line-clamp: 2; /* Number of lines to show (adjust as needed) */
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
        width: 620px; /* Set a fixed width (adjust as needed) */
    }
</style>
@section('content')
<div class="content-header p-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="m-0 p-0 font-weight-bold"><i class="fas fa-file-alt px-2"></i>{{ __('Tabulated Records') }}</h3>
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
                    <li class="breadcrumb-item {{ str_contains(Request::path(), 'tabulated-record/view') ? 'active' : ''}}">
                        {{ __('Tabulated List Records') }}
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
                            @can('create', \App\Models\Patients\tabulatedRecords::class) data-toggle="modal" data-target="#new-tabulated-record-modal" @else onclick="noAccess()" @endcan>
                            <i class="fas fa-plus-circle mx-1"></i>
                            {{ __('Add New Record') }}
                        </button>
                        @can('create', \App\Models\Patients\tabulatedRecords::class)
                            @include('patients.tabulated-record.create')
                        @endcan
                        <a href="{{ session()->has('patient') ? route('patients.index') : route('tabulated_record.index') }}" class="btn btn-light rounded-circle py-1 float-right">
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
                                    <th>Tabulated Number</th>
                                    <th>Tabulated Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tabulatedRecords as $record)
                                    <tr>
                                        <td style="width:20%;">
                                            <i class="fas fa-print mx-2"></i>
                                            {{ $record->record_number }}
                                        </td>
                                        <td >{{ $record->entry_date->format('m/d/Y') }}</td>
                                       
                                        <td class="text-center" >
                                            <button data-toggle="tooltip" data-placement="bottom" data-title="View Record" type="button" class="btn btn-primary btn-sm" 
                                            onclick="@can('view', $record) viewRecordModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            @can('view', $record) @include('patients.tabulated-record.view') @endcan

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Edit Record" type="button" class="btn btn-success btn-sm" 
                                            onclick="@can('update', $record) editRecordModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            @can('update', $record) @include('patients.tabulated-record.edit') @endcan

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Delete Record" type="button" class="btn btn-danger btn-sm" 
                                            onclick="@can('delete', $record) deleteRecordModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            @can('delete', $record) @include('patients.tabulated-record.delete') @endcan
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


@if(session()->has('saved'))
<script type="module">
    Swal.fire({
       title: 'Billing ,Laboratory or Prescription',
       text: 'Shall we bill the patient now or Go to Laboratory or Prescriptions ?',
        icon: 'question',
        showConfirmButton: false, // Hide default confirm button
        allowOutsideClick: false,
        focusCancel: false,
        footer: `
            <div style="display: flex; justify-content: space-between; flex-wrap: wrap;">

  <a href="{{ session()->has('patient') ? route('billings.view', session('patient')) : route('billings.index') }}"
                   id="billing-button"
                   class="custom-button"
                   style="background-color: #28a745; color: white; margin: 1px;padding: 10px 20px; text-decoration: none; border-radius: 5px; font-size: 14px; text-align: center;">
                   Billing
                </a>
                     <a href="{{ session()->has('patient') ? route('prescriptions.view', session('patient')) : route('prescriptions.index') }}"
                   id="billing-button"
                   class="custom-button"
                   style="background-color: #007bff; color: white; margin: 1px;padding: 10px 20px; text-decoration: none; border-radius: 5px; font-size: 14px; text-align: center;">
                  Prescription
                </a>
                    <a href="{{ session()->has('patient') ? route('laboratory_requests.view', session('patient')) : route('laboratory_requests.index') }}"
                   id="billing-button"
                   class="custom-button"
                   style="background-color: 295F98; color: white; margin: 1px;padding: 10px 8px; text-decoration: none; border-radius: 5px; font-size: 14px; text-align: center;">
               Lab Request
                </a>
                    <a href="{{ session()->has('patient') ? route('laboratory_records.view', session('patient')) : route('laboratory_records.index') }}"
                   id="billing-button"
                   class="custom-button"
                   style="background-color: 295F98; color: white; margin: 1px;padding: 10px 8px; text-decoration: none; border-radius: 5px; font-size: 14px; text-align: center;">
                Lab Record
                </a>
             
                  <a href=""
                   id="close-button"
                   class="custom-button"
                   style="background-color: #EE4E4E; color: white; margin: 1px; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-size: 14px; text-align: center;">
                   Close
                </a>
            </div>
        `,
    }).then(() => {
        // Optionally handle any additional logic after the Swal dialog
        setTimeout(() => {
            const footer = document.querySelector('#swal2-footer');
            if (footer) {
                footer.addEventListener('click', (event) => {
                    const target = event.target;
                    if (target.id === 'close-button') {
                        // Redirect to the specified route
                    
                    }
                    // Optionally handle other button clicks if needed
                });
            }
        }, 100); // Ensure SweetAlert2 is fully rendered
    });
</script>
@endif

@if($errors->has('store'))
<script type="module">
    $(function() {
        $('#new-tabulated-record-modal').modal('show')

        Toast.fire({
            icon: "error",
            title: "Update all invalid inputs!"
        })
    })
</script>

@elseif($errors->has('update'))
<script type="module">
    $(function() {
        const recordId = {{ $errors->first('update')}}
        $(`#edit-tabulated-record-modal-${recordId}`).modal('show')
        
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
        dropdownParent: $('#new-tabulated-record-modal'),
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
        dropdownParent: $('#new-tabulated-record-modal'),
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

    function sendNewTabulatedRecord() {
        const newTabulatedRecordForm = $('#new-tabulated-record-form')

        newTabulatedRecordForm.validate({
            errorPlacement: $.noop
        })
        
        if(newTabulatedRecordForm.valid()) {
            newTabulatedRecordForm.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }


function sendUpdateTabulatedRecord(recordId) {
        const updateTabulatedRecordForm  = $(`#edit-tabulated-record-form-${recordId}`)

        updateTabulatedRecordForm .validate({
            errorPlacement: $.noop
        })

        if(updateTabulatedRecordForm .valid()) {
            updateTabulatedRecordForm .submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }
    function viewRecordModal(recordId) {
        $(`#view-tabulated-record-modal-${recordId}`).modal('show')
    }

    function editRecordModal(recordId) {
        $(`#edit-tabulated-record-modal-${recordId}`).modal('show')
        $(`#tabulated-date-${recordId}`).datepicker({
            changeYear: true,
            changeMonth: true,
        })
        $(`#next-tabulated-${recordId}`).datepicker({
            changeYear: true,
            changeMonth: true,
        })

        $(`#diagnosis-select-${recordId}`).select2({
            dropdownParent: $(`#edit-tabulated-record-modal-${recordId}`),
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
            dropdownParent: $(`#edit-tabulated-record-modal-${recordId}`),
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
            text: 'Are you sure you want to delete this tabulated record?',
            allowOutsideClick: false,
            showConfirmButton: true,
            confirmButtonText: 'Delete',
            confirmButtonColor: '#dc3545',
            showCancelButton: true,
            focusCancel: true,
        }).then(result => {
            if(result.isConfirmed) {
                $(`#delete-tabulated-record-form-${recordId}`).submit()
            }
        })
    }

    function addDiagnosis() {
        const diagnosis = document.querySelector('#diagnosis-select')
        let assessment = document.querySelector('#assessment')

        assessment.value += `${diagnosis.value}; `
    }

    function addIcd10() {
        const icd10 = document.querySelector('#icd-10-select')
        let assessment = document.querySelector('#assessment')

        assessment.value += `${icd10.value}; `
    }

    function addUpdateDiagnosis(recordId) {
        const diagnosis = document.querySelector(`#diagnosis-select-${recordId}`)
        let assessment = document.querySelector(`#assessment-${recordId}`)

        assessment.value += `${diagnosis.value}; `
    }

    function addUpdateIcd10(recordId) {
        const icd10 = document.querySelector(`#icd-10-select-${recordId}`)
        let assessment = document.querySelector(`#assessment-${recordId}`)

        assessment.value += `${icd10.value}; `
    }
</script>

@if (session('status') === 'updated')
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Tabulated record has been updated!'
        })
    })
</script>
@elseif (session('status') === 'deleted')
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Tabulated record has been deleted!'
        })
    })
</script>
@elseif (session('status') === 'saved')
<script type="module">
    Swal.fire({
       title: 'Billing ,Laboratory or Prescription',
       text: 'Shall we bill the patient now or Go to Laboratory or Prescriptions ?',
        icon: 'question',
        showConfirmButton: false, // Hide default confirm button
        allowOutsideClick: false,
        focusCancel: false,
        footer: `
            <div style="display: flex; justify-content: space-between; flex-wrap: wrap;">

  <a href="{{ session()->has('patient') ? route('billings.view', session('patient')) : route('billings.index') }}"
                   id="billing-button"
                   class="custom-button"
                   style="background-color: #28a745; color: white; margin: 1px;padding: 10px 20px; text-decoration: none; border-radius: 5px; font-size: 14px; text-align: center;">
                   Billing
                </a>
                     <a href="{{ session()->has('patient') ? route('prescriptions.view', session('patient')) : route('prescriptions.index') }}"
                   id="billing-button"
                   class="custom-button"
                   style="background-color: #007bff; color: white; margin: 1px;padding: 10px 20px; text-decoration: none; border-radius: 5px; font-size: 14px; text-align: center;">
                  Prescription
                </a>
                    <a href="{{ session()->has('patient') ? route('laboratory_requests.view', session('patient')) : route('laboratory_requests.index') }}"
                   id="billing-button"
                   class="custom-button"
                   style="background-color: 295F98; color: white; margin: 1px;padding: 10px 8px; text-decoration: none; border-radius: 5px; font-size: 14px; text-align: center;">
               Lab Request
                </a>
                    <a href="{{ session()->has('patient') ? route('laboratory_records.view', session('patient')) : route('laboratory_records.index') }}"
                   id="billing-button"
                   class="custom-button"
                   style="background-color: 295F98; color: white; margin: 1px;padding: 10px 8px; text-decoration: none; border-radius: 5px; font-size: 14px; text-align: center;">
                Lab Record
                </a>
             
                  <a href=""
                   id="close-button"
                   class="custom-button"
                   style="background-color: #EE4E4E; color: white; margin: 1px; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-size: 14px; text-align: center;">
                   Close
                </a>
            </div>
        `,
    }).then(() => {
        // Optionally handle any additional logic after the Swal dialog
        setTimeout(() => {
            const footer = document.querySelector('#swal2-footer');
            if (footer) {
                footer.addEventListener('click', (event) => {
                    const target = event.target;
                    if (target.id === 'close-button') {
                        // Redirect to the specified route
                    
                    }
                    // Optionally handle other button clicks if needed
                });
            }
        }, 100); // Ensure SweetAlert2 is fully rendered
    });
</script>
@endif

@endsection
