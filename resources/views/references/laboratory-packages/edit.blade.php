<div class="modal fade" id="edit-laboratory-packages-modal-{{$record->id}}" data-backdrop="static" keyboard="false" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed p-2 text-white align-items-center">
                <h5 class="modal-title">Edit Laboratory Packages</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="edit-laboratory-packages-form-{{$record->id}}" method="POST" action="{{ route('laboratory-packages.update', $record) }}">
                    @csrf
                    @method('PUT')
                    <div class="form-group row mb-1">
                        <label for="name_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Laboratory Packages Name:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            <input type="text" id="name" name="name" placeholder="Laboratory Packages Name"
                                value="{{ $errors->has('update') ? old('name') : $record->name }}" required 
                                class="form-control @if($errors->has('update')) @error('name') is-invalid @enderror @endif">
                        </div>
                    </div>
                    
                    <div class="form-group row mb-1">
                        <label for="description_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm">Description:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            <input type="text" id="description" name="description" placeholder="Description" 
                                value="{{ $errors->has('update') ? old('description') : $record->description }}"
                                class="form-control @if($errors->has('update')) @error('description') is-invalid @enderror @endif">
                        </div>
                    </div>

                    <div class="form-group row mb-1">
                        <label for="description" class="col-sm-12 col-form-label col-form-label-sm">Package:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>        
                             <input type="text" id="status" name="status" placeholder="Status" 
                            value="{{ $errors->has('update') ? old('status') : $record->status }}"
                            class="form-control @if($errors->has('store')) @error('status') is-invalid @enderror @endif">
                       
                          
                        </div>
                    </div>

                 
                </form>
            </div>
            <div class="modal-footer p-2">
                <button type="button" onclick="sendUpdateLaboratory({{$record->id}})" class="btn btn-success btn-sm">
                    <i class="fas fa-check mr-1"></i>
                    Save
                </button>
                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm">
                    <i class="fas fa-times mr-1"></i>
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>