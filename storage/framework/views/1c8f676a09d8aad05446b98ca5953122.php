<div id="laboratory-request-document-<?php echo e($record->id); ?>" style="display: none;">
    <div id="container" style="font-family: sans-serif; height: auto;">
        <div class="letter-heading">
            <div style="display: flex; justify-content: space-around; align-items: center;">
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
            </div>
        </div>
        <div class="letter-body" style="margin-top: 50px;">
            <div style="padding: 5px; text-align: center;">
                <h3 style="margin: 0; text-transform: uppercase;">Laboratory Request</h3>
                
            </div>
  
                <div class="col-8">
                    <div class="row font-weight-bold" style="font-size: 15px; display: flex; justify-content: center; align-items: center; width: 75%; gap:30%;">
                        <u style="flex-grow: 1; text-align: right; "><?php echo e($patient->first_name); ?> <?php echo e($patient->middle_name); ?> <?php echo e($patient->last_name); ?></u>
                        <u style="font-size: 15px; text-align: right;"><?php echo e(\Carbon\Carbon::parse($record->entry_date)->format('F j, Y')); ?></u>
                    </div>
                
                </div>
          
            <div style="width: 70%; margin: 50px auto;">
                <?php if($record->packages): ?>
                    <div style="font-weight: bold;">PACKAGES</div>
                    <?php $__currentLoopData = $record->packages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div style="font-weight: bold; margin-left: 1rem;"><?php echo e(ucwords(str_replace('-', ' ', $key))); ?></div>
                        <ul style="display: flex; flex-wrap: wrap; width: auto; margin-top: 5px;">
                            <?php $__currentLoopData = $value; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li style="width: 50%; text-wrap: wrap;"><?php echo e($item); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
                <?php if($record->hematology): ?>
                    <div style="font-weight: bold;">HEMATOLOGY</div>
                    <ul style="display: flex; flex-wrap: wrap; width: auto; margin-top: 5px;">
                        <?php $__currentLoopData = $record->hematology; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li style="width: 50%; text-wrap: wrap;"><?php echo e($value); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                <?php endif; ?>
                <?php if($record->chemistry): ?>
                    <div style="font-weight: bold;">CHEMISTRY</div>
                    <ul style="display: flex; flex-wrap: wrap; width: auto; margin-top: 5px;">
                        <?php $__currentLoopData = $record->chemistry; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li style="width: 50%; text-wrap: wrap;"><?php echo e($value); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                <?php endif; ?>
                <?php if($record->imaging_studies): ?>
                    <div style="font-weight: bold;">IMAGING STUDIES</div>
                    <ul style="display: flex; flex-wrap: wrap; width: auto; margin-top: 5px;">
                        <?php $__currentLoopData = $record->imaging_studies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li style="width: 50%; text-wrap: wrap;"><?php echo e($value); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                <?php endif; ?>
                <?php if($record->renal_function_test): ?>
                    <div style="font-weight: bold;">RENAL FUNCTION TEST</div>
                    <ul style="display: flex; flex-wrap: wrap; width: auto; margin-top: 5px;">
                        <?php $__currentLoopData = $record->renal_function_test; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li style="width: 50%; text-wrap: wrap;"><?php echo e($value); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                <?php endif; ?>
                <?php if($record->urine_exam): ?>
                    <div style="font-weight: bold;">URINE EXAM</div>
                    <ul style="display: flex; flex-wrap: wrap; width: auto; margin-top: 5px;">
                        <?php $__currentLoopData = $record->urine_exam; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li style="width: 50%; text-wrap: wrap;"><?php echo e($value); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                <?php endif; ?>
                <div>
                    <p style="margin: 0;">
                        Please have this test done on/or before 
                        <span style="border-bottom: 1px solid black; padding: 0 10px;"><?php echo e($record->diagnostic_date); ?></span> 
                        at 
                        <span style="border-bottom: 1px solid black; padding: 0 10px;"><?php echo e($record->diagnostic_at); ?></span>
                    </p>
                </div>
                <div style="font-weight: bold; margin-top: 20px;">INSTRUCTIONS</div>
                <div style="margin-left: 20px; margin-top: 5px;"><?php echo e($record->instruction); ?></div>
                
               
                <div style="margin-right: 0px; margin-top: 5px; text-align: right;"><span style="border-bottom: 1px solid black; padding: 0 10px;"><?php echo e($owner->fullname); ?>.<?php echo e($owner->title); ?></span> </div>
                <div style="margin-right: 50px; margin-top: 5px; text-align:  right;">License #:<span style="border-bottom: 1px solid black; padding: 0 10px;"><?php echo e($owner->prc_license); ?></span></div>
                <div style="margin-right: 55px; margin-top: 5px; text-align:  right;">PTR #:<span style="border-bottom: 1px solid black; padding: 0 10px;"><?php echo e($owner->ptr_license); ?></span></div>

            </div>
        </div>
    </div>
</div><?php /**PATH C:\Users\PC\Desktop\project\bital_emr\resources\views/patients/laboratory-requests/document-template.blade.php ENDPATH**/ ?>