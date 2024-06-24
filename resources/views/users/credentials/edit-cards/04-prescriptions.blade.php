<div class="card card-outline card-alphamed mb-0">
    <div class="card-header p-0">
        <button class="btn btn-sm w-100 text-left py-1" type="button" data-toggle="collapse" data-target="#prescription-edit-{{ $role->id }}">
            <span class="m-0 h6 font-weight-bold">Medical Record : Prescriptions <span class="float-right font-weight-light" style="font-size: 0.8rem;">-- Click to view</span></span>
        </button>
    </div>
    <div class="card-body p-0">
        <div class="collapse" id="prescription-edit-{{ $role->id }}">
            <div class="p-3">
                <div class="form-group row mb-0">
                    <label for="view-prescription-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">View</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="view-prescription-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="view-prescription-select-edit-{{ $role->id }}" class="form-control" aria-label="prescription input view" aria-describedby="view-prescription-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('view-prescription', json_decode(old('permission'))) : in_array('view-prescription', $role->permission)) value="view">On</option>
                            <option @selected($errors->has('update') ? !in_array('view-prescription', json_decode(old('permission'))) : !in_array('view-prescription', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="create-prescription-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Create</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="create-prescription-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="create-prescription-select-edit-{{ $role->id }}" class="form-control" aria-label="prescription input create" aria-describedby="create-prescription-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('create-prescription', json_decode(old('permission'))) : in_array('create-prescription', $role->permission)) value="create">On</option>
                            <option @selected($errors->has('update') ? !in_array('create-prescription', json_decode(old('permission'))) : !in_array('create-prescription', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="edit-prescription-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Edit</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="edit-prescription-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="edit-prescription-select-edit-{{ $role->id }}" class="form-control" aria-label="prescription input edit" aria-describedby="edit-prescription-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('edit-prescription', json_decode(old('permission'))) : in_array('edit-prescription', $role->permission)) value="edit">On</option>
                            <option @selected($errors->has('update') ? !in_array('edit-prescription', json_decode(old('permission'))) : !in_array('edit-prescription', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="delete-prescription-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Delete</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="delete-prescription-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="delete-prescription-select-edit-{{ $role->id }}" class="form-control" aria-label="prescription input delete" aria-describedby="delete-prescription-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('delete-prescription', json_decode(old('permission'))) : in_array('delete-prescription', $role->permission)) value="delete">On</option>
                            <option @selected($errors->has('update') ? !in_array('delete-prescription', json_decode(old('permission'))) : !in_array('delete-prescription', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>