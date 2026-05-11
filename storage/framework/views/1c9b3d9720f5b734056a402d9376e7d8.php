<?php $__env->startSection('content'); ?>
<div class="content-header p-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="m-0 p-0 font-weight-bold"><i class="fas fa-user px-2"></i><?php echo e(__('User Accounts')); ?></h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item">
                        <a href="<?php echo e(route('dashboard')); ?>">
                            <?php echo e(__('Dashboard')); ?>

                        </a>
                    </li>
                    <li class="breadcrumb-item">
                        <?php echo e(__('Users')); ?>

                    </li>
                    <li class="breadcrumb-item <?php echo e(str_contains(Request::path(), 'users/accounts') ? 'active' : ''); ?>">
                        <?php echo e(__('User Accounts')); ?>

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
                        <button class="btn btn-sm btn-dark" <?php if(auth()->user()->can('create', \App\Models\User::class)): ?> data-toggle="modal" data-target="#new-user-account" <?php else: ?> onclick="noAccess()" <?php endif; ?>>
                            <i class="fas fa-plus-circle mx-1"></i>
                            <?php echo e(__('Add New Account')); ?>

                        </button>
                        <?php echo $__env->make('users.accounts.create', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    </div>
                    <div class="card-body">
                        <table id="usersList" class="table table-sm table-responsive-md table-responsive-sm table-striped table-bordered nowrap">
                            <thead class="table-dark">
                                <tr>
                                    <th>Username</th>
                                    <th>First Name</th>
                                    <th>Middle Name</th>
                                    <th>Last Name</th>
                                    <th>Credentials</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><?php echo e($user->username); ?></td>
                                        <td><?php echo e($user->userDetail->first_name); ?></td>
                                        <td><?php echo e($user->userDetail->middle_name); ?></td>
                                        <td><?php echo e($user->userDetail->last_name); ?></td>
                                        <td><?php echo e($user->role->name); ?></td>
                                        <td class="text-center">
                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Edit Record" type="button" class="btn btn-success btn-sm" 
                                            onclick="<?php if(auth()->user()->can('update', $user)): ?> editUserModal(<?php echo e($user->id); ?>, '<?php echo e($user->role->name); ?>', '<?php echo e($user->username); ?>') <?php else: ?> noAccess() <?php endif; ?>">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <?php echo $__env->make('users.accounts.edit', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Delete Record" type="button" class="btn btn-danger btn-sm" 
                                            onclick="<?php if(auth()->user()->can('delete', $user)): ?> deleteUserModal('<?php echo e($user->username); ?>', <?php echo e($user->id); ?>, '<?php echo e($user->role->name); ?>') <?php else: ?> noAccess() <?php endif; ?>">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            <?php echo $__env->make('users.accounts.delete', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?> 

<?php $__env->startSection('scripts'); ?>

<?php if(session('status') === 'saved'): ?>
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'New user account has been saved!'
        })
    })
</script>
<?php elseif(session('status') === 'updated'): ?>
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'User account has been updated!'
        })
    })
</script>
<?php elseif(session('status') === 'deleted'): ?>
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'User account has been deleted!'
        })
    })
</script>
<?php endif; ?>


<?php if($errors->has('store')): ?>
<script type="module">
    $(function() {
        $('#new-user-account').modal('show')

        Toast.fire({
            icon: "error",
            title: "Update all invalid inputs!"
        })
    })
</script>

<?php elseif($errors->has('update')): ?>
<script type="module">
    $(function() {
        const userId = <?php echo e($errors->first('update')); ?>

        $(`#edit-user-account-${userId}`).modal('show')
        
        Toast.fire({
            icon: "error",
            title: "Update all invalid inputs!"
        })
    })
</script>
<?php endif; ?>

<script type="module">
    $(function() {
        $('#usersList').DataTable({
            lengthChange: false,
            autoWidth: true,
            responsive: true,
            ordering: false,
            columnDefs: [{ orderable: false, targets: 2,}]
        })

        $('#usersList_filter input').addClass('border border-dark')
    })
</script>

<script>
    function saveNewUser() {
        $('#new-user-account-form').submit()
    }
</script>


<script>
    // let idToReference = null;
    // document.querySelector('#avatar').onchange = evnt => {
    //     const imgCont = document.querySelector('#avatar-preview');
    //     const icons = document.querySelector('#user-img-icon');
    //     const [file] = document.querySelector('#avatar').files 
    //     if (file) {
    //         imgCont.src = URL.createObjectURL(file)
    //         imgCont.style.display = 'block'
    //         icons.style.display = 'none'
    //     }
    // }

    // function uploadEditImage(userId) {
    //     document.querySelector(`#edit-avatar-${userId}`).click()
    //     idToReference = userId
    // }

    // function userUser(idToReference) {
    //     const imgCont = document.querySelector(`#edit-avatar-preview-${idToReference}`);
    //     const icons = document.querySelector(`#edit-user-img-icon-${idToReference}`);
    //     const [file] = document.querySelector(`#edit-avatar-${idToReference}`).files 
    //     if (file) {
    //         imgCont.src = URL.createObjectURL(file)
    //         imgCont.style.display = 'block'
    //         icons.style.display = 'none'
    //     }
    // }

    function editUserModal(userId, userRole, username) {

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

<?php $__env->stopSection(); ?> 

<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\PC\Desktop\project\alphamed-emr\resources\views/users/accounts/index.blade.php ENDPATH**/ ?>