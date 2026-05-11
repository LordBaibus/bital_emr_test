<form id="delete-billing-form-<?php echo e($record->id); ?>" action="<?php echo e(route('billings.delete', $record)); ?>" method="POST" class="d-none">
    <?php echo csrf_field(); ?>
    <?php echo method_field('delete'); ?>
</form><?php /**PATH C:\Users\PC\Desktop\project\alphamed-emr\resources\views/patients/billings/delete.blade.php ENDPATH**/ ?>