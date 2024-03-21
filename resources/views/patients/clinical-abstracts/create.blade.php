<div class="modal fade" id="new-clinical-abstract-modal" data-backdrop="static" keyboard="false" tab-index="-1">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-alphamed p-2 text-white align-items-center">
                <h5 class="modal-title">New Clinical Abstract</h5>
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
                        <span class="border-bottom border-dark text-wrap px-2"> {{ $patient->first_name . ' ' . $patient->middle_name . ' ' . $patient->last_name }} </span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-2">
                        <span class="font-weight-bold">Age:</span>
                    </div>
                    <div class="col">
                        @if($patient->birthdate->age < 1)
                            @if($patient->birthdate->diffInMonths() < 1)
                                @if ($patient->birthdate->diffInDays() < 2)
                                    <span class="border-bottom border-dark text-wrap px-2">{{ number_format($patient->birthdate->diffInDays(), 0, '', '') }} day old</span>
                                @else
                                    <span class="border-bottom border-dark text-wrap px-2">{{ number_format($patient->birthdate->diffInDays(), 0, '', '') }} days old</span>
                                @endif
                            @else
                                @if ($patient->birthdate->diffInMonths() < 2)
                                    <span class="border-bottom border-dark text-wrap px-2">{{ number_format($patient->birthdate->diffInMonths(), 0, '', '') }} month old</span>
                                @else
                                    <span class="border-bottom border-dark text-wrap px-2">{{ number_format($patient->birthdate->diffInMonths(), 0, '', '') }} months old</span>
                                @endif
                            @endif
                        @else
                            @if($patient->birthdate->age < 2)
                                <span class="border-bottom border-dark text-wrap px-2">{{ $patient->birthdate->age }} year old</span>
                            @else
                                <span class="border-bottom border-dark text-wrap px-2">{{ $patient->birthdate->age }} years old</span>
                            @endif
                        @endif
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
                    <h5 class="font-weight-bold"><u>CLINICAL ABSTRACT</u></h5>
                </div>
                <form id="new-clinical-abstract-form" method="POST" action="{{ route('clinical_abstracts.save') }}">
                    @csrf
                    <div class="form-group row g-2 mb-2">
                        <div class="col px-0">
                            <label for="date_of_admission" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Date of Admission:</label>
                            <div class="col-sm-12 input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                </div>
                                <input type="text" id="date_of_admission" name="date_of_admission" required class="form-control @if($errors->has('store')) @error('date_of_admission') is-invalid @enderror @endif" placeholder="mm/dd/yyyy" value="{{ $errors->has('store') ? old('date_of_admission') : '' }}" autocomplete="off">
                            </div>
                        </div>
                        <div class="col px-0">
                            <label for="date_of_discharge" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Date of Discharge:</label>
                            <div class="col-sm-12 input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                </div>
                                <input type="text" id="date_of_discharge" name="date_of_discharge" required class="form-control @if($errors->has('store')) @error('date_of_discharge') is-invalid @enderror @endif" placeholder="mm/dd/yyyy" value="{{ $errors->has('store') ? old('date_of_discharge') : '' }}" autocomplete="off">
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mb-2">
                        <label for="attending_physician" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Attending Physician:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-user-md"></i></span>
                            </div>
                            <textarea type="text" id="attending_physician" name="attending_physician" required class="form-control @if($errors->has('store')) @error('attending_physician') is-invalid @enderror @endif" placeholder="Attending Physician" value="{{ $errors->has('store') ? old('attending_physician') : '' }}">{{ $errors->has('store') ? old('attending_physician') : '' }}</textarea>
                        </div>
                    </div>
                    <div class="form-group row mb-2">
                        <label for="chief_complaint" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Chief Complaint/s:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            <textarea type="text" id="chief_complaint" name="chief_complaint" required class="form-control @if($errors->has('store')) @error('chief_complaint') is-invalid @enderror @endif" placeholder="Chief Complaint/s" value="{{ $errors->has('store') ? old('chief_complaint') : '' }}"></textarea>
                        </div>
                    </div>
                    <div class="form-group row mb-2">
                        <label for="admitting_diagnosis" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Admitting Diagnosis / Impression:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            <textarea type="text" id="admitting_diagnosis" name="admitting_diagnosis" required class="form-control @if($errors->has('store')) @error('admitting_diagnosis') is-invalid @enderror @endif" placeholder="Admitting Diagnosis / Impression" value="{{ $errors->has('store') ? old('admitting_diagnosis') : '' }}"></textarea>
                        </div>
                    </div>
                    <div class="form-group row mb-2">
                        <label for="medical_history" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Medical History:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            <textarea type="text" id="medical_history" name="medical_history" required class="form-control @if($errors->has('store')) @error('medical_history') is-invalid @enderror @endif" placeholder="Medical History" value="{{ $errors->has('store') ? old('medical_history') : '' }}"></textarea>
                        </div>
                    </div>
                    <div class="form-group row mb-2">
                        <label for="physical_findings" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Physical Findings:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            <textarea type="text" id="physical_findings" name="physical_findings" required class="form-control @if($errors->has('store')) @error('physical_findings') is-invalid @enderror @endif" placeholder="Physical Findings" value="{{ $errors->has('store') ? old('physical_findings') : '' }}"></textarea>
                        </div>
                    </div>
                    <div class="form-group row mb-2">
                        <label for="laboratory_and_diagnostic_findings" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Laboratory and Diagnostic Findings:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            <textarea type="text" id="laboratory_and_diagnostic_findings" name="laboratory_and_diagnostic_findings" required class="form-control @if($errors->has('store')) @error('laboratory_and_diagnostic_findings') is-invalid @enderror @endif" placeholder="Laboratory and Diagnostic Findings" value="{{ $errors->has('store') ? old('laboratory_and_diagnostic_findings') : '' }}"></textarea>
                        </div>
                    </div>
                    <div class="form-group row mb-2">
                        <label for="medications" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Medications:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            <textarea type="text" id="medications" name="medications" required class="form-control @if($errors->has('store')) @error('medications') is-invalid @enderror @endif" placeholder="Medications" value="{{ $errors->has('store') ? old('medications') : '' }}"></textarea>
                        </div>
                    </div>
                    <div class="form-group row mb-2">
                        <label for="final_diagnosis" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Final Diagnosis:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            <textarea type="text" id="final_diagnosis" name="final_diagnosis" required class="form-control @if($errors->has('store')) @error('final_diagnosis') is-invalid @enderror @endif" placeholder="Final Diagnosis" value="{{ $errors->has('store') ? old('final_diagnosis') : '' }}"></textarea>
                        </div>
                    </div>
                    <div class="form-group row mb-2">
                        <label for="final_disposition" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Final Disposition:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            <input type="text" id="final_disposition" name="final_disposition" required class="form-control @if($errors->has('store')) @error('final_disposition') is-invalid @enderror @endif" placeholder="Final Disposition" value="{{ $errors->has('store') ? old('final_disposition') : '' }}">
                        </div>
                    </div>
                    <div class="form-group row mb-1">
                        <label for="physician" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Physician:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-user-md"></i></span>
                            </div>
                            <input type="text" id="physician" name="physician" required class="form-control @if($errors->has('store')) @error('physician') is-invalid @enderror @endif" placeholder="Physician" value="{{ $errors->has('store') ? old('physician') : '' }}">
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
                <button onclick="sendNewClinicalAbstract()" class="btn btn-success btn-sm">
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