@extends('layouts.main')



@section('content')
<div class="content-header p-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="m-0 p-0 font-weight-bold"><i class="fas fa-users px-2"></i>{{ __('Patient General Information') }}</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">
                            {{ __('Dashboard') }}
                        </a>
                    </li>
                    <li class="breadcrumb-item {{ str_contains(Request::path(), 'patients/index') ? 'active' : ''}}">
                        {{ __('Patients') }}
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
                        <a href="{{ route('patients.create') }}" class="btn btn-sm btn-dark">
                            <i class="fas fa-plus-circle mx-1"></i>
                            {{ __('Add New Patient') }}
                        </a>
                    </div>
                    <div class="card-body">
                        <table id="patientsList" class="table table-sm table-responsive-sm table-striped table-bordered nowrap">
                            <thead class="table-dark">
                                <tr>
                                    <th>Fullname</th>
                                    <th>Birthdate</th>
                                    <th>Sex</th>
                                    <th>Telephone</th>
                                    <th>Mobile</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody class="table-sm">
                                @foreach($patients as $patient)
                                    <tr>
                                        <td>
                                            <a href="{{ route('patients.select', $patient) }}" class="patient-name text-dark">
                                                {{ strtoupper($patient->full_name) }}
                                            </a>
                                        </td>
                                        <td>{{ $patient->birthdate }}</td>
                                        <td>{{ $patient->gender }}</td>
                                        <td>{{ $patient->telephone }}</td>
                                        <td>{{ $patient->mobile }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('patients.edit', $patient) }}" class="btn btn-success btn-sm" data-toggle="tooltip" data-placement="bottom" data-title="Edit Record">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <button onclick="deletePatient({{$patient->id}}, {{$patient->checkRelations()}})" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="bottom" data-title="Delete Record">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            @include('patients.patient-informations.delete')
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
@endsection {{-- / content section --}}


@section('scripts')
<script type="module">
    $(function() {
        $('#patientsList').DataTable({
            autoWidth: false,
            responsive: true,
            order: [],
            columnDefs: [{ orderable: false, targets: 5,}]
        })
    })
</script>

<script>
    function deletePatient(patientId, relation) {
        if(!relation) {
            Swal.fire({
                title: 'Delete Patient?',
                icon: 'warning',
                text: 'Are you sure you want to delete this patient ?',
                showConfirmButton: true,
                confirmButtonColor: '#dc3545',
                confirmButtonText: 'Delete',
                showCancelButton: true,
                cancelButtonText: 'Cancel',
                focusCancel: true,
                allowOutsideClick: false,
            }).then((result) => {
                if(result.isConfirmed) {
                    $(`#delete-patient-form-${patientId}`).submit()
                }
            })
        } else {
            Swal.fire({
                title: 'Error!',
                text: 'This record cannot be deleted as it is linked to other records. Please remove the associations before attempting to delete.',
                icon: 'error',
                timer: 10000
            })
        }
    }
</script>

@if (session('status') === 'saved')
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'New patient information has been saved!'
        })
    })
</script>
@elseif (session('status') === 'updated')
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Patient information has been updated!'
        })
    })
</script>
@elseif (session('status') === 'deleted')
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Patient information has been deleted!'
        })
    })
</script>
@endif

@endsection