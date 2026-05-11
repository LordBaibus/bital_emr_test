<div class="card card-outline card-alphamed mb-0">
    <div class="card-header p-0">
        <button class="btn btn-sm w-100 text-left py-1" type="button" data-toggle="collapse" data-target="#billing-catalog-edit-<?php echo e($role->id); ?>">
            <span class="m-0 h6 font-weight-bold">Billing Catalog<span class="float-right font-weight-light" style="font-size: 0.8rem;">-- Click to view</span></span>
        </button>
    </div>
    <div class="card-body p-0">
        <div class="collapse" id="billing-catalog-edit-<?php echo e($role->id); ?>">
            <div class="p-3">
                <div class="form-group row mb-0">
                    <label for="view-billing-catalog-edit-<?php echo e($role->id); ?>-select" class="col-sm-3 text-right col-form-label col-form-label-sm">View</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="view-billing-catalog-sizing-sm-edit-<?php echo e($role->id); ?>"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="view-billing-catalog-edit-<?php echo e($role->id); ?>-select" class="form-control" aria-label="billing catalog input view" aria-describedby="view-billing-catalog-sizing-sm-edit-<?php echo e($role->id); ?>">
                            <option <?php if($errors->has('update') ? in_array('view-billing-catalog', json_decode(old('permission'))) : in_array('view-billing-catalog', $role->permission)): echo 'selected'; endif; ?> value="view">On</option>
                            <option <?php if($errors->has('update') ? !in_array('view-billing-catalog', json_decode(old('permission'))) : !in_array('view-billing-catalog', $role->permission) ): echo 'selected'; endif; ?> value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="create-billing-catalog-select-edit-<?php echo e($role->id); ?>" class="col-sm-3 text-right col-form-label col-form-label-sm">Create</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="create-billing-catalog-sizing-sm-edit-<?php echo e($role->id); ?>"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="create-billing-catalog-select-edit-<?php echo e($role->id); ?>" class="form-control" aria-label="billing catalog input create" aria-describedby="create-billing-catalog-sizing-sm-edit-<?php echo e($role->id); ?>">
                            <option <?php if($errors->has('update') ? in_array('create-billing-catalog', json_decode(old('permission'))) : in_array('create-billing-catalog', $role->permission) ): echo 'selected'; endif; ?> value="create">On</option>
                            <option <?php if($errors->has('update') ? !in_array('create-billing-catalog', json_decode(old('permission'))) : !in_array('create-billing-catalog', $role->permission) ): echo 'selected'; endif; ?> value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="edit-billing-catalog-select-edit-<?php echo e($role->id); ?>" class="col-sm-3 text-right col-form-label col-form-label-sm">Edit</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="edit-billing-catalog-sizing-sm-edit-<?php echo e($role->id); ?>"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="edit-billing-catalog-select-edit-<?php echo e($role->id); ?>" class="form-control" aria-label="billing catalog input edit" aria-describedby="edit-billing-catalog-sizing-sm-edit-<?php echo e($role->id); ?>">
                            <option <?php if($errors->has('update') ? in_array('edit-billing-catalog', json_decode(old('permission'))) : in_array('edit-billing-catalog', $role->permission) ): echo 'selected'; endif; ?> value="edit">On</option>
                            <option <?php if($errors->has('update') ? !in_array('edit-billing-catalog', json_decode(old('permission'))) : !in_array('edit-billing-catalog', $role->permission) ): echo 'selected'; endif; ?> value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="delete-billing-catalog-select-edit-<?php echo e($role->id); ?>" class="col-sm-3 text-right col-form-label col-form-label-sm">Delete</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="delete-billing-catalog-sizing-sm-edit-<?php echo e($role->id); ?>"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="delete-billing-catalog-select-edit-<?php echo e($role->id); ?>" class="form-control" aria-label="billing catalog input delete" aria-describedby="delete-billing-catalog-sizing-sm-edit-<?php echo e($role->id); ?>">
                            <option <?php if($errors->has('update') ? in_array('delete-billing-catalog', json_decode(old('permission'))) : in_array('delete-billing-catalog', $role->permission) ): echo 'selected'; endif; ?> value="delete">On</option>
                            <option <?php if($errors->has('update') ? !in_array('delete-billing-catalog', json_decode(old('permission'))) : !in_array('delete-billing-catalog', $role->permission) ): echo 'selected'; endif; ?> value="Off">Off</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div><?php /**PATH C:\Users\PC\Desktop\project\alphamed-emr\resources\views/users/credentials/edit-cards/07-billing-catalog.blade.php ENDPATH**/ ?>