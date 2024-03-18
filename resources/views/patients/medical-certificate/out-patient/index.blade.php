@extends('layouts.main')

@section('content')
<div class="content-header p-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="m-0 p-0 font-weight-bold"><i class="fas fa-file-export px-2"></i>{{ __('Patient Medical Certificate (Out-Patient)') }}</h3>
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
                    <li class="breadcrumb-item {{ str_contains(Request::path(), 'medical-certificate') ? 'active' : ''}}">
                        {{ __('Patient Lists') }}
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
                    <div class="card-header py-2 d-flex align-items-center">
                        <span class="font-weight-bold">Patients List</span>
                        <a href="{{ route('patients.index') }}" class="btn btn-light rounded-circle py-1 ml-auto">
                            <i class="fas fa-times"></i>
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
                            <tbody>
                                @foreach($patients as $patient)
                                    <tr>
                                        <td>{{ strtoupper($patient->first_name . ' ' . $patient->middle_name . ' ' . $patient->last_name) }}</td>
                                        <td>{{ $patient->birthdate->format('m/d/Y') }}</td>
                                        <td>{{ $patient->gender }}</td>
                                        <td>{{ $patient->telephone }}</td>
                                        <td>{{ $patient->mobile }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('medical_certificates.out_patient.view', $patient) }}" class="btn btn-success btn-sm" data-toggle="tooltip" data-placement="bottom" data-title="View Record">
                                                <i class="fas fa-eye"></i>
                                            </a>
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
@endsection