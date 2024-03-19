@extends('layouts.main')

@section('content')
<div class="content-header p-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="m-0 p-0 font-weight-bold"><i class="fas fa-users px-2"></i>{{ __('User Groups') }}</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">
                            {{ __('Dashboard') }}
                        </a>
                    </li>
                    <li class="breadcrumb-item">
                        {{ __('Users') }}
                    </li>
                    <li class="breadcrumb-item {{ str_contains(Request::path(), 'users/groups') ? 'active' : ''}}">
                        {{ __('User Groups') }}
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
                        <button class="btn btn-sm btn-dark" @if(auth()->user()->can('create', \App\Models\Role::class)) data-toggle="modal" data-target="#new-user-group" @else onclick="noAccess()" @endif>
                            <i class="fas fa-plus-circle mx-1"></i>
                            {{ __('Add New Group') }}
                        </button>
                        @include('users.groups.create')
                    </div>
                    <div class="card-body">
                        <table id="groupList" class="table table-sm table-responsive-md table-responsive-sm table-striped table-bordered nowrap">
                            <thead class="table-dark">
                                <tr>
                                    <th>User Group</th>
                                    <th>Description</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($roles as $role)
                                    <tr>
                                        <td>{{ $role->name }}</td>
                                        <td>{{ $role->description }}</td>
                                        <td class="text-center">
                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Edit Record" type="button" class="btn btn-success btn-sm" 
                                            onclick="@can('update', $role) openUpdateModal('{{$role->name}}', {{$role->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            @include('users.groups.edit')

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Delete Record" type="button" class="btn btn-danger btn-sm" 
                                            onclick="@can('delete', $role) openDeleteModal('{{$role->name}}', {{$role->id}}, '{{ $role->users()->exists() ? 'with-data' : 'no-data' }}') @else noAccess() @endcan">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            @include('users.groups.delete')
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
        $('#new-user-group').modal('show')
        const nameMessage = "{{ $errors->first('name') }}"
        const descriptionMessage = "{{ $errors->first('description') }}"
        const permissionMessage = "{{ $errors->first('permission')}}"
        let result = ''

        if(nameMessage) {
            result += nameMessage
        }
        if(descriptionMessage) {
            result += descriptionMessage
        }
        if(permissionMessage) {
            result += permissionMessage
        }
        
        // const Toast = Swal.mixin({
        //     toast: true,
        //     position: "top-end",
        //     showConfirmButton: false,
        //     timer: 3000,
        //     timerProgressBar: true,
        //     didOpen: (toast) => {
        //         toast.onmouseenter = Swal.stopTimer;
        //         toast.onmouseleave = Swal.resumeTimer;
        //     }
        // });
        Toast.fire({
            icon: "error",
            title: result.replaceAll('.', '.\n')
        })
    })
</script>
@elseif($errors->has('update'))
<script type="module">
    $(function() {
        const roleId = {{ $errors->first('update')}}
        $(`#edit-user-group-${roleId}`).modal('show')
        const nameMessage = "{{ $errors->first('name') }}"
        const descriptionMessage = "{{ $errors->first('description') }}"
        const permissionMessage = "{{ $errors->first('permission')}}"
        let result = ''

        if(nameMessage) {
            result += nameMessage
        }
        if(descriptionMessage) {
            result += descriptionMessage
        }
        if(permissionMessage) {
            result += permissionMessage
        }
        
        // const Toast = Swal.mixin({
        //     toast: true,
        //     position: "top-end",
        //     showConfirmButton: false,
        //     timer: 3000,
        //     timerProgressBar: true,
        //     didOpen: (toast) => {
        //         toast.onmouseenter = Swal.stopTimer;
        //         toast.onmouseleave = Swal.resumeTimer;
        //     }
        // });
        Toast.fire({
            icon: "error",
            title: result.replaceAll('.', '.\n')
        })
    })
</script>
@endif

<script type="module">
    $(function() {
        let table = new DataTable('#groupList', {
            lengthChange: false,
            autoWidth: true,
            responsive: true,
            ordering: false,
            columnDefs: [{ orderable: false, targets: 2,}]
        })

        const allInputs = document.querySelectorAll('#new-user-group-form input, textarea, select')

        allInputs.forEach(element => {
            element.required = true  
        })
    })
</script>

