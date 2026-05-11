<div id="laboratory-image-<?php echo e($record->id); ?>" style="display: none; margin: 0;">
    <?php if($record->laboratory_image): ?>
        <?php $__currentLoopData = explode('(ending)', rtrim($record->laboratory_image, '(ending)')); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="container" style="width: 100%;">
                <img src="<?php echo e($image); ?>" style="width: 100%; height: 100%; margin: 3px; transform: rotate(<?php echo e($record->image_rotation); ?>deg);">
            </div>
            
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>
</div><?php /**PATH C:\Users\PC\Desktop\project\bital_emr\resources\views/patients/laboratory-records/document-template.blade.php ENDPATH**/ ?>