<form id="delete-prescription-form-<?php echo e($record->id); ?>" method="POST" action="<?php echo e(route('prescriptions.delete', $record)); ?>">
    <?php echo csrf_field(); ?>
    <?php echo method_field('delete'); ?>
</form><?php /**PATH C:\Users\PC\Desktop\project\bital_emr\resources\views/patients/prescriptions/delete.blade.php ENDPATH**/ ?>