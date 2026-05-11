<div class="card card-outline card-alphamed mb-0">
    <div class="card-header p-0">
        <button class="btn btn-sm w-100 text-left py-1" type="button" data-toggle="collapse" data-target="#laboratory-request-edit-<?php echo e($role->id); ?>">
            <span class="m-0 h6 font-weight-bold">Laboratory Request <span class="float-right font-weight-light" style="font-size: 0.8rem;">-- Click to view</span></span>
        </button>
    </div>
    <div class="card-body p-0">
        <div class="collapse" id="laboratory-request-edit-<?php echo e($role->id); ?>">
            <div class="p-3">
                <div class="form-group row mb-0">
                    <label for="view-laboratory-request-select-edit-<?php echo e($role->id); ?>" class="col-sm-3 text-right col-form-label col-form-label-sm">View</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="view-laboratory-request-sizing-sm-edit-<?php echo e($role->id); ?>"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="view-laboratory-request-select-edit-<?php echo e($role->id); ?>" class="form-control" aria-label="laboratory request input view" aria-describedby="view-laboratory-request-sizing-sm-edit-<?php echo e($role->id); ?>">
                            <option <?php if($errors->has('update') ? in_array('view-laboratory-request', json_decode(old('permission'))) : in_array('view-laboratory-request', $role->permission)): echo 'selected'; endif; ?> value="view">On</option>
                            <option <?php if($errors->has('update') ? !in_array('view-laboratory-request', json_decode(old('permission'))) : !in_array('view-laboratory-request', $role->permission)): echo 'selected'; endif; ?> value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="create-laboratory-request-select-edit-<?php echo e($role->id); ?>" class="col-sm-3 text-right col-form-label col-form-label-sm">Create</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="create-laboratory-request-sizing-sm-edit-<?php echo e($role->id); ?>"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="create-laboratory-request-select-edit-<?php echo e($role->id); ?>" class="form-control" aria-label="laboratory request input create" aria-describedby="create-laboratory-request-sizing-sm-edit-<?php echo e($role->id); ?>">
                            <option <?php if($errors->has('update') ? in_array('create-laboratory-request', json_decode(old('permission'))) : in_array('create-laboratory-request', $role->permission)): echo 'selected'; endif; ?> value="create">On</option>
                            <option <?php if($errors->has('update') ? !in_array('create-laboratory-request', json_decode(old('permission'))) : !in_array('create-laboratory-request', $role->permission)): echo 'selected'; endif; ?> value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="edit-laboratory-request-select-edit-<?php echo e($role->id); ?>" class="col-sm-3 text-right col-form-label col-form-label-sm">Edit</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="edit-laboratory-request-sizing-sm-edit-<?php echo e($role->id); ?>"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="edit-laboratory-request-select-edit-<?php echo e($role->id); ?>" class="form-control" aria-label="laboratory request input edit" aria-describedby="edit-laboratory-request-sizing-sm-edit-<?php echo e($role->id); ?>">
                            <option <?php if($errors->has('update') ? in_array('edit-laboratory-request', json_decode(old('permission'))) : in_array('edit-laboratory-request', $role->permission)): echo 'selected'; endif; ?> value="edit">On</option>
                            <option <?php if($errors->has('update') ? !in_array('edit-laboratory-request', json_decode(old('permission'))) : !in_array('edit-laboratory-request', $role->permission)): echo 'selected'; endif; ?> value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="delete-laboratory-request-select-edit-<?php echo e($role->id); ?>" class="col-sm-3 text-right col-form-label col-form-label-sm">Delete</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="delete-laboratory-request-sizing-sm-edit-<?php echo e($role->id); ?>"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="delete-laboratory-request-select-edit-<?php echo e($role->id); ?>" class="form-control" aria-label="laboratory request input delete" aria-describedby="delete-laboratory-request-sizing-sm-edit-<?php echo e($role->id); ?>">
                            <option <?php if($errors->has('update') ? in_array('delete-laboratory-request', json_decode(old('permission'))) : in_array('delete-laboratory-request', $role->permission)): echo 'selected'; endif; ?> value="delete">On</option>
                            <option <?php if($errors->has('update') ? !in_array('delete-laboratory-request', json_decode(old('permission'))) : !in_array('delete-laboratory-request', $role->permission)): echo 'selected'; endif; ?> value="Off">Off</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div><?php /**PATH C:\Users\PC\Desktop\project\alphamed-emr\resources\views/users/credentials/edit-cards/05-laboratory-request.blade.php ENDPATH**/ ?>