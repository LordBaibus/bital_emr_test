<div class="card card-outline card-alphamed mb-0">
    <div class="card-header p-0">
        <button class="btn btn-sm w-100 text-left p-2" type="button" data-toggle="collapse" data-target="#goods-edit-{{ $role->id }}">
            <span class="m-0 h6 font-weight-bold">Goods <span class="float-right font-weight-light" style="font-size: 0.8rem;">-- Click to view</span></span>
        </button>
    </div>
    <div class="card-body p-0">
        <div class="collapse" id="goods-edit-{{ $role->id }}">
            <div class="p-3">
                <div class="form-group row mb-0">
                    <label for="view-goods-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">View</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="view-goods-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="view-goods-select-edit-{{ $role->id }}" class="form-control" aria-label="goods input view" aria-describedby="view-goods-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('view-goods', json_decode(old('permission'))) : in_array('view-goods', $role->permission)) value="view">On</option>
                            <option @selected($errors->has('update') ? !in_array('view-goods', json_decode(old('permission'))) : !in_array('view-goods', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="create-goods-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Create</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="create-goods-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="create-goods-select-edit-{{ $role->id }}" class="form-control" aria-label="goods input create" aria-describedby="create-goods-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('create-goods', json_decode(old('permission'))) : in_array('create-goods', $role->permission)) value="create">On</option>
                            <option @selected($errors->has('update') ? !in_array('create-goods', json_decode(old('permission'))) : !in_array('create-goods', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="edit-goods-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Edit</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="edit-goods-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="edit-goods-select-edit-{{ $role->id }}" class="form-control" aria-label="goods input edit" aria-describedby="edit-goods-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('edit-goods', json_decode(old('permission'))) : in_array('edit-goods', $role->permission)) value="edit">On</option>
                            <option @selected($errors->has('update') ? !in_array('edit-goods', json_decode(old('permission'))) : !in_array('edit-goods', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="delete-goods-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Delete</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="delete-goods-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="delete-goods-select-edit-{{ $role->id }}" class="form-control" aria-label="goods input delete" aria-describedby="delete-goods-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('update') ? in_array('delete-goods', json_decode(old('permission'))) : in_array('delete-goods', $role->permission)) value="delete">On</option>
                            <option @selected($errors->has('update') ? !in_array('delete-goods', json_decode(old('permission'))) : !in_array('delete-goods', $role->permission)) value="Off">Off</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>