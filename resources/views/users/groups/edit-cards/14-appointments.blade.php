<div class="card card-outline card-alphamed mb-0">
    <div class="card-header p-0">
        <button class="btn btn-sm w-100 text-left p-2" type="button" data-toggle="collapse" data-target="#appointment-edit-{{ $role->id }}">
            <span class="m-0 h6 font-weight-bold">Request Form : Appointment <span class="float-right font-weight-light" style="font-size: 0.8rem;">-- Click to view</span></span>
        </button>
    </div>
    <div class="card-body p-0">
        <div class="collapse" id="appointment-edit-{{ $role->id }}">
            <div class="p-3">
                <div class="form-group row mb-0">
                    <label for="view-appointment-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">View</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="view-appointment-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="view-appointment-select-edit-{{ $role->id }}" class="form-control" aria-label="appointment input view" aria-describedby="view-appointment-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('view-appointment', json_decode(old('permission'))) : in_array('view-appointment', $role->permission)) value="view">On</option>
                            <option @selected($errors->has('update') ? !in_array('view-appointment', json_decode(old('permission'))) : !in_array('view-appointment', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="create-appointment-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Create</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="create-appointment-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="create-appointment-select-edit-{{ $role->id }}" class="form-control" aria-label="appointment input create" aria-describedby="create-appointment-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('create-appointment', json_decode(old('permission'))) : in_array('create-appointment', $role->permission)) value="create">On</option>
                            <option @selected($errors->has('update') ? !in_array('create-appointment', json_decode(old('permission'))) : !in_array('create-appointment', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="edit-appointment-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Edit</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="edit-appointment-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="edit-appointment-select-edit-{{ $role->id }}" class="form-control" aria-label="appointment input edit" aria-describedby="edit-appointment-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('edit-appointment', json_decode(old('permission'))) : in_array('edit-appointment', $role->permission)) value="edit">On</option>
                            <option @selected($errors->has('update') ? !in_array('edit-appointment', json_decode(old('permission'))) : !in_array('edit-appointment', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="delete-appointment-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Delete</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="delete-appointment-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="delete-appointment-select-edit-{{ $role->id }}" class="form-control" aria-label="appointment input delete" aria-describedby="delete-appointment-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('delete-appointment', json_decode(old('permission'))) : in_array('delete-appointment', $role->permission)) value="delete">On</option>
                            <option @selected($errors->has('update') ? !in_array('delete-appointment', json_decode(old('permission'))) : !in_array('delete-appointment', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>