<form id="delete-user-group-form-<?php echo e($role->id); ?>" method="POST" action="<?php echo e(route('user_credentials.delete', $role)); ?>">
    <?php echo csrf_field(); ?>
    <?php echo method_field('delete'); ?>
</form><?php /**PATH C:\Users\PC\Desktop\project\bital_emr\resources\views/users/credentials/delete.blade.php ENDPATH**/ ?>