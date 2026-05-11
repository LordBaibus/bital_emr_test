<form id="delete-tabulated-record-form-<?php echo e($record->id); ?>" method="POST" action="<?php echo e(route('tabulated_record.delete', $record)); ?>" class="d-none">
    <?php echo csrf_field(); ?>
    <?php echo method_field('delete'); ?>
</form><?php /**PATH C:\Users\PC\Desktop\project\bital_emr\resources\views/patients/tabulated-record/delete.blade.php ENDPATH**/ ?>