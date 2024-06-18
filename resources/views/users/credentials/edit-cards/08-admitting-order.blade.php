<div class="card card-outline card-alphamed mb-0">
    <div class="card-header p-0">
        <button class="btn btn-sm w-100 text-left p-2" type="button" data-toggle="collapse" data-target="#admitting-order-edit-{{ $role->id }}">
            <span class="m-0 h6 font-weight-bold">Request Form : Admitting Order <span class="float-right font-weight-light" style="font-size: 0.8rem;">-- Click to view</span></span>
        </button>
    </div>
    <div class="card-body p-0">
        <div class="collapse" id="admitting-order-edit-{{ $role->id }}">
            <div class="p-3">
                <div class="form-group row mb-0">
                    <label for="view-admitting-order-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">View</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="view-admitting-order-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="view-admitting-order-select-edit-{{ $role->id }}" class="form-control" aria-label="admitting order input view" aria-describedby="view-admitting-order-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('view-admitting-order', json_decode(old('permission'))) : in_array('view-admitting-order', $role->permission)) value="view">On</option>
                            <option @selected($errors->has('update') ? !in_array('view-admitting-order', json_decode(old('permission'))) : !in_array('view-admitting-order', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="create-admitting-order-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Create</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="create-admitting-order-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="create-admitting-order-select-edit-{{ $role->id }}" class="form-control" aria-label="admitting order input create" aria-describedby="create-admitting-order-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('create-admitting-order', json_decode(old('permission'))) : in_array('create-admitting-order', $role->permission)) value="create">On</option>
                            <option @selected($errors->has('update') ? !in_array('create-admitting-order', json_decode(old('permission'))) : !in_array('create-admitting-order', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="edit-admitting-order-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Edit</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="edit-admitting-order-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="edit-admitting-order-select-edit-{{ $role->id }}" class="form-control" aria-label="admitting order input edit" aria-describedby="edit-admitting-order-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('edit-admitting-order', json_decode(old('permission'))) : in_array('edit-admitting-order', $role->permission)) value="edit">On</option>
                            <option @selected($errors->has('update') ? !in_array('edit-admitting-order', json_decode(old('permission'))) : !in_array('edit-admitting-order', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="delete-admitting-order-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Delete</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="delete-admitting-order-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="delete-admitting-order-select-edit-{{ $role->id }}" class="form-control" aria-label="admitting order input delete" aria-describedby="delete-admitting-order-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('delete-admitting-order', json_decode(old('permission'))) : in_array('delete-admitting-order', $role->permission)) value="delete">On</option>
                            <option @selected($errors->has('update') ? !in_array('delete-admitting-order', json_decode(old('permission'))) : !in_array('delete-admitting-order', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>