<form id="delete-laboratory-record-form-<?php echo e($record->id); ?>" method="POST" action="<?php echo e(route('laboratory_records.delete', $record)); ?>">
    <?php echo csrf_field(); ?>
    <?php echo method_field('delete'); ?>
</form><?php /**PATH C:\Users\PC\Desktop\project\bital_emr\resources\views/patients/laboratory-records/delete.blade.php ENDPATH**/ ?>