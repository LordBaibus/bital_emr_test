<div class="modal fade" id="edit-operative-technique-modal-{{$record->id}}" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">Edit Operative Technique</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body pb-0">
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

                <div class="row mt-3 mb-0 justify-content-center">
                    <h5 class="font-weight-bold"><u>OPERATIVE TECHNIQUE</u></h5>
                </div>

                <form id="edit-operative-technique-form-{{$record->id}}" action="{{ route('operative_techniques.update', $record) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3 mb-0">
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="edit_surgeon" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Surgeon:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user-md"></i></span>
                                    </div>
                                    <input type="text" id="edit_surgeon_{{$record->id}}" name="surgeon" required class="form-control @if($errors->has('update')) @error('surgeon') is-invalid @enderror @endif" placeholder="Surgeon" value="{{ $errors->has('update') ? old('surgeon') : $record->surgeon }}">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="edit_first_assistant_surgeon" class="col-sm-12 col-form-label col-form-label-sm">First Assistant Surgeon:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user-md"></i></span>
                                    </div>
                                    <input type="text" id="edit_first_assistant_surgeon_{{$record->id}}" name="first_assistant_surgeon" class="form-control @if($errors->has('update')) @error('first_assistant_surgeon') is-invalid @enderror @endif" placeholder="First Assistant Surgeon" value="{{ $errors->has('update') ? old('first_assistant_surgeon') : $record->first_assistant_surgeon }}">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="edit_second_assistant_surgeon" class="col-sm-12 col-form-label col-form-label-sm">Second Assistant Surgeon:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user-md"></i></span>
                                    </div>
                                    <input type="text" id="edit_second_assistant_surgeon_{{$record->id}}" name="second_assistant_surgeon" class="form-control @if($errors->has('update')) @error('second_assistant_surgeon') is-invalid @enderror @endif" placeholder="Second Assistant Surgeon" value="{{ $errors->has('update') ? old('second_assistant_surgeon') : $record->second_assistant_surgeon }}">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row g-4">
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="edit_anesthesiologist" class="col-sm-12 col-form-label col-form-label-sm">Anesthesiologist:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user-md"></i></span>
                                    </div>
                                    <input type="text" id="edit_anesthesiologist_{{$record->id}}" name="anesthesiologist" class="form-control @if($errors->has('update')) @error('anesthesiologist') is-invalid @enderror @endif" placeholder="Anesthesiologist" value="{{ $errors->has('update') ? old('anesthesiologist') : $record->anesthesiologist }}">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="edit_anesthesia" class="col-sm-12 col-form-label col-form-label-sm">Anesthesia:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <input type="text" id="edit_anesthesia_{{$record->id}}" name="anesthesia" class="form-control @if($errors->has('update')) @error('anesthesia') is-invalid @enderror @endif" placeholder="Anesthesia" value="{{ $errors->has('update') ? old('anesthesia') : $record->anesthesia }}">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="edit_anesthesia_started" class="col-sm-12 col-form-label col-form-label-sm">Anesthesia Started:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-clock"></i></span>
                                    </div>
                                    <input type="time" id="edit_anesthesia_started_{{$record->id}}" name="anesthesia_started" class="form-control @if($errors->has('update')) @error('anesthesia_started') is-invalid @enderror @endif" value="{{ $errors->has('update') ? old('anesthesia_started') : $record->anesthesia_started }}">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="edit_anesthesia_ended" class="col-sm-12 col-form-label col-form-label-sm">Anesthesia Ended:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-clock"></i></span>
                                    </div>
                                    <input type="time" id="edit_anesthesia_ended_{{$record->id}}" name="anesthesia_ended" class="form-control @if($errors->has('update')) @error('anesthesia_ended') is-invalid @enderror @endif" value="{{ $errors->has('update') ? old('anesthesia_ended') : $record->anesthesia_ended }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-4 mb-0">
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="edit_scrub_nurse" class="col-sm-12 col-form-label col-form-label-sm">Scrub Nurse:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user-md"></i></span>
                                    </div>
                                    <input type="text" id="edit_scrub_nurse_{{$record->id}}" name="scrub_nurse" class="form-control @if($errors->has('update')) @error('scrub_nurse') is-invalid @enderror @endif" placeholder="Scrub Nurse" value="{{ $errors->has('update') ? old('scrub_nurse') : $record->scrub_nurse }}">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="edit_circulating_nurse" class="col-sm-12 col-form-label col-form-label-sm">Circulating Nurse:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user-md"></i></span>
                                    </div>
                                    <input type="text" id="edit_circulating_nurse_{{$record->id}}" name="circulating_nurse" class="form-control @if($errors->has('update')) @error('circulating_nurse') is-invalid @enderror @endif" placeholder="Circulating Nurse" value="{{ $errors->has('update') ? old('circulating_nurse') : $record->circulating_nurse }}">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="edit_operation_started" class="col-sm-12 col-form-label col-form-label-sm">Operation Started:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-clock"></i></span>
                                    </div>
                                    <input type="time" id="edit_operation_started" name="operation_started" class="form-control @if($errors->has('update')) @error('operation_started') is-invalid @enderror @endif" value="{{ $errors->has('update') ? old('operation_started') : $record->operation_started }}">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="edit_operation_ended" class="col-sm-12 col-form-label col-form-label-sm">Operation Ended:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-clock"></i></span>
                                    </div>
                                    <input type="time" id="edit_operation_ended_{{$record->id}}" name="operation_ended" class="form-control @if($errors->has('update')) @error('operation_ended') is-invalid @enderror @endif" value="{{ $errors->has('update') ? old('operation_ended') : $record->operation_ended }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-0">
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="edit_initial_operative_diagnosis" class="col-sm-12 col-form-label col-form-label-sm">Initial Operative Diagnosis:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="edit_initial_operative_diagnosis_{{$record->id}}" name="initial_operative_diagnosis" class="form-control @if($errors->has('update')) @error('initial_operative_diagnosis') is-invalid @enderror @endif" placeholder="Initial Operative Diagnosis" value="{{ $errors->has('update') ? old('initial_operative_diagnosis') : '' }}">{{ $record->initial_operative_diagnosis }}</textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="edit_final_operative_diagnosis" class="col-sm-12 col-form-label col-form-label-sm">Final Operative Diagnosis:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="edit_final_operative_diagnosis_{{$record->id}}" name="final_operative_diagnosis" class="form-control @if($errors->has('update')) @error('final_operative_diagnosis') is-invalid @enderror @endif" placeholder="Final Operative Diagnosis" value="{{ $errors->has('update') ? old('final_operative_diagnosis') : '' }}">{{ $record->final_operative_diagnosis }}</textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="edit_operation_performed" class="col-sm-12 col-form-label col-form-label-sm">Operation Performed:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="edit_operation_performed" name="operation_performed" class="form-control @if($errors->has('update')) @error('operation_performed') is-invalid @enderror @endif" placeholder="Operation Performed" value="{{ $errors->has('update') ? old('operation_performed') : '' }}">{{ $record->operation_performed }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="col">
                            <div class="form-group row g-2 mb-0">
                                <div class="col px-0">
                                    <label for="edit_specimen" class="col-sm-12 col-form-label col-form-label-sm">Specimen:</label>
                                    <div class="col-sm-12 input-group input-group-sm">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-file"></i></span>
                                        </div>
                                        <input type="text" id="edit_specimen_{{$record->id}}" name="specimen" class="form-control @if($errors->has('update')) @error('specimen') is-invalid @enderror @endif" placeholder="Specimen" value="{{ $errors->has('update') ? old('specimen') : $record->specimen }}">
                                    </div>
                                </div>
                                <div class="col-4 px-0">
                                    <label class="col-sm-12 col-form-label col-form-label-sm">For Histopath:</label>
                                    <div class="col-sm-12 input-group input-group-sm">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="histopath" id="edit_histopath_yes" value="Yes" {{ $record->histopath === 'Yes' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="edit_histopath_yes">Yes</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="histopath" id="edit_histopath_no" value="No" {{ $record->histopath === 'No' ? 'checked' : '' }} >
                                            <label class="form-check-label" for="edit_histopath_no">No</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row g-2 mb-0">
                                <div class="col px-0">
                                    <label for="edit_date_performed" class="col-sm-12 col-form-label col-form-label-sm">Date Performed:</label>
                                    <div class="col-sm-12 input-group input-group-sm">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                        </div>
                                        <input type="text" id="edit_date_performed_{{$record->id}}" name="date_performed" class="form-control @if($errors->has('update')) @error('date_performed') is-invalid @enderror @endif" placeholder="mm/dd/yyyy" value="{{ $errors->has('update') ? old('date_performed') : $record->date_performed?->format('m/d/Y') }}" autocomplete="off">
                                    </div>
                                </div>
                                <div class="col px-0 align-items-end">
                                    <span for="something" class="col-form-label col-form-label-sm" style="opacity: 0;">Option</span>
                                    <div class="col-sm-12 input-group input-group-sm">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="option" id="edit_option_major" value="Major">
                                            <label class="form-check-label" for="edit_option_major">Major</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="option" id="edit_option_medium" value="Medium">
                                            <label class="form-check-label" for="edit_option_medium">Medium</label>
                                        </div>
                                        <div class="form-check form-check-inline mr-0">
                                            <input class="form-check-input" type="radio" name="option" id="edit_option_minor" value="Minor">
                                            <label class="form-check-label" for="edit_option_minor">Minor</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="edit_operative_technique_and_findings" class="col-sm-12 col-form-label col-form-label-sm">Operative Technique and Findings:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" rows="4" id="edit_operative_technique_and_findings_{{$record->id}}" name="operative_technique_and_findings" class="form-control @if($errors->has('update')) @error('operative_technique_and_findings') is-invalid @enderror @endif" placeholder="Operative Technique and Findings" value="{{ $errors->has('update') ? old('operative_technique_and_findings') : '' }}">{{ $record->operative_technique_and_findings }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </form>
            </div>
            <div class="modal-footer py-1">
                <button onclick="sendUpdateOperativeTechnique({{$record->id}})" class="btn btn-success btn-sm">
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