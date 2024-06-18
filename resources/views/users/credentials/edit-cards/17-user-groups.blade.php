<div class="card card-outline card-alphamed mb-0">
    <div class="card-header p-0">
        <button class="btn btn-sm w-100 text-left p-2" type="button" data-toggle="collapse" data-target="#user-groups-edit-{{ $role->id }}">
            <span class="m-0 h6 font-weight-bold">User Groups <span class="float-right font-weight-light" style="font-size: 0.8rem;">-- Click to view</span></span>
        </button>
    </div>
    <div class="card-body p-0">
        <div class="collapse" id="user-groups-edit-{{ $role->id }}">
            <div class="p-3">
                <div class="form-group row mb-0">
                    <label for="view-user-groups-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">View</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="view-user-groups-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="view-user-groups-select-edit-{{ $role->id }}" class="form-control" aria-label="user groups input view" aria-describedby="view-user-groups-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('view-user-gropus', json_decode(old('permission'))) : in_array('view-user-groups', $role->permission)) value="view">On</option>
                            <option @selected($errors->has('update') ? !in_array('view-user-gropus', json_decode(old('permission'))) : !in_array('view-user-groups', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="create-user-groups-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Create</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="create-user-groups-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="create-user-groups-select-edit-{{ $role->id }}" class="form-control" aria-label="user groups input create" aria-describedby="create-user-groups-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('create-user-gropus', json_decode(old('permission'))) : in_array('create-user-groups', $role->permission)) value="create">On</option>
                            <option @selected($errors->has('update') ? !in_array('create-user-gropus', json_decode(old('permission'))) : !in_array('create-user-groups', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="edit-user-groups-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Edit</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="edit-user-groups-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="edit-user-groups-select-edit-{{ $role->id }}" class="form-control" aria-label="user groups input edit" aria-describedby="edit-user-groups-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('edit-user-gropus', json_decode(old('permission'))) : in_array('edit-user-groups', $role->permission)) value="edit">On</option>
                            <option @selected($errors->has('update') ? !in_array('edit-user-gropus', json_decode(old('permission'))) : !in_array('edit-user-groups', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="delete-user-groups-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Delete</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="delete-user-groups-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="delete-user-groups-select-edit-{{ $role->id }}" class="form-control" aria-label="user groups input delete" aria-describedby="delete-user-groups-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('delete-user-gropus', json_decode(old('permission'))) : in_array('delete-user-groups', $role->permission)) value="delete">On</option>
                            <option @selected($errors->has('update') ? !in_array('delete-user-gropus', json_decode(old('permission'))) : !in_array('delete-user-groups', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>