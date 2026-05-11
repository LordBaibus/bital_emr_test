@extends('layouts.main')

@section('content')
<div class="content-header p-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="m-0 p-0 font-weight-bold"><i class="fas fa-comments"></i>{{ __('Medications') }}</h3>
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
                    <li class="breadcrumb-item {{ str_contains(Request::path(), 'medications') ? 'active' : ''}}">
                        {{ __('Medications') }}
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
                        <button class="btn btn-sm btn-dark" @can('create', \App\Models\References\Medications::class) data-toggle="modal" data-target="#new-medications-modal" @else onclick="noAccess()" @endcan>
                            <i class="fas fa-plus-circle mx-1"></i>
                            {{ __('Add New Medications') }}
                        </button>
                        @include('references.medications.create')
                    </div>
                    <div class="card-body">
                        <table id="groupList" class="table table-sm table-responsive-md table-responsive-sm table-striped table-bordered nowrap">
                            <thead class="table-dark">
                                <tr>
                                    <th>Medication Name</th>
                                   <th>Description</th>
                                     {{-- <th>Amount</th> --}}
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($medications->sortBy('name') as $record)
                                    <tr>
                                        <td>
                                            <i class="fas fa-print mx-2"></i>
                                            @php
                                                // Check if the name is a JSON string
                                                $name = json_decode($record->name, true);
                                                // If it's an array, take the first element; otherwise, use it as is
                                                echo is_array($name) ? $name[0] : $record->name;
                                            @endphp
                                        </td>
                                        <td>{{ $record->description }}</td>
                                        <td class="text-center">
                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Edit Record" type="button" class="btn btn-success btn-sm" 
                                            onclick="@can('update', $record) editmedicationsModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            @include('references.medications.edit')
                            
                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Delete Record" type="button" class="btn btn-danger btn-sm" 
                                            onclick="@can('delete', $record) deletemedicationsModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            @include('references.medications.delete')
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
            text: 'New medications record has been saved!'
        })
    })
</script>
@elseif (session('status') === 'updated')
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Medications record has been updated!'
        })
    })
</script>
@elseif (session('status') === 'deleted')
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Medications record has been deleted!'
        })
    })
</script>
@endif


@if($errors->has('store'))
<script type="module">
    $(function() {
        $('#new-medications-modal').modal('show')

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
        $(`#edit-medications-modal-${userId}`).modal('show')
        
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
            columnDefs: [{ orderable: false, targets: 1,}]
        })

        $('#groupList_filter input').addClass('border border-dark')

        const FORMATTER = new Intl.NumberFormat('fil-PH', {
            style: 'currency',
            currency: 'PHP',
        });

        const AMOUNTS = document.querySelectorAll('.medications-amount')

        AMOUNTS.forEach(element => {
            element.innerText = FORMATTER.format(element.innerText)
        });
    })
</script>

<script>
    function sendNewMedications() {
        const newServiceForm = $('#new-medications-form')

        newServiceForm.validate({
            errorPlacement: $.noop
        })
        
        if(newServiceForm.valid()) {
            newServiceForm.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }

    function sendUpdateMedications(recordId) {
        const editServiceForm = $(`#edit-medications-form-${recordId}`)

        editServiceForm.validate({
            errorPlacement: $.noop
        })
        
        if(editServiceForm.valid()) {
            editServiceForm.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }

    function editmedicationsModal(recordId) {
        $(`#edit-medications-modal-${recordId}`).modal('show')
    }

    function deletemedicationsModal(recordId) {
        Swal.fire({
            title: 'Delete Record?',
            icon: 'warning',
            text: 'Are you sure you want to delete this service record?',
            allowOutsideClick: false,
            showConfirmButton: true,
            confirmButtonText: 'Delete',
            confirmButtonColor: '#dc3545',
            showCancelButton: true,
            focusCancel: true,
        }).then(result => {
            if(result.isConfirmed) {
                $(`#delete-medications-form-${recordId}`).submit()
            }
        })
    }
</script>
    
@endsection