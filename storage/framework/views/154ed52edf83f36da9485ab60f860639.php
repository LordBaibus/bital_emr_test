<div class="modal fade" id="view-appointment-modal-<?php echo e($record->id); ?>" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title"><i class="fas fa-print mx-2"></i><?php echo e($record->appointment_number); ?></h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-sm-2">
                        <span class="font-weight-bold">Name:</span>
                    </div>
                    <div class="col">
                        <span class="border-bottom border-dark text-wrap px-2"> <?php echo e($record->patient?->full_name); ?> </span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-2">
                        <span class="font-weight-bold">Age:</span>
                    </div>
                    <div class="col">
                        <span class="border-bottom border-dark text-wrap px-2"><?php echo e($record->patient?->age); ?></span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-2">
                        <span class="font-weight-bold">Address:</span>
                    </div>
                    <div class="col">
                        <span class="border-bottom border-dark px-2"> <?php echo e($record->patient?->address); ?> </span>
                    </div>
                </div>
                <div class="row my-4 justify-content-center">
                    <h5 class="font-weight-bold"><u>APPOINTMENT</u></h5>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-12">
                        <span class="font-weight-bold">Appointment Date:</span>
                    </div>
                    <div class="col-sm-12">
                        <span class="border-bottom border-dark text-wrap px-2"><?php echo e($record->appointment_date->format('m/d/Y')); ?></span>
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-sm-12">
                        <span class="font-weight-bold">Appointment For:</span>
                    </div>
                    <div class="col-sm-12">
                        <span class="border-bottom border-dark text-wrap px-2"><?php echo e($record->appointment_for); ?></span>
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-sm-12">
                        <span class="font-weight-bold">Appointment Clinic:</span>
                    </div>
                    <div class="col-sm-12">
                        <span class="border-bottom border-dark text-wrap px-2"><?php echo e($record->clinic); ?></span>
                    </div>
                </div>

                <?php if($record->appointment_for === 'Out-Patient'): ?>
                    <div class="row mb-2">
                        <div class="col-sm-12">
                            <span class="font-weight-bold">Appointment Time:</span>
                        </div>
                        <div class="col-sm-12">
                            <span class="border-bottom border-dark text-wrap px-2"><?php echo e($record->appointment_time); ?></span>
                        </div>
                    </div>
                <?php endif; ?>

            </div>
            <div class="modal-footer py-1">
                <button onclick="$('#appointment-document-<?php echo e($record->id); ?>').print()" class="btn btn-success btn-sm">
                    <i class="fas fa-print px-1"></i>
                    Print
                </button>
                <button class="btn btn-danger btn-sm" data-dismiss="modal">
                    <i class="fas fa-times px-1"></i>
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>

<?php echo $__env->make('patients.appointments.document-template', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\PC\Desktop\project\bital_emr\resources\views/patients/appointments/view.blade.php ENDPATH**/ ?>