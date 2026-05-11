<div class="modal fade" id="new-out-patient-appointment-modal" tabindex="-1">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header  p-2 text-white align-items-center" style=" background-color:<?php echo e($owner->background); ?>; color:white;">
                <h5 class="modal-title">New Appointment</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row my-2 justify-content-center">
                    <h5 class="font-weight-bold"><u>APPOINTMENT</u></h5>
                </div>

                <form id="new-out-patient-appointment-form" method="POST" action="<?php echo e(route('appointments.save')); ?>">
                    <?php echo csrf_field(); ?>
                    <label class="d-block fw-bold" for="out-patient-patient">Patient:</label>
                    <select class="form-cntrol form-control-sm" name="patient" id="out-patient-patient" required>
                        <option></option>
                        <?php $__currentLoopData = $patients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $patient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($patient->id); ?>"><?php echo e(strtoupper($patient->full_name)); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    
                    <a role="button" class="btn btn-sm btn-dark" href="<?php echo e(route('patients.create')); ?>">
                        Add New Patient
                    </a>

                    <div class="form-group row mb-2">
                        <label for="out-patient-clinic" class="col-sm-5 col-form-label col-form-label-sm"><span class="text-danger">*</span> Clinic:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            <select name="clinic" id="out-patient-clinic" class="form-control <?php if($errors->has('store')): ?> <?php $__errorArgs = ['clinic'];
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
                                        <option value="<?php echo e($item); ?>" <?php if($errors->has('store') ? (old('clinic') === $item) : false): echo 'selected'; endif; ?>><?php echo e($item); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php else: ?>
                                    <option disabled>No clinic details yet, please add</option>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-2">
                        <label for="out-patient-appointment_for" class="col-sm-5 col-form-label col-form-label-sm"><span class="text-danger">*</span> Appointment For:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            
                            <select name="appointment_for" id="out-patient-appointment_for" class="form-control <?php if($errors->has('store')): ?> <?php $__errorArgs = ['appointment_for'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?> ">
                                <option disabled>Select appointment for</option>
                                <option <?php if($errors->has('store') ? (old('appointment_for') === 'Out-Patient') : false): echo 'selected'; endif; ?> value="Out-Patient">Out-Patient</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-2">
                        <label for="out-patient-appointment_date" class="col-sm-5 col-form-label col-form-label-sm"><span class="text-danger">*</span> Appointment Date:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                            </div>
                            <input type="text" id="out-patient-appointment_date" name="appointment_date" required class="form-control <?php if($errors->has('store')): ?> <?php $__errorArgs = ['appointment_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>" placeholder="mm/dd/yy" value="<?php echo e($errors->has('store') ? old('appointment_date') : Carbon\Carbon::now()->format('m/d/Y')); ?>">
                        </div>
                    </div>

                    <div class="form-group row mb-2">
                        <label for="out-patient-appointment_start" class="col-sm-5 col-form-label col-form-label-sm"><span class="text-danger">*</span> Appointment Start:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                            </div>
                            <input type="time" id="out-patient-appointment_start" name="appointment_start" required class="form-control <?php if($errors->has('store')): ?> <?php $__errorArgs = ['appointment_start'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>"  value="<?php echo e($errors->has('store') ? old('appointment_start') : ($outPatientLatestEndAppointmentTime ? Carbon\Carbon::parse($outPatientLatestEndAppointmentTime->appointment_end)->format('H:i') : Carbon\Carbon::now()->format('H:i'))); ?>">
                        </div>
                    </div>

                    <div class="form-group row mb-2">
                        <label for="out-patient-appointment_end" class="col-sm-5 col-form-label col-form-label-sm"><span class="text-danger">*</span> Appointment End:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                            </div>
                            <input type="time" id="out-patient-appointment_end" name="appointment_end" required class="form-control <?php if($errors->has('store')): ?> <?php $__errorArgs = ['appointment_end'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>"  value="<?php echo e($errors->has('store') ? old('appointment_end') : ($outPatientLatestEndAppointmentTime ? Carbon\Carbon::parse($outPatientLatestEndAppointmentTime->appointment_end)->addMinutes(10)->format('H:i') : Carbon\Carbon::now()->addMinutes(10)->format('H:i'))); ?>">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer py-1">
                <button type="button" class="btn btn-sm btn-success w-auto mx-1" onclick="sendNewAppointment('out-patient')">
                    <i class="fas fa-check px-1"></i>
                    Save
                </button>
                <button type="button" class="btn btn-sm btn-danger w-auto mx-1" data-dismiss="modal">
                    <i class="fas fa-arrow-left px-1"></i>
                    Back
                </button>
            </div>
        </div>
    </div>
</div><?php /**PATH C:\Users\PC\Desktop\project\alphamed-emr\resources\views/dashboard-partials/new-out-patient-appointment.blade.php ENDPATH**/ ?>