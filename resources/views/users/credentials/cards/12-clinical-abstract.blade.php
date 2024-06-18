<div class="card card-outline card-alphamed mb-0">
    <div class="card-header p-0">
        <button class="btn btn-sm w-100 text-left p-2" type="button" data-toggle="collapse" data-target="#clinical-abstract">
            <span class="m-0 h6 font-weight-bold">Medical Record : Clinical Abstract <span class="float-right font-weight-light" style="font-size: 0.8rem;">-- Click to view</span></span>
        </button>
    </div>
    <div class="card-body p-0">
        <div class="collapse" id="clinical-abstract">
            <div class="p-3">
                <div class="form-group row mb-0">
                    <label for="view-clinical-abstract-select" class="col-sm-3 text-right col-form-label col-form-label-sm">View</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="view-clinical-abstract-sizing-sm"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="view-clinical-abstract-select" class="form-control" aria-label="clinical abstract input view" aria-describedby="view-clinical-abstract-sizing-sm">
                            <option @selected($errors->has('store') ? in_array('view-clinical-abstract', json_decode(old('permission'))) : false ) value="view">On</option>
                            <option @selected($errors->has('store') ? !in_array('view-clinical-abstract', json_decode(old('permission'))) : true ) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="create-clinical-abstract-select" class="col-sm-3 text-right col-form-label col-form-label-sm">Create</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="create-clinical-abstract-sizing-sm"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="create-clinical-abstract-select" class="form-control" aria-label="clinical abstract input create" aria-describedby="create-clinical-abstract-sizing-sm">
                            <option @selected($errors->has('store') ? in_array('create-clinical-abstract', json_decode(old('permission'))) : false ) value="create">On</option>
                            <option @selected($errors->has('store') ? !in_array('create-clinical-abstract', json_decode(old('permission'))) : true ) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="edit-clinical-abstract-select" class="col-sm-3 text-right col-form-label col-form-label-sm">Edit</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="edit-clinical-abstract-sizing-sm"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="edit-clinical-abstract-select" class="form-control" aria-label="clinical abstract input edit" aria-describedby="edit-clinical-abstract-sizing-sm">
                            <option @selected($errors->has('store') ? in_array('edit-clinical-abstract', json_decode(old('permission'))) : false ) value="edit">On</option>
                            <option @selected($errors->has('store') ? !in_array('edit-clinical-abstract', json_decode(old('permission'))) : true ) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="delete-clinical-abstract-select" class="col-sm-3 text-right col-form-label col-form-label-sm">Delete</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="delete-clinical-abstract-sizing-sm"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="delete-clinical-abstract-select" class="form-control" aria-label="clinical abstract input delete" aria-describedby="delete-clinical-abstract-sizing-sm">
                            <option @selected($errors->has('store') ? in_array('delete-clinical-abstract', json_decode(old('permission'))) : false ) value="delete">On</option>
                            <option @selected($errors->has('store') ? !in_array('delete-clinical-abstract', json_decode(old('permission'))) : true ) value="Off">Off</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>