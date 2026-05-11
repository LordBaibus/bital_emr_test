<form id="delete-laboratory-packages-form-<?php echo e($record->id); ?>" method="POST" action="<?php echo e(route('laboratory-packages.delete', $record)); ?>" class="d-none">
    <?php echo csrf_field(); ?>
    <?php echo method_field('delete'); ?>
</form><?php /**PATH C:\Users\PC\Desktop\project\bital_emr\resources\views/references/laboratory-packages/delete.blade.php ENDPATH**/ ?>