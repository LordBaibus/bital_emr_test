<div id="appointment-document-<?php echo e($record->id); ?>" style="display: none;">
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
        <div class="letter-body" style="margin-top: 50px;">
            <div style="padding: 5px; text-align: center;">
                <h3 style="margin: 0; text-transform: uppercase;">Appointment</h3>
            </div>
            <div style="width: 70%; margin: 50px auto;">
                <div style="margin-top: 50px;">
                    <div style="font-weight: bold;">Clinic:</div>
                    <div style="margin-top: 10px;"><?php echo e($record->clinic); ?></div>
                </div>
                <div style="margin-top: 50px;">
                    <div style="font-weight: bold;">Appointment For:</div>
                    <div style="margin-top: 10px;"><?php echo e($record->appointment_for); ?></div>
                </div>
                <div style="margin-top: 50px;">
                    <div style="font-weight: bold;">Appointment Date:</div>
                    <div style="margin-top: 10px;"><?php echo e($record->appointment_date); ?></div>
                </div>
                <?php if($record->appointment_for === 'Out-Patient'): ?>
                    <div style="margin-top: 50px;">
                        <div style="font-weight: bold;">Appointment Time:</div>
                        <div style="margin-top: 10px;"><?php echo e($record->appointment_time); ?></div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div><?php /**PATH C:\Users\PC\Desktop\project\bital_emr\resources\views/patients/appointments/document-template.blade.php ENDPATH**/ ?>