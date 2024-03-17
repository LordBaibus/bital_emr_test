<div class="card card-outline card-alphamed mb-0">
    <div class="card-header p-0">
        <button class="btn btn-sm w-100 text-left p-2" type="button" data-toggle="collapse" data-target="#visit-records">
            <span class="m-0 h6 font-weight-bold">Medical Record : Visiting Records <span class="float-right font-weight-light">-- Click to view</span></span>
        </button>
    </div>
    <div class="card-body p-0">
        <div class="collapse" id="visit-records">
            <div class="p-3">
                <div class="form-group row mb-0">
                    <label for="view-visit-record-select" class="col-sm-3 text-right col-form-label col-form-label-sm">View</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="view-visit-record-sizing-sm"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="view-visit-record-select" class="form-control" aria-label="visit record input view" aria-describedby="view-visit-record-sizing-sm">
                            <option @selected($errors->has('store') ? in_array('view-visit-record', json_decode(old('permission'))) : false) value="view">On</option>
                            <option @selected($errors->has('store') ? !in_array('view-visit-record', json_decode(old('permission'))) : true) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="create-visit-record-select" class="col-sm-3 text-right col-form-label col-form-label-sm">Create</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="create-visit-record-sizing-sm"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="create-visit-record-select" class="form-control" aria-label="visit record input create" aria-describedby="create-visit-record-sizing-sm">
                            <option @selected($errors->has('store') ? in_array('create-visit-record', json_decode(old('permission'))) : false) value="create">On</option>
                            <option @selected($errors->has('store') ? !in_array('create-visit-record', json_decode(old('permission'))) : true) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="edit-visit-record-select" class="col-sm-3 text-right col-form-label col-form-label-sm">Edit</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="edit-visit-record-sizing-sm"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="edit-visit-record-select" class="form-control" aria-label="visit record input edit" aria-describedby="edit-visit-record-sizing-sm">
                            <option @selected($errors->has('store') ? in_array('edit-visit-record', json_decode(old('permission'))) : false ) value="edit">On</option>
                            <option @selected($errors->has('store') ? !in_array('edit-visit-record', json_decode(old('permission'))) : true ) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="delete-visit-record-select" class="col-sm-3 text-right col-form-label col-form-label-sm">Delete</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="delete-visit-record-sizing-sm"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="delete-visit-record-select" class="form-control" aria-label="visit record input delete" aria-describedby="delete-visit-record-sizing-sm">
                            <option @selected($errors->has('store') ? in_array('delete-visit-record', json_decode(old('permission'))) : false ) value="delete">On</option>
                            <option @selected($errors->has('store') ? !in_array('delete-visit-record', json_decode(old('permission'))) : true ) value="Off">Off</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>