<div class="card card-outline card-alphamed mb-0">
    <div class="card-header p-0">
        <button class="btn btn-sm w-100 text-left py-1" type="button" data-toggle="collapse" data-target="#medical-forms-edit-{{$role->id}}">
            <span class="m-0 h6 font-weight-bold">Medical Forms<span class="float-right font-weight-light" style="font-size: 0.8rem;">-- Click to view</span></span>
        </button>
    </div>
    <div class="card-body p-0">
        <div class="collapse" id="medical-forms-edit-{{$role->id}}">
            <div class="p-3">
                <div class="form-group row mb-0">
                    <label for="view-medical-forms-select-edit-{{$role->id}}" class="col-sm-3 text-right col-form-label col-form-label-sm">View</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="view-medical-forms-sizing-sm-edit-{{$role->id}}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="view-medical-forms-select-edit-{{$role->id}}" class="form-control" aria-label="medical forms input view" aria-describedby="view-medical-forms-sizing-sm-edit-{{$role->id}}">
                            <option @selected($errors->has('update') ? in_array('view-medical-forms', json_decode(old('permission'))) : in_array('view-medical-forms', $role->permission) ) value="view">On</option>
                            <option @selected($errors->has('update') ? !in_array('view-medical-forms', json_decode(old('permission'))) : !in_array('view-medical-forms', $role->permission) ) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="create-medical-forms-select-edit-{{$role->id}}" class="col-sm-3 text-right col-form-label col-form-label-sm">Create</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="create-medical-forms-sizing-sm-edit-{{$role->id}}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="create-medical-forms-select-edit-{{$role->id}}" class="form-control" aria-label="medical forms input create" aria-describedby="create-medical-forms-sizing-sm-edit-{{$role->id}}">
                            <option @selected($errors->has('update') ? in_array('create-medical-forms', json_decode(old('permission'))) : in_array('create-medical-forms', $role->permission)) value="create">On</option>
                            <option @selected($errors->has('update') ? !in_array('create-medical-forms', json_decode(old('permission'))) : !in_array('create-medical-forms', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="edit-medical-forms-select-edit-{{$role->id}}" class="col-sm-3 text-right col-form-label col-form-label-sm">Edit</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="edit-medical-forms-sizing-sm-edit-{{$role->id}}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="edit-medical-forms-select-edit-{{$role->id}}" class="form-control" aria-label="medical forms input edit" aria-describedby="edit-medical-forms-sizing-sm-edit-{{$role->id}}">
                            <option @selected($errors->has('update') ? in_array('edit-medical-forms', json_decode(old('permission'))) : in_array('edit-medical-forms', $role->permission)) value="edit">On</option>
                            <option @selected($errors->has('update') ? !in_array('edit-medical-forms', json_decode(old('permission'))) : !in_array('edit-medical-forms', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="delete-medical-forms-select-edit-{{$role->id}}" class="col-sm-3 text-right col-form-label col-form-label-sm">Delete</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="delete-medical-forms-sizing-sm-edit-{{$role->id}}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="delete-medical-forms-select-edit-{{$role->id}}" class="form-control" aria-label="medical forms input delete" aria-describedby="delete-medical-forms-sizing-sm-edit-{{$role->id}}">
                            <option @selected($errors->has('update') ? in_array('delete-medical-forms', json_decode(old('permission'))) : in_array('delete-medical-forms', $role->permission)) value="delete">On</option>
                            <option @selected($errors->has('update') ? !in_array('delete-medical-forms', json_decode(old('permission'))) : !in_array('delete-medical-forms', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>