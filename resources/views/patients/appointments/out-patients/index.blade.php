@extends('layouts.main')

@section('content')
<div class="content-header p-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="m-0 p-0 font-weight-bold"><i class="fas fa-calendar-check px-2"></i>{{ __('Out-Patient Appointments') }}</h3>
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
                    <li class="breadcrumb-item {{ str_contains(Request::path(), 'appointments/out-patients') ? 'active' : ''}}">
                        {{ __('Out-Patient Appointments') }}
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
                        <span class="font-weight-bold">Out-Patient Appointment List</span>
                    </div>
                    <div class="card-body ">
                        <table id="recordList" class="table table-sm table-responsive-md table-responsive-sm table-striped table-bordered nowrap">
                            <thead class="table-dark">
                                <tr>
                                    <th>Patient Name</th>
                                    <th>Appointment Date</th>
                                    <th>Out-Patient Clinic</th>
                                    <th>Appointment Time</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($outPatientAppointments as $record)
                                    <tr>
                                        <td>
                                            {{ $record->patient?->full_name }}
                                            {{-- <a href="{{ route('patients.view', $patient) }}" class="patient-name text-dark">
                                                {{ $record->patient?->full_name }}
                                            </a> --}}
                                        </td>
                                        
                                        <td>{{ $record->appointment_date?->format('m/d/Y') }}</td>
                                        <td>{{ $record->clinic }}</td>
                                        <td>{{ $record->appointment_time }}</td>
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

<script type="module">
    $(function() {
        $('#recordList').DataTable({
            autoWidth: false,
            responsive: true,
            language: {
                search: 'Search by Date:'
            },
            order: [],
            columnDefs: [{ orderable: false, targets: -1,}]
        })
        
        $('#recordList_filter input').addClass('border border-dark')
        $('#recordList_filter input').attr('placeholder', 'MM/DD/YYYY')
        $('#recordList_filter input').datepicker({
            onSelect: function() {
                $('#recordList_filter input').trigger('input')
            }
        })
    })
</script>

<script>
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
</script>

@endsection