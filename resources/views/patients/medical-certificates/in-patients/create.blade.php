<div class="modal fade" id="new-in-patient-modal" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed p-2 text-white align-items-center">
                <h5 class="modal-title">New Medical Certificate (In-Patient)</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-sm-2">
                        <span class="font-weight-bold">Name:</span>
                    </div>
                    <div class="col">
                        <span class="border-bottom border-dark text-wrap px-2"> {{ $patient->full_name }} </span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-2">
                        <span class="font-weight-bold">Age:</span>
                    </div>
                    <div class="col">
                        <span class="border-bottom border-dark text-wrap px-2">{{ $patient->age }}</span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-2">
                        <span class="font-weight-bold">Address:</span>
                    </div>
                    <div class="col">
                        <span class="border-bottom border-dark px-2"> {{ $patient->address }} </span>
                    </div>
                </div>
                <div class="row my-4 justify-content-center">
                    <h5 class="font-weight-bold"><u>MEDICAL CERTIFICATE</u></h5>
                </div>

                <form id="new-in-patient-form" method="POST" action="{{ route('in_patients.save') }}" autocomplete="on">
                    @csrf

                    <div class="form-group row mb-2">
                        <label for="date_of_admission" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Date of Admission:</label>
                        <div class="col-sm-6 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                            </div>
                            <input type="text" id="date_of_admission" name="date_of_admission" required class="form-control @if($errors->has('store')) @error('date_of_admission') is-invalid @enderror @endif" placeholder="mm/dd/yyyy" value="{{ $errors->has('store') ? old('date_of_admission') : '' }}" autocomplete="off">
                        </div>
                    </div>
                    
                    <div class="form-group row mb-2">
                        <label for="date_of_discharge" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Date of Discharge:</label>
                        <div class="col-sm-6 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                            </div>
                            <input type="text" id="date_of_discharge" name="date_of_discharge" required class="form-control @if($errors->has('store')) @error('date_of_discharge') is-invalid @enderror @endif" placeholder="mm/dd/yyyy" value="{{ $errors->has('store') ? old('date_of_discharge') : '' }}" autocomplete="off">
                        </div>
                    </div>

                    <div class="form-group row mb-2">
                        <label for="diagnosis" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Diagnosis:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            <textarea type="text" id="diagnosis" name="diagnosis" required class="form-control @if($errors->has('store')) @error('diagnosis') is-invalid @enderror @endif" placeholder="Diagnosis" value="{{ $errors->has('store') ? old('diagnosis') : '' }}"></textarea>
                        </div>
                    </div>

                    <div class="form-group row mb-2">
                        <label for="operation" class="col-sm-12 col-form-label col-form-label-sm">Operation:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            <textarea type="text" id="operation" name="operation" class="form-control @if($errors->has('store')) @error('operation') is-invalid @enderror @endif" placeholder="Operation" value="{{ $errors->has('store') ? old('operation') : '' }}"></textarea>
                        </div>
                    </div>

                    <div class="form-group row mb-2">
                        <label for="remarks" class="col-sm-12 col-form-label col-form-label-sm">Remarks:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            <textarea type="text" id="remarks" name="remarks" class="form-control @if($errors->has('store')) @error('remarks') is-invalid @enderror @endif" placeholder="Remarks" value="{{ $errors->has('store') ? old('remarks') : '' }}"></textarea>
                        </div>
                    </div>

                    <div class="form-group row mb-2">
                        <label for="disclaimer" class="col-sm-12 col-form-label col-form-label-sm">Disclaimer:</label>
                        <span class="text-justify px-3 text-wrap w-100">This certification is issued upon the request of the patient for whatever purpose/s it may serve;</span>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            <textarea type="text" id="disclaimer" name="disclaimer" 
                                class="form-control @if($errors->has('store')) @error('disclaimer') is-invalid @enderror @endif" 
                                placeholder="Disclaimer" value="{{ $errors->has('store') ? old('disclaimer') : '' }}"></textarea>
                        </div>
                    </div>

                    <div class="form-group row mb-1">
                        <label for="attending_physician" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Physician:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                            </div>
                            <input type="text" id="attending_physician" name="attending_physician" required class="form-control @if($errors->has('store')) @error('attending_physician') is-invalid @enderror @endif" placeholder="Physician" value="{{ $errors->has('store') ? old('attending_physician') : '' }}">
                        </div>
                    </div>

                    <div class="form-group row g-2 mb-2">
                        <div class="col px-0">
                            <label for="license" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> License No.:</label>
                            <div class="col-sm-12 input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-credit-card"></i></span>
                                </div>
                                <input type="text" id="license" name="license" required class="form-control @if($errors->has('store')) @error('license') is-invalid @enderror @endif" placeholder="License Number" value="{{ $errors->has('store') ? old('license') : '' }}">
                            </div>
                        </div>
                        <div class="col px-0">
                            <label for="ptr" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> PTR:</label>
                            <div class="col-sm-12 input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-credit-card"></i></span>
                                </div>
                                <input type="text" id="ptr" name="ptr" required class="form-control @if($errors->has('store')) @error('ptr') is-invalid @enderror @endif" placeholder="PTR" value="{{ $errors->has('store') ? old('ptr') : '' }}">
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="patient" value="{{ $patient->id }}">
                </form>
            </div>
            <div class="modal-footer py-1">
                <button onclick="sendNewInPatient()" class="btn btn-success btn-sm">
                    <i class="fas fa-check px-1"></i>
                    Save
                </button>
                <button class="btn btn-danger btn-sm" data-dismiss="modal">
                    <i class="fas fa-times px-1"></i>
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>