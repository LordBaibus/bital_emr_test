@extends('layouts.main')

@section('content')
<div class="content-header p-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="m-0 p-0 font-weight-bold"><i class="fas fa-calendar-check px-2"></i>{{ __('Appointments') }}</h3>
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
                    <li class="breadcrumb-item {{ str_contains(Request::path(), 'appointments/view') ? 'active' : ''}}">
                        {{ __('Appointments') }}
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
                            @can('create', \App\Models\Patients\Appointment::class) data-toggle="modal" data-target="#new-appointment-modal" @else onclick="noAccess()" @endcan>
                            <i class="fas fa-plus-circle mx-1"></i>
                            {{ __('Add New Record') }}
                        </button>
                        @can('create', \App\Models\Patients\Appointment::class)
                            @include('patients.appointments.create')
                        @endcan
                        <a href="{{ session()->has('patient') ? route('patients.index') : route('appointments.index') }}" class="btn btn-light rounded-circle py-1 float-right">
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
                                    <th>Appointment Number</th>
                                    <th>Appointment For</th>
                                    <th>Appointment Date</th>
                                    <th>Appointment Time</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($appointments as $record)
                                    <tr>
                                        <td>
                                            <i class="fas fa-print mx-2"></i>
                                            {{ $record->appointment_number }}
                                        </td>
                                        <td>{{ $record->appointment_for }}</td>
                                        <td>{{ $record->appointment_date->format('m/d/Y') }}</td>
                                        <td>{{ $record->appointment_for === 'Out-Patient' ? $record->appointment_time : '' }}</td>
                                        <td class="text-center">
                                            <button data-toggle="tooltip" data-placement="bottom" data-title="View Record" type="button" class="btn btn-primary btn-sm" 
                                            onclick="@can('view', $record) viewAppointmentModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            @can('view', $record) @include('patients.appointments.view') @endcan

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Edit Record" type="button" class="btn btn-success btn-sm" 
                                            onclick="@can('update', $record) editAppointmentModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            @can('update', $record) @include('patients.appointments.edit') @endcan

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Delete Record" type="button" class="btn btn-danger btn-sm" 
                                            onclick="@can('delete', $record) deleteAppointmentModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            @can('delete', $record) @include('patients.appointments.delete') @endcan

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
            text: 'New appointment record has been saved!'
        })
    })
</script>
@elseif (session('status') === 'updated')
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Appointment record has been updated!'
        })
    })
</script>
@elseif (session('status') === 'deleted')
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Appointment record has been deleted!'
        })
    })
</script>
@endif

@if($errors->has('store'))
<script type="module">
    $(function() {
        $('#new-appointment-modal').modal('show')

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
        $(`#edit-appointment-modal-${userId}`).modal('show')
        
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
            columnDefs: [{ orderable: false, targets: -1,}]
        })

        $('#appointment_for').on('change', function(event) {
            if(event.target.value === 'In-Patient') {
                $('#time-fieldset').css('display', 'none')
            } else {
                $('#time-fieldset').css('display', 'block')
            }
        })
    })
</script>
<script>
    function sendNewAppointment() {
        const newAppointmentForm = $('#new-appointment-form')

        newAppointmentForm.validate({
            errorPlacement: $.noop
        })
        
        if(newAppointmentForm.valid()) {
            newAppointmentForm.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }

    function sendUpdateAppointment(recordId) {
        const updateAppointmentForm = $(`#edit-appointment-form-${recordId}`)

        updateAppointmentForm.validate({
            errorPlacement: $.noop
        })
        
        if(updateAppointmentForm.valid()) {
            updateAppointmentForm.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }

    function viewAppointmentModal(recordId) {
        $(`#view-appointment-modal-${recordId}`).modal('show')
    }

    function editAppointmentModal(recordId) {
        $(`#edit-appointment-modal-${recordId}`).modal('show')
    }

    function deleteAppointmentModal(recordId) {
        Swal.fire({
            title: 'Delete Record?',
            icon: 'warning',
            text: 'Are you sure you want to delete this appointment record?',
            allowOutsideClick: false,
            showConfirmButton: true,
            confirmButtonText: 'Delete',
            confirmButtonColor: '#dc3545',
            showCancelButton: true,
            focusCancel: true,
        }).then(result => {
            if(result.isConfirmed) {
                $(`#delete-appointment-form-${recordId}`).submit()
            }
        })
    }

    function appointmentForSelect(select, selectId) {
        if(select.value === 'In-Patient') {
            $(`#time-fieldset-${selectId}`).css('display', 'none')
        } else {
            $(`#time-fieldset-${selectId}`).css('display', 'block')
        }
    }
</script>
@endsection
