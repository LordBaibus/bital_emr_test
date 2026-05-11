<div class="modal fade" id="view-laboratory-request-modal-<?php echo e($record->id); ?>" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title"><i class="fas fa-print mx-2"></i><?php echo e($record->request_number); ?></h5>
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
                    <h4 class="font-weight-bold"><u>LABORATORY REQUEST</u></h4>
                </div>
                <div class="col-8">
                    <div class="row font-weight-bold" style="font-size: 15px; display: flex; justify-content: center; align-items: center; width: 100%; gap:20%;">
                        <u style="flex-grow: 1; text-align: right; "><?php echo e($patient->first_name); ?> <?php echo e($patient->middle_name); ?> <?php echo e($patient->last_name); ?></u>
                        <u style="font-size: 15px; text-align: right;"><?php echo e(\Carbon\Carbon::parse($record->entry_date)->format('F j, Y')); ?></u>
                    </div>
                
                </div>
                <br>
                <div class="row justify-content-center">
                    <div class="col-8">
                        <?php if($record->packages): ?>
                            <div class="row font-weight-bold">PACKAGES</div>
                            <?php $__currentLoopData = $record->packages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="row font-weight-bold ml-3"><?php echo e(ucwords(str_replace('-', ' ', $key))); ?></div>
                                <ul class="d-flex flex-wrap w-auto">
                                    <?php $__currentLoopData = $value; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li class="w-50 text-wrap"><?php echo e($item); ?></li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endif; ?>
                        <?php if($record->hematology): ?>
                            <div class="row font-weight-bold">HEMATOLOGY</div>
                            <ul class="d-flex flex-wrap w-auto">
                                <?php $__currentLoopData = $record->hematology; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li class="w-50 text-wrap"><?php echo e($value); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        <?php endif; ?>
                        <?php if($record->chemistry): ?>
                            <div class="row font-weight-bold">CHEMISTRY</div>
                            <ul class="d-flex flex-wrap w-auto">
                                <?php $__currentLoopData = $record->chemistry; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li class="w-50 text-wrap"><?php echo e($value); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        <?php endif; ?>
                        <?php if($record->imaging_studies): ?>
                            <div class="row font-weight-bold">IMAGING STUDIES</div>
                            <ul class="d-flex flex-wrap w-auto">
                                <?php $__currentLoopData = $record->imaging_studies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li class="w-50 text-wrap"><?php echo e($value); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        <?php endif; ?>
                        <?php if($record->renal_function_test): ?>
                            <div class="row font-weight-bold">RENAL FUNCTION TEST</div>
                            <ul class="d-flex flex-wrap w-auto">
                                <?php $__currentLoopData = $record->renal_function_test; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li class="w-50 text-wrap"><?php echo e($value); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        <?php endif; ?>
                        <?php if($record->urine_exam): ?>
                            <div class="row font-weight-bold">URINE EXAM</div>
                            <ul class="d-flex flex-wrap w-auto">
                                <?php $__currentLoopData = $record->urine_exam; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li class="w-50 text-wrap"><?php echo e($value); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        <?php endif; ?>

                        <p>
                            Please have this test done on/or before 
                            <span class="px-2 border-dark border-bottom"><?php echo e($record->diagnostic_date); ?></span> 
                            at 
                            <span class="px-2 border-dark border-bottom"><?php echo e($record->diagnostic_at); ?></span>
                        </p>

                        <div class="row font-weight-bold">INSTRUCTIONS</div>
                        <div><?php echo e($record->instruction); ?></div>
                    </div>
                </div>
                
            </div>
            <div class="modal-footer py-1">
                <button onclick="$('#laboratory-request-document-<?php echo e($record->id); ?>').print()" class="btn btn-success btn-sm">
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

<?php echo $__env->make('patients.laboratory-requests.document-template', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\PC\Desktop\project\bital_emr\resources\views/patients/laboratory-requests/view.blade.php ENDPATH**/ ?>