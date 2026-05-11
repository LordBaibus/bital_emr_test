<div class="modal fade" id="new-in-patient-appointment-modal" tabindex="-1">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header  p-2 text-white align-items-center" style=" background-color:{{ $owner->background}}; color:white;">
                <h5 class="modal-title">New Appointment</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row my-2 justify-content-center">
                    <h5 class="font-weight-bold"><u>APPOINTMENT</u></h5>
                </div>

                <form id="new-in-patient-appointment-form" method="POST" action="{{ route('appointments.save')}}">
                    @csrf
                    <label class="d-block fw-bold" for="in-patient-patient">Patient:</label>
                    <select class="form-cntrol form-control-sm" name="patient" id="in-patient-patient" required>
                        <option></option>
                        @foreach ($patients as $patient)
                            <option value="{{ $patient->id }}">{{ strtoupper($patient->full_name) }}</option>
                        @endforeach
                    </select>
                    
                    <a role="button" class="btn btn-sm btn-dark" href="{{ route('patients.create') }}">
                        Add New Patient
                    </a>

                    <div class="form-group row mb-2">
                        <label for="in-patient-clinic" class="col-sm-5 col-form-label col-form-label-sm"><span class="text-danger">*</span> Clinic:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            <select name="clinic" id="in-patient-clinic" class="form-control @if($errors->has('store')) @error('clinic') is-invalid @enderror @endif" required>
                                <option disabled selected>Select clinic for appointment</option>
                                @if ($owner)
                                    @foreach ($owner?->in_patient_clinic as $item)
                                        <option value="{{$item}}" @selected($errors->has('store') ? (old('clinic') === $item) : false)>{{ $item }}</option>
                                    @endforeach
                                @else
                                    <option disabled>No clinic details yet, please add</option>
                                @endif
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-2">
                        <label for="in-patient-appointment_for" class="col-sm-5 col-form-label col-form-label-sm"><span class="text-danger">*</span> Appointment For:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            {{-- <input type="text" id="appointment_for" name="appointment_for" required class="form-control @if($errors->has('store')) @error('appointment_for') is-invalid @enderror @endif" placeholder="Appointment For" value="{{ $errors->has('store') ? old('appointment_for') : '' }}"> --}}
                            <select name="appointment_for" id="in-patient-appointment_for" class="form-control @if($errors->has('store')) @error('appointment_for') is-invalid @enderror @endif ">
                                <option disabled>Select appointment for</option>
                                <option @selected($errors->has('store') ? (old('appointment_for') === 'In-Patient') : false) value="In-Patient">In-Patient</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-2">
                        <label for="in-patient-appointment_date" class="col-sm-5 col-form-label col-form-label-sm"><span class="text-danger">*</span> Appointment Date:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                            </div>
                            <input type="text" id="in-patient-appointment_date" name="appointment_date" required class="form-control @if($errors->has('store')) @error('appointment_date') is-invalid @enderror @endif" placeholder="mm/dd/yy" value="{{ $errors->has('store') ? old('appointment_date') : Carbon\Carbon::now()->format('m/d/Y') }}">
                        </div>
                    </div>

                    <div class="form-group row mb-2 d-none">
                        <label for="in-patient-appointment_start" class="col-sm-5 col-form-label col-form-label-sm"><span class="text-danger">*</span> Appointment Start:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                            </div>
                            <input type="time" id="in-patient-appointment_start" name="appointment_start" required class="form-control @if($errors->has('store')) @error('appointment_start') is-invalid @enderror @endif"  value="{{ $errors->has('store') ? old('appointment_start') : Carbon\Carbon::now()->format('H:i') }}">
                        </div>
                    </div>

                    <div class="form-group row mb-2 d-none">
                        <label for="in-patient-appointment_end" class="col-sm-5 col-form-label col-form-label-sm"><span class="text-danger">*</span> Appointment End:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                            </div>
                            <input type="time" id="in-patient-appointment_end" name="appointment_end" required class="form-control @if($errors->has('store')) @error('appointment_end') is-invalid @enderror @endif"  value="{{ $errors->has('store') ? old('appointment_end') : Carbon\Carbon::now()->addMinutes(5)->format('H:i') }}">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer py-1">
                <button type="button" class="btn btn-sm btn-success w-auto mx-1" onclick="sendNewAppointment('in-patient')">
                    <i class="fas fa-check px-1"></i>
                    Save
                </button>
                <button type="button" class="btn btn-sm btn-danger w-auto mx-1" data-dismiss="modal">
                    <i class="fas fa-arrow-left px-1"></i>
                    Back
                </button>
            </div>
        </div>
    </div>
</div>