<div class="row">
    <div class="col-lg-3 col-sm-12">
        <div class="card">
            <div class="card-header  text-light py-2" style=" background-color: gray;<?php echo e($owner->background); ?>;">
                <h6 class="text-center m-0">Today's In-Patient Clinic</h6>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-unbordered mb-3">
                    <?php if($owner): ?>
                        <?php $__currentLoopData = $owner?->in_patient_clinic; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="list-group-item py-2">
                                <i class="fas fa-clinic-medical mr-1"></i><b><?php echo e($item); ?></b> <a class="float-right"><?php echo e($inPatientAppointments->has($item) ? $inPatientAppointments[$item] : '0'); ?></a>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                        <?php if(!$owner?->in_patient_clinic): ?>
                            <li class="list-group-item py-2">
                                <i class="fas fa-clinic-medical mr-1"></i><b>No Clinic Details Yet</b> <a class="float-right">0</a>
                            </li>
                        <?php endif; ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
    <div class="col-lg-9 col-sm-12">
        <div class="card">
            <div class="card-header  text-light py-2" style=" background-color:gray;<?php echo e($owner->background); ?>;">
                <h6 class="text-center m-0">
                    <span class="text-uppercase font-weight-bold" style="letter-spacing: 5px;">Scheduler</span>( In-Patient )
                    <span class="float-right"><?php echo e(\Carbon\Carbon::now()->format('F d, Y')); ?></span>
                </h6>
            </div>
            <div class="card-body">        
                <div class="row g-2">
                    <div class="col-12">
                        <input type="input" id="go-to-date-in" class="d-none mb-1 btn btn-sm  text-white" style=" background-color:<?php echo e($owner->background); ?>; color:white;" onchange="switchView('go-to-date-in')">
                        <button type="button" class="mb-1 btn btn-sm" style=" background-color:<?php echo e($owner->background); ?>; color:white;" onclick="switchView('fc-dayGridDayCustomIn-button')">
                            Today
                        </button>
                        <button type="button" class="mb-1 btn btn-sm " style=" background-color:<?php echo e($owner->background); ?>; color:white;" onclick="switchView('fc-dayGridWeekCustomIn-button')">
                            Week
                        </button>
                        <button type="button" class="mb-1 btn btn-sm " style=" background-color:<?php echo e($owner->background); ?>; color:white;" onclick="switchView('fc-dayGridMonthCustomIn-button')">
                            Month
                        </button>
                        <button type="button" class="mb-1 btn btn-sm " style=" background-color:<?php echo e($owner->background); ?>; color:white;"<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', \App\Models\Patients\Appointment::class)): ?> data-toggle="modal" data-target="#new-in-patient-appointment-modal" <?php else: ?> onclick="noAccess()" <?php endif; ?>>
                            Set Appointments
                        </button>
                        <button type="button" class="mb-1 btn btn-sm " style=" background-color:<?php echo e($owner->background); ?>; color:white;">
                            Confirm Appointments
                        </button>
                        <button type="button" class="mb-1 btn btn-sm " style=" background-color:<?php echo e($owner->background); ?>; color:white;">
                            Consultation Request
                        </button>
                        <button type="button" class="mb-1 btn btn-sm " style=" background-color:<?php echo e($owner->background); ?>; color:white;">
                            Set OPD Scheduler
                        </button>
                    </div>
                    
                </div>
                <div class="row g-2">
                    
                    <div class="col-12">
                        <div class="card card-in-patient"style=" border:2px solid #26619c">
                            <div class="card-body py-1">
                                <div id="in-patient-calendar" class="mx-auto">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php echo $__env->make('dashboard-partials.new-in-patient-appointment', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('dashboard-partials.in-patient-confirm-appointments', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('dashboard-partials.in-patient-appointment-choice', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\PC\Desktop\project\bital_emr\resources\views/dashboard-partials/in-patient.blade.php ENDPATH**/ ?>