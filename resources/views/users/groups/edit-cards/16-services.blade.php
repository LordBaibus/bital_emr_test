<div class="card card-outline card-alphamed mb-0">
    <div class="card-header p-0">
        <button class="btn btn-sm w-100 text-left p-2" type="button" data-toggle="collapse" data-target="#services-edit-{{ $role->id }}">
            <span class="m-0 h6 font-weight-bold">Services <span class="float-right font-weight-light" style="font-size: 0.8rem;">-- Click to view</span></span>
        </button>
    </div>
    <div class="card-body p-0">
        <div class="collapse" id="services-edit-{{ $role->id }}">
            <div class="p-3">
                <div class="form-group row mb-0">
                    <label for="view-services-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">View</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="view-services-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="view-services-select-edit-{{ $role->id }}" class="form-control" aria-label="services input view" aria-describedby="view-services-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('view-services', json_decode(old('permission'))) : in_array('view-services', $role->permission)) value="view">On</option>
                            <option @selected($errors->has('update') ? !in_array('view-services', json_decode(old('permission'))) : !in_array('view-services', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="create-services-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Create</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="create-services-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="create-services-select-edit-{{ $role->id }}" class="form-control" aria-label="services input create" aria-describedby="create-services-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('create-services', json_decode(old('permission'))) : in_array('create-services', $role->permission)) value="create">On</option>
                            <option @selected($errors->has('update') ? !in_array('create-services', json_decode(old('permission'))) : !in_array('create-services', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="edit-services-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Edit</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="edit-services-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="edit-services-select-edit-{{ $role->id }}" class="form-control" aria-label="services input edit" aria-describedby="edit-services-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('edit-services', json_decode(old('permission'))) : in_array('edit-services', $role->permission)) value="edit">On</option>
                            <option @selected($errors->has('update') ? !in_array('edit-services', json_decode(old('permission'))) : !in_array('edit-services', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="delete-services-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Delete</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="delete-services-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="delete-services-select-edit-{{ $role->id }}" class="form-control" aria-label="services input delete" aria-describedby="delete-services-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('delete-services', json_decode(old('permission'))) : in_array('delete-services', $role->permission)) value="delete">On</option>
                            <option @selected($errors->has('update') ? !in_array('delete-services', json_decode(old('permission'))) : !in_array('delete-services', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>