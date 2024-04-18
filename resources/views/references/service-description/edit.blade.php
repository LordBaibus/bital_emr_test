<div class="modal fade" id="edit-service-description-modal-{{$record->id}}" data-backdrop="static" keyboard="false" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed p-2 text-white align-items-center">
                <h5 class="modal-title">Edit {{ $record->description }}</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="edit-service-description-form-{{$record->id}}" method="POST" action="{{ route('service_descriptions.update', $record) }}">
                    @csrf
                    @method('PUT')
                    <div class="form-group row mb-1">
                        <label for="description" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Description</label>
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text "><i class="fas fa-list"></i></span>
                            </div>
                            <input type="text" id="description" name="description" required placeholder="Service Description"
                                class="form-control @if($errors->has('update')) @error('description') is-invalid @enderror @endif"
                                value="{{ $errors->has('update') ? old('description') : $record->description }}">
                        </div>
                    </div>
                    <div class="form-group row mb-1">
                        <label for="remarks" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Remarks</label>
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text "><i class="fas fa-list"></i></span>
                            </div>
                            <textarea type="text" id="remarks" name="remarks" required placeholder="Remarks"
                                class="form-control @if($errors->has('update')) @error('remarks') is-invalid @enderror @endif"
                                value="{{ $errors->has('update') ? old('remarks') : $record->remarks }}">{{ $errors->has('update') ? old('remarks') : $record->remarks }}</textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer p-2">
                <button type="button" onclick="saveUpdateServiceDescription({{$record->id}})" class="btn btn-success btn-sm">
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