

<?php $__env->startSection('content'); ?>
<div class="content-header p-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="m-0 p-0 font-weight-bold"><i class="fas fa-calendar-check px-2"></i><?php echo e(__('Out-Patient Appointments')); ?></h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item">
                        <a href="<?php echo e(route('dashboard')); ?>">
                            <?php echo e(__('Dashboard')); ?>

                        </a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="<?php echo e(route('patients.index')); ?>">
                            <?php echo e(__('Patients')); ?>

                        </a>
                    </li>
                    <li class="breadcrumb-item <?php echo e(str_contains(Request::path(), 'appointments/out-patients') ? 'active' : ''); ?>">
                        <?php echo e(__('Out-Patient Appointments')); ?>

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
                        <span class="font-weight-bold">Out-Patient Appointment List</span>
                    </div>
                    <div class="card-body ">
                        <table id="recordList" class="table table-sm table-responsive-md table-responsive-sm table-striped table-bordered nowrap">
                            <thead class="table-dark">
                                <tr>
                                    <th>Patient Name</th>
                                    <th>Appointment Date</th>
                                    <th>Out-Patient Clinic</th>
                                    <th>Appointment Time</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $outPatientAppointments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td>
                                            <?php echo e($record->patient?->full_name); ?>

                                            
                                        </td>
                                        
                                        <td><?php echo e($record->appointment_date?->format('m/d/Y')); ?></td>
                                        <td><?php echo e($record->clinic); ?></td>
                                        <td><?php echo e($record->appointment_time); ?></td>
                                        <td class="text-center">
                                            <button data-toggle="tooltip" data-placement="bottom" data-title="View Record" type="button" class="btn btn-primary btn-sm" 
                                            onclick="<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view', $record)): ?> viewAppointmentModal(<?php echo e($record->id); ?>) <?php else: ?> noAccess() <?php endif; ?>">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view', $record)): ?> <?php echo $__env->make('patients.appointments.view', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?> <?php endif; ?>

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Edit Record" type="button" class="btn btn-success btn-sm" 
                                            onclick="<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $record)): ?> editAppointmentModal(<?php echo e($record->id); ?>) <?php else: ?> noAccess() <?php endif; ?>">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $record)): ?> <?php echo $__env->make('patients.appointments.edit', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?> <?php endif; ?>

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Delete Record" type="button" class="btn btn-danger btn-sm" 
                                            onclick="<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete', $record)): ?> deleteAppointmentModal(<?php echo e($record->id); ?>) <?php else: ?> noAccess() <?php endif; ?>">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete', $record)): ?> <?php echo $__env->make('patients.appointments.delete', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?> <?php endif; ?>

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
        $('#recordList').DataTable({
            autoWidth: false,
            responsive: true,
            language: {
                search: 'Search by Date:'
            },
            order: [],
            columnDefs: [{ orderable: false, targets: -1,}]
        })
        
        $('#recordList_filter input').addClass('border border-dark')
        $('#recordList_filter input').attr('placeholder', 'MM/DD/YYYY')
        $('#recordList_filter input').datepicker({
            onSelect: function() {
                $('#recordList_filter input').trigger('input')
            }
        })
    })
</script>

<script>
    function sendUpdateAppointment(recordId) {
        const updateAppointmentForm = $(`#edit-appointment-form-${recordId}`)

        updateAppointmentForm.validate({
            errorPlacement: $.noop
        })
        
        if(updateAppointmentForm.valid()) {
            updateAppointmentForm.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }

    function viewAppointmentModal(recordId) {
        $(`#view-appointment-modal-${recordId}`).modal('show')
    }

    function editAppointmentModal(recordId) {
        $(`#edit-appointment-modal-${recordId}`).modal('show')
    }

    function deleteAppointmentModal(recordId) {
        Swal.fire({
            title: 'Delete Record?',
            icon: 'warning',
            text: 'Are you sure you want to delete this appointment record?',
            allowOutsideClick: false,
            showConfirmButton: true,
            confirmButtonText: 'Delete',
            confirmButtonColor: '#dc3545',
            showCancelButton: true,
            focusCancel: true,
        }).then(result => {
            if(result.isConfirmed) {
                $(`#delete-appointment-form-${recordId}`).submit()
            }
        })
    }
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\PC\Desktop\project\bital_emr\resources\views/patients/appointments/out-patients/index.blade.php ENDPATH**/ ?>