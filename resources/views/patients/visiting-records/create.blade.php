<div class="modal fade" id="new-visiting-record-modal" data-backdrop="static" keyboard="false" tab-index="-1">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed p-2 text-white align-items-center">
                <h5 class="modal-title">New Visit Record</h5>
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
                    <h5 class="font-weight-bold"><u>VISITING RECORD</u></h5>
                </div>
                
                <form id="new-visiting-record-form" method="POST" action="{{ route('visiting_records.save') }}">
                    @csrf
                    <div class="form-group row mb-1">
                        <label for="visit-date" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Visit Date</label>
                        <div class="col-sm-6 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                            </div>
                            <input type="text" id="visit-date" name="visit_date" required class="form-control @if($errors->has('store')) @error('date') is-invalid @enderror @endif" placeholder="mm/dd/yyyy" value="{{ $errors->has('store') ? old('date') : Carbon\Carbon::now()->format('m/d/Y') }}" autocomplete="off">
                        </div>
                    </div>
    
                    <div class="form-group row mb-1">
                        <label for="subjective" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Subjective</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            <textarea type="text" id="subjective" name="subjective" 
                                class="form-control @if($errors->has('store')) @error('subjective') is-invalid @enderror @endif" 
                                placeholder="Subjective" value="{{ $errors->has('store') ? old('subjective') : '' }}" required></textarea>
                        </div>
                    </div>
    
                    <div class="form-group row mb-1">
                        <label for="objective" class="col-sm-12 col-form-label col-form-label-sm">Objective</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            <textarea type="text" id="objective" name="objective" 
                                class="form-control @if($errors->has('store')) @error('objective') is-invalid @enderror @endif" 
                                placeholder="Objective" value="{{ $errors->has('store') ? old('objective') : '' }}"></textarea>
                        </div>
                    </div>
    
                    <div class="form-group row mb-1">
                        <label for="assessment" class="col-sm-12 col-form-label col-form-label-sm">Assessment</label>
                        <div class="row mb-1 pl-2">
                            <div class="col-auto">
                                <select id="diagnosis-select" class="form-control form-control-sm">
    
                                </select>
                            </div>
                            <div class="col-auto px-0">
                                <button type="button" class="btn btn-success btn-sm" onclick="addDiagnosis()">
                                    Add
                                </button>
                            </div>
                            <div class="col-auto">
                                <select id="icd-10-select" class="form-control form-control-sm">
    
                                </select>
                            </div>
                            <div class="col-auto px-0">
                                <button type="button" class="btn btn-success btn-sm" onclick="addIcd10()">
                                    Add
                                </button>
                            </div>
                        </div>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            <textarea type="text" id="assessment" name="assessment" 
                                class="form-control @if($errors->has('store')) @error('assessment') is-invalid @enderror @endif" 
                                placeholder="Assessment" value="{{ $errors->has('store') ? old('assessment') : '' }}"></textarea>
                        </div>
                    </div>
    
                    <div class="form-group row mb-1">
                        <label for="plan" class="col-sm-12 col-form-label col-form-label-sm">Plan</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            <textarea type="text" id="plan" name="plan" 
                                class="form-control @if($errors->has('store')) @error('plan') is-invalid @enderror @endif" 
                                placeholder="Plan" value="{{ $errors->has('store') ? old('plan') : '' }}"></textarea>
                        </div>
                    </div>
    
                    <div class="form-group row mb-1">
                        <label for="remarks" class="col-sm-12 col-form-label col-form-label-sm">Remarks</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            <textarea type="text" id="remarks" name="remarks" 
                                class="form-control @if($errors->has('store')) @error('remarks') is-invalid @enderror @endif" 
                                placeholder="Remarks" value="{{ $errors->has('store') ? old('remarks') : '' }}"></textarea>
                        </div>
                    </div>
    
                    <div class="form-group row mb-1">
                        <label for="next-visit" class="col-sm-12 col-form-label col-form-label-sm">Next Visit Date</label>
                        <div class="col-sm-6 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                            </div>
                            <input type="text" id="next-visit" name="next_visit" class="form-control @if($errors->has('store')) @error('next_visit') is-invalid @enderror @endif" placeholder="mm/dd/yyyy" value="{{ $errors->has('store') ? old('next_visit') : '' }}" autocomplete="off">
                        </div>
                    </div>

                    <input type="hidden" name="patient" value="{{$patient->id}}">
                </form>

            </div>
            <div class="modal-footer py-1">
                <button onclick="sendNewVisitingRecord()" class="btn btn-success btn-sm">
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