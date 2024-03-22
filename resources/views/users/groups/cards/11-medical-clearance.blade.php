<div class="card card-outline card-alphamed mb-0">
    <div class="card-header p-0">
        <button class="btn btn-sm w-100 text-left p-2" type="button" data-toggle="collapse" data-target="#medical-clearance">
            <span class="m-0 h6 font-weight-bold">Medical Record : Medical Clearance <span class="float-right font-weight-light" style="font-size: 0.8rem;">-- Click to view</span></span>
        </button>
    </div>
    <div class="card-body p-0">
        <div class="collapse" id="medical-clearance">
            <div class="p-3">
                <div class="form-group row mb-0">
                    <label for="view-medical-clearance-select" class="col-sm-3 text-right col-form-label col-form-label-sm">View</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="view-medical-clearance-sizing-sm"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="view-medical-clearance-select" class="form-control" aria-label="medical clearance input view" aria-describedby="view-medical-clearance-sizing-sm">
                            <option @selected($errors->has('store') ? in_array('view-medical-clearance', json_decode(old('permission'))) : false ) value="view">On</option>
                            <option @selected($errors->has('store') ? !in_array('view-medical-clearance', json_decode(old('permission'))) : true ) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="create-medical-clearance-select" class="col-sm-3 text-right col-form-label col-form-label-sm">Create</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="create-medical-clearance-sizing-sm"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="create-medical-clearance-select" class="form-control" aria-label="medical clearance input create" aria-describedby="create-medical-clearance-sizing-sm">
                            <option @selected($errors->has('store') ? in_array('create-medical-clearance', json_decode(old('permission'))) : false ) value="create">On</option>
                            <option @selected($errors->has('store') ? !in_array('create-medical-clearance', json_decode(old('permission'))) : true ) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="edit-medical-clearance-select" class="col-sm-3 text-right col-form-label col-form-label-sm">Edit</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="edit-medical-clearance-sizing-sm"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="edit-medical-clearance-select" class="form-control" aria-label="medical clearance input edit" aria-describedby="edit-medical-clearance-sizing-sm">
                            <option @selected($errors->has('store') ? in_array('edit-medical-clearance', json_decode(old('permission'))) : false ) value="edit">On</option>
                            <option @selected($errors->has('store') ? !in_array('edit-medical-clearance', json_decode(old('permission'))) : true ) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="delete-medical-clearance-select" class="col-sm-3 text-right col-form-label col-form-label-sm">Delete</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="delete-medical-clearance-sizing-sm"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="delete-medical-clearance-select" class="form-control" aria-label="medical clearance input delete" aria-describedby="delete-medical-clearance-sizing-sm">
                            <option @selected($errors->has('store') ? in_array('delete-medical-clearance', json_decode(old('permission'))) : false ) value="delete">On</option>
                            <option @selected($errors->has('store') ? !in_array('delete-medical-clearance', json_decode(old('permission'))) : true ) value="Off">Off</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>