<div class="card card-outline card-alphamed mb-0">
    <div class="card-header p-0">
        <button class="btn btn-sm w-100 text-left p-2" type="button" data-toggle="collapse" data-target="#user-accounts-edit-{{ $role->id }}">
            <span class="m-0 h6 font-weight-bold">User Accounts <span class="float-right font-weight-light" style="font-size: 0.8rem;">-- Click to view</span></span>
        </button>
    </div>
    <div class="card-body p-0">
        <div class="collapse" id="user-accounts-edit-{{ $role->id }}">
            <div class="p-3">
                <div class="form-group row mb-0">
                    <label for="view-user-accounts-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">View</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="view-user-accounts-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="view-user-accounts-select-edit-{{ $role->id }}" class="form-control" aria-label="user accounts input view" aria-describedby="view-user-accounts-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('view-user-accounts', json_decode(old('permission'))) : in_array('view-user-accounts', $role->permission)) value="view">On</option>
                            <option @selected($errors->has('update') ? !in_array('view-user-accounts', json_decode(old('permission'))) : !in_array('view-user-accounts', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="create-user-accounts-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Create</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="create-user-accounts-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="create-user-accounts-select-edit-{{ $role->id }}" class="form-control" aria-label="user accounts input create" aria-describedby="create-user-accounts-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('create-user-accounts', json_decode(old('permission'))) : in_array('create-user-accounts', $role->permission)) value="create">On</option>
                            <option @selected($errors->has('update') ? !in_array('create-user-accounts', json_decode(old('permission'))) : !in_array('create-user-accounts', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="edit-user-accounts-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Edit</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="edit-user-accounts-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="edit-user-accounts-select-edit-{{ $role->id }}" class="form-control" aria-label="user accounts input edit" aria-describedby="edit-user-accounts-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('edit-user-accounts', json_decode(old('permission'))) : in_array('edit-user-accounts', $role->permission)) value="edit">On</option>
                            <option @selected($errors->has('update') ? !in_array('edit-user-accounts', json_decode(old('permission'))) : !in_array('edit-user-accounts', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="delete-user-accounts-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Delete</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="delete-user-accounts-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="delete-user-accounts-select-edit-{{ $role->id }}" class="form-control" aria-label="user accounts input delete" aria-describedby="delete-user-accounts-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('delete-user-accounts', json_decode(old('permission'))) : in_array('delete-user-accounts', $role->permission)) value="delete">On</option>
                            <option @selected($errors->has('update') ? !in_array('delete-user-accounts', json_decode(old('permission'))) : !in_array('delete-user-accounts', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>