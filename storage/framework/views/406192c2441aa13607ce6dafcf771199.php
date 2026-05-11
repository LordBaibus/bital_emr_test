<form id="delete-visiting-record-form-<?php echo e($record->id); ?>" method="POST" action="<?php echo e(route('visiting_records.delete', $record)); ?>" class="d-none">
    <?php echo csrf_field(); ?>
    <?php echo method_field('delete'); ?>
</form><?php /**PATH /home1/bmwaresd/public_html/bital_emr/resources/views/patients/visiting-records/delete.blade.php ENDPATH**/ ?>