<div class="modal fade" id="new-referral-form-modal" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">New Referral Form</h5>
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

                <form id="new-referral-form" method="POST" action="{{ route('referral_forms.save') }}" autocomplete="on">
                    @csrf

                    <div class="row g-3 mb-0">
                        <div class="col">
                            <div class="form-group row mb-1">
                                <label for="date_of_referral" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Referral Date</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                    </div>
                                    <input type="text" id="date_of_referral" name="date_of_referral" required class="form-control @if($errors->has('store')) @error('date_of_referral') is-invalid @enderror @endif" placeholder="mm/dd/yyyy" value="{{ $errors->has('store') ? old('date_of_referral') : Carbon\Carbon::now()->format('m/d/Y') }}" autocomplete="off">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group row mb-1">
                                <label for="name_of_doctor" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Name of Doctor:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    </div>
                                    <input type="text" id="name_of_doctor" name="name_of_doctor" required class="form-control @if($errors->has('store')) @error('name_of_doctor') is-invalid @enderror @endif" placeholder="Name of Doctor" value="{{ $errors->has('store') ? old('name_of_doctor') : '' }}">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group row mb-1">
                                <label for="specialty_of_doctor" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Specialty of Doctor:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    </div>
                                    <input type="text" id="specialty_of_doctor" name="specialty_of_doctor" required class="form-control @if($errors->has('store')) @error('specialty_of_doctor') is-invalid @enderror @endif" placeholder="Specialty of Doctor" value="{{ $errors->has('store') ? old('specialty_of_doctor') : '' }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-2">
                        <label for="symptoms" class="col-sm-12 col-form-label col-form-label-sm">Symptoms / Findings:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            <textarea type="text" id="symptoms" name="symptoms" 
                                class="form-control @if($errors->has('store')) @error('symptoms') is-invalid @enderror @endif" 
                                placeholder="Symptoms / Findings" value="{{ $errors->has('store') ? old('symptoms') : '' }}"></textarea>
                        </div>
                    </div>

                    <div class="row g-2 mb-0">
                        <div class="col-6">
                            <div class="form-group row mb-1">
                                <label for="impression" class="col-sm-3 col-form-label col-form-label-sm">Impression:</label>
                                <div class="col-sm-8 input-group input-group-sm mb-2">
                                    <select id="visit-record-assessment-container" class="form-control form-control-sm" style="width: 95%;">
                                        <option></option>
                                        @if($patient->visitingRecords()->exists())
                                            @foreach ($patient->visitingRecords()->latest()->get() as $value)
                                                <option value="{{ $value->assessment }}">{{ $value->visit_number }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                <div class="col-sm-1 input-group input-group-sm mb-2 justify-content-end">
                                    <button type="button" class="btn btn-sm btn-success px-2" onclick="addAssessment()">
                                        Add
                                    </button>
                                </div>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="impression" name="impression" 
                                        class="form-control @if($errors->has('store')) @error('impression') is-invalid @enderror @endif" 
                                        placeholder="Impression" value="{{ $errors->has('store') ? old('impression') : '' }}"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group row mb-1">
                                <label for="remarks" class="col-sm-12 col-form-label col-form-label-sm mb-2">Remarks:</label>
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

                    <div class="row g-3 mb-0">
                        <div class="col">
                            <div class="form-group row mb-1">
                                <label for="physician" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Physician:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    </div>
                                    <input type="text" id="physician" name="physician" required class="form-control @if($errors->has('store')) @error('physician') is-invalid @enderror @endif" placeholder="Physician" value="{{ $errors->has('store') ? old('physician') : '' }}">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group row mb-1">
                                <label for="license" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> License No.:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-credit-card"></i></span>
                                    </div>
                                    <input type="text" id="license" name="license" required class="form-control @if($errors->has('store')) @error('license') is-invalid @enderror @endif" placeholder="License Number" value="{{ $errors->has('store') ? old('license') : '' }}">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-goup row mb-1">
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

                    <input type="hidden" name="patient" value="{{ $patient->id }}">
                </form>
            </div>
            <div class="modal-footer py-1">
                <button onclick="sendNewReferralForm()" class="btn btn-success btn-sm">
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