<div class="card card-outline card-alphamed mb-0">
    <div class="card-header p-0">
        <button class="btn btn-sm w-100 text-left py-1" type="button" data-toggle="collapse" data-target="#visiting-records-edit-<?php echo e($role->id); ?>">
            <span class="m-0 h6 font-weight-bold">Visiting Records <span class="float-right font-weight-light" style="font-size: 0.8rem;">-- Click to view</span></span>
        </button>
    </div>
    <div class="card-body p-0">
        <div class="collapse" id="visiting-records-edit-<?php echo e($role->id); ?>">
            <div class="p-3">
                <div class="form-group row mb-0">
                    <label for="view-visiting-record-select-edit-<?php echo e($role->id); ?>" class="col-sm-3 text-right col-form-label col-form-label-sm">View</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="view-visiting-record-sizing-sm-edit-<?php echo e($role->id); ?>"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="view-visiting-record-select-edit-<?php echo e($role->id); ?>" class="form-control" aria-label="visiting record input view" aria-describedby="view-visiting-record-sizing-sm-edit-<?php echo e($role->id); ?>">
                            <option <?php if($errors->has('update') ? in_array('view-visiting-record', json_decode(old('permission'))) : in_array('view-visiting-record', $role->permission)): echo 'selected'; endif; ?> value="view">On</option>
                            <option <?php if($errors->has('update') ? !in_array('view-visiting-record', json_decode(old('permission'))) : !in_array('view-visiting-record', $role->permission)): echo 'selected'; endif; ?> value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="create-visiting-record-select-edit-<?php echo e($role->id); ?>" class="col-sm-3 text-right col-form-label col-form-label-sm">Create</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="create-visiting-record-sizing-sm-edit-<?php echo e($role->id); ?>"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="create-visiting-record-select-edit-<?php echo e($role->id); ?>" class="form-control" aria-label="visiting record input create" aria-describedby="create-visiting-record-sizing-sm-edit-<?php echo e($role->id); ?>">
                            <option <?php if($errors->has('update') ? in_array('create-visiting-record', json_decode(old('permission'))) : in_array('create-visiting-record', $role->permission)): echo 'selected'; endif; ?> value="create">On</option>
                            <option <?php if($errors->has('update') ? !in_array('create-visiting-record', json_decode(old('permission'))) : !in_array('create-visiting-record', $role->permission)): echo 'selected'; endif; ?> value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="edit-visiting-record-select-edit-<?php echo e($role->id); ?>" class="col-sm-3 text-right col-form-label col-form-label-sm">Edit</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="edit-visiting-record-sizing-sm-edit-<?php echo e($role->id); ?>"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="edit-visiting-record-select-edit-<?php echo e($role->id); ?>" class="form-control" aria-label="visiting record input edit" aria-describedby="edit-visiting-record-sizing-sm-edit-<?php echo e($role->id); ?>">
                            <option <?php if($errors->has('update') ? in_array('edit-visiting-record', json_decode(old('permission'))) : in_array('edit-visiting-record', $role->permission)): echo 'selected'; endif; ?> value="edit">On</option>
                            <option <?php if($errors->has('update') ? !in_array('edit-visiting-record', json_decode(old('permission'))) : !in_array('edit-visiting-record', $role->permission)): echo 'selected'; endif; ?> value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="delete-visiting-record-select-edit-<?php echo e($role->id); ?>" class="col-sm-3 text-right col-form-label col-form-label-sm">Delete</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="delete-visiting-record-sizing-sm-edit-<?php echo e($role->id); ?>"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="delete-visiting-record-select-edit-<?php echo e($role->id); ?>" class="form-control" aria-label="visiting record input delete" aria-describedby="delete-visiting-record-sizing-sm-edit-<?php echo e($role->id); ?>">
                            <option <?php if($errors->has('update') ? in_array('delete-visiting-record', json_decode(old('permission'))) : in_array('delete-visiting-record', $role->permission)): echo 'selected'; endif; ?> value="delete">On</option>
                            <option <?php if($errors->has('update') ? !in_array('delete-visiting-record', json_decode(old('permission'))) : !in_array('delete-visiting-record', $role->permission)): echo 'selected'; endif; ?> value="Off">Off</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div><?php /**PATH C:\Users\PC\Desktop\project\alphamed-emr\resources\views/users/credentials/edit-cards/02-visiting-records.blade.php ENDPATH**/ ?>