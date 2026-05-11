<div id="prescription-document-<?php echo e($record->id); ?>" style="display: none; margin: 0;">
    <div class="container" style="font-family: sans-serif; width: 100%;">
        <div style="display: flex; justify-content: space-around;">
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

        <div style="text-align: center;">
            <h3>Prescriptions</h3>
        </div>

        <div style="display: flex; justify-content: space-between;">
            <div style="margin: 0;">
                <p style="margin: 0;">Patient name: <span style="font-weight: bold"><?php echo e(strtoupper($patient->full_name)); ?></span></p>
            </div>
            <div style="margin: 0;">
                <p style="margin: 0;">Age: <?php echo e($patient->age); ?></p>
            </div>
            <div style="margin: 0;">
                <p style="margin: 0;">Sex: <?php echo e($patient->gender); ?></p>
            </div>
            <div style="margin: 0;">
                <p style="margin: 0;">Date: <?php echo e($record->date_prescribed->format('m/d/Y')); ?></p>
            </div>
        </div>

        <table style="width: 100%; font-size: 1rem; margin: 10px 0; border-collapse: collapse;">
            <thead>
                <tr style="text-align: left; font-size: 1.2rem;">
                    <th style="width: 35%; padding: 5px; border: 1px solid lightgray">MEDICATION</th>
                    <th style="width: 5%; padding: 5px; border: 1px solid lightgray">QTY</th>
                    <th style="width: 5%; padding: 5px; border: 1px solid lightgray">AM</th>
                    <th style="width: 5%; padding: 5px; border: 1px solid lightgray">NN</th>
                    <th style="width: 5%; padding: 5px; border: 1px solid lightgray">PM</th>
                    <th style="width: 10%; padding: 5px; border: 1px solid lightgray">BEDTIME</th>
                    <th style="width: 35%; padding: 5px; border: 1px solid lightgray">REMARKS</th>
                </tr>
            </thead>
            <tbody>
<?php $__currentLoopData = $record->medication; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php if($data || $record->quantity[$index] || $record->am[$index] || $record->nn[$index] || $record->pm[$index] || $record->bedtime[$index] || $record->remarks[$index]): ?>
        <tr>
            <td style="padding: 5px; border: 1px solid lightgray"><?php echo e($data); ?></td>
            <td style="padding: 5px; border: 1px solid lightgray"><?php echo e($record->quantity[$index] ?? 0); ?></td>
            <td style="padding: 5px; border: 1px solid lightgray"><?php echo e($record->am[$index] ?? 0); ?></td>
            <td style="padding: 5px; border: 1px solid lightgray"><?php echo e($record->nn[$index] ?? 0); ?></td>
            <td style="padding: 5px; border: 1px solid lightgray"><?php echo e($record->pm[$index] ?? 0); ?></td>
            <td style="padding: 5px; border: 1px solid lightgray"><?php echo e($record->bedtime[$index] ?? 0); ?></td>
            <td style="padding: 5px; border: 1px solid lightgray"><?php echo e($record->remarks[$index]); ?></td>
        </tr>
    <?php endif; ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
        <br>
        <div style="display: flex; justify-content: end;">
            <p style="margin: 0; justify-content: end;">Follow-up appointment: <?php echo e($record->appointment_date->format('m/d/Y')); ?></p>
        </div>
 

        <div style="display: flex; justify-content: end;">
            <div style="border: 1px solid lightgray; border-radius: 10px; padding: 15px 30px; bottom: 10; text-align: center;">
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



<?php /**PATH C:\Users\PC\Desktop\project\bital_emr\resources\views/patients/prescriptions/document-template.blade.php ENDPATH**/ ?>