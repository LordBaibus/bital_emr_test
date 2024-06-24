<div class="card card-outline card-alphamed mb-0">
    <div class="card-header p-0">
        <button class="btn btn-sm w-100 text-left py-1" type="button" data-toggle="collapse" data-target="#owners-profile-edit-{{$role->id}}">
            <span class="m-0 h6 font-weight-bold">Owner's Profile <span class="float-right font-weight-light" style="font-size: 0.8rem;">-- Click to view</span></span>
        </button>
    </div>
    <div class="card-body p-0">
        <div class="collapse" id="owners-profile-edit-{{$role->id}}">
            <div class="p-3">
                <div class="form-group row mb-0">
                    <label for="view-owners-profile-select-edit-{{$role->id}}" class="col-sm-3 text-right col-form-label col-form-label-sm">View</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="view-owners-profile-sizing-sm-edit-{{$role->id}}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="view-owners-profile-select-edit-{{$role->id}}" class="form-control" aria-label="owners profile input view" aria-describedby="view-owners-profile-sizing-sm-edit-{{$role->id}}">
                            <option @selected($errors->has('store') ? in_array('view-owners-profile', json_decode(old('permission'))) : in_array('view-owners-profile', $role->permission)) value="view">On</option>
                            <option @selected($errors->has('store') ? !in_array('view-owners-profile', json_decode(old('permission'))) : !in_array('view-owners-profile', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="edit-owners-profile-select-edit-{{$role->id}}" class="col-sm-3 text-right col-form-label col-form-label-sm">Edit</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="edit-owners-profile-sizing-sm-edit-{{$role->id}}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="edit-owners-profile-select-edit-{{$role->id}}" class="form-control" aria-label="owners profile input edit" aria-describedby="edit-owners-profile-sizing-sm-edit-{{$role->id}}">
                            <option @selected($errors->has('store') ? in_array('edit-owners-profile', json_decode(old('permission'))) : in_array('edit-owners-profile', $role->permission)) value="edit">On</option>
                            <option @selected($errors->has('store') ? !in_array('edit-owners-profile', json_decode(old('permission'))) : !in_array('edit-owners-profile', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>