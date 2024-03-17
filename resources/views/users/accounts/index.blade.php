@extends('layouts.main')

@can('viewAny', \App\Models\User::class)

@section('content')
<div class="content-header p-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="m-0 p-0 font-weight-bold"><i class="fas fa-user px-2"></i>{{ __('User Accounts') }}</h3>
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
                    <li class="breadcrumb-item {{ str_contains(Request::path(), 'users/accounts') ? 'active' : ''}}">
                        {{ __('User Accounts') }}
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
                        <button class="btn btn-sm btn-dark" @if(auth()->user()->can('create', \App\Models\User::class)) data-toggle="modal" data-target="#new-user-account" @else onclick="noAccess()" @endif>
                            <i class="fas fa-plus-circle mx-1"></i>
                            {{ __('Add New Account') }}
                        </button>
                        @include('users.accounts.create')
                    </div>
                    <div class="card-body">
                        <table id="usersList" class="table table-sm table-responsive-md table-responsive-sm table-striped table-bordered nowrap">
                            <thead class="table-dark">
                                <tr>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $user)
                                    <tr>
                                        <td>{{ $user->username }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td class="text-center">
                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Edit Record" type="button" class="btn btn-success btn-sm" 
                                            onclick="@if(auth()->user()->can('update', $user)) editUserModal({{$user->id}}, '{{$user->role->name}}', '{{$user->username}}') @else noAccess() @endif">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            @include('users.accounts.edit')

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Delete Record" type="button" class="btn btn-danger btn-sm" 
                                            onclick="@if(auth()->user()->can('delete', $user)) deleteUserModal('{{$user->username}}', {{$user->id}}, '{{$user->role->name}}') @else noAccess() @endif">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            @include('users.accounts.delete')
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

@if($errors->has('store'))
<script type="module">
    $(function() {
        $('#new-user-account').modal('show')
        
        const Toast = Swal.mixin({
            toast: true,
            position: "top-end",
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.onmouseenter = Swal.stopTimer;
                toast.onmouseleave = Swal.resumeTimer;
            }
        });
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
        $(`#edit-user-account-${userId}`).modal('show')
        
        const Toast = Swal.mixin({
            toast: true,
            position: "top-end",
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.onmouseenter = Swal.stopTimer;
                toast.onmouseleave = Swal.resumeTimer;
            }
        });
        Toast.fire({
            icon: "error",
            title: "Update all invalid inputs!"
        })
    })
</script>
@endif

<script type="module">
    $(function() {
        let table = new DataTable('#usersList', {
            lengthChange: false,
            autoWidth: true,
            responsive: true,
            ordering: false,
            columnDefs: [{ orderable: false, targets: 2,}]
        })
    })
</script>

<script>
    function saveNewUser() {
        $('#new-user-account-form').submit()
    }
</script>


<script>
    let idToReference = null;
    document.querySelector('#avatar').onchange = evnt => {
        const imgCont = document.querySelector('#avatar-preview');
        const icons = document.querySelector('#user-img-icon');
        const [file] = document.querySelector('#avatar').files 
        if (file) {
            imgCont.src = URL.createObjectURL(file)
            imgCont.style.display = 'block'
            icons.style.display = 'none'
        }
    }

    function uploadEditImage(userId) {
        document.querySelector(`#edit-avatar-${userId}`).click()
        //document.querySelector(`#edit-avatar-${userId}`).value = ''
        idToReference = userId
    }

    function userUser(idToReference) {
        const imgCont = document.querySelector(`#edit-avatar-preview-${idToReference}`);
        const icons = document.querySelector(`#edit-user-img-icon-${idToReference}`);
        const [file] = document.querySelector(`#edit-avatar-${idToReference}`).files 
        if (file) {
            imgCont.src = URL.createObjectURL(file)
            imgCont.style.display = 'block'
            icons.style.display = 'none'
        }
    }

    function noAccess() {
        Swal.fire({
            title: 'Error!',
            icon: 'error',
            text: 'You do not have permission to perform this action!',
            showConfirmButton: true,
            confirmButtonColor: '#ad3029',
            timer: 5000
        })
    }

    function editUserModal(userId, userRole, username) {
        const Toast = Swal.mixin({
            toast: true,
            position: "top-end",
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.onmouseenter = Swal.stopTimer;
                toast.onmouseleave = Swal.resumeTimer;
            }
        })

        if(userRole === 'Admin' && username === 'admin') {
            Toast.fire({
                icon: 'error',
                title: 'Main Admin user account cannot be updated!'
            })
        } else {
            $(`#edit-user-account-${userId}`).modal('show')
        }
        
    }

    function editUser(userId) {
        $(`#edit-user-account-form-${userId}`).submit()
    }

    function deleteUserModal(username, userId, userRole) {
        const Toast = Swal.mixin({
            toast: true,
            position: "top-end",
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.onmouseenter = Swal.stopTimer;
                toast.onmouseleave = Swal.resumeTimer;
            }
        })

        if(userRole === 'Admin' && username === 'admin') {
            Toast.fire({
                icon: 'error',
                title: 'Main Admin user account cannot be deleted!'
            })
        } else {
            Swal.fire({
                title: 'Delete User Account?',
                icon: 'warning',
                text: 'Are you sure you want to delete this user account?',
                allowOutsideClick: false,
                showConfirmButton: true,
                confirmButtonText: 'Delete',
                confirmButtonColor: '#dc3545',
                showCancelButton: true,
                focusCancel: true,
            }).then(result => {
                if(result.isConfirmed) {
                    $(`#delete-user-account-form-${userId}`).submit()
                }
            })
        }
    }
    
</script>

@endsection {{-- / scripts section --}}

@else

@section('content')
    @include('exceptions.403')
@endsection()

@endcan