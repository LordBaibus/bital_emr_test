<div class="card card-outline card-alphamed mb-0">
    <div class="card-header p-0">
        <button class="btn btn-sm w-100 text-left py-1" type="button" data-toggle="collapse" data-target="#appointments">
            <span class="m-0 h6 font-weight-bold">Appointments <span class="float-right font-weight-light" style="font-size: 0.8rem;">-- Click to view</span></span>
        </button>
    </div>
    <div class="card-body p-0">
        <div class="collapse" id="appointments">
            <div class="p-3">
                <div class="form-group row mb-0">
                    <label for="view-appointments-select" class="col-sm-3 text-right col-form-label col-form-label-sm">View</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="view-appointments-sizing-sm"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="view-appointments-select" class="form-control" aria-label="appointments input view" aria-describedby="view-appointments-sizing-sm">
                            <option <?php if($errors->has('store') ? in_array('view-appointments', json_decode(old('permission'))) : false ): echo 'selected'; endif; ?> value="view">On</option>
                            <option <?php if($errors->has('store') ? !in_array('view-appointments', json_decode(old('permission'))) : true ): echo 'selected'; endif; ?> value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="create-appointments-select" class="col-sm-3 text-right col-form-label col-form-label-sm">Create</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="create-appointments-sizing-sm"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="create-appointments-select" class="form-control" aria-label="appointments input create" aria-describedby="create-appointments-sizing-sm">
                            <option <?php if($errors->has('store') ? in_array('create-appointments', json_decode(old('permission'))) : false ): echo 'selected'; endif; ?> value="create">On</option>
                            <option <?php if($errors->has('store') ? !in_array('create-appointments', json_decode(old('permission'))) : true ): echo 'selected'; endif; ?> value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="edit-appointments-select" class="col-sm-3 text-right col-form-label col-form-label-sm">Edit</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="edit-appointments-sizing-sm"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="edit-appointments-select" class="form-control" aria-label="appointments input edit" aria-describedby="edit-appointments-sizing-sm">
                            <option <?php if($errors->has('store') ? in_array('edit-appointments', json_decode(old('permission'))) : false ): echo 'selected'; endif; ?> value="edit">On</option>
                            <option <?php if($errors->has('store') ? !in_array('edit-appointments', json_decode(old('permission'))) : true ): echo 'selected'; endif; ?> value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="delete-appointments-select" class="col-sm-3 text-right col-form-label col-form-label-sm">Delete</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="delete-appointments-sizing-sm"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="delete-appointments-select" class="form-control" aria-label="appointments input delete" aria-describedby="delete-appointments-sizing-sm">
                            <option <?php if($errors->has('store') ? in_array('delete-appointments', json_decode(old('permission'))) : false ): echo 'selected'; endif; ?> value="delete">On</option>
                            <option <?php if($errors->has('store') ? !in_array('delete-appointments', json_decode(old('permission'))) : true ): echo 'selected'; endif; ?> value="Off">Off</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div><?php /**PATH C:\Users\PC\Desktop\project\alphamed-emr\resources\views/users/credentials/cards/09-appointments.blade.php ENDPATH**/ ?>