<form id="delete-service-form-<?php echo e($record->id); ?>" method="POST" action="<?php echo e(route('services.delete', $record)); ?>" class="d-none">
    <?php echo csrf_field(); ?>
    <?php echo method_field('delete'); ?>
</form><?php /**PATH C:\xampp\htdocs\bital_emr\resources\views/references/services/delete.blade.php ENDPATH**/ ?>