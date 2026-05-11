<div class="modal fade" id="view-medical-clearance-modal-<?php echo e($record->id); ?>" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title"><i class="fas fa-print mx-2"></i> <?php echo e($record->clearance_number); ?></h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="d-flex justify-content-around">
                    <div style="text-align: center;">
                    <?php if($owner->left_logo==null): ?>
             <img src="<?php echo e(asset('images/white.jpg')); ?>" width="100" height="100" style="border-radius: 70%;">
                    <?php else: ?>
              <img src="<?php echo e(asset('storage/' . $owner->left_logo)); ?>" width="100" height="100" style="border-radius: 50%;">
                    <?php endif; ?>
                </div>
                <div style="text-align: center; display: flex; flex-direction: column; justify-content: center;">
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
                <div style="text-align: center;">
                   
                
                    <?php if($owner->right_logo==null): ?>
                    <img src="<?php echo e(asset('images/AlphamedLogo.png')); ?>" width="100" height="100" style="border-radius: 50%;">
                    <?php else: ?>
                  
                    <img src="<?php echo e(asset('storage/' . $owner->right_logo)); ?>" width="100" height="100" style="border-radius: 50%;">
                   
                    <?php endif; ?>
                </div>
                </div>
                <div class="row my-4 justify-content-center">
                    <h4 class="font-weight-bold"><u>MEDICAL CLEARANCE</u></h4>
                </div>
                <div class="row justify-content-center">
                    <div class="col-10">
                        <div class="d-flex flex-wrap justify-content-between">
                            <div>Name: <span class="border-bottom border-dark px-2"><?php echo e($patient->full_name); ?></span></div>
                            <div>Age: <span class="border-bottom border-dark px-2"><?php echo e($patient->age); ?></span></div>
                            <div>Sex: <span class="border-bottom border-dark px-2"><?php echo e($patient->gender); ?></span></div>
                            <div>Date: <span class="border-bottom border-dark px-2"><?php echo e($record->date_of_clearance->format('m/d/Y')); ?></span></div>
                            <div>Address: <span class="border-bottom border-dark px-2"><?php echo e($patient->address); ?></span></div>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-10">
                        <div class="mt-5">
                            <p class="text-justify text-wrap">
                                Thank you for referring <?php echo e($patient->gender === 'Male' ? 'Mr.' : 'Ms.'); ?> 
                                <span class="border-bottom border-dark px-3"><?php echo e($patient->full_name); ?></span>, 
                                <span class="border-bottom border-dark px-3"><?php echo e($patient->age); ?></span>,
                                <span class="border-bottom border-dark px-3"><?php echo e($patient->gender); ?></span>
                            </p>
                            <p class="text-justify text-wrap">
                                She is being referred due to: <span class="border-bottom border-dark px-3"><?php echo e($record->symptoms); ?></span>
                            </p>
                            <p class="text-justify text-wrap mb-2">
                                <span class="font-weight-bold">Salient Features:</span>
                                <div class="border-bottom border-dark px-3">
                                    <?php echo e($record->salient_features); ?>

                                </div>
                            </p>
                            <div class="text-justify text-wrap row g-2 mb-3">
                                <div class="col-2">
                                    <span class="font-weight-bold">Diagnosis:</span>
                                </div>
                                <div class="col-10 text-wrap">
                                    <div class="border-bottom border-dark px-3"><?php echo e($record->diagnosis); ?></div>
                                </div>
                            </div>
                            <div class="text-justify text-wrap row g-2 mb-3">
                                <div class="col-2">
                                    <span style="font-weight: bold;">Others:</span>
                                </div>
                                <div class="col-10 text-wrap">
                                    <div class="border-bottom border-dark px-3"><?php echo e($record->others); ?></div>
                                </div>
                            </div>
                            <p class="text-justify text-wrap mb-1">
                                <span class="font-weight-bold">Recommendations:</span>
                                <?php $__currentLoopData = $record->recommendation; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if($item === 'May go ahead with contemplated surgery'): ?>
                                        <div class="ml-3"><?php echo e($item); ?></div>
                                    <?php elseif($item === 'May go ahead with contemplated CT Scan with contrast'): ?>
                                        <div class="ml-3"><?php echo e($item); ?></div>
                                    <?php else: ?>  
                                        <div class="ml-5"><?php echo e($item); ?></div>
                                    <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer py-1">
                <button onclick="$('#medical-clearance-document-<?php echo e($record->id); ?>').print()" class="btn btn-success btn-sm">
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

<?php echo $__env->make('patients.medical-clearances.document-template', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\PC\Desktop\project\bital_emr\resources\views/patients/medical-clearances/view.blade.php ENDPATH**/ ?>