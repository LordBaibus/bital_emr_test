<div class="modal fade" id="edit-visiting-record-modal-{{$record->id}}" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">Edit Visit Record</h5>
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
                    <h5 class="font-weight-bold"><u>VISITING RECORD</u></h5>
                </div>
                
                <form id="edit-visiting-record-form-{{$record->id}}" method="POST" action="{{ route('visiting_records.update', $record) }}">
                    @csrf
                    @method('PUT')
                    <div class="form-group row mb-0">
                        <label for="visit-date-{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Visit Date</label>
                        <div class="col-sm-6 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                            </div>
                            <input type="text" id="visit-date-{{$record->id}}" name="visit_date" required class="form-control @if($errors->has('update')) @error('visit_date') is-invalid @enderror @endif" placeholder="mm/dd/yyyy" value="{{ $errors->has('update') ? old('visit_date') : $record->visit_date->format('m/d/Y') }}" autocomplete="off">
                        </div>
                    </div>

                    <div class="row g-2 mb-0">
                        <div class="col-6">
                            <div class="form-group row mb-1">
                                <label for="subjective-{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm"> Subjective</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="subjective-{{$record->id}}" name="subjective" 
                                        class="form-control @if($errors->has('update')) @error('subjective') is-invalid @enderror @endif" 
                                        placeholder="Subjective" value="{{ $errors->has('update') ? old('subjective') : $record->subjective }}" required>{{ $errors->has('update') ? old('subjective') : $record->subjective }}</textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group row mb-1">
                                <label for="objective-{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm">Objective</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="objective-{{$record->id}}" name="objective" 
                                        class="form-control @if($errors->has('update')) @error('objective') is-invalid @enderror @endif" 
                                        placeholder="Objective" value="{{ $errors->has('update') ? old('objective') : $record->objective }}">{{ $errors->has('update') ? old('objective') : $record->objective }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-2 mb-0">
                        <div class="col-6">
                            <div class="form-group row mb-1">
                                <label for="assessment-{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span>Assessment</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="assessment-{{$record->id}}" name="assessment" 
                                        class="form-control @if($errors->has('update')) @error('assessment') is-invalid @enderror @endif" 
                                        placeholder="Assessment" value="{{ $errors->has('update') ? old('assessment') : $record->assessment }}">{{ $errors->has('update') ? old('assessment') : $record->assessment }}</textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="row mt-3 mb-1 pl-2">
                                <div class="col-auto">
                                    {{-- <select id="diagnosis-select-{{$record->id}}" class="form-control form-control-sm">
        
                                    </select> --}}
                                    <input class="form-control form-control-sm" style="width: 100%;"  placeholder="Add Diagnosis" type="text" name="diagnosisInput" id="diagnosis-{{$record->id}}" oninput="this.value = this.value.toUpperCase()" autocomplete="off">
                                    <div class="suggestions" id="diagnosis-suggestions"></div>
                                    <div id="diagnosis-error" style="display: none; color: red;"></div>
                                </div>
                                <div class="col-auto px-0">
                                    <button type="button" class="btn btn-success btn-sm" onclick="addUpdateDiagnosis({{$record->id}})">
                                        Add
                                    </button>
                                </div>
                            </div>
                            <div class="row mb-1 pl-2">
                                <div class="col-auto">
                                    <select id="icd-10-select-{{$record->id}}" class="form-control form-control-sm">
        
                                    </select>
                                </div>
                                <div class="col-auto px-0">
                                    <button type="button" class="btn btn-success btn-sm" onclick="addUpdateIcd10({{$record->id}})">
                                        Add
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-2 mb-0">
                        <div class="col-6">
                            <div class="form-group row mb-1">
                                <label for="plan-{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm">Plan</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="plan-{{$record->id}}" name="plan" 
                                        class="form-control @if($errors->has('update')) @error('plan') is-invalid @enderror @endif" 
                                        placeholder="Plan" value="{{ $errors->has('update') ? old('plan') : $record->plan }}">{{ $errors->has('update') ? old('plan') : $record->plan }}</textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group row mb-1">
                                <label for="remarks-{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm">Remarks</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    {{-- <textarea type="text" id="remarks-{{$record->id}}" name="remarks" 
                                        class="form-control @if($errors->has('update')) @error('remarks') is-invalid @enderror @endif" 
                                        placeholder="Remarks" value="{{ $errors->has('update') ? old('remarks') : $record->remarks }}">{{ $errors->has('update') ? old('remarks') : $record->remarks }}</textarea> --}}
                                     
                                        <input class="form-control form-control-sm" placeholder="Remarks" type="text" name="remarksInput" id="remarks-{{$record->id}}" oninput="this.value = this.value.toUpperCase()" autocomplete="off">
                                    
                                       
                                </div>
                                <div class="remarks_data" id="remarks-suggestions"></div>
                            </div>
                        </div>
                    </div>
    
                    <div class="form-group row mb-0">
                        <label for="next-visit-{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm">Next Visit Date</label>
                        <div class="col-sm-6 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                            </div>
                            <input type="text" id="next-visit-{{$record->id}}" name="next_visit" class="form-control @if($errors->has('update')) @error('next_visit') is-invalid @enderror @endif" placeholder="mm/dd/yyyy" value="{{ $errors->has('update') ? old('next_visit') : ($record->next_visit ? $record->next_visit->format('m/d/Y') : '') }}" autocomplete="off">
                        </div>
                    </div>

                    <input type="hidden" name="patient" value="{{$patient->id}}">
                    <input type="hidden" name="saving_option" id="saving-option-{{$record->id}}" value="">

                </form>

            </div>
            <div class="modal-footer py-1">
                <button onclick="sendUpdateVisitingRecord({{$record->id}})" class="btn btn-success btn-sm">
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
