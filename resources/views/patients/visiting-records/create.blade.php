<div class="modal fade" id="new-visit-record-modal" data-backdrop="static" keyboard="false" tab-index="-1">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-alphamed p-2 text-white align-items-center">
                <h5 class="modal-title">New Visit Record</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group row mb-1">
                    <label for="date" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Visit Date</label>
                    <div class="col-sm-12 input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                        </div>
                        <input type="text" id="date" name="date" class="form-control @if($errors->has('store')) @error('date') is-invalid @enderror @endif" placeholder="mm/dd/yyyy" value="{{ $errors->has('store') ? old('date') : '' }}" autocomplete="off">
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
                            placeholder="Subjective" value="{{ $errors->has('store') ? old('subjective') : '' }}"></textarea>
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
                    <div class="col-sm-12 input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                        </div>
                        <input type="text" id="next-visit" name="next_visit" class="form-control @if($errors->has('store')) @error('next_visit') is-invalid @enderror @endif" placeholder="mm/dd/yyyy" value="{{ $errors->has('store') ? old('next_visit') : '' }}" autocomplete="off">
                    </div>
                </div>

            </div>
            <div class="modal-footer"></div>
        </div>
    </div>
</div>