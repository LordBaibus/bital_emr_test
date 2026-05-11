<div class="modal fade" id="edit-tabulated-list-modal-{{$record->id}}" data-backdrop="static" keyboard="false" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed p-2 text-white align-items-center">
                <h5 class="modal-title">Edit Tabulated List</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="edit-tabulated-list-form-{{$record->id}}" method="POST" action="{{ route('tabulated-list.update', $record) }}">
                    @csrf
                    @method('PUT')
                
                    
                    <div class="form-group row mb-1">
                        <label for="list_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm">List:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            <input type="text" id="list" name="list[]" placeholder="LIST" 
                                value="@php
                                                // Check if the name is a JSON string
                                                $list = json_decode($record->list, true);
                                                // If it's an array, take the first element; otherwise, use it as is
                                                echo is_array($list) ? $list[0] : $record->list;
                                            @endphp"
                                class="form-control @if($errors->has('update')) @error('list') is-invalid @enderror @endif">
                        </div>
                    </div>

                    <div class="form-group row mb-1">
                        <label for="dosage_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm">Dosage:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            <input type="text" id="dosage" name="dosage" placeholder="DOSAGE" 
                                value="{{ $errors->has('update') ? old('dosage') : $record->dosage }}"
                                class="form-control @if($errors->has('update')) @error('dosage') is-invalid @enderror @endif">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer p-2">
                <button type="button" onclick="sendUpdateTabulated({{$record->id}})" class="btn btn-success btn-sm">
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