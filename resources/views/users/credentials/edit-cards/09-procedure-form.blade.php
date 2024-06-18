<div class="card card-outline card-alphamed mb-0">
    <div class="card-header p-0">
        <button class="btn btn-sm w-100 text-left p-2" type="button" data-toggle="collapse" data-target="#procedure-form-edit-{{ $role->id }}">
            <span class="m-0 h6 font-weight-bold">Request Form : Procedure Form <span class="float-right font-weight-light" style="font-size: 0.8rem;">-- Click to view</span></span>
        </button>
    </div>
    <div class="card-body p-0">
        <div class="collapse" id="procedure-form-edit-{{ $role->id }}">
            <div class="p-3">
                <div class="form-group row mb-0">
                    <label for="view-procedure-form-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">View</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="view-procedure-form-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="view-procedure-form-select-edit-{{ $role->id }}" class="form-control" aria-label="procedure form input view" aria-describedby="view-procedure-form-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('view-procedure-form', json_decode(old('permission'))) : in_array('view-procedure-form', $role->permission)) value="view">On</option>
                            <option @selected($errors->has('update') ? !in_array('view-procedure-form', json_decode(old('permission'))) : !in_array('view-procedure-form', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="create-procedure-form-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Create</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="create-procedure-form-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="create-procedure-form-select-edit-{{ $role->id }}" class="form-control" aria-label="procedure form input create" aria-describedby="create-procedure-form-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('create-procedure-form', json_decode(old('permission'))) : in_array('create-procedure-form', $role->permission)) value="create">On</option>
                            <option @selected($errors->has('update') ? !in_array('create-procedure-form', json_decode(old('permission'))) : !in_array('create-procedure-form', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="edit-procedure-form-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Edit</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="edit-procedure-form-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="edit-procedure-form-select-edit-{{ $role->id }}" class="form-control" aria-label="procedure form input edit" aria-describedby="edit-procedure-form-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('edit-procedure-form', json_decode(old('permission'))) : in_array('edit-procedure-form', $role->permission)) value="edit">On</option>
                            <option @selected($errors->has('update') ? !in_array('edit-procedure-form', json_decode(old('permission'))) : !in_array('edit-procedure-form', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="delete-procedure-form-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Delete</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="delete-procedure-form-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="delete-procedure-form-select-edit-{{ $role->id }}" class="form-control" aria-label="procedure form input delete" aria-describedby="delete-procedure-form-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('delete-procedure-form', json_decode(old('permission'))) : in_array('delete-procedure-form', $role->permission)) value="delete">On</option>
                            <option @selected($errors->has('update') ? !in_array('delete-procedure-form', json_decode(old('permission'))) : !in_array('delete-procedure-form', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>