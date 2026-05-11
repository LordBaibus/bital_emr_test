<div class="card card-outline card-alphamed mb-0">
    <div class="card-header p-0">
        <button class="btn btn-sm w-100 text-left p-2" type="button" data-toggle="collapse" data-target="#user-credentials-edit-<?php echo e($role->id); ?>">
            <span class="m-0 h6 font-weight-bold">User Groups <span class="float-right font-weight-light" style="font-size: 0.8rem;">-- Click to view</span></span>
        </button>
    </div>
    <div class="card-body p-0">
        <div class="collapse" id="user-credentials-edit-<?php echo e($role->id); ?>">
            <div class="p-3">
                <div class="form-group row mb-0">
                    <label for="view-user-credentials-select-edit-<?php echo e($role->id); ?>" class="col-sm-3 text-right col-form-label col-form-label-sm">View</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="view-user-credentials-sizing-sm-edit-<?php echo e($role->id); ?>"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="view-user-credentials-select-edit-<?php echo e($role->id); ?>" class="form-control" aria-label="user credentials input view" aria-describedby="view-user-credentials-sizing-sm-edit-<?php echo e($role->id); ?>">
                            <option <?php if($errors->has('update') ? in_array('view-user-gropus', json_decode(old('permission'))) : in_array('view-user-credentials', $role->permission)): echo 'selected'; endif; ?> value="view">On</option>
                            <option <?php if($errors->has('update') ? !in_array('view-user-gropus', json_decode(old('permission'))) : !in_array('view-user-credentials', $role->permission)): echo 'selected'; endif; ?> value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="create-user-credentials-select-edit-<?php echo e($role->id); ?>" class="col-sm-3 text-right col-form-label col-form-label-sm">Create</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="create-user-credentials-sizing-sm-edit-<?php echo e($role->id); ?>"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="create-user-credentials-select-edit-<?php echo e($role->id); ?>" class="form-control" aria-label="user credentials input create" aria-describedby="create-user-credentials-sizing-sm-edit-<?php echo e($role->id); ?>">
                            <option <?php if($errors->has('update') ? in_array('create-user-gropus', json_decode(old('permission'))) : in_array('create-user-credentials', $role->permission)): echo 'selected'; endif; ?> value="create">On</option>
                            <option <?php if($errors->has('update') ? !in_array('create-user-gropus', json_decode(old('permission'))) : !in_array('create-user-credentials', $role->permission)): echo 'selected'; endif; ?> value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="edit-user-credentials-select-edit-<?php echo e($role->id); ?>" class="col-sm-3 text-right col-form-label col-form-label-sm">Edit</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="edit-user-credentials-sizing-sm-edit-<?php echo e($role->id); ?>"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="edit-user-credentials-select-edit-<?php echo e($role->id); ?>" class="form-control" aria-label="user credentials input edit" aria-describedby="edit-user-credentials-sizing-sm-edit-<?php echo e($role->id); ?>">
                            <option <?php if($errors->has('update') ? in_array('edit-user-gropus', json_decode(old('permission'))) : in_array('edit-user-credentials', $role->permission)): echo 'selected'; endif; ?> value="edit">On</option>
                            <option <?php if($errors->has('update') ? !in_array('edit-user-gropus', json_decode(old('permission'))) : !in_array('edit-user-credentials', $role->permission)): echo 'selected'; endif; ?> value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="delete-user-credentials-select-edit-<?php echo e($role->id); ?>" class="col-sm-3 text-right col-form-label col-form-label-sm">Delete</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="delete-user-credentials-sizing-sm-edit-<?php echo e($role->id); ?>"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="delete-user-credentials-select-edit-<?php echo e($role->id); ?>" class="form-control" aria-label="user credentials input delete" aria-describedby="delete-user-credentials-sizing-sm-edit-<?php echo e($role->id); ?>">
                            <option <?php if($errors->has('update') ? in_array('delete-user-gropus', json_decode(old('permission'))) : in_array('delete-user-credentials', $role->permission)): echo 'selected'; endif; ?> value="delete">On</option>
                            <option <?php if($errors->has('update') ? !in_array('delete-user-gropus', json_decode(old('permission'))) : !in_array('delete-user-credentials', $role->permission)): echo 'selected'; endif; ?> value="Off">Off</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div><?php /**PATH C:\Users\PC\Desktop\project\alphamed-emr\resources\views/users/credentials/edit-cards/12-user-credentials.blade.php ENDPATH**/ ?>