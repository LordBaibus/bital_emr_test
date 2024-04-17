<div class="modal fade" id="new-operative-technique-modal" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">New Operative Technique</h5>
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

                <div class="row mt-3 mb-2 justify-content-center">
                    <h5 class="font-weight-bold"><u>OPERATIVE TECHNIQUE</u></h5>
                </div>

                <form id="new-operative-technique-form" action="{{ route('operative_techniques.save') }}" method="POST">
                    @csrf

                    <div class="row g-3 mb-0">
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="surgeon" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Surgeon:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user-md"></i></span>
                                    </div>
                                    <input type="text" id="surgeon" name="surgeon" required class="form-control @if($errors->has('store')) @error('surgeon') is-invalid @enderror @endif" placeholder="Surgeon" value="{{ $errors->has('store') ? old('surgeon') : '' }}">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="first_assistant_surgeon" class="col-sm-12 col-form-label col-form-label-sm">First Assistant Surgeon:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user-md"></i></span>
                                    </div>
                                    <input type="text" id="first_assistant_surgeon" name="first_assistant_surgeon" class="form-control @if($errors->has('store')) @error('first_assistant_surgeon') is-invalid @enderror @endif" placeholder="First Assistant Surgeon" value="{{ $errors->has('store') ? old('first_assistant_surgeon') : '' }}">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="second_assistant_surgeon" class="col-sm-12 col-form-label col-form-label-sm">Second Assistant Surgeon:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user-md"></i></span>
                                    </div>
                                    <input type="text" id="second_assistant_surgeon" name="second_assistant_surgeon" class="form-control @if($errors->has('store')) @error('second_assistant_surgeon') is-invalid @enderror @endif" placeholder="Second Assistant Surgeon" value="{{ $errors->has('store') ? old('second_assistant_surgeon') : '' }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-4 mb-0">
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="anesthesiologist" class="col-sm-12 col-form-label col-form-label-sm">Anesthesiologist:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user-md"></i></span>
                                    </div>
                                    <input type="text" id="anesthesiologist" name="anesthesiologist" class="form-control @if($errors->has('store')) @error('anesthesiologist') is-invalid @enderror @endif" placeholder="Anesthesiologist" value="{{ $errors->has('store') ? old('anesthesiologist') : '' }}">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="anesthesia" class="col-sm-12 col-form-label col-form-label-sm">Anesthesia:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <input type="text" id="anesthesia" name="anesthesia" class="form-control @if($errors->has('store')) @error('anesthesia') is-invalid @enderror @endif" placeholder="Anesthesia" value="{{ $errors->has('store') ? old('anesthesia') : '' }}">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="anesthesia_started" class="col-sm-12 col-form-label col-form-label-sm">Anesthesia Started:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-clock"></i></span>
                                    </div>
                                    <input type="time" id="anesthesia_started" name="anesthesia_started" class="form-control @if($errors->has('store')) @error('anesthesia_started') is-invalid @enderror @endif" value="{{ $errors->has('store') ? old('anesthesia_started') : '' }}">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="anesthesia_ended" class="col-sm-12 col-form-label col-form-label-sm">Anesthesia Ended:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-clock"></i></span>
                                    </div>
                                    <input type="time" id="anesthesia_ended" name="anesthesia_ended" class="form-control @if($errors->has('store')) @error('anesthesia_ended') is-invalid @enderror @endif" value="{{ $errors->has('store') ? old('anesthesia_ended') : '' }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-4 mb-0">
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="scrub_nurse" class="col-sm-12 col-form-label col-form-label-sm">Scrub Nurse:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user-md"></i></span>
                                    </div>
                                    <input type="text" id="scrub_nurse" name="scrub_nurse" class="form-control @if($errors->has('store')) @error('scrub_nurse') is-invalid @enderror @endif" placeholder="Scrub Nurse" value="{{ $errors->has('store') ? old('scrub_nurse') : '' }}">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="circulating_nurse" class="col-sm-12 col-form-label col-form-label-sm">Circulating Nurse:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user-md"></i></span>
                                    </div>
                                    <input type="text" id="circulating_nurse" name="circulating_nurse" class="form-control @if($errors->has('store')) @error('circulating_nurse') is-invalid @enderror @endif" placeholder="Circulating Nurse" value="{{ $errors->has('store') ? old('circulating_nurse') : '' }}">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="operation_started" class="col-sm-12 col-form-label col-form-label-sm">Operation Started:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-clock"></i></span>
                                    </div>
                                    <input type="time" id="operation_started" name="operation_started" class="form-control @if($errors->has('store')) @error('operation_started') is-invalid @enderror @endif" value="{{ $errors->has('store') ? old('operation_started') : '' }}">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="operation_ended" class="col-sm-12 col-form-label col-form-label-sm">Operation Ended:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-clock"></i></span>
                                    </div>
                                    <input type="time" id="operation_ended" name="operation_ended" class="form-control @if($errors->has('store')) @error('operation_ended') is-invalid @enderror @endif" value="{{ $errors->has('store') ? old('operation_ended') : '' }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-0">
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="initial_operative_diagnosis" class="col-sm-12 col-form-label col-form-label-sm">Initial Operative Diagnosis:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="initial_operative_diagnosis" name="initial_operative_diagnosis" class="form-control @if($errors->has('store')) @error('initial_operative_diagnosis') is-invalid @enderror @endif" placeholder="Initial Operative Diagnosis" value="{{ $errors->has('store') ? old('initial_operative_diagnosis') : '' }}"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="final_operative_diagnosis" class="col-sm-12 col-form-label col-form-label-sm">Final Operative Diagnosis:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="final_operative_diagnosis" name="final_operative_diagnosis" class="form-control @if($errors->has('store')) @error('final_operative_diagnosis') is-invalid @enderror @endif" placeholder="Final Operative Diagnosis" value="{{ $errors->has('store') ? old('final_operative_diagnosis') : '' }}"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="operation_performed" class="col-sm-12 col-form-label col-form-label-sm">Operation Performed:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="operation_performed" name="operation_performed" class="form-control @if($errors->has('store')) @error('operation_performed') is-invalid @enderror @endif" placeholder="Operation Performed" value="{{ $errors->has('store') ? old('operation_performed') : '' }}"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-2 mb-0">
                        <div class="col-6">
                            <div class="form-group row g-2 mb-0">
                                <div class="col px-0">
                                    <label for="specimen" class="col-sm-6 col-form-label col-form-label-sm">Specimen:</label>
                                    <div class="col-sm-12 input-group input-group-sm">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-file"></i></span>
                                        </div>
                                        <input type="text" id="specimen" name="specimen" class="form-control @if($errors->has('store')) @error('specimen') is-invalid @enderror @endif" placeholder="Specimen" value="{{ $errors->has('store') ? old('specimen') : '' }}">
                                    </div>
                                </div>
                                <div class="col-4 px-0">
                                    <label class="col-sm-12 col-form-label col-form-label-sm">For Histopath:</label>
                                    <div class="col-sm-12 input-group input-group-sm">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="histopath" id="histopath_yes" value="Yes">
                                            <label class="form-check-label" for="histopath_yes">Yes</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="histopath" id="histopath_no" value="No">
                                            <label class="form-check-label" for="histopath_no">No</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row g-2 mb-0">
                                <div class="col px-0">
                                    <label for="date_performed" class="col-sm-12 col-form-label col-form-label-sm">Date Performed:</label>
                                    <div class="col-sm-12 input-group input-group-sm">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                        </div>
                                        <input type="text" id="date_performed" name="date_performed" class="form-control @if($errors->has('store')) @error('date_performed') is-invalid @enderror @endif" placeholder="mm/dd/yyyy" value="{{ $errors->has('store') ? old('date_performed') : '' }}" autocomplete="off">
                                    </div>
                                </div>
                                <div class="col px-0 align-items-end">
                                    <span for="something" class="col-form-label col-form-label-sm" style="opacity: 0;">Option</span>
                                    <div class="col-sm-12 input-group input-group-sm">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="option" id="option_major" value="Major">
                                            <label class="form-check-label" for="option_major">Major</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="option" id="option_medium" value="Medium">
                                            <label class="form-check-label" for="option_medium">Medium</label>
                                        </div>
                                        <div class="form-check form-check-inline mr-0">
                                            <input class="form-check-input" type="radio" name="option" id="option_minor" value="Minor">
                                            <label class="form-check-label" for="option_minor">Minor</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group row mb-0">
                                <label for="operative_technique_and_findings" class="col-sm-12 col-form-label col-form-label-sm">Operative Technique and Findings:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" rows="4" id="operative_technique_and_findings" name="operative_technique_and_findings" class="form-control @if($errors->has('store')) @error('operative_technique_and_findings') is-invalid @enderror @endif" placeholder="Operative Technique and Findings" value="{{ $errors->has('store') ? old('operative_technique_and_findings') : '' }}"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="patient" value="{{$patient->id}}">
                </form>
            </div>
            <div class="modal-footer py-1">
                <button onclick="sendNewOperativeTechnique()" class="btn btn-success btn-sm">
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