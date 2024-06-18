<div class="card card-outline card-alphamed mb-0">
    <div class="card-header p-0">
        <button class="btn btn-sm w-100 text-left p-2" type="button" data-toggle="collapse" data-target="#clinical-abstract-edit-{{ $role->id }}">
            <span class="m-0 h6 font-weight-bold">Medical Record : Clinical Abstract <span class="float-right font-weight-light" style="font-size: 0.8rem;">-- Click to view</span></span>
        </button>
    </div>
    <div class="card-body p-0">
        <div class="collapse" id="clinical-abstract-edit-{{ $role->id }}">
            <div class="p-3">
                <div class="form-group row mb-0">
                    <label for="view-clinical-abstract-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">View</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="view-clinical-abstract-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="view-clinical-abstract-select-edit-{{ $role->id }}" class="form-control" aria-label="clinical abstract input view" aria-describedby="view-clinical-abstract-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('view-clinical-abstract', json_decode(old('permission'))) : in_array('view-clinical-abstract', $role->permission)) value="view">On</option>
                            <option @selected($errors->has('update') ? !in_array('view-clinical-abstract', json_decode(old('permission'))) : !in_array('view-clinical-abstract', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="create-clinical-abstract-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Create</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="create-clinical-abstract-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="create-clinical-abstract-select-edit-{{ $role->id }}" class="form-control" aria-label="clinical abstract input create" aria-describedby="create-clinical-abstract-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('create-clinical-abstract', json_decode(old('permission'))) : in_array('create-clinical-abstract', $role->permission)) value="create">On</option>
                            <option @selected($errors->has('update') ? !in_array('create-clinical-abstract', json_decode(old('permission'))) : !in_array('create-clinical-abstract', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="edit-clinical-abstract-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Edit</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="edit-clinical-abstract-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="edit-clinical-abstract-select-edit-{{ $role->id }}" class="form-control" aria-label="clinical abstract input edit" aria-describedby="edit-clinical-abstract-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('edit-clinical-abstract', json_decode(old('permission'))) : in_array('edit-clinical-abstract', $role->permission)) value="edit">On</option>
                            <option @selected($errors->has('update') ? !in_array('edit-clinical-abstract', json_decode(old('permission'))) : !in_array('edit-clinical-abstract', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="delete-clinical-abstract-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Delete</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="delete-clinical-abstract-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="delete-clinical-abstract-select-edit-{{ $role->id }}" class="form-control" aria-label="clinical abstract input delete" aria-describedby="delete-clinical-abstract-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('delete-clinical-abstract', json_decode(old('permission'))) : in_array('delete-clinical-abstract', $role->permission)) value="delete">On</option>
                            <option @selected($errors->has('update') ? !in_array('delete-clinical-abstract', json_decode(old('permission'))) : !in_array('delete-clinical-abstract', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>