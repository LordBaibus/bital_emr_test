<div class="card card-outline card-alphamed mb-0">
    <div class="card-header p-0">
        <button class="btn btn-sm w-100 text-left py-1" type="button" data-toggle="collapse" data-target="#billing-detail-edit-{{ $role->id }}">
            <span class="m-0 h6 font-weight-bold">Billing Detail <span class="float-right font-weight-light" style="font-size: 0.8rem;">-- Click to view</span></span>
        </button>
    </div>
    <div class="card-body p-0">
        <div class="collapse" id="billing-detail-edit-{{ $role->id }}">
            <div class="p-3">
                <div class="form-group row mb-0">
                    <label for="view-billing-detail-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">View</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="view-billing-detail-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="view-billing-detail-select-edit-{{ $role->id }}" class="form-control" aria-label="billing detail input view" aria-describedby="view-billing-detail-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('view-billing-detail', json_decode(old('permission'))) : in_array('view-billing-detail', $role->permission)) value="view">On</option>
                            <option @selected($errors->has('update') ? !in_array('view-billing-detail', json_decode(old('permission'))) : !in_array('view-billing-detail', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="create-billing-detail-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Create</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="create-billing-detail-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="create-billing-detail-select-edit-{{ $role->id }}" class="form-control" aria-label="billing detail input create" aria-describedby="create-billing-detail-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('create-billing-detail', json_decode(old('permission'))) : in_array('create-billing-detail', $role->permission)) value="create">On</option>
                            <option @selected($errors->has('update') ? !in_array('create-billing-detail', json_decode(old('permission'))) : !in_array('create-billing-detail', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="edit-billing-detail-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Edit</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="edit-billing-detail-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="edit-billing-detail-select-edit-{{ $role->id }}" class="form-control" aria-label="billing detail input edit" aria-describedby="edit-billing-detail-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('edit-billing-detail', json_decode(old('permission'))) : in_array('edit-billing-detail', $role->permission)) value="edit">On</option>
                            <option @selected($errors->has('update') ? !in_array('edit-billing-detail', json_decode(old('permission'))) : !in_array('edit-billing-detail', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="delete-billing-detail-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Delete</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="delete-billing-detail-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="delete-billing-detail-select-edit-{{ $role->id }}" class="form-control" aria-label="billing detail input delete" aria-describedby="delete-billing-detail-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('delete-billing-detail', json_decode(old('permission'))) : in_array('delete-billing-detail', $role->permission)) value="delete">On</option>
                            <option @selected($errors->has('update') ? !in_array('delete-billing-detail', json_decode(old('permission'))) : !in_array('delete-billing-detail', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>