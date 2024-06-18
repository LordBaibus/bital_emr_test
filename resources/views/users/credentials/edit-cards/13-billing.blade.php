<div class="card card-outline card-alphamed mb-0">
    <div class="card-header p-0">
        <button class="btn btn-sm w-100 text-left p-2" type="button" data-toggle="collapse" data-target="#billing-edit-{{ $role->id }}">
            <span class="m-0 h6 font-weight-bold">Request Form : Billing <span class="float-right font-weight-light" style="font-size: 0.8rem;">-- Click to view</span></span>
        </button>
    </div>
    <div class="card-body p-0">
        <div class="collapse" id="billing-edit-{{ $role->id }}">
            <div class="p-3">
                <div class="form-group row mb-0">
                    <label for="view-billing-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">View</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="view-billing-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="view-billing-select-edit-{{ $role->id }}" class="form-control" aria-label="billing input view" aria-describedby="view-billing-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('view-billing', json_decode(old('permission'))) : in_array('view-billing', $role->permission)) value="view">On</option>
                            <option @selected($errors->has('update') ? !in_array('view-billing', json_decode(old('permission'))) : !in_array('view-billing', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="create-billing-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Create</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="create-billing-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="create-billing-select-edit-{{ $role->id }}" class="form-control" aria-label="billing input create" aria-describedby="create-billing-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('create-billing', json_decode(old('permission'))) : in_array('create-billing', $role->permission)) value="create">On</option>
                            <option @selected($errors->has('update') ? !in_array('create-billing', json_decode(old('permission'))) : !in_array('create-billing', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="edit-billing-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Edit</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="edit-billing-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="edit-billing-select-edit-{{ $role->id }}" class="form-control" aria-label="billing input edit" aria-describedby="edit-billing-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('edit-billing', json_decode(old('permission'))) : in_array('edit-billing', $role->permission)) value="edit">On</option>
                            <option @selected($errors->has('update') ? !in_array('edit-billing', json_decode(old('permission'))) : !in_array('edit-billing', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="delete-billing-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Delete</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="delete-billing-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="delete-billing-select-edit-{{ $role->id }}" class="form-control" aria-label="billing input delete" aria-describedby="delete-billing-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('delete-billing', json_decode(old('permission'))) : in_array('delete-billing', $role->permission)) value="delete">On</option>
                            <option @selected($errors->has('update') ? !in_array('delete-billing', json_decode(old('permission'))) : !in_array('delete-billing', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>