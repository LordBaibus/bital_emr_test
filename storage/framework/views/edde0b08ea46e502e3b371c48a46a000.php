<div class="modal fade" id="view-prescription-modal-<?php echo e($record->id); ?>" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" >
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center" >
                <h5 class="modal-title"><i class="fas fa-print mx-2"></i><?php echo e($record->prescription_number); ?></h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="moda-body px-3" >
                <div class="container px-0">
                    <div class="row g-3 justify-content-around align-items-center">
                        <div class="col-auto align-items-center">
                             <?php if($owner->left_logo==null): ?>
              <img src="<?php echo e(asset('images/white.jpg')); ?>" width="100" height="100" style="border-radius: 70%;">
                    <?php else: ?>
              <img src="<?php echo e(asset('storage/' . $owner->left_logo)); ?>" width="100" height="100" style="border-radius: 50%;">
                    <?php endif; ?>
                        </div>
                    
                        <div class="col-auto text-center align-items-center pt-3">
                            <h2 style="font-weight: bold; margin: 0;"><?php echo e($owner->first_name); ?> <?php echo e($owner->middle_name); ?> <?php echo e($owner->last_name); ?></h2>
                            <p style="font-size: 1.3rem; margin: 0;"><?php echo e($owner->specialty); ?></p>
                       <div style="margin-top: 15px; font-size: 1rem; text-align: center;">
                        <?php
                        $data = $owner->clinic;
                        $itemCount = count($data);
                    ?>
                    <?php $__currentLoopData = range(0, $itemCount - 1); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div>
                                <span> <?php echo e($owner->clinic ? $owner->clinic[$index] : ''); ?> Room( <?php echo e($owner->clinic ? $owner->room_number[$index] : ''); ?> ) <?php echo e($owner->clinic ? $owner->schedule[$index] : ''); ?>

                                </span>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              
          
                            </div>
                        </div>
                        <div class="col-auto align-items-center ">
                              <?php if($owner->right_logo==null): ?>
                    <img src="<?php echo e(asset('images/AlphamedLogo.png')); ?>" width="100" height="100" style="border-radius: 50%;">
                    <?php else: ?>
                  
                    <img src="<?php echo e(asset('storage/' . $owner->right_logo)); ?>" width="100" height="100" style="border-radius: 50%;">
                   
                    <?php endif; ?>
                        </div>
                      
                    </div>

                    <div class="row justify-content-center align-items-center mt-3 mb-1">
                        <h5 class="my-0" style="font-weight: bold;">Prescription</h5>
                    </div>
                    <div style="max-height: 185px; overflow-y:auto; overflow-x:none;">
                    <div class="row g-4 justify-content-center align-items-center my-2">
                        <div class="col-4 m-0" >
                            <p class="my-0" >Patient name: <span style="font-weight: bold;"><?php echo e(strtoupper($patient->full_name)); ?></span></p>
                        </div>
                        <div class="col m-0" >
                            <p class="my-0" style="margin: 70px;">Age: <?php echo e($patient->age); ?></p>
                        </div>
                        <div class="col m-0">
                            <p class="my-0">Sex: <?php echo e($patient->gender); ?></p>
                        </div>
                        <div class="col m-0">
                            <p class="my-0">Date: <?php echo e($record->date_prescribed->format('m/d/Y')); ?></p>
                        </div>
                    </div>

                    <div class="container my-2 px-0" style="max-height: 185px; overflow-y:auto;">
                        <table class="table table-sm table-bordered">
                            <thead>
                                <tr>
                                    <th style="width: 35%;">MEDICATION</th>
                                    <th style="width: 5%;">QTY</th>
                                    <th style="width: 5%;">AM</th>
                                    <th style="width: 5%;">NN</th>
                                    <th style="width: 5%;">PM</th>
                                    <th style="width: 10%;">BEDTIME</th>
                                    <th style="width: 35%;">REMARKS</th>
                                </tr>
                            </thead>
                            <tbody style="font-size: 0.9rem;">
                      <?php $__currentLoopData = $record->medication; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php if($data || $record->quantity[$index] || $record->am[$index] || $record->nn[$index] || $record->pm[$index] || $record->bedtime[$index] || $record->remarks[$index]): ?>
        <tr>
            <td><?php echo e($data ?: ''); ?></td>
            <td><?php echo e($record->quantity[$index] ?? 0); ?></td>
            <td><?php echo e($record->am[$index] ?? 0); ?></td>
            <td><?php echo e($record->nn[$index] ?? 0); ?></td>
            <td><?php echo e($record->pm[$index] ?? 0); ?></td>
            <td><?php echo e($record->bedtime[$index] ?? 0); ?></td>
            <td><?php echo e($record->remarks[$index] ?: ''); ?></td>
        </tr>
    <?php endif; ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                    <div style="display: flex; justify-content: end;">
                        <p style="margin: 0; justify-content: end;">Follow-up appointment: <?php echo e($record->appointment_date->format('m/d/Y')); ?></p>
                    </div>
                    <div class="row g-2 justify-content-between my-3">
                        <div class="col" style="text-align: left; font-size: 0.7rem;">
                            <p class="my-0"><span style="font-weight: bold;">Note:</span> Do not change prescribed brand without my consent.</p>
                            <p class="my-0">Next Appointment on: <?php echo e($record->appointment_date ? $record->appointment_date->format('m/d/Y') : ''); ?> </p>
                        </div>
                        <div class="col">
                            <div class="card px-5" style="width: auto; float: right;">
                                <div class="card-body m-0 py-2 px-0" style="font-size: 0.7rem;">
                                    <h3 style=" margin: 0;"><?php echo e($owner->first_name); ?> <?php echo e($owner->middle_name); ?> <?php echo e($owner->last_name); ?></h3>
                                    <p style="margin: 0;"><?php echo e($owner->specialty); ?></p>
                                    <p style="margin: 0;">PRC License # <?php echo e($owner->prc_license); ?></p>
                                    <p style="margin: 0;">PHIC Accreditation # <?php echo e($owner->philhealth_accreditation_number); ?> </p>
                                    <p style="margin: 0;">PTR # <?php echo e($owner->ptr_license); ?></p>
                                    <p style="margin: 0;">S2 # <?php echo e($owner->s2_license); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
            </div>
            <div class="modal-footer py-1">
                <button onclick="$('#prescription-document-<?php echo e($record->id); ?>').print()" class="btn btn-secondary">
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


<?php echo $__env->make('patients.prescriptions.document-template', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\PC\Desktop\project\bital_emr\resources\views/patients/prescriptions/view.blade.php ENDPATH**/ ?>