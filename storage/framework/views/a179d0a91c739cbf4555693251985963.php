<form id="delete-patient-form-<?php echo e($patient->id); ?>" action="<?php echo e(route('patients.delete', $patient)); ?>" class="d-none" method="POST">
    <?php echo csrf_field(); ?>
    <?php echo method_field('delete'); ?>
</form><?php /**PATH C:\Users\PC\Desktop\project\alphamed-emr\resources\views/patients/patient-informations/delete.blade.php ENDPATH**/ ?>