<div class="modal fade" id="new-appointment-modal" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">New Appointment</h5>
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
                        <span class="border-bottom border-dark text-wrap px-2"> {{ $patient->full_name }} </span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-2">
                        <span class="font-weight-bold">Age:</span>
                    </div>
                    <div class="col">
                        <span class="border-bottom border-dark text-wrap px-2">{{ $patient->age }}</span>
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
                    <h5 class="font-weight-bold"><u>APPOINTMENT</u></h5>
                </div>

                <form id="new-appointment-form" method="POST" action="{{ route('appointments.save')}}">
                    @csrf
                    <input type="hidden" name="patient" value="{{$patient->id}}">

                    <div class="form-group row mb-2">
                        <label for="clinic" class="col-sm-5 col-form-label col-form-label-sm"><span class="text-danger">*</span> Clinic:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            <select name="clinic" id="clinic" class="form-control @if($errors->has('store')) @error('clinic') is-invalid @enderror @endif" required>
                                <option disabled selected>Select clinic for appointment</option>
                                @if ($owner)
                                    @foreach ($owner?->clinic as $item)
                                        <option value="{{$item}}" @selected($errors->has('store') ? (old('clinic') === $item) : false)>{{ $item }}</option>
                                    @endforeach
                                    @foreach ($owner?->in_patient_clinic as $item)
                                        <option value="{{$item}}" @selected($errors->has('store') ? (old('clinic') === $item) : false)>{{ $item }}</option>
                                    @endforeach
                                @else
                                    @if (!$owner?->clinic or !$owner?->in_patient_clinic)
                                        <option disabled>No clinic details yet, please add</option>
                                    @endif
                                @endif
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-2">
                        <label for="appointment_for" class="col-sm-5 col-form-label col-form-label-sm"><span class="text-danger">*</span> Appointment For:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            {{-- <input type="text" id="appointment_for" name="appointment_for" required class="form-control @if($errors->has('store')) @error('appointment_for') is-invalid @enderror @endif" placeholder="Appointment For" value="{{ $errors->has('store') ? old('appointment_for') : '' }}"> --}}
                            <select name="appointment_for" id="appointment_for" class="form-control @if($errors->has('store')) @error('appointment_for') is-invalid @enderror @endif ">
                                <option disabled selected value="">Select appointment for</option>
                                <option @selected($errors->has('store') ? (old('appointment_for') === 'Out-Patient') : false) value="Out-Patient">Out-Patient</option>
                                <option @selected($errors->has('store') ? (old('appointment_for') === 'In-Patient') : false) value="In-Patient">In-Patient</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-2">
                        <label for="appointment_date" class="col-sm-5 col-form-label col-form-label-sm"><span class="text-danger">*</span> Appointment Date:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                            </div>
                            <input type="text" id="appointment_date" name="appointment_date" required class="form-control @if($errors->has('store')) @error('appointment_date') is-invalid @enderror @endif" placeholder="mm/dd/yy" value="{{ $errors->has('store') ? old('appointment_date') : Carbon\Carbon::now()->format('m/d/Y') }}">
                        </div>
                    </div>

                    <fieldset id="time-fieldset">
                        <div class="form-group row mb-2">
                            <label for="appointment_start" class="col-sm-5 col-form-label col-form-label-sm"><span class="text-danger">*</span> Appointment Start:</label>
                            <div class="col-sm-12 input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                </div>
                                <input type="time" id="appointment_start" name="appointment_start" required class="form-control @if($errors->has('store')) @error('appointment_start') is-invalid @enderror @endif"  value="{{ $errors->has('store') ? old('appointment_start') : Carbon\Carbon::now()->format('H:i') }}">
                            </div>
                        </div>
    
                        <div class="form-group row mb-2">
                            <label for="appointment_end" class="col-sm-5 col-form-label col-form-label-sm"><span class="text-danger">*</span> Appointment End:</label>
                            <div class="col-sm-12 input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                </div>
                                <input type="time" id="appointment_end" name="appointment_end" required class="form-control @if($errors->has('store')) @error('appointment_end') is-invalid @enderror @endif"  value="{{ $errors->has('store') ? old('appointment_end') : Carbon\Carbon::now()->addMinutes(10)->format('H:i') }}">
                            </div>
                        </div>
                    </fieldset>
                </form>
            </div>
            <div class="modal-footer py-1">
                <button onclick="sendNewAppointment()" class="btn btn-success btn-sm">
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