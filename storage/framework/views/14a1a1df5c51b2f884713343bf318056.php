<div class="modal fade" id="edit-appointment-modal-<?php echo e($record->id); ?>" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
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

                <form id="edit-appointment-form-<?php echo e($record->id); ?>" method="POST" action="<?php echo e(route('appointments.update', $record)); ?>">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <input type="hidden" name="patient" value="<?php echo e($record->patient?->id); ?>">

                    <div class="form-group row mb-2">
                        <label for="clinic_<?php echo e($record->id); ?>" class="col-sm-5 col-form-label col-form-label-sm"><span class="text-danger">*</span> Clinic:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            <select name="clinic" id="clinic_<?php echo e($record->id); ?>" class="form-control <?php if($errors->has('update')): ?> <?php $__errorArgs = ['clinic'];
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
                                        <option value="<?php echo e($item); ?>" <?php if($errors->has('update') ? (old('clinic') === $item) : ($record->clinic === $item)): echo 'selected'; endif; ?>><?php echo e($item); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php else: ?>
                                    <option disabled>No owner details yet, please add</option>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-2">
                        <label for="appointment_for_<?php echo e($record->id); ?>" class="col-sm-5 col-form-label col-form-label-sm"><span class="text-danger">*</span> Appointment For:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            
                            <select name="appointment_for" id="appointment_for_<?php echo e($record->id); ?>" class="form-control <?php if($errors->has('update')): ?> <?php $__errorArgs = ['appointment_for'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>" <?php if(str_contains(request()->path(), 'appointments/view')): ?> onchange="appointmentForSelect(this, <?php echo e($record->id); ?>)" <?php endif; ?>>
                                <option disabled>Select appointment for</option>
                                <?php if(str_contains(request()->path(), 'appointments/view') or str_contains(request()->path(), 'appointments/out-patients')): ?>
                                    <option <?php if($errors->has('update') ? (old('appointment_for') === 'Out-Patient') : ($record->appointment_for === 'Out-Patient')): echo 'selected'; endif; ?> value="Out-Patient">Out-Patient</option>
                                <?php endif; ?>
                                <?php if(str_contains(request()->path(), 'appointments/view') or str_contains(request()->path(), 'appointments/in-patients')): ?>
                                    <option <?php if($errors->has('update') ? (old('appointment_for') === 'In-Patient') : ($record->appointment_for === 'In-Patient')): echo 'selected'; endif; ?> value="In-Patient">In-Patient</option>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-2">
                        <label for="appointment_date_<?php echo e($record->id); ?>" class="col-sm-5 col-form-label col-form-label-sm"><span class="text-danger">*</span> Appointment Date:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                            </div>
                            <input type="text" id="appointment_date_<?php echo e($record->id); ?>" name="appointment_date" required class="form-control <?php if($errors->has('update')): ?> <?php $__errorArgs = ['appointment_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>" placeholder="mm/dd/yy" value="<?php echo e($errors->has('update') ? old('appointment_date') : $record->appointment_date->format('m/d/Y')); ?>">
                        </div>
                    </div>
                    <fieldset id="time-fieldset-<?php echo e($record->id); ?>" style="display: <?php echo e($record->appointment_for === 'Out-Patient' ? 'block' : 'none'); ?>">
                        <div class="form-group row mb-2">
                            <label for="appointment_start_<?php echo e($record->id); ?>" class="col-sm-5 col-form-label col-form-label-sm"><span class="text-danger">*</span> Appointment Start:</label>
                            <div class="col-sm-12 input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                </div>
                                <input type="time" id="appointment_start_<?php echo e($record->id); ?>" name="appointment_start" required class="form-control <?php if($errors->has('update')): ?> <?php $__errorArgs = ['appointment_start'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>"  value="<?php echo e($errors->has('update') ? old('appointment_start') : $record->appointment_start); ?>">
                            </div>
                        </div>

                        <div class="form-group row mb-2">
                            <label for="appointment_end_<?php echo e($record->id); ?>" class="col-sm-5 col-form-label col-form-label-sm"><span class="text-danger">*</span> Appointment End:</label>
                            <div class="col-sm-12 input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                </div>
                                <input type="time" id="appointment_end_<?php echo e($record->id); ?>" name="appointment_end" required class="form-control <?php if($errors->has('update')): ?> <?php $__errorArgs = ['appointment_end'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>"  value="<?php echo e($errors->has('update') ? old('appointment_end') : $record->appointment_end); ?>">
                            </div>
                        </div>
                    </fieldset>
                </form>
            </div>
            <div class="modal-footer py-1">
                <button onclick="sendUpdateAppointment(<?php echo e($record->id); ?>)" class="btn btn-success btn-sm">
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
</div><?php /**PATH C:\Users\PC\Desktop\project\bital_emr\resources\views/patients/appointments/edit.blade.php ENDPATH**/ ?>