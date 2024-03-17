<div class="card card-outline card-alphamed mb-0">
    <div class="card-header p-0">
        <button class="btn btn-sm w-100 text-left p-2" type="button" data-toggle="collapse" data-target="#patient-admitting-order-edit-{{ $role->id }}">
            <span class="m-0 h6 font-weight-bold">Request Form : Patient Admitting Order <span class="float-right font-weight-light">-- Click to view</span></span>
        </button>
    </div>
    <div class="card-body p-0">
        <div class="collapse" id="patient-admitting-order-edit-{{ $role->id }}">
            <div class="p-3">
                <div class="form-group row mb-0">
                    <label for="view-patient-admitting-order-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">View</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="view-patient-admitting-order-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="view-patient-admitting-order-select-edit-{{ $role->id }}" class="form-control" aria-label="patient admitting order input view" aria-describedby="view-patient-admitting-order-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('view-patient-admitting-order', json_decode(old('permission'))) : in_array('view-patient-admitting-order', $role->permission)) value="view">On</option>
                            <option @selected($errors->has('update') ? !in_array('view-patient-admitting-order', json_decode(old('permission'))) : !in_array('view-patient-admitting-order', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="create-patient-admitting-order-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Create</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="create-patient-admitting-order-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="create-patient-admitting-order-select-edit-{{ $role->id }}" class="form-control" aria-label="patient admitting order input create" aria-describedby="create-patient-admitting-order-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('create-patient-admitting-order', json_decode(old('permission'))) : in_array('create-patient-admitting-order', $role->permission)) value="create">On</option>
                            <option @selected($errors->has('update') ? !in_array('create-patient-admitting-order', json_decode(old('permission'))) : !in_array('create-patient-admitting-order', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="edit-patient-admitting-order-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Edit</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="edit-patient-admitting-order-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="edit-patient-admitting-order-select-edit-{{ $role->id }}" class="form-control" aria-label="patient admitting order input edit" aria-describedby="edit-patient-admitting-order-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('edit-patient-admitting-order', json_decode(old('permission'))) : in_array('edit-patient-admitting-order', $role->permission)) value="edit">On</option>
                            <option @selected($errors->has('update') ? !in_array('edit-patient-admitting-order', json_decode(old('permission'))) : !in_array('edit-patient-admitting-order', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="delete-patient-admitting-order-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Delete</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="delete-patient-admitting-order-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="delete-patient-admitting-order-select-edit-{{ $role->id }}" class="form-control" aria-label="patient admitting order input delete" aria-describedby="delete-patient-admitting-order-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('delete-patient-admitting-order', json_decode(old('permission'))) : in_array('delete-patient-admitting-order', $role->permission)) value="delete">On</option>
                            <option @selected($errors->has('update') ? !in_array('delete-patient-admitting-order', json_decode(old('permission'))) : !in_array('delete-patient-admitting-order', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>