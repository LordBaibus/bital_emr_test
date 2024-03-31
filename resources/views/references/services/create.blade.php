<div class="modal fade" id="new-service-modal" data-backdrop="static" keyboard="false" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed p-2 text-white align-items-center">
                <h5 class="modal-title">New Service</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="new-service-form" method="POST" action="{{ route('services.save') }}">
                    @csrf
                    <div class="form-group row mb-1">
                        <label for="service_description" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Service Description:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            <select name="service_description" id="service_description"  required
                                class="form-control @if($errors->has('store')) @error('service_description') is-invalid @enderror @endif">
                                <option disabled selected>Select</option>
                                @foreach ($serviceDescriptions as $description)
                                    <option @selected($errors->has('store') ? (old('service_description') === $description->id ? true : false) : false) value="{{$description->id}}">{{ $description->description }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group row mb-1">
                        <label for="amount" class="col-sm-12 col-form-label col-form-label-sm">Amount:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-money-bill-alt"></i></span>
                            </div>
                            <input type="text" id="amount" name="amount" placeholder="Amount" value="{{ $errors->has('store') ? old('amount') : ''}}"
                                class="form-control @if($errors->has('store')) @error('amount') is-invalid @enderror @endif">
                        </div>
                    </div>

                    <div class="form-group row mb-1">
                        <label for="note" class="col-sm-12 col-form-label col-form-label-sm">Notes:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            <textarea type="text" id="note" name="note" placeholder="Notes" value="{{ $errors->has('store') ? old('note') : ''}}"
                                class="form-control @if($errors->has('store')) @error('note') is-invalid @enderror @endif">{{ $errors->has('store') ? old('note') : '' }}</textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer p-2">
                <button type="button" onclick="sendNewService()" class="btn btn-success btn-sm">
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