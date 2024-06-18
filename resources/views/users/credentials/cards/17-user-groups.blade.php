<div class="card card-outline card-alphamed mb-0">
    <div class="card-header p-0">
        <button class="btn btn-sm w-100 text-left p-2" type="button" data-toggle="collapse" data-target="#user-groups">
            <span class="m-0 h6 font-weight-bold">User Groups <span class="float-right font-weight-light" style="font-size: 0.8rem;">-- Click to view</span></span>
        </button>
    </div>
    <div class="card-body p-0">
        <div class="collapse" id="user-groups">
            <div class="p-3">
                <div class="form-group row mb-0">
                    <label for="view-user-groups-select" class="col-sm-3 text-right col-form-label col-form-label-sm">View</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="view-user-groups-sizing-sm"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="view-user-groups-select" class="form-control" aria-label="user groups input view" aria-describedby="view-user-groups-sizing-sm">
                            <option @selected($errors->has('store') ? in_array('view-user-groups', json_decode(old('permission'))) : false ) value="view">On</option>
                            <option @selected($errors->has('store') ? !in_array('view-user-groups', json_decode(old('permission'))) : true ) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="create-user-groups-select" class="col-sm-3 text-right col-form-label col-form-label-sm">Create</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="create-user-groups-sizing-sm"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="create-user-groups-select" class="form-control" aria-label="user groups input create" aria-describedby="create-user-groups-sizing-sm">
                            <option @selected($errors->has('store') ? in_array('create-user-groups', json_decode(old('permission'))) : false ) value="create">On</option>
                            <option @selected($errors->has('store') ? !in_array('create-user-groups', json_decode(old('permission'))) : true ) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="edit-user-groups-select" class="col-sm-3 text-right col-form-label col-form-label-sm">Edit</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="edit-user-groups-sizing-sm"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="edit-user-groups-select" class="form-control" aria-label="user groups input edit" aria-describedby="edit-user-groups-sizing-sm">
                            <option @selected($errors->has('store') ? in_array('edit-user-groups', json_decode(old('permission'))) : false ) value="edit">On</option>
                            <option @selected($errors->has('store') ? !in_array('edit-user-groups', json_decode(old('permission'))) : true ) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="delete-user-groups-select" class="col-sm-3 text-right col-form-label col-form-label-sm">Delete</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="delete-user-groups-sizing-sm"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="delete-user-groups-select" class="form-control" aria-label="user groups input delete" aria-describedby="delete-user-groups-sizing-sm">
                            <option @selected($errors->has('store') ? in_array('delete-user-groups', json_decode(old('permission'))) : false ) value="delete">On</option>
                            <option @selected($errors->has('store') ? !in_array('delete-user-groups', json_decode(old('permission'))) : true ) value="Off">Off</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>