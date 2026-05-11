<form id="delete-laboratory-request-form-<?php echo e($record->id); ?>" method="POST" action="<?php echo e(route('laboratory_requests.delete', $record)); ?>" class="d-none">
    <?php echo csrf_field(); ?>
    <?php echo method_field('delete'); ?>
</form><?php /**PATH C:\Users\PC\Desktop\project\bital_emr\resources\views/patients/laboratory-requests/delete.blade.php ENDPATH**/ ?>