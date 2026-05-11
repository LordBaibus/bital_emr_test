<div class="modal fade" id="edit-laboratory-packages-modal-<?php echo e($record->id); ?>" data-backdrop="static" keyboard="false" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed p-2 text-white align-items-center">
                <h5 class="modal-title">Edit Laboratory Packages</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="edit-laboratory-packages-form-<?php echo e($record->id); ?>" method="POST" action="<?php echo e(route('laboratory-packages.update', $record)); ?>">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <div class="form-group row mb-1">
                        <label for="name_<?php echo e($record->id); ?>" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Laboratory Packages Name:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            <input type="text" id="name" name="name" placeholder="Laboratory Packages Name"
                                value="<?php echo e($errors->has('update') ? old('name') : $record->name); ?>" required 
                                class="form-control <?php if($errors->has('update')): ?> <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>">
                        </div>
                    </div>
                    
                    <div class="form-group row mb-1">
                        <label for="description_<?php echo e($record->id); ?>" class="col-sm-12 col-form-label col-form-label-sm">Description:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            <input type="text" id="description" name="description" placeholder="Description" 
                                value="<?php echo e($errors->has('update') ? old('description') : $record->description); ?>"
                                class="form-control <?php if($errors->has('update')): ?> <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>">
                        </div>
                    </div>

                    <div class="form-group row mb-1">
                        <label for="description" class="col-sm-12 col-form-label col-form-label-sm">Package:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>        
                             <input type="text" id="status" name="status" placeholder="Status" 
                            value="<?php echo e($errors->has('update') ? old('status') : $record->status); ?>"
                            class="form-control <?php if($errors->has('store')): ?> <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>">
                       
                          
                        </div>
                    </div>

                 
                </form>
            </div>
            <div class="modal-footer p-2">
                <button type="button" onclick="sendUpdateLaboratory(<?php echo e($record->id); ?>)" class="btn btn-success btn-sm">
                    <i class="fas fa-check mr-1"></i>
                    Save
                </button>
                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm">
                    <i class="fas fa-times mr-1"></i>
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div><?php /**PATH C:\Users\PC\Desktop\project\alphamed-emr\resources\views/references/laboratory-packages/edit.blade.php ENDPATH**/ ?>