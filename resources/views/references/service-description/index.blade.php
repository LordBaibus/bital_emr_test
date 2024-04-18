@extends('layouts.main')

@section('content')
<div class="content-header p-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="m-0 p-0 font-weight-bold"><i class="fas fa-file px-2"></i>{{ __('Services Description') }}</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">
                            {{ __('Dashboard') }}
                        </a>
                    </li>
                    <li class="breadcrumb-item">
                        {{ __('References') }}
                    </li>
                    <li class="breadcrumb-item {{ str_contains(Request::path(), 'service-descriptions') ? 'active' : ''}}">
                        {{ __('Services Description') }}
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
                        <button class="btn btn-sm btn-dark" @can('create', \App\Models\ServiceDescription::class) data-toggle="modal" data-target="#new-service-description-modal" @else onclick="noAccess()" @endcan>
                            <i class="fas fa-plus-circle mx-1"></i>
                            {{ __('Add New Description') }}
                        </button>
                        @include('references.service-description.create')
                    </div>
                    <div class="card-body">
                        <table id="groupList" class="table table-sm table-responsive-md table-responsive-sm table-striped table-bordered nowrap">
                            <thead class="table-dark">
                                <tr>
                                    <th>Service Description</th>
                                    <th>Remarks</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($serviceDescriptions as $record)
                                    <tr>
                                        <td>
                                            <i class="fas fa-print mx-2"></i>
                                            {{ $record->description }}
                                        </td>
                                        <td>{{ $record->remarks }}</td>
                                        <td class="text-center">
                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Edit Record" type="button" class="btn btn-success btn-sm" 
                                            onclick="@can('update', $record) editServiceDescriptionModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            @include('references.service-description.edit')

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Delete Record" type="button" class="btn btn-danger btn-sm" 
                                            onclick="@can('delete', $record) deleteServiceDescriptionModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            @include('references.service-description.delete')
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

@if($errors->has('store'))
<script type="module">
    $(function() {
        $('#new-service-description-modal').modal('show')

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
        $(`#edit-service-description-modal-${userId}`).modal('show')
        
        Toast.fire({
            icon: "error",
            title: "Update all invalid inputs!"
        })
    })
</script>
@endif

<script type="module">
    $(function() {
        $('#groupList').DataTable({
            lengthChange: false,
            autoWidth: true,
            responsive: true,
            order: [],
            columnDefs: [{ orderable: false, targets: 2,}]
        })
    })
</script>
<script>
    function saveNewServiceDescription() {
        const newServiceDescriptionForm = $('#new-service-description-form')

        newServiceDescriptionForm.validate({
            errorPlacement: $.noop
        })
        
        if(newServiceDescriptionForm.valid()) {
            newServiceDescriptionForm.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }

    function saveUpdateServiceDescription(recordId) {
        const editServiceDescriptionForm = $(`#edit-service-description-form-${recordId}`)

        editServiceDescriptionForm.validate({
            errorPlacement: $.noop
        })
        
        if(editServiceDescriptionForm.valid()) {
            editServiceDescriptionForm.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }

    function editServiceDescriptionModal(recordId) {
        $(`#edit-service-description-modal-${recordId}`).modal('show')
    }

    function deleteServiceDescriptionModal(recordId) {
        Swal.fire({
            title: 'Delete Record?',
            icon: 'warning',
            text: 'Are you sure you want to delete this service description record?',
            allowOutsideClick: false,
            showConfirmButton: true,
            confirmButtonText: 'Delete',
            confirmButtonColor: '#dc3545',
            showCancelButton: true,
            focusCancel: true,
        }).then(result => {
            if(result.isConfirmed) {
                $(`#delete-service-description-form-${recordId}`).submit()
            }
        })
    }
</script>
@endsection