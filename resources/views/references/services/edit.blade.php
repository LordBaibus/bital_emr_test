<div class="modal fade" id="edit-service-modal-{{$record->id}}" data-backdrop="static" keyboard="false" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed p-2 text-white align-items-center">
                <h5 class="modal-title">Edit Service</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="edit-service-form-{{$record->id}}" method="POST" action="{{ route('services.update', $record) }}">
                    @csrf
                    @method('PUT')
                    <div class="form-group row mb-1">
                        <label for="service_description_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Service Description:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            <select name="service_description" id="service_description_{{$record->id}}"  required
                                class="form-control @if($errors->has('update')) @error('service_description') is-invalid @enderror @endif">
                                <option disabled selected>Select</option>
                                @foreach ($serviceDescriptions as $description)
                                    <option @selected($errors->has('update') ? (old('service_description') === $description->id ? true : false) : ($record->serviceDescription->id === $description->id)) value="{{$description->id}}">{{ $description->description }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group row mb-1">
                        <label for="amount_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm">Amount:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-money-bill-alt"></i></span>
                            </div>
                            <input type="text" id="amount_{{$record->id}}" name="amount" placeholder="Amount" value="{{ $errors->has('update') ? old('amount') : $record->amount }}"
                                class="form-control @if($errors->has('update')) @error('amount') is-invalid @enderror @endif">
                        </div>
                    </div>

                    <div class="form-group row mb-1">
                        <label for="note_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm">Notes:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            <textarea type="text" id="note_{{$record->id}}" name="note" placeholder="Notes" value="{{ $errors->has('update') ? old('note') : $record->note }}"
                                class="form-control @if($errors->has('update')) @error('note') is-invalid @enderror @endif">{{ $errors->has('update') ? old('note') : $record->note }}</textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer p-2">
                <button type="button" onclick="sendUpdateService({{$record->id}})" class="btn btn-success btn-sm">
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