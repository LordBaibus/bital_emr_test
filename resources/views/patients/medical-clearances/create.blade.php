<div class="modal fade" id="new-medical-clearance-modal" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">New Medical Clearance</h5>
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

                <form id="new-medical-clearance-form" method="POST" action="{{ route('medical_clearances.save') }}">
                    @csrf

                    <div class="row g-2 mb-0">
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="date_of_clearance" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Date of Clearance:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                    </div>
                                    <input type="text" id="date_of_clearance" name="date_of_clearance" required class="form-control @if($errors->has('store')) @error('date_of_clearance') is-invalid @enderror @endif" placeholder="mm/dd/yyyy" value="{{ $errors->has('store') ? old('date_of_clearance') : Carbon\Carbon::now()->format('m/d/Y') }}" autocomplete="off">
                                </div>
                            </div>
                            <div class="form-group row mb-0">
                                <label for="symptoms" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Symptoms:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="symptoms" name="symptoms" required class="form-control @if($errors->has('store')) @error('symptoms') is-invalid @enderror @endif" placeholder="Symptoms" value="{{ $errors->has('store') ? old('symptoms') : '' }}"></textarea>
                                </div>
                            </div>
                            <div class="form-group row mb-1">
                                <label for="salient_features" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Salient Features:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="salient_features" name="salient_features" required class="form-control @if($errors->has('store')) @error('salient_features') is-invalid @enderror @endif" placeholder="Salient Features" value="{{ $errors->has('store') ? old('salient_features') : '' }}"></textarea>
                                </div>
                            </div>
                            <div class="form-group row mb-0">
                                <label for="diagnosis" class="col-sm-3 col-form-label col-form-label-sm">Diagnosis:</label>
                                <div class="col-sm-8 input-group input-group-sm mb-2">
                                    <select id="visit-record-diagnosis-container" class="form-control form-control-sm" style="width: 95%;">
                                        <option></option>
                                        @if($patient->visitingRecords()->exists())
                                            @foreach ($patient->visitingRecords()->latest()->get() as $value)
                                                <option value="{{$value->assessment}}">{{ $value->visit_number }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                <div class="col-sm-1 input-group input-group-sm mb-2 justify-content-end">
                                    <button type="button" onclick="addAssessment()" class="btn btn-sm btn-success px-2">
                                        Add
                                    </button>
                                </div>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="diagnosis" name="diagnosis" class="form-control @if($errors->has('store')) @error('diagnosis') is-invalid @enderror @endif" placeholder="Diagnosis" value="{{ $errors->has('store') ? old('diagnosis') : '' }}"></textarea>
                                </div>
                            </div>
                            <div class="form-group row mb-0">
                                <label for="physician" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Physician:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    </div>
                                    <input type="text" id="physician" name="physician" required class="form-control @if($errors->has('store')) @error('physician') is-invalid @enderror @endif" placeholder="Physician" value="{{ $errors->has('store') ? old('physician') : '' }}">
                                </div>
                            </div>
                            <div class="form-group row g-2 mb-0">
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
                        </div>

                        <div class="col">
                            <div class="form-group row mb-0">
                                <label class="col-sm-12 col-form-label col-form-label-sm">Recommendation:</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="May go ahead with contemplated surgery" id="first" onchange="firstCheckbox()">
                                <label class="form-check-label" for="first">May go ahead with contemplated surgery</label>
                            </div>
                            <fieldset id="first-fieldset" disabled class="ml-5 text-wrap">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="No NSAIDs and COX-2 inhibitors as pain reliever" id="first_sub_first">
                                    <label class="form-check-label" for="first_sub_first">No NSAIDs and COX-2 inhibitors as pain reliever</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="Avoid fluid overload" id="first_sub_second">
                                    <label class="form-check-label" for="first_sub_second">Avoid fluid overload</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="No potassium containing IV Fluid" id="first_sub_third">
                                    <label class="form-check-label" for="first_sub_third">No potassium containing IV Fluid</label>
                                </div>
                            </fieldset>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="May go ahead with contemplated CT Scan with contrast" id="second" onchange="secondCheckbox()">
                                <label class="form-check-label" for="second">May go ahead with contemplated CT Scan with contrast</label>
                            </div>
                            <fieldset id="second-fieldset" disabled class="ml-5 text-wrap">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="Please use non ionic iso osmolar contrast(GE Visipaque) less than 100mL" id="second_sub_first">
                                    <label class="form-check-label" for="second_sub_first">Please use non ionic iso osmolar contrast(GE Visipaque) less than 100mL</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="Give N Acetylcystein 600mg 2x a day 2 days before and after CT Scan" id="second_sub_second">
                                    <label class="form-check-label" for="second_sub_second">Give N Acetylcystein 600mg 2x a day 2 days before and after CT Scan</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="Give Trimetazidine 35mg 2x a day 2days before and after CT Scan" id="second_sub_third">
                                    <label class="form-check-label" for="second_sub_third">Give Trimetazidine 35mg 2x a day 2days before and after CT Scan</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="Oral hydration at least 2 liters per day" id="second_sub_fourth">
                                    <label class="form-check-label" for="second_sub_fourth">Oral hydration at least 2 liters per day</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="Repeat Creatinine 2 days after CT Scan" id="second_sub_fifth">
                                    <label class="form-check-label" for="second_sub_fifth">Repeat Creatinine 2 days after CT Scan</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="For Cystatin C immediately after CT Scan" id="second_sub_sixth">
                                    <label class="form-check-label" for="second_sub_sixth">For Cystatin C immediately after CT Scan</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="Urine NGAL immediately after CT Scan" id="second_sub_seventh">
                                    <label class="form-check-label" for="second_sub_seventh">Urine NGAL immediately after CT Scan</label>
                                </div>
                            </fieldset>
                        </div>
                    </div>

                    

                    

                    <input type="hidden" name="patient" value="{{ $patient->id }}">
                    <input type="hidden" name="recommendation" id="recommendation-input" value="">
                </form>
            </div>
            <div class="modal-footer py-1">
                <button onclick="sendNewMedicalClearance()" class="btn btn-success btn-sm">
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