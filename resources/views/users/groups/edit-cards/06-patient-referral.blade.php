<div class="card card-outline card-alphamed mb-0">
    <div class="card-header p-0">
        <button class="btn btn-sm w-100 text-left p-2" type="button" data-toggle="collapse" data-target="#patient-referral-edit-{{ $role->id }}">
            <span class="m-0 h6 font-weight-bold">Request Form : Patient Referral <span class="float-right font-weight-light">-- Click to view</span></span>
        </button>
    </div>
    <div class="card-body p-0">
        <div class="collapse" id="patient-referral-edit-{{ $role->id }}">
            <div class="p-3">
                <div class="form-group row mb-0">
                    <label for="view-patient-referral-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">View</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="view-patient-referral-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="view-patient-referral-select-edit-{{ $role->id }}" class="form-control" aria-label="patient referral input view" aria-describedby="view-patient-referral-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('view-patient-referral', json_decode(old('permission'))) : in_array('view-patient-referral', $role->permission)) value="view">On</option>
                            <option @selected($errors->has('update') ? !in_array('view-patient-referral', json_decode(old('permission'))) : !in_array('view-patient-referral', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="create-patient-referral-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Create</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="create-patient-referral-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="create-patient-referral-select-edit-{{ $role->id }}" class="form-control" aria-label="patient referral input create" aria-describedby="create-patient-referral-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('create-patient-referral', json_decode(old('permission'))) : in_array('create-patient-referral', $role->permission)) value="create">On</option>
                            <option @selected($errors->has('update') ? !in_array('create-patient-referral', json_decode(old('permission'))) : !in_array('create-patient-referral', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="edit-patient-referral-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Edit</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="edit-patient-referral-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="edit-patient-referral-select-edit-{{ $role->id }}" class="form-control" aria-label="patient referral input edit" aria-describedby="edit-patient-referral-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('edit-patient-referral', json_decode(old('permission'))) : in_array('edit-patient-referral', $role->permission)) value="edit">On</option>
                            <option @selected($errors->has('update') ? !in_array('edit-patient-referral', json_decode(old('permission'))) : !in_array('edit-patient-referral', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="delete-patient-referral-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Delete</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="delete-patient-referral-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="delete-patient-referral-select-edit-{{ $role->id }}" class="form-control" aria-label="patient referral input delete" aria-describedby="delete-patient-referral-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('delete-patient-referral', json_decode(old('permission'))) : in_array('delete-patient-referral', $role->permission)) value="delete">On</option>
                            <option @selected($errors->has('update') ? !in_array('delete-patient-referral', json_decode(old('permission'))) : !in_array('delete-patient-referral', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>