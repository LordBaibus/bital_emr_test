<form id="delete-diagnosis-form-<?php echo e($record->id); ?>" method="POST" action="<?php echo e(route('diagnosis.delete', $record)); ?>" class="d-none">
    <?php echo csrf_field(); ?>
    <?php echo method_field('delete'); ?>
</form><?php /**PATH C:\Users\PC\Desktop\project\alphamed-emr\resources\views/references/diagnosis/delete.blade.php ENDPATH**/ ?>