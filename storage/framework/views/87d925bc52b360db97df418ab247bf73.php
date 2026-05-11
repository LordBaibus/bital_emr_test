<div id="visiting-record-document-<?php echo e($record->id); ?>" style="display: none;">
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
                <h3 style="margin: 0; text-transform: uppercase;">Visiting Record</h3>
            </div>
            <div class="col-8">
                <div class="row font-weight-bold" style="font-size: 15px; display: flex; justify-content: center; align-items: center; width: 75%; gap:30%;">
                    <u style="flex-grow: 1; text-align: right; "><?php echo e($patient->first_name); ?> <?php echo e($patient->middle_name); ?> <?php echo e($patient->last_name); ?></u>
                    <u style="font-size: 15px; text-align: right;"><?php echo e(\Carbon\Carbon::parse($record->entry_date)->format('F j, Y')); ?></u>
                </div>
            
            </div>
            <div style="width: 70%; margin: 50px auto;">
                <div style="display: grid; grid-template-columns: repeat(2, 1fr);">
                    <div>
                        <div style="font-weight: bold;">Visit Date:</div>
                        <div style="margin-top: 10px;"><?php echo e($record->visit_date->format('m/d/Y')); ?></div>
                    </div>
                    <div>
                        <div style="font-weight: bold;">Next Visit Date:</div>
                        <div style="margin-top: 10px;"><?php echo e($record->next_visit ? $record->next_visit->format('m/d/Y') : ''); ?></div>
                    </div>
                </div>
                <div style="margin-top: 50px;">
                    <div style="font-weight: bold;">Subjective:</div>
                    <div style="margin-top: 10px; overflow-wrap: break-word;"><?php echo e($record->subjective); ?></div>
                </div>
                <div style="margin-top: 50px;">
                    <div style="font-weight: bold;">Objective:</div>
                    <div style="margin-top: 10px;"><?php echo e($record->objective); ?></div>
                </div>
                <div style="margin-top: 50px;">
                    <div style="font-weight: bold;">Assessment:</div>
                    <div style="margin-top: 10px; overflow-wrap: break-word;">
                        <?php echo e($record->assessment); ?>

                    </div>
                </div>
                <div style="margin-top: 50px;">
                    <div style="font-weight: bold;">Plan:</div>
                    <div style="margin-top: 10px;"><?php echo e($record->plan); ?></div>
                </div>
                <div style="margin-top: 50px;">
                    <div style="font-weight: bold;">Remarks:</div>
                    <div style="margin-top: 10px;"><?php echo e($record->remarks); ?></div>
                </div>

                <div style="margin-right: 0px; margin-top: 5px; text-align: right;"><span style="border-bottom: 1px solid black; padding: 0 10px;"><?php echo e($owner->fullname); ?>.<?php echo e($owner->title); ?></span> </div>
                <div style="margin-right: 50px; margin-top: 5px; text-align:  right;">License #:<span style="border-bottom: 1px solid black; padding: 0 10px;"><?php echo e($owner->prc_license); ?></span></div>
                <div style="margin-right: 55px; margin-top: 5px; text-align:  right;">PTR #:<span style="border-bottom: 1px solid black; padding: 0 10px;"><?php echo e($owner->ptr_license); ?></span></div>
            </div>
        </div>
    </div>
</div><?php /**PATH C:\Users\PC\Desktop\project\bital_emr\resources\views/patients/visiting-records/document-template.blade.php ENDPATH**/ ?>