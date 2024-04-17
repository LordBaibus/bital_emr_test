<div class="modal fade" id="edit-referral-form-modal-{{$record->id}}" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">Edit Referral Form</h5>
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
                    <h5 class="font-weight-bold"><u>REFERRAL LETTER</u></h5>
                </div>

                <form id="edit-referral-form-{{$record->id}}" method="POST" action="{{ route('referral_forms.update', $record) }}" autocomplete="on">
                    @csrf
                    @method('PUT')

                    <div class="row g-3 mb-0">
                        <div class="col">
                            <div class="form-group row mb-1">
                                <label for="date_of_referral_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Referral Date</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                    </div>
                                    <input type="text" id="date_of_referral_{{$record->id}}" name="date_of_referral" required class="form-control @if($errors->has('update')) @error('date_of_referral') is-invalid @enderror @endif" placeholder="mm/dd/yyyy" value="{{ $errors->has('update') ? old('date_of_referral') : $record->date_of_referral->format('m/d/Y') }}" autocomplete="off">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group row mb-1">
                                <label for="name_of_doctor_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Name of Doctor:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    </div>
                                    <input type="text" id="name_of_doctor_{{$record->id}}" name="name_of_doctor" required class="form-control @if($errors->has('update')) @error('name_of_doctor') is-invalid @enderror @endif" placeholder="Name of Doctor" value="{{ $errors->has('update') ? old('name_of_doctor') : $record->name_of_doctor }}">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group row mb-1">
                                <label for="specialty_of_doctor_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Specialty of Doctor:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    </div>
                                    <input type="text" id="specialty_of_doctor_{{$record->id}}" name="specialty_of_doctor" required class="form-control @if($errors->has('update')) @error('specialty_of_doctor') is-invalid @enderror @endif" placeholder="Specialty of Doctor" value="{{ $errors->has('update') ? old('specialty_of_doctor') : $record->specialty_of_doctor }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-2">
                        <label for="symptoms_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm">Symptoms / Findings:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            <textarea type="text" id="symptoms_{{$record->id}}" name="symptoms" 
                                class="form-control @if($errors->has('update')) @error('symptoms') is-invalid @enderror @endif" 
                                placeholder="Symptoms / Findings" value="{{ $errors->has('update') ? old('symptoms') : $record->symptoms }}">{{ $record->symptoms }}</textarea>
                        </div>
                    </div>

                    <div class="row g-2 mb-0">
                        <div class="col-6">
                            <div class="form-group row mb-1">
                                <label for="impression_{{$record->id}}" class="col-sm-3 col-form-label col-form-label-sm">Impression:</label>
                                <div class="col-sm-8 input-group input-group-sm mb-2">
                                    <select id="visit-record-assessment-container-{{$record->id}}" class="form-control form-control-sm">
                                        <option></option>
                                        @if($patient->visitingRecords()->exists())
                                            @foreach ($patient->visitingRecords()->latest()->get() as $value)
                                                <option value="{{ $value->assessment }}">{{ $value->visit_number }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                <div class="col-sm-1 input-group input-group-sm mb-2 justify-content-end">
                                    <button type="button" class="btn btn-sm btn-success px-2" onclick="addUpdateAssessment({{$record->id}})">
                                        Add
                                    </button>
                                </div>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="impression_{{$record->id}}" name="impression" 
                                        class="form-control @if($errors->has('update')) @error('impression') is-invalid @enderror @endif" 
                                        placeholder="Impression" value="{{ $errors->has('update') ? old('impression') : $record->impression }}">{{ $record->impression }}</textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group row mb-1">
                                <label for="remarks_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm mb-2">Remarks:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="remarks_{{$record->id}}" name="remarks" 
                                        class="form-control @if($errors->has('update')) @error('remarks') is-invalid @enderror @endif" 
                                        placeholder="Remarks" value="{{ $errors->has('update') ? old('remarks') : $record->remarks }}">{{ $record->remarks }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-0">
                        <div class="col">
                            <div class="form-group row mb-1">
                                <label for="physician_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Physician:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    </div>
                                    <input type="text" id="physician_{{$record->id}}" name="physician" required class="form-control @if($errors->has('update')) @error('physician') is-invalid @enderror @endif" placeholder="Physician" value="{{ $errors->has('update') ? old('physician') : $record->physician }}">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group row mb-1">
                                <label for="license_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> License No.:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-credit-card"></i></span>
                                    </div>
                                    <input type="text" id="license_{{$record->id}}" name="license" required class="form-control @if($errors->has('update')) @error('license') is-invalid @enderror @endif" placeholder="License Number" value="{{ $errors->has('update') ? old('license') : $record->license }}">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group row mb-1">
                                <label for="ptr_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> PTR:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-credit-card"></i></span>
                                    </div>
                                    <input type="text" id="ptr_{{$record->id}}" name="ptr" required class="form-control @if($errors->has('update')) @error('ptr') is-invalid @enderror @endif" placeholder="PTR" value="{{ $errors->has('update') ? old('ptr') : $record->ptr }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="patient" value="{{ $patient->id }}">
                </form>
            </div>
            <div class="modal-footer py-1">
                <button onclick="sendUpdateReferralForm({{$record->id}})" class="btn btn-success btn-sm">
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