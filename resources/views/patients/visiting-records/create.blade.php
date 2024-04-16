<div class="modal fade" id="new-visiting-record-modal" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">New Visit Record</h5>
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
                
                <form id="new-visiting-record-form" method="POST" action="{{ route('visiting_records.save') }}">
                    @csrf
                    <div class="form-group row mb-0">
                        <label for="visit-date" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Visit Date</label>
                        <div class="col-sm-6 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                            </div>
                            <input type="text" id="visit-date" name="visit_date" required class="form-control @if($errors->has('store')) @error('visit_date') is-invalid @enderror @endif" placeholder="mm/dd/yyyy" value="{{ $errors->has('store') ? old('visit_date') : Carbon\Carbon::now()->format('m/d/Y') }}" autocomplete="off">
                        </div>
                    </div>
    
                    <div class="row g-2 mb-0">
                        <div class="col-6">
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
                        </div>
                        <div class="col-6">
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
                        </div>
                    </div>
    
                    <div class="row g-2 mb-0">
                        <div class="col-6">
                            <div class="form-group row mb-1">
                                <div class="col-sm-12 input-group input-group-sm">
                                    <label for="assessment" class="col-sm-12 col-form-label col-form-label-sm">Assessment</label>
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="assessment" name="assessment" 
                                        class="form-control @if($errors->has('store')) @error('assessment') is-invalid @enderror @endif" 
                                        placeholder="Assessment" value="{{ $errors->has('store') ? old('assessment') : '' }}"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="row mt-3 mb-1 pl-2">
                                <div class="col-auto">
                                    <select id="diagnosis-select" class="form-control form-control-sm col-12">
        
                                    </select>
                                </div>
                                <div class="col-auto px-0">
                                    <button type="button" class="btn btn-success btn-sm" onclick="addDiagnosis()">
                                        Add
                                    </button>
                                </div>
                            </div>
                            <div class="row mb-1 pl-2">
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
                        </div>
                    </div>

                    <div class="row g-2 mb-0">
                        <div class="col-6">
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
                        </div>
                        <div class="col-6">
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
                        </div>
                    </div>
                    
                    <div class="form-group row mb-0">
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