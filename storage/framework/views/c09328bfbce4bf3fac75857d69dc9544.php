<form id="delete-medical-clearance-form-<?php echo e($record->id); ?>" method="POST" action="<?php echo e(route('medical_clearances.delete', $record)); ?>" class="d-none">
    <?php echo csrf_field(); ?>
    <?php echo method_field('delete'); ?>
</form><?php /**PATH C:\Users\PC\Desktop\project\bital_emr\resources\views/patients/medical-clearances/delete.blade.php ENDPATH**/ ?>