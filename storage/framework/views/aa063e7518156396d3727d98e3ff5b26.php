<?php $__env->startSection('content'); ?>
<div class="content-header p-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="m-0 p-0 font-weight-bold">  <i class="nav-icon fas fa-syringe"></i> <!-- Syringe Icon --><?php echo e(__('Remark Medications')); ?></h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item">
                        <a href="<?php echo e(route('dashboard')); ?>">
                            <?php echo e(__('Dashboard')); ?>

                        </a>
                    </li>
                    <li class="breadcrumb-item">
                        <?php echo e(__('References')); ?>

                    </li>
                    <li class="breadcrumb-item <?php echo e(str_contains(Request::path(), 'remarksmedication') ? 'active' : ''); ?>">
                        <?php echo e(__('Remark Medications')); ?>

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
                        <button class="btn btn-sm btn-dark" <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', \App\Models\References\Remarksmedication::class)): ?> data-toggle="modal" data-target="#new-remarks-modal" <?php else: ?> onclick="noAccess()" <?php endif; ?>>
                            <i class="fas fa-plus-circle mx-1"></i>
                            <?php echo e(__('Add New Remark Medication')); ?>

                        </button>
                        <?php echo $__env->make('references.remarkmedication.create', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    </div>
                    <div class="card-body">
                        <table id="groupList" class="table table-sm table-responsive-md table-responsive-sm table-striped table-bordered nowrap">
                            <thead class="table-dark">
                                <tr>
                                    <th>Remark Medication Name</th>
                                   <th>Description</th>
                                     
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $remarksmedication; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td>
                                            <i class="fas fa-print mx-2"></i>
                                          <?php
                                                // Check if the name is a JSON string
                                                $name = json_decode($record->name, true);
                                                // If it's an array, take the first element; otherwise, use it as is
                                                echo is_array($name) ? $name[0] : $record->name;
                                            ?>
                                        </td>
                                       <td><?php echo e($record->description); ?></td>
                                         
                                        <td class="text-center">
                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Edit Record" type="button" class="btn btn-success btn-sm" 
                                            onclick="<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $record)): ?> editRemarksmedicationModal(<?php echo e($record->id); ?>) <?php else: ?> noAccess() <?php endif; ?>">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <?php echo $__env->make('references.remarkmedication.edit', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Delete Record" type="button" class="btn btn-danger btn-sm" 
                                            onclick="<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete', $record)): ?> deleteRemarksmedicationModal(<?php echo e($record->id); ?>) <?php else: ?> noAccess() <?php endif; ?>">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            <?php echo $__env->make('references.remarkmedication.delete', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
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
            text: 'New Remarks record has been saved!'
        })
    })
</script>
<?php elseif(session('status') === 'updated'): ?>
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Remarks record has been updated!'
        })
    })
</script>
<?php elseif(session('status') === 'deleted'): ?>
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Remarks record has been deleted!'
        })
    })
</script>
<?php endif; ?>


<?php if($errors->has('store')): ?>
<script type="module">
    $(function() {
        $('#new-remarks-modal').modal('show')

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

        $(`#edit-remarksmedication-modal-${userId}`).modal('show')
        
        Toast.fire({
            icon: "error",
            title: "Update all invalid inputs!"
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
            order: [],
            columnDefs: [{ orderable: false, targets: 1,}]
        })

        $('#groupList_filter input').addClass('border border-dark')

        const FORMATTER = new Intl.NumberFormat('fil-PH', {
            style: 'currency',
            currency: 'PHP',
        });

        const AMOUNTS = document.querySelectorAll('.remarks-amount')

        AMOUNTS.forEach(element => {
            element.innerText = FORMATTER.format(element.innerText)
        });
    })
</script>

<script>
    function sendNewRemarksmedication() {
        const newRemarksmedicationForm = $('#new-remarksmedication-form')

        newRemarksmedicationForm.validate({
            errorPlacement: $.noop
        })
        
        if(newRemarksmedicationForm.valid()) {
            newRemarksmedicationForm.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }

    function sendUpdateRemarksmedication(recordId) {
        const editRemarksmedicationForm = $(`#edit-remarksmedication-form-${recordId}`)

        editRemarksmedicationForm.validate({
            errorPlacement: $.noop
        })
        
        if(editRemarksmedicationForm.valid()) {
            editRemarksmedicationForm.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }

    function editRemarksmedicationModal(recordId) {
        $(`#edit-remarksmedication-modal-${recordId}`).modal('show')
    }

    function deleteRemarksmedicationModal(recordId) {
        Swal.fire({
            title: 'Delete Record?',
            icon: 'warning',
            text: 'Are you sure you want to delete this remarks record?',
            allowOutsideClick: false,
            showConfirmButton: true,
            confirmButtonText: 'Delete',
            confirmButtonColor: '#dc3545',
            showCancelButton: true,
            focusCancel: true,
        }).then(result => {
            if(result.isConfirmed) {
                $(`#delete-remarksmedication-form-${recordId}`).submit()
            }
        })
    }
</script>
    
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\PC\Desktop\project\alphamed-emr\resources\views/references/remarkmedication/index.blade.php ENDPATH**/ ?>