<div class="modal fade" id="new-out-patient-modal" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">New Medical Certificate (Out-Patient)</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row g-3 justify-content-center">
                    <div class="col-auto">
                        <span class="font-weight-bold">Name:</span>
                        <span class="border-bottom border-dark text-wrap px-2"> {{ $patient->full_name }} </span>
                    </div>
                    <div class="col-auto">
                        <span class="font-weight-bold">Age:</span>
                        <span class="border-bottom border-dark text-wrap px-2">{{ $patient->age }}</span>
                    </div>
                    <div class="col">
                        <span class="font-weight-bold">Address:</span>
                        <span class="border-bottom border-dark px-2"> {{ $patient->address }} </span>
                    </div>
                </div>

                <div class="row mt-3 mb-2 justify-content-center">
                    <h5 class="font-weight-bold"><u>MEDICAL CERTIFICATE</u></h5>
                </div>
                
                <form id="new-out-patient-form" method="POST" action="{{ route('out_patients.save') }}">
                    @csrf
                    <div class="form-group row mb-2">
                        <label for="date_of_consult" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Date of Consult:</label>
                        <div class="col-sm-6 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                            </div>
                            <input type="text" id="date_of_consult" name="date_of_consult" required class="form-control @if($errors->has('store')) @error('date_of_consult') is-invalid @enderror @endif" placeholder="mm/dd/yyyy" value="{{ $errors->has('store') ? old('date_of_consult') : \Carbon\Carbon::now()->format('m/d/Y') }}" autocomplete="off">
                        </div>
                    </div>

                    <div class="row g-2 mb-0">
                        <div class="col-6">
                            <div class="form-group row mb-1">
                                <label for="diagnosis" class="col-sm-3 col-form-label col-form-label-sm"><span class="text-danger">*</span> Diagnosis:</label>
                                <div class="col-sm-8 input-group input-group-sm mb-2">
                                    <select id="visit-record-diagnosis-container" class="form-control form-control-sm" style="width: 95%;">
                                        <option></option>
                                        @if($patient->visitingRecords()->exists())
                                            @foreach ($patient->visitingRecords()->latest()->get() as $value)
                                                <option value="{{$value->assessment}}">{{ $value->assessment }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                <div class="col-sm-1 input-group input-group-sm mb-2 justify-content-end">
                                    <button type="button" onclick="addDiagnosis()" class="btn btn-sm btn-success px-2">
                                        Add
                                    </button>
                                </div>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="diagnosis" name="diagnosis" required class="form-control @if($errors->has('store')) @error('diagnosis') is-invalid @enderror @endif" placeholder="Diagnosis" value="{{ $errors->has('store') ? old('diagnosis') : '' }}"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group row mb-1">
                                <label for="remarks" class="col-sm-3 col-form-label col-form-label-sm">Remarks:</label>
                                <div class="col-sm-8 input-group input-group-sm mb-2">
                                    <select id="visit-record-remarks-container" class="form-control form-control-sm" style="width: 95%;">
                                        <option></option>
                                        @if($patient->visitingRecords()->exists())
                                            @foreach ($patient->visitingRecords()->latest()->get() as $value)
                                                <option value="{{ $value->remarks }}">{{ $value->remarks }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                <div class="col-sm-1 input-group input-group-sm mb-2 justify-content-end">
                                    <button type="button" onclick="addRemarks()" class="btn btn-sm btn-success px-2">
                                        Add
                                    </button>
                                </div>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="remarks" name="remarks" class="form-control @if($errors->has('store')) @error('remarks') is-invalid @enderror @endif" placeholder="Remarks" value="{{ $errors->has('store') ? old('remarks') : '' }}"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-2 mb-0">
                        <div class="col-6">
                            <div class="form-group row mb-2">
                                <label for="operation" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Operation:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="operation" name="operation" required class="form-control @if($errors->has('store')) @error('operation') is-invalid @enderror @endif" placeholder="Operation" value="{{ $errors->has('store') ? old('operation') : '' }}"></textarea>
                                </div>
                            </div>
                            <div class="form-group row mb-1">
                                <label for="physician" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Physician:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    </div>
                                    <input type="text" id="physician" name="physician" required class="form-control @if($errors->has('store')) @error('physician') is-invalid @enderror @endif" placeholder="Physician" value="{{ $errors->has('store') ? old('physician') : '' }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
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
                        </div>
                    </div>
                    
                    <div class="form-group row g-2 mb-2">
                        <div class="col px-0">
                            <label for="license_number" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> License No.:</label>
                            <div class="col-sm-12 input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-credit-card"></i></span>
                                </div>
                                <input type="text" id="license_number" name="license_number" required class="form-control @if($errors->has('store')) @error('license_number') is-invalid @enderror @endif" placeholder="License Number" value="{{ $errors->has('store') ? old('license_number') : '' }}">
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
                <button onclick="sendNewOutPatient()" class="btn btn-success btn-sm">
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

