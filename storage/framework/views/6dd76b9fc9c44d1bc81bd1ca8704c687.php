<form id="delete-medications-form-<?php echo e($record->id); ?>" method="POST" action="<?php echo e(route('medications.delete', $record)); ?>" class="d-none">
    <?php echo csrf_field(); ?>
    <?php echo method_field('delete'); ?>
</form><?php /**PATH C:\Users\PC\Desktop\project\bital_emr\resources\views/references/medications/delete.blade.php ENDPATH**/ ?>