<script>
    const allSelectInput = document.querySelectorAll('#new-user-group-form select')

    let allPermissions = []
    let permissions = ['view', 'create', 'edit', 'delete']

    function saveRecord(){
        const newUserGroupForm = $('#new-user-group-form')

        allSelectInput.forEach(element => {
            if(permissions.includes(element.value)) {
                if(!allPermissions.includes(element.id.replace('-select', ''))) {
                    allPermissions.push(
                        element.id.replace('-select', '')
                    )
                }
            }
        })

        document.querySelector('#permissions').value = JSON.stringify(allPermissions)
        
        newUserGroupForm.validate({
            errorPlacement: $.noop
        })

        // const Toast = Swal.mixin({
        //     toast: true,
        //     position: "top-end",
        //     showConfirmButton: false,
        //     timer: 3000,
        //     timerProgressBar: true,
        //     didOpen: (toast) => {
        //         toast.onmouseenter = Swal.stopTimer;
        //         toast.onmouseleave = Swal.resumeTimer;
        //     }
        // })
        
        if(newUserGroupForm.valid()) {
            newUserGroupForm.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }

    }

    function openUpdateModal(roleName, roleId) {
        // const Toast = Swal.mixin({
        //     toast: true,
        //     position: "top-end",
        //     showConfirmButton: false,
        //     timer: 3000,
        //     timerProgressBar: true,
        //     didOpen: (toast) => {
        //         toast.onmouseenter = Swal.stopTimer;
        //         toast.onmouseleave = Swal.resumeTimer;
        //     }
        // })

        if(roleName === 'Admin' && roleId === 2) {
            Toast.fire({
                icon: 'error',
                title: 'Main Admin user group cannot be updated!'
            })
        } else {
            $('#edit-user-group-'+roleId).modal('show')
        }

    }

    function openDeleteModal(roleName, roleId, relation) {
        // const Toast = Swal.mixin({
        //     toast: true,
        //     position: "top-end",
        //     showConfirmButton: false,
        //     timer: 3000,
        //     timerProgressBar: true,
        //     didOpen: (toast) => {
        //         toast.onmouseenter = Swal.stopTimer;
        //         toast.onmouseleave = Swal.resumeTimer;
        //     }
        // })

        if(roleName === 'Admin' && roleId === 2) {
            Toast.fire({
                icon: 'error',
                title: 'Main Admin user group cannot be deleted!'
            })
        } else {
            if(relation === 'with-data') {
                Swal.fire({
                    title: 'Cannot Delete!',
                    icon: 'error',
                    text: 'Cannot delete data! An existing data with this user group is found!',
                    showConfirmButton: true,
                    confirmButtonColor: '#ad3029',
                    timer: 2500
                })
            } else {
                Swal.fire({
                    title: 'Delete User Group?',
                    icon: 'warning',
                    text: 'Are you sure you want to delete this user group?',
                    allowOutsideClick: false,
                    showConfirmButton: true,
                    confirmButtonText: 'Delete',
                    confirmButtonColor: '#dc3545',
                    showCancelButton: true,
                    focusCancel: true,
                }).then(result => {
                    if(result.isConfirmed) {
                        $('#delete-user-group-form-'+roleId).submit()
                    }
                })
            }
        }

    }

    function updateRecord(roleId) {
        let allUpdatedPermission = []
        const allUpdateSelectInput = document.querySelectorAll(`#edit-user-group-form-${roleId} select`)
        const editUserGroupForm = $(`#edit-user-group-form-${roleId}`)

        allUpdateSelectInput.forEach(element => {
            if(permissions.includes(element.value)) {
                if(!allUpdatedPermission.includes(element.id.replace(`-select-edit-${roleId}`, ''))) {
                    allUpdatedPermission.push(
                        element.id.replace(`-select-edit-${roleId}`, '')
                    )
                }
            }
        })

        document.querySelector(`#edit-permissions-${roleId}`).value = JSON.stringify(allUpdatedPermission)
        
        editUserGroupForm.validate({
            errorPlacement: $.noop
        })

        // const Toast = Swal.mixin({
        //     toast: true,
        //     position: "top-end",
        //     showConfirmButton: false,
        //     timer: 3000,
        //     timerProgressBar: true,
        //     didOpen: (toast) => {
        //         toast.onmouseenter = Swal.stopTimer;
        //         toast.onmouseleave = Swal.resumeTimer;
        //     }
        // })
        
        if(editUserGroupForm.valid()) {
            editUserGroupForm.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }
</script>

<script>
    // function noAccess() {
    //     Swal.fire({
    //         title: 'Error!',
    //         icon: 'error',
    //         text: 'You do not have permission to perform this action!',
    //         showConfirmButton: true,
    //         confirmButtonColor: '#ad3029',
    //         timer: 5000
    //     })
    // }
</script>

@endsection