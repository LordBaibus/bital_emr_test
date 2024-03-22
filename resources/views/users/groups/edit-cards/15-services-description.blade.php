<div class="card card-outline card-alphamed mb-0">
    <div class="card-header p-0">
        <button class="btn btn-sm w-100 text-left p-2" type="button" data-toggle="collapse" data-target="#services-description-edit-{{ $role->id }}">
            <span class="m-0 h6 font-weight-bold">Services Description <span class="float-right font-weight-light" style="font-size: 0.8rem;">-- Click to view</span></span>
        </button>
    </div>
    <div class="card-body p-0">
        <div class="collapse" id="services-description-edit-{{ $role->id }}">
            <div class="p-3">
                <div class="form-group row mb-0">
                    <label for="view-services-description-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">View</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="view-services-description-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="view-services-description-select-edit-{{ $role->id }}" class="form-control" aria-label="services description input view" aria-describedby="view-services-description-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('view-services-description', json_decode(old('permission'))) : in_array('view-services-description', $role->permission)) value="view">On</option>
                            <option @selected($errors->has('update') ? !in_array('view-services-description', json_decode(old('permission'))) : !in_array('view-services-description', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="create-services-description-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Create</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="create-services-description-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="create-services-description-select-edit-{{ $role->id }}" class="form-control" aria-label="services description input create" aria-describedby="create-services-description-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('create-services-description', json_decode(old('permission'))) : in_array('create-services-description', $role->permission)) value="create">On</option>
                            <option @selected($errors->has('update') ? !in_array('create-services-description', json_decode(old('permission'))) : !in_array('create-services-description', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="edit-services-description-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Edit</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="edit-services-description-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="edit-services-description-select-edit-{{ $role->id }}" class="form-control" aria-label="services description input edit" aria-describedby="edit-services-description-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('edit-services-description', json_decode(old('permission'))) : in_array('edit-services-description', $role->permission)) value="edit">On</option>
                            <option @selected($errors->has('update') ? !in_array('edit-services-description', json_decode(old('permission'))) : !in_array('edit-services-description', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="delete-services-description-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Delete</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="delete-services-description-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="delete-services-description-select-edit-{{ $role->id }}" class="form-control" aria-label="services description input delete" aria-describedby="delete-services-description-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('delete-services-description', json_decode(old('permission'))) : in_array('delete-services-description', $role->permission)) value="delete">On</option>
                            <option @selected($errors->has('update') ? !in_array('delete-services-description', json_decode(old('permission'))) : !in_array('delete-services-description', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>