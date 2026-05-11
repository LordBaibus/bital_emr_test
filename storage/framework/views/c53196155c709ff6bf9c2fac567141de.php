<form id="delete-visiting-record-form-<?php echo e($record->id); ?>" method="POST" action="<?php echo e(route('visiting_records.delete', $record)); ?>" class="d-none">
    <?php echo csrf_field(); ?>
    <?php echo method_field('delete'); ?>
</form><?php /**PATH C:\Users\PC\Desktop\project\alphamed-emr\resources\views/patients/visiting-records/delete.blade.php ENDPATH**/ ?>