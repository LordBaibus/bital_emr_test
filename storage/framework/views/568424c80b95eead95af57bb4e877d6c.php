<div class="modal fade" id="edit-user-group-<?php echo e($role->id); ?>" data-backdrop="static" keyboard="false" tab-index="-1">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-alphamed p-2 text-white align-items-center">
                <h5 class="modal-title">Edit User Group</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="edit-user-group-form-<?php echo e($role->id); ?>" method="POST" action="<?php echo e(route('user_credentials.update', $role)); ?>" autocomplete="on">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <div class="form-group row mb-1">
                        <label for="name" class="col-sm-3 col-form-label">User Credential Name</label>
                        <div class="col-sm-9 input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                            </div>
                            <input type="text" id="edit-name-<?php echo e($role->id); ?>" name="name" class="form-control <?php if($errors->has('update')): ?> <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>" placeholder="User group name" value="<?php echo e($errors->has('update') ? old('name') : $role->name); ?>">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="description" class="col-sm-3 col-form-label">Description</label>
                        <div class="col-sm-9 input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-paper-plane"></i></span>
                            </div>
                            <textarea type="text" id="edit-description-<?php echo e($role->id); ?>" name="description" class="form-control <?php if($errors->has('update')): ?> <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>" placeholder="Description"><?php echo e($errors->has('update') ? old('description') : $role->description); ?></textarea>
                        </div>
                    </div>
                    <div class="card card-outline card-alphamed mb-0">
                        <div class="card-header text-center py-2">
                            <h6 class="m-0 font-weight-bold">User Permissions</h6>
                        </div>

                        <?php $__currentLoopData = glob(base_path() . '/resources/views/users/credentials/edit-cards/*.blade.php'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php echo $__env->make('users.credentials.edit-cards.' . basename(str_replace('.blade.php', '', $file)), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <input type="hidden" id="edit-permissions-<?php echo e($role->id); ?>" name="permission" value="">
                </form>
            </div>
            <div class="modal-footer p-2">
                <button type="button" onclick="updateRecord(<?php echo e($role->id); ?>)" form="new-user-group-form" class="btn btn-success btn-sm">
                    <i class="fas fa-check mr-1"></i>
                    <?php echo e(__('Save')); ?>

                </button>
                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm">
                    <i class="fas fa-times mr-1"></i>
                    <?php echo e(__('Cancel')); ?>

                </button>
            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\Users\PC\Desktop\project\alphamed-emr\resources\views/users/credentials/edit.blade.php ENDPATH**/ ?>