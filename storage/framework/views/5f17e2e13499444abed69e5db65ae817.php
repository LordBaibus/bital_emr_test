<form id="delete-user-account-form-<?php echo e($user->id); ?>" method="POST" action="<?php echo e(route('user_accounts.delete', $user)); ?>">
    <?php echo csrf_field(); ?>
    <?php echo method_field('delete'); ?>
</form><?php /**PATH C:\xampp\htdocs\bital_emr\resources\views/users/accounts/delete.blade.php ENDPATH**/ ?>