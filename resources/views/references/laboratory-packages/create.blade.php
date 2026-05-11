<div class="modal fade" id="new-laboratory-packages-modal" data-backdrop="static" keyboard="false" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed p-2 text-white align-items-center">
                <h5 class="modal-title">New Laboratory Packages</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="new-laboratory-packages-form" method="POST" action="{{ route('laboratory-packages.save') }}">
                    @csrf
                    <div class="form-group row mb-1">
                        <label for="name" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Laboratory Packages Name:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            <input type="text" id="name" name="name" placeholder="Laboratory Packages Name"
                                value="{{ $errors->has('store') ? old('name') : ''}}" required 
                                class="form-control @if($errors->has('store')) @error('name') is-invalid @enderror @endif">
                        </div>
                    </div>
                    
                    <div class="form-group row mb-1">
                        <label for="description" class="col-sm-12 col-form-label col-form-label-sm">Description:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            <input type="text" id="description" name="description" placeholder="Description" 
                                value="{{ $errors->has('store') ? old('description') : ''}}"
                                class="form-control @if($errors->has('store')) @error('description') is-invalid @enderror @endif">
                        </div>
                    </div>

                    
                    <div class="form-group row mb-1">
                        <label for="description" class="col-sm-12 col-form-label col-form-label-sm">Package:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            <input type="text" id="status" name="status" placeholder="Status" 
                            value="{{ $errors->has('store') ? old('status') : ''}}"
                            class="form-control @if($errors->has('store')) @error('status') is-invalid @enderror @endif">
                            
                                    {{-- <select id="package-selection" name="status" class="form-control @if($errors->has('store')) @error('status') is-invalid @enderror @endif" onchange="showAddButton(this)">
                                    <option disabled selected>Select package</option>
                                    <option value="a">Package A</option>
                                    <option value="b">Package B</option>
                                    <option value="c">Package C</option>
                                    <option value="d">Package D</option>
                                    <option value="e">Package E</option>
                                </select> --}}
                        </div>
                    </div>

                </form>
            </div>
            <div class="modal-footer p-2">
                <button type="button" onclick="sendNewLaboratory()" class="btn btn-success btn-sm">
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