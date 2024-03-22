<div class="card card-outline card-alphamed mb-0">
    <div class="card-header p-0">
        <button class="btn btn-sm w-100 text-left p-2" type="button" data-toggle="collapse" data-target="#medical-certificate-out-patient-edit-{{ $role->id }}">
            <span class="m-0 h6 font-weight-bold">Medical Record : Medical Certificate (Out-Patient) <span class="float-right font-weight-light" style="font-size: 0.8rem;">-- Click to view</span></span>
        </button>
    </div>
    <div class="card-body p-0">
        <div class="collapse" id="medical-certificate-out-patient-edit-{{ $role->id }}">
            <div class="p-3">
                <div class="form-group row mb-0">
                    <label for="view-medical-certificate-out-patient-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">View</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="view-medical-certificate-out-patient-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="view-medical-certificate-out-patient-select-edit-{{ $role->id }}" class="form-control" aria-label="medical certificate out patient input view" aria-describedby="view-medical-certificate-out-patient-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('view-medical-certificate-out-patient', json_decode(old('permission'))) : in_array('view-medical-certificate-out-patient', $role->permission)) value="view">On</option>
                            <option @selected($errors->has('update') ? !in_array('view-medical-certificate-out-patient', json_decode(old('permission'))) : !in_array('view-medical-certificate-out-patient', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="create-medical-certificate-out-patient-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Create</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="create-medical-certificate-out-patient-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="create-medical-certificate-out-patient-select-edit-{{ $role->id }}" class="form-control" aria-label="medical certificate out patient input create" aria-describedby="create-medical-certificate-out-patient-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('create-medical-certificate-out-patient', json_decode(old('permission'))) : in_array('create-medical-certificate-out-patient', $role->permission)) value="create">On</option>
                            <option @selected($errors->has('update') ? !in_array('create-medical-certificate-out-patient', json_decode(old('permission'))) : !in_array('create-medical-certificate-out-patient', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="edit-medical-certificate-out-patient-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Edit</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="edit-medical-certificate-out-patient-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="edit-medical-certificate-out-patient-select-edit-{{ $role->id }}" class="form-control" aria-label="medical certificate out patient input edit" aria-describedby="edit-medical-certificate-out-patient-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('edit-medical-certificate-out-patient', json_decode(old('permission'))) : in_array('edit-medical-certificate-out-patient', $role->permission)) value="edit">On</option>
                            <option @selected($errors->has('update') ? !in_array('edit-medical-certificate-out-patient', json_decode(old('permission'))) : !in_array('edit-medical-certificate-out-patient', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="delete-medical-certificate-out-patient-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Delete</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="delete-medical-certificate-out-patient-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="delete-medical-certificate-out-patient-select-edit-{{ $role->id }}" class="form-control" aria-label="medical certificate out patient input delete" aria-describedby="delete-medical-certificate-out-patient-sizing-sm-edit-{{ $role->id }}">
                            <option disabled value="">Select</option>
                            <option @selected($errors->has('update') ? in_array('delete-medical-certificate-out-patient', json_decode(old('permission'))) : in_array('delete-medical-certificate-out-patient', $role->permission)) value="delete">On</option>
                            <option @selected($errors->has('update') ? !in_array('delete-medical-certificate-out-patient', json_decode(old('permission'))) : !in_array('delete-medical-certificate-out-patient', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>