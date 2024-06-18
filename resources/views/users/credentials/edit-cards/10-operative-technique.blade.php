<div class="card card-outline card-alphamed mb-0">
    <div class="card-header p-0">
        <button class="btn btn-sm w-100 text-left p-2" type="button" data-toggle="collapse" data-target="#operative-technique-edit-{{ $role->id }}">
            <span class="m-0 h6 font-weight-bold">Medical Record : Operative Technique <span class="float-right font-weight-light" style="font-size: 0.8rem;">-- Click to view</span></span>
        </button>
    </div>
    <div class="card-body p-0">
        <div class="collapse" id="operative-technique-edit-{{ $role->id }}">
            <div class="p-3">
                <div class="form-group row mb-0">
                    <label for="view-operative-technique-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">View</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="view-operative-technique-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="view-operative-technique-select-edit-{{ $role->id }}" class="form-control" aria-label="operative technique input view" aria-describedby="view-operative-technique-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('store') ? in_array('view-operative-technique', json_decode(old('permission'))) : false ) value="view">On</option>
                            <option @selected($errors->has('store') ? !in_array('view-operative-technique', json_decode(old('permission'))) : true ) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="create-operative-technique-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Create</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="create-operative-technique-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="create-operative-technique-select-edit-{{ $role->id }}" class="form-control" aria-label="operative technique input create" aria-describedby="create-operative-technique-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('store') ? in_array('create-operative-technique', json_decode(old('permission'))) : false ) value="create">On</option>
                            <option @selected($errors->has('store') ? !in_array('create-operative-technique', json_decode(old('permission'))) : true ) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="edit-operative-technique-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Edit</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="edit-operative-technique-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="edit-operative-technique-select-edit-{{ $role->id }}" class="form-control" aria-label="operative technique input edit" aria-describedby="edit-operative-technique-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('store') ? in_array('edit-operative-technique', json_decode(old('permission'))) : false ) value="edit">On</option>
                            <option @selected($errors->has('store') ? !in_array('edit-operative-technique', json_decode(old('permission'))) : true ) value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="delete-operative-technique-select-edit-{{ $role->id }}" class="col-sm-3 text-right col-form-label col-form-label-sm">Delete</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="delete-operative-technique-sizing-sm-edit-{{ $role->id }}"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="delete-operative-technique-select-edit-{{ $role->id }}" class="form-control" aria-label="operative technique input delete" aria-describedby="delete-operative-technique-sizing-sm-edit-{{ $role->id }}">
                            <option @selected($errors->has('store') ? in_array('delete-operative-technique', json_decode(old('permission'))) : false ) value="delete">On</option>
                            <option @selected($errors->has('store') ? !in_array('delete-operative-technique', json_decode(old('permission'))) : true ) value="Off">Off</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>