<?php $__env->startSection('content'); ?>
<div class="content-header p-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="m-0 p-0 font-weight-bold"><i class="fas fa-users px-2"></i><?php echo e(__('User Credentials')); ?></h3>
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
                    <li class="breadcrumb-item <?php echo e(str_contains(Request::path(), 'users/credentials') ? 'active' : ''); ?>">
                        <?php echo e(__('User Credentials')); ?>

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
                        <button class="btn btn-sm btn-dark" <?php if(auth()->user()->can('create', \App\Models\Role::class)): ?> data-toggle="modal" data-target="#new-user-group" <?php else: ?> onclick="noAccess()" <?php endif; ?>>
                            <i class="fas fa-plus-circle mx-1"></i>
                            <?php echo e(__('Add New Credential')); ?>

                        </button>
                        <?php echo $__env->make('users.credentials.create', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    </div>
                    <div class="card-body">
                        <table id="groupList" class="table table-sm table-responsive-md table-responsive-sm table-striped table-bordered nowrap">
                            <thead class="table-dark">
                                <tr>
                                    <th>User Credential Name</th>
                                    <th>Description</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><?php echo e($role->name); ?></td>
                                        <td><?php echo e($role->description); ?></td>
                                        <td class="text-center">
                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Edit Record" type="button" class="btn btn-success btn-sm" 
                                            onclick="<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $role)): ?> openUpdateModal('<?php echo e($role->name); ?>', <?php echo e($role->id); ?>) <?php else: ?> noAccess() <?php endif; ?>">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <?php echo $__env->make('users.credentials.edit', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Delete Record" type="button" class="btn btn-danger btn-sm" 
                                            onclick="<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete', $role)): ?> openDeleteModal('<?php echo e($role->name); ?>', <?php echo e($role->id); ?>, '<?php echo e($role->users()->exists() ? 'with-data' : 'no-data'); ?>') <?php else: ?> noAccess() <?php endif; ?>">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            <?php echo $__env->make('users.credentials.delete', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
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
            text: 'New user credential has been saved!'
        })
    })
</script>
<?php elseif(session('status') === 'updated'): ?>
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'User credential has been updated!'
        })
    })
</script>
<?php elseif(session('status') === 'deleted'): ?>
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'User credential has been deleted!'
        })
    })
</script>
<?php endif; ?>


<?php if($errors->has('store')): ?>
<script type="module">
    $(function() {
        $('#new-user-group').modal('show')
        const nameMessage = "<?php echo e($errors->first('name')); ?>"
        const descriptionMessage = "<?php echo e($errors->first('description')); ?>"
        const permissionMessage = "<?php echo e($errors->first('permission')); ?>"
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
        
        Toast.fire({
            icon: "error",
            title: result.replaceAll('.', '.\n')
        })
    })
</script>
<?php elseif($errors->has('update')): ?>
<script type="module">
    $(function() {
        const roleId = <?php echo e($errors->first('update')); ?>

        $(`#edit-user-group-${roleId}`).modal('show')
        const nameMessage = "<?php echo e($errors->first('name')); ?>"
        const descriptionMessage = "<?php echo e($errors->first('description')); ?>"
        const permissionMessage = "<?php echo e($errors->first('permission')); ?>"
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
        
        Toast.fire({
            icon: "error",
            title: result.replaceAll('.', '.\n')
        })
    })
</script>
<?php endif; ?>

<script type="module">
    $(function() {
        $('#groupList').DataTable({
            lengthChange: false,
            autoWidth: true,
            responsive: true,
            ordering: false,
            columnDefs: [{ orderable: false, targets: 2,}]
        })

        $('#groupList_filter input').addClass('border border-dark')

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

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\PC\Desktop\project\alphamed-emr\resources\views/users/credentials/index.blade.php ENDPATH**/ ?>