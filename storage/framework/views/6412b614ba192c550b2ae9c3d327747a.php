<?php $__currentLoopData = $inPatientAppointmentsToday; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $appointment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="modal fade" id="in-patient-appointment-choice-<?php echo e($appointment->id); ?>">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content text-left">
                <div class="modal-header px-2 py-1 text-white align-items-center" style=" background-color:<?php echo e($owner->background); ?>;">
                    <h5 class="modal-title">Action</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true" class="mr-1">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <h5 class="font-weight-bold">What do you want to do with this record ?</h5>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <button type="button" class="btn btn-sm btn-primary" <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('viewAny', \App\Models\Patients\VisitingRecord::class)): ?> onclick="window.location = `<?php echo e(route('visiting_records.view', $appointment->patient)); ?>`" <?php else: ?> onclick="noAccess()" <?php endif; ?>>
                                <i class="fas fa-link"></i>
                                Go To Visiting Record
                            </button>
                            <button type="button" class="btn btn-sm btn-success" <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('edit', $appointment)): ?> onclick="editInPatientAppointmentModal(<?php echo e($appointment->id); ?>)" <?php else: ?> onclick="noAccess()" <?php endif; ?>>
                                <i class="fas fa-edit"></i>
                                Edit Appointment
                            </button>
                            <button type="button" class="btn btn-sm btn-danger" <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete', $appointment)): ?> onclick="deleteAppointmentModal(<?php echo e($appointment->id); ?>)" <?php else: ?> onclick="noAccess()" <?php endif; ?>>
                                <i class="fas fa-trash"></i>
                                Delete Appointment
                            </button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-1">
                    <button class="btn btn-sm btn-danger" data-dismiss="modal">
                        <i class="fas fa-times px-1"></i>
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="in-patient-edit-appointment-modal-<?php echo e($appointment->id); ?>" data-backdrop="static" data-keyboard="false" tabindex="-1">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content text-left">
                <div class="modal-header  px-2 py-1 text-white align-items-center" style=" background-color:<?php echo e($owner->background); ?>;">
                    <h5 class="modal-title">Edit Appointment</h5>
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
                            <span class="border-bottom border-dark text-wrap px-2"> <?php echo e($appointment?->patient->full_name); ?> </span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-2">
                            <span class="font-weight-bold">Age:</span>
                        </div>
                        <div class="col">
                            <span class="border-bottom border-dark text-wrap px-2"><?php echo e($appointment?->patient->age); ?></span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-2">
                            <span class="font-weight-bold">Address:</span>
                        </div>
                        <div class="col">
                            <span class="border-bottom border-dark px-2"> <?php echo e($appointment?->patient->address); ?> </span>
                        </div>
                    </div>
                    <div class="row my-4 justify-content-center">
                        <h5 class="font-weight-bold"><u>APPOINTMENT</u></h5>
                    </div>

                    <form id="edit-appointment-form-<?php echo e($appointment->id); ?>" method="POST" action="<?php echo e(route('appointments.update', $appointment)); ?>">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>
                        <input type="hidden" name="patient" value="<?php echo e($appointment?->patient->id); ?>">

                        <div class="form-group row mb-2">
                            <label for="clinic_<?php echo e($appointment->id); ?>" class="col-sm-5 col-form-label col-form-label-sm"><span class="text-danger">*</span> Clinic:</label>
                            <div class="col-sm-12 input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-file"></i></span>
                                </div>
                                <select name="clinic" id="clinic_<?php echo e($appointment->id); ?>" class="form-control <?php if($errors->has('update')): ?> <?php $__errorArgs = ['clinic'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>" required>
                                    <option disabled selected>Select clinic for appointment</option>
                                    <?php if($owner): ?>
                                        <?php $__currentLoopData = $owner?->clinic; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($item); ?>" <?php if($errors->has('update') ? (old('clinic') === $item) : ($appointment->clinic === $item)): echo 'selected'; endif; ?>><?php echo e($item); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php else: ?>
                                        <option disabled>No owner details yet, please add</option>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row mb-2">
                            <label for="appointment_for_<?php echo e($appointment->id); ?>" class="col-sm-5 col-form-label col-form-label-sm"><span class="text-danger">*</span> Appointment For:</label>
                            <div class="col-sm-12 input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-file"></i></span>
                                </div>
                                
                                <select name="appointment_for" id="appointment_for_<?php echo e($appointment->id); ?>" class="form-control <?php if($errors->has('update')): ?> <?php $__errorArgs = ['appointment_for'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?> ">
                                    <option disabled>Select appointment for</option>
                                    <option <?php if($errors->has('update') ? (old('appointment_for') === 'In-Patient') : ($appointment->appointment_for === 'In-Patient')): echo 'selected'; endif; ?> value="In-Patient">In-Patient</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row mb-2">
                            <label for="appointment_date_<?php echo e($appointment->id); ?>" class="col-sm-5 col-form-label col-form-label-sm"><span class="text-danger">*</span> Appointment Date:</label>
                            <div class="col-sm-12 input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                </div>
                                <input type="text" id="appointment_date_<?php echo e($appointment->id); ?>" name="appointment_date" required class="form-control <?php if($errors->has('update')): ?> <?php $__errorArgs = ['appointment_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>" placeholder="mm/dd/yy" value="<?php echo e($errors->has('update') ? old('appointment_date') : $appointment->appointment_date->format('m/d/Y')); ?>">
                            </div>
                        </div>

                        <div class="form-group row mb-2 d-none">
                            <label for="appointment_start_<?php echo e($appointment->id); ?>" class="col-sm-5 col-form-label col-form-label-sm"><span class="text-danger">*</span> Appointment Start:</label>
                            <div class="col-sm-12 input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                </div>
                                <input type="time" id="appointment_start_<?php echo e($appointment->id); ?>" name="appointment_start" required class="form-control <?php if($errors->has('update')): ?> <?php $__errorArgs = ['appointment_start'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>"  value="<?php echo e($errors->has('update') ? old('appointment_start') : $appointment->appointment_start); ?>">
                            </div>
                        </div>

                        <div class="form-group row mb-2 d-none">
                            <label for="appointment_end_<?php echo e($appointment->id); ?>" class="col-sm-5 col-form-label col-form-label-sm"><span class="text-danger">*</span> Appointment End:</label>
                            <div class="col-sm-12 input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                </div>
                                <input type="time" id="appointment_end_<?php echo e($appointment->id); ?>" name="appointment_end" required class="form-control <?php if($errors->has('update')): ?> <?php $__errorArgs = ['appointment_end'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>"  value="<?php echo e($errors->has('update') ? old('appointment_end') : $appointment->appointment_end); ?>">
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer py-1">
                    <button onclick="sendUpdateAppointment(<?php echo e($appointment->id); ?>)" class="btn btn-success btn-sm">
                        <i class="fas fa-check px-1"></i>
                        Save
                    </button>
                    <button class="btn btn-danger btn-sm" data-dismiss="modal">
                        <i class="fas fa-times px-1"></i>
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>

    <form id="delete-appointment-form-<?php echo e($appointment->id); ?>" method="POST" action="<?php echo e(route('appointments.delete', $appointment)); ?>">
        <?php echo csrf_field(); ?>
        <?php echo method_field('delete'); ?>
    </form>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php /**PATH C:\Users\PC\Desktop\project\alphamed-emr\resources\views/dashboard-partials/in-patient-appointment-choice.blade.php ENDPATH**/ ?>