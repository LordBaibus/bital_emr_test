



<?php $__env->startSection('content'); ?>
<div class="content-header p-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="m-0 p-0 font-weight-bold"><i class="fas fa-users px-2"></i><?php echo e(__('Patient Information')); ?></h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item">
                        <a href="<?php echo e(route('dashboard')); ?>">
                            <?php echo e(__('Dashboard')); ?>

                        </a>
                    </li>
                    <li class="breadcrumb-item <?php echo e(str_contains(Request::path(), 'patients/index') ? 'active' : ''); ?>">
                        <?php echo e(__('Patients')); ?>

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
                        <a href="<?php echo e(route('patients.create')); ?>" class="btn btn-sm btn-dark">
                            <i class="fas fa-plus-circle mx-1"></i>
                            <?php echo e(__('Add New Patient')); ?>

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
                                <?php
                                $uniquePatients = $patients->unique('full_name');
                            ?>
                            
                            <?php $__currentLoopData = $uniquePatients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $patient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td>
                                        <a href="<?php echo e(route('patients.view', $patient)); ?>" class="patient-name text-dark">
                                            <?php echo e(strtoupper($patient->full_name)); ?>

                                        </a>
                                    </td>
                                    <td><?php echo e($patient->birthdate); ?></td>
                                    <td><?php echo e($patient->gender); ?></td>
                                    <td><?php echo e($patient->telephone); ?></td>
                                    <td><?php echo e($patient->mobile); ?></td>
                                    <td class="text-center">
                                        <a href="<?php echo e(route('patients.edit', $patient)); ?>" class="btn btn-success btn-sm" data-toggle="tooltip" data-placement="bottom" data-title="Edit Record">
                                            <i class="fas fa-edit"></i>
                                        </a>
                            
                                        <button onclick="deletePatient(<?php echo e($patient->id); ?>, <?php echo e($patient->checkRelations()); ?>)" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="bottom" data-title="Delete Record">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        <?php echo $__env->make('patients.patient-informations.delete', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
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
<script type="module">
    $(function() {
        $('#patientsList').DataTable({
            autoWidth: false,
            responsive: true,
            order: [],
            columnDefs: [{ orderable: false, targets: 5,}],
            drawCallback: function(settings){
                if($('#patientsList_filter input').val().length > 0) //this is generated by datatable
                {
                    $('#patientsList tbody tr').show();
                    $('#patientsList_info').show();
                    $('#patientsList_paginate').show();
                } else {
                    $('#patientsList tbody tr').hide();
                    $('#patientsList_info').hide();
                    $('#patientsList_paginate').hide();
                }
            }
        })

        $('#patientsList_filter input').addClass('border border-dark')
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

<?php if(session('status') === 'saved'): ?>
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'New patient information has been saved!'
        })
    })
</script>
<?php elseif(session('status') === 'updated'): ?>
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Patient information has been updated!'
        })
    })
</script>
<?php elseif(session('status') === 'deleted'): ?>
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Patient information has been deleted!'
        })
    })
</script>
<?php endif; ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\PC\Desktop\project\alphamed-emr\resources\views/patients/patient-informations/index.blade.php ENDPATH**/ ?>