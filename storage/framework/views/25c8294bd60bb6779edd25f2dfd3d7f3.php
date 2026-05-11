<div id="medical-clearance-document-<?php echo e($record->id); ?>" style="display: none;">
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
        <div class="letter-body" style="margin-top: 30px;">
            <div style="padding: 5px; text-align: center;">
                <h3 style="margin: 0; text-transform: uppercase;">Medical Clearance</h3>
            </div>
            <div style="width: 80%; margin: 20px auto;">
                <div style="display: flex; justify-content: space-between; flex-wrap: wrap; line-height: 1.5;">
                    <div>Name: <span style="border-bottom: 1px solid black; padding: 0 5px;"><?php echo e($patient->full_name); ?></span></div>
                    <div>Age: <span style="border-bottom: 1px solid black; padding: 0 5px;"><?php echo e($patient->age); ?></span></div>
                    <div>Sex: <span style="border-bottom: 1px solid black; padding: 0 5px;"><?php echo e($patient->gender); ?></span></div>
                    <div>Date: <span style="border-bottom: 1px solid black; padding: 0 5px;"><?php echo e($record->date_of_clearance->format('m/d/Y')); ?></span></div>
                    <div>Address: <span style="border-bottom: 1px solid black; padding: 0 5px;"><?php echo e($patient->address); ?></span></div>
                </div>
                <div style="margin-top: 50px;">
                    <p style="text-align: justify; text-wrap: wrap;">
                        Thank you for referring <?php echo e($patient->gender === 'Male' ? 'Mr.' : 'Ms.'); ?> 
                        <span style="border-bottom: 1px solid black; padding: 0 10px;"><?php echo e($patient->full_name); ?></span>, 
                        <span style="border-bottom: 1px solid black; padding: 0 10px;"><?php echo e($patient->age); ?></span>,
                        <span style="border-bottom: 1px solid black; padding: 0 10px;"><?php echo e($patient->gender); ?></span>
                    </p>
                    <p style="text-align: justify; text-wrap: wrap;">
                        She is being referred due to: 
                        <span style="border-bottom: 1px solid black; padding: 0 10px;"><?php echo e($record->symptoms); ?></span>
                    </p>
                    <p style="text-align: justify; text-wrap: wrap;">
                        <span style="font-weight: bold;">Salient Features:</span>
                        <div style="border-bottom: 1px solid black; padding: 0 10px;">
                            <?php echo e($record->salient_features); ?>

                        </div>
                    </p>
                    <div style="text-align: justify; text-wrap: wrap; display: grid; grid-template-columns: 1fr 5fr; margin-bottom: 10px;">
                        <div>
                            <span style="font-weight: bold;">Diagnosis:</span>
                        </div>
                        <div style="text-wrap: wrap;">
                            <div style="border-bottom: 1px solid black; padding: 0 10px;"><?php echo e($record->diagnosis); ?></div>
                        </div>
                    </div>
                    <p style="text-align: justify; text-wrap: wrap; margin-bottom: 10px;">
                        <span style="font-weight: bold;">Recommendations:</span>
                        <?php $__currentLoopData = $record->recommendation; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if($item === 'May go ahead with contemplated surgery'): ?>
                                <div style="margin-left: 20px; margin-top: 5px;"><?php echo e($item); ?></div>
                            <?php elseif($item === 'May go ahead with contemplated CT Scan with contrast'): ?>
                                <div style="margin-left: 20px; margin-top: 5px;"><?php echo e($item); ?></div>
                            <?php else: ?>  
                                <div style="margin-left: 40px; margin-top: 5px;"><?php echo e($item); ?></div>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </p>
                    <div style="text-align: justify; text-wrap: wrap; display: grid; grid-template-columns: 1fr 5fr; margin-bottom: 10px;">
                        <div>
                            <span style="font-weight: bold;">Others:</span>
                        </div>
                        <div style="text-wrap: wrap;">
                            <div style="border-bottom: 1px solid black; padding: 0 10px;"><?php echo e($record->others); ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="letter-footer" style="margin: 50px auto 0 auto;">
            <div style="display: grid; grid-template-columns: 2fr 1.5fr;">
                <div style="grid-column-start: 2; grid-column-end: 3; padding: 10px;">
                    <div style="border-bottom: 1px solid black; width: 80%; text-align: center;"></div>
                    <div style="margin-left: 15px; margin-top: 10px;"><?php echo e($record->physician); ?>, MD</div>
                    <div style="margin-left: 15px; margin-top: 5px;">License #: <span style="border-bottom: 1px solid black; padding: 0 5px;"><?php echo e($record->license_number); ?></span></div>
                    <div style="margin-left: 15px; margin-top: 5px;">PTR #: <span style="border-bottom: 1px solid black; padding: 0 5px;"><?php echo e($record->ptr); ?></span></div>
                </div>
            </div>
            
        </div>
    </div>
</div><?php /**PATH C:\Users\PC\Desktop\project\bital_emr\resources\views/patients/medical-clearances/document-template.blade.php ENDPATH**/ ?>