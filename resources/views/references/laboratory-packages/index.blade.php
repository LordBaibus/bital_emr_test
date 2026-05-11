@extends('layouts.main')

@section('content')
<div class="content-header p-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="m-0 p-0 font-weight-bold"><i class="fas fa-vial"></i>{{ __('Laboratory Packages') }}</h3>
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
                    <li class="breadcrumb-item {{ str_contains(Request::path(), 'laboratory-packages') ? 'active' : ''}}">
                        {{ __('Laboratory Packages') }}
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
                        <button class="btn btn-sm btn-dark" @can('create', \App\Models\References\Laboratory::class) data-toggle="modal" data-target="#new-laboratory-packages-modal" @else onclick="noAccess()" @endcan>
                            <i class="fas fa-plus-circle mx-1"></i>
                            {{ __('Add New Laboratory Packages') }}
                        </button>
                        @include('references.laboratory-packages.create')
                    </div>
                    <div class="card-body">
                        <table id="groupList" class="table table-sm table-responsive-md table-responsive-sm table-striped table-bordered nowrap">
                            <thead class="table-dark">
                                <tr>
                                    <th>Laboratory Packages Name</th>
                                    <th>Description</th>
                                    <th>Package</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($laboratory as $record)
                                    <tr>
                                        <td>
                                            <i class="fas fa-print mx-2"></i>
                                            {{ $record->name }}
                                        </td>
                                        <td>{{ $record->description }}</td>
                                        <td style=" text-transform: uppercase; ">Package {{ $record->status }}</td>
                                       
                                        <td class="text-center">
                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Edit Record" type="button" class="btn btn-success btn-sm" 
                                            onclick="@can('update', $record) editLaboratoryModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            @include('references.laboratory-packages.edit')

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Delete Record" type="button" class="btn btn-danger btn-sm" 
                                            onclick="@can('delete', $record) deleteLaboratoryModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            @include('references.laboratory-packages.delete')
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
            text: 'New Laboratory Packages record has been saved!'
        })
    })
</script>
@elseif (session('status') === 'updated')
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Laboratory Packages record has been updated!'
        })
    })
</script>
@elseif (session('status') === 'deleted')
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Laboratory Packages record has been deleted!'
        })
    })
</script>
@endif


@if($errors->has('store'))
<script type="module">
    $(function() {
        $('#new-laboratory-packages-modal').modal('show')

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
        $(`#edit-laboratory-packages-modal-${userId}`).modal('show')
        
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

        $('#groupList_filter input').addClass('border border-dark')

        const FORMATTER = new Intl.NumberFormat('fil-PH', {
            style: 'currency',
            currency: 'PHP',
        });

        const AMOUNTS = document.querySelectorAll('.service-amount')

        AMOUNTS.forEach(element => {
            element.innerText = FORMATTER.format(element.innerText)
        });
    })
</script>

<script>
    function sendNewLaboratory() {
        const newLaboratoryForm = $('#new-laboratory-packages-form')

        newLaboratoryForm.validate({
            errorPlacement: $.noop
        })
        
        if(newLaboratoryForm.valid()) {
            newLaboratoryForm.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }

    function sendUpdateLaboratory(recordId) {
        const editLaboratoryForm = $(`#edit-laboratory-packages-form-${recordId}`)

        editLaboratoryForm.validate({
            editLaboratoryForm: $.noop
        })
        
        if(editLaboratoryForm.valid()) {
            editLaboratoryForm.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }

    function editLaboratoryModal(recordId) {
        $(`#edit-laboratory-packages-modal-${recordId}`).modal('show')
    }

    function deleteLaboratoryModal(recordId) {
        Swal.fire({
            title: 'Delete Record?',
            icon: 'warning',
            text: 'Are you sure you want to delete this Laboratory Packages record?',
            allowOutsideClick: false,
            showConfirmButton: true,
            confirmButtonText: 'Delete',
            confirmButtonColor: '#dc3545',
            showCancelButton: true,
            focusCancel: true,
        }).then(result => {
            if(result.isConfirmed) {
                $(`#delete-laboratory-packages-form-${recordId}`).submit()
            }
        })
    }
</script>
    
@endsection