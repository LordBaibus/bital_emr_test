<div class="card card-outline card-alphamed mb-0">
    <div class="card-header p-0">
        <button class="btn btn-sm w-100 text-left py-1" type="button" data-toggle="collapse" data-target="#billing-detail">
            <span class="m-0 h6 font-weight-bold">Billing Detail<span class="float-right font-weight-light" style="font-size: 0.8rem;">-- Click to view</span></span>
        </button>
    </div>
    <div class="card-body p-0">
        <div class="collapse" id="billing-detail">
            <div class="p-3">
                <div class="form-group row mb-0">
                    <label for="view-billing-detail-select" class="col-sm-3 text-right col-form-label col-form-label-sm">View</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="view-billing-detail-sizing-sm"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="view-billing-detail-select" class="form-control" aria-label="billing detail input view" aria-describedby="view-billing-detail-sizing-sm">
                            <option <?php if($errors->has('store') ? in_array('view-billing-detail', json_decode(old('permission'))) : false ): echo 'selected'; endif; ?> value="view">On</option>
                            <option <?php if($errors->has('store') ? !in_array('view-billing-detail', json_decode(old('permission'))) : true ): echo 'selected'; endif; ?> value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="create-billing-detail-select" class="col-sm-3 text-right col-form-label col-form-label-sm">Create</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="create-billing-detail-sizing-sm"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="create-billing-detail-select" class="form-control" aria-label="billing detail input create" aria-describedby="create-billing-detail-sizing-sm">
                            <option <?php if($errors->has('store') ? in_array('create-billing-detail', json_decode(old('permission'))) : false ): echo 'selected'; endif; ?> value="create">On</option>
                            <option <?php if($errors->has('store') ? !in_array('create-billing-detail', json_decode(old('permission'))) : true ): echo 'selected'; endif; ?> value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="edit-billing-detail-select" class="col-sm-3 text-right col-form-label col-form-label-sm">Edit</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="edit-billing-detail-sizing-sm"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="edit-billing-detail-select" class="form-control" aria-label="billing detail input edit" aria-describedby="edit-billing-detail-sizing-sm">
                            <option <?php if($errors->has('store') ? in_array('edit-billing-detail', json_decode(old('permission'))) : false ): echo 'selected'; endif; ?> value="edit">On</option>
                            <option <?php if($errors->has('store') ? !in_array('edit-billing-detail', json_decode(old('permission'))) : true ): echo 'selected'; endif; ?> value="Off">Off</option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label for="delete-billing-detail-select" class="col-sm-3 text-right col-form-label col-form-label-sm">Delete</label>
                    <div class="col-sm-6 input-group input-group-sm mb-1">
                        <div class="input-group-prepend">
                          <span class="input-group-text" id="delete-billing-detail-sizing-sm"><i class="fas fa-cog"></i></span>
                        </div>
                        <select id="delete-billing-detail-select" class="form-control" aria-label="billing detail input delete" aria-describedby="delete-billing-detail-sizing-sm">
                            <option <?php if($errors->has('store') ? in_array('delete-billing-detail', json_decode(old('permission'))) : false ): echo 'selected'; endif; ?> value="delete">On</option>
                            <option <?php if($errors->has('store') ? !in_array('delete-billing-detail', json_decode(old('permission'))) : true ): echo 'selected'; endif; ?> value="Off">Off</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div><?php /**PATH C:\Users\PC\Desktop\project\alphamed-emr\resources\views/users/credentials/cards/08-billing-detail.blade.php ENDPATH**/ ?>