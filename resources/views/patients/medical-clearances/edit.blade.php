<div class="modal fade" id="edit-medical-clearance-modal-{{$record->id}}" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">Edit Medical Clearance</h5>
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
                    <h5 class="font-weight-bold"><u>MEDICAL CLEARANCE</u></h5>
                </div>

                <form id="edit-medical-clearance-form-{{$record->id}}" method="POST" action="{{ route('medical_clearances.update', $record) }}">
                    @csrf
                    @method('PUT')

                    <div class="row g-2 mb-0">
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="date_of_clearance_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Date of Clearance:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                    </div>
                                    <input type="text" id="date_of_clearance_{{$record->id}}" name="date_of_clearance" required class="form-control @if($errors->has('update')) @error('date_of_clearance') is-invalid @enderror @endif" placeholder="mm/dd/yyyy" value="{{ $errors->has('update') ? old('date_of_clearance') : $record->date_of_clearance->format('m/d/Y') }}" autocomplete="off">
                                </div>
                            </div>
                            <div class="form-group row mb-0">
                                <label for="symptoms_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Symptoms:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="symptoms_{{$record->id}}" name="symptoms" required 
                                        class="form-control @if($errors->has('update')) @error('symptoms') is-invalid @enderror @endif" 
                                        placeholder="Symptoms" value="{{ $errors->has('update') ? old('symptoms') : $record->symptoms }}">{{ $record->symptoms }}</textarea>
                                </div>
                            </div>
                            <div class="form-group row mb-1">
                                <label for="salient_features_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Salient Features:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="salient_features_{{$record->id}}" name="salient_features" required 
                                        class="form-control @if($errors->has('update')) @error('salient_features') is-invalid @enderror @endif" 
                                        placeholder="Salient Features" value="{{ $errors->has('update') ? old('salient_features') : $record->salient_features }}">{{ $record->salient_features }}</textarea>
                                </div>
                            </div>
                            <div class="form-group row mb-0">
                                <label for="diagnosis_{{$record->id}}" class="col-sm-3 col-form-label col-form-label-sm">Diagnosis:</label>
                                <div class="col-sm-8 input-group input-group-sm mb-2">
                                    <select id="visit-record-diagnosis-container-{{$record->id}}" class="form-control form-control-sm" style="width: 95%;">
                                        <option></option>
                                        @if($patient->visitingRecords()->exists())
                                            @foreach ($patient->visitingRecords()->latest()->get() as $value)
                                                <option value="{{$value->assessment}}">{{ $value->visit_number }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                <div class="col-sm-1 input-group input-group-sm mb-2 justify-content-end">
                                    <button type="button" onclick="addUpdateAssessment({{$record->id}})" class="btn btn-sm btn-success px-2">
                                        Add
                                    </button>
                                </div>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="diagnosis_{{$record->id}}" name="diagnosis" 
                                        class="form-control @if($errors->has('update')) @error('diagnosis') is-invalid @enderror @endif" 
                                        placeholder="Diagnosis" value="{{ $errors->has('update') ? old('diagnosis') : $record->diagnosis }}">{{ $record->diagnosis }}</textarea>
                                </div>
                            </div>
                            <div class="form-group row mb-0">
                                <label for="physician" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Physician:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    </div>
                                    <input type="text" id="physician" name="physician" required 
                                    class="form-control @if($errors->has('update')) @error('physician') is-invalid @enderror @endif" 
                                    placeholder="Physician" value="{{ $errors->has('update') ? old('physician') : $record->physician }}">
                                </div>
                            </div>
                            <div class="form-group row g-2 mb-0">
                                <div class="col px-0">
                                    <label for="license_number" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> License No.:</label>
                                    <div class="col-sm-12 input-group input-group-sm">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-credit-card"></i></span>
                                        </div>
                                        <input type="text" id="license_number" name="license_number" required 
                                        class="form-control @if($errors->has('update')) @error('license_number') is-invalid @enderror @endif" 
                                        placeholder="License Number" value="{{ $errors->has('update') ? old('license_number') : $record->license_number }}">
                                    </div>
                                </div>
                                <div class="col px-0">
                                    <label for="ptr" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> PTR:</label>
                                    <div class="col-sm-12 input-group input-group-sm">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-credit-card"></i></span>
                                        </div>
                                        <input type="text" id="ptr" name="ptr" required 
                                        class="form-control @if($errors->has('update')) @error('ptr') is-invalid @enderror @endif" 
                                        placeholder="PTR" value="{{ $errors->has('update') ? old('ptr') : $record->ptr }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col">
                            <div class="form-group row mb-0">
                                <label class="col-sm-12 col-form-label col-form-label-sm">Recommendation:</label>
                            </div>
        
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="May go ahead with contemplated surgery" id="first_{{$record->id}}" onchange="firstUpdateCheckbox({{$record->id}})"
                                    @checked(in_array('May go ahead with contemplated surgery', $record->recommendation))>
                                <label class="form-check-label" for="first_{{$record->id}}">May go ahead with contemplated surgery</label>
                            </div>
                            <fieldset id="first-fieldset-{{$record->id}}" {{ in_array('May go ahead with contemplated surgery', $record->recommendation) ? '' : 'disabled'}} class="ml-5 text-wrap">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="No NSAIDs and COX-2 inhibitors as pain reliever" id="first_sub_first_{{$record->id}}"
                                        @checked(in_array('No NSAIDs and COX-2 inhibitors as pain reliever', $record->recommendation))>
                                    <label class="form-check-label" for="first_sub_first_{{$record->id}}">No NSAIDs and COX-2 inhibitors as pain reliever</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="Avoid fluid overload" id="first_sub_second_{{$record->id}}"
                                        @checked(in_array('Avoid fluid overload', $record->recommendation))>
                                    <label class="form-check-label" for="first_sub_second_{{$record->id}}">Avoid fluid overload</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="No potassium containing IV Fluid" id="first_sub_third_{{$record->id}}"
                                        @checked(in_array('No potassium containing IV Fluid', $record->recommendation))>
                                    <label class="form-check-label" for="first_sub_third_{{$record->id}}">No potassium containing IV Fluid</label>
                                </div>
                            </fieldset>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="May go ahead with contemplated CT Scan with contrast" id="second_{{$record->id}}" onchange="secondUpdateCheckbox({{$record->id}})"
                                    @checked(in_array('May go ahead with contemplated CT Scan with contrast', $record->recommendation))>
                                <label class="form-check-label" for="second_{{$record->id}}">May go ahead with contemplated CT Scan with contrast</label>
                            </div>
                            <fieldset id="second-fieldset-{{$record->id}}" {{ in_array('May go ahead with contemplated CT Scan with contrast', $record->recommendation) ? '' : 'disabled'}} class="ml-5 text-wrap">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="Please use non ionic iso osmolar contrast(GE Visipaque) less than 100mL" id="second_sub_first_{{$record->id}}"
                                        @checked(in_array('Please use non ionic iso osmolar contrast(GE Visipaque) less than 100mL', $record->recommendation))>
                                    <label class="form-check-label" for="second_sub_first_{{$record->id}}">Please use non ionic iso osmolar contrast(GE Visipaque) less than 100mL</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="Give N Acetylcystein 600mg 2x a day 2 days before and after CT Scan" id="second_sub_second_{{$record->id}}"
                                        @checked(in_array('Give N Acetylcystein 600mg 2x a day 2 days before and after CT Scan', $record->recommendation))>
                                    <label class="form-check-label" for="second_sub_second_{{$record->id}}">Give N Acetylcystein 600mg 2x a day 2 days before and after CT Scan</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="Give Trimetazidine 35mg 2x a day 2days before and after CT Scan" id="second_sub_third_{{$record->id}}"
                                        @checked(in_array('Give Trimetazidine 35mg 2x a day 2days before and after CT Scan', $record->recommendation))>
                                    <label class="form-check-label" for="second_sub_third_{{$record->id}}">Give Trimetazidine 35mg 2x a day 2days before and after CT Scan</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="Oral hydration at least 2 liters per day" id="second_sub_fourth_{{$record->id}}"
                                        @checked(in_array('Oral hydration at least 2 liters per day', $record->recommendation))>
                                    <label class="form-check-label" for="second_sub_fourth_{{$record->id}}">Oral hydration at least 2 liters per day</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="Repeat Creatinine 2 days after CT Scan" id="second_sub_fifth_{{$record->id}}"
                                        @checked(in_array('Repeat Creatinine 2 days after CT Scan', $record->recommendation))>
                                    <label class="form-check-label" for="second_sub_fifth_{{$record->id}}">Repeat Creatinine 2 days after CT Scan</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="For Cystatin C immediately after CT Scan" id="second_sub_sixth_{{$record->id}}"
                                        @checked(in_array('For Cystatin C immediately after CT Scan', $record->recommendation))>
                                    <label class="form-check-label" for="second_sub_sixth_{{$record->id}}">For Cystatin C immediately after CT Scan</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="Urine NGAL immediately after CT Scan" id="second_sub_seventh_{{$record->id}}"
                                        @checked(in_array('Urine NGAL immediately after CT Scan', $record->recommendation))>
                                    <label class="form-check-label" for="second_sub_seventh_{{$record->id}}">Urine NGAL immediately after CT Scan</label>
                                </div>
                            </fieldset>
                        </div>
                    </div>


                    <input type="hidden" name="patient" value="{{ $patient->id }}">
                    <input type="hidden" name="recommendation" id="recommendation-input-{{$record->id}}" value="">
                </form>
            </div>
            <div class="modal-footer py-1">
                <button onclick="sendUpdateMedicalClearance({{$record->id}})" class="btn btn-success btn-sm">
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