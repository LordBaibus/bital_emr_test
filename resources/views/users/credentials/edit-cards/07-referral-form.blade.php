<div class="card card-outline card-alphamed mb-0">
    <div class="card-header p-0">
        <button class="btn btn-sm w-100 text-left p-2" type="button" data-toggle="collapse" data-target="#referral-form-edit-{{ $role->id }}">
            <span class="m-0 h6 font-weight-bold">Request Form : Referral Form <span class="float-right font-weight-light" style="font-size: 0.8rem;">-- Click to view</span></span>
        </button>
    </div>
    <div class="card-body p-0">
        <div class="collapse" id="referral-form-edit-{{ $role->id }}">
            <div class="p-3">
                <div class="form-group row mb-0">
                    <label for="view-referral-form-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">View</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="view-referral-form-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="view-referral-form-select-edit-{{ $role->id }}" class="form-control" aria-label="referral input view" aria-describedby="view-referral-form-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('view-referral-form', json_decode(old('permission'))) : in_array('view-referral-form', $role->permission)) value="view">On</option>
                            <option @selected($errors->has('update') ? !in_array('view-referral-form', json_decode(old('permission'))) : !in_array('view-referral-form', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="create-referral-form-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Create</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="create-referral-form-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="create-referral-form-select-edit-{{ $role->id }}" class="form-control" aria-label="referral input create" aria-describedby="create-referral-form-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('create-referral-form', json_decode(old('permission'))) : in_array('create-referral-form', $role->permission)) value="create">On</option>
                            <option @selected($errors->has('update') ? !in_array('create-referral-form', json_decode(old('permission'))) : !in_array('create-referral-form', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="edit-referral-form-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Edit</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="edit-referral-form-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="edit-referral-form-select-edit-{{ $role->id }}" class="form-control" aria-label="referral input edit" aria-describedby="edit-referral-form-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('edit-referral-form', json_decode(old('permission'))) : in_array('edit-referral-form', $role->permission)) value="edit">On</option>
                            <option @selected($errors->has('update') ? !in_array('edit-referral-form', json_decode(old('permission'))) : !in_array('edit-referral-form', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="delete-referral-form-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Delete</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="delete-referral-form-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="delete-referral-form-select-edit-{{ $role->id }}" class="form-control" aria-label="referral input delete" aria-describedby="delete-referral-form-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('delete-referral-form', json_decode(old('permission'))) : in_array('delete-referral-form', $role->permission)) value="delete">On</option>
                            <option @selected($errors->has('update') ? !in_array('delete-referral-form', json_decode(old('permission'))) : !in_array('delete-referral-form', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>