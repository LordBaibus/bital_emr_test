<div class="modal fade" id="edit-appointment-modal-{{$record->id}}" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">Edit Appointment</h5>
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
                        <span class="border-bottom border-dark text-wrap px-2"> {{ $record->patient?->full_name }} </span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-2">
                        <span class="font-weight-bold">Age:</span>
                    </div>
                    <div class="col">
                        <span class="border-bottom border-dark text-wrap px-2">{{ $record->patient?->age }}</span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-2">
                        <span class="font-weight-bold">Address:</span>
                    </div>
                    <div class="col">
                        <span class="border-bottom border-dark px-2"> {{ $record->patient?->address }} </span>
                    </div>
                </div>
                <div class="row my-4 justify-content-center">
                    <h5 class="font-weight-bold"><u>APPOINTMENT</u></h5>
                </div>

                <form id="edit-appointment-form-{{$record->id}}" method="POST" action="{{ route('appointments.update', $record)}}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="patient" value="{{$record->patient?->id}}">

                    <div class="form-group row mb-2">
                        <label for="clinic_{{$record->id}}" class="col-sm-5 col-form-label col-form-label-sm"><span class="text-danger">*</span> Clinic:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            <select name="clinic" id="clinic_{{$record->id}}" class="form-control @if($errors->has('update')) @error('clinic') is-invalid @enderror @endif" required>
                                <option disabled selected>Select clinic for appointment</option>
                                @if ($owner)
                                    @foreach ($owner?->clinic as $item)
                                        <option value="{{$item}}" @selected($errors->has('update') ? (old('clinic') === $item) : ($record->clinic === $item))>{{ $item }}</option>
                                    @endforeach
                                @else
                                    <option disabled>No owner details yet, please add</option>
                                @endif
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-2">
                        <label for="appointment_for_{{$record->id}}" class="col-sm-5 col-form-label col-form-label-sm"><span class="text-danger">*</span> Appointment For:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            {{-- <input type="text" id="appointment_for_{{$record->id}}" name="appointment_for" required class="form-control @if($errors->has('update')) @error('appointment_for') is-invalid @enderror @endif" placeholder="Appointment For" value="{{ $errors->has('update') ? old('appointment_for') : $record->appointment_for }}"> --}}
                            <select name="appointment_for" id="appointment_for_{{$record->id}}" class="form-control @if($errors->has('update')) @error('appointment_for') is-invalid @enderror @endif" @if(str_contains(request()->path(), 'appointments/view')) onchange="appointmentForSelect(this, {{$record->id}})" @endif>
                                <option disabled>Select appointment for</option>
                                @if (str_contains(request()->path(), 'appointments/view') or str_contains(request()->path(), 'appointments/out-patients'))
                                    <option @selected($errors->has('update') ? (old('appointment_for') === 'Out-Patient') : ($record->appointment_for === 'Out-Patient')) value="Out-Patient">Out-Patient</option>
                                @endif
                                @if (str_contains(request()->path(), 'appointments/view') or str_contains(request()->path(), 'appointments/in-patients'))
                                    <option @selected($errors->has('update') ? (old('appointment_for') === 'In-Patient') : ($record->appointment_for === 'In-Patient')) value="In-Patient">In-Patient</option>
                                @endif
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-2">
                        <label for="appointment_date_{{$record->id}}" class="col-sm-5 col-form-label col-form-label-sm"><span class="text-danger">*</span> Appointment Date:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                            </div>
                            <input type="text" id="appointment_date_{{$record->id}}" name="appointment_date" required class="form-control @if($errors->has('update')) @error('appointment_date') is-invalid @enderror @endif" placeholder="mm/dd/yy" value="{{ $errors->has('update') ? old('appointment_date') : $record->appointment_date->format('m/d/Y') }}">
                        </div>
                    </div>
                    <fieldset id="time-fieldset-{{$record->id}}" style="display: {{ $record->appointment_for === 'Out-Patient' ? 'block' : 'none'}}">
                        <div class="form-group row mb-2">
                            <label for="appointment_start_{{$record->id}}" class="col-sm-5 col-form-label col-form-label-sm"><span class="text-danger">*</span> Appointment Start:</label>
                            <div class="col-sm-12 input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                </div>
                                <input type="time" id="appointment_start_{{$record->id}}" name="appointment_start" required class="form-control @if($errors->has('update')) @error('appointment_start') is-invalid @enderror @endif"  value="{{ $errors->has('update') ? old('appointment_start') : $record->appointment_start }}">
                            </div>
                        </div>

                        <div class="form-group row mb-2">
                            <label for="appointment_end_{{$record->id}}" class="col-sm-5 col-form-label col-form-label-sm"><span class="text-danger">*</span> Appointment End:</label>
                            <div class="col-sm-12 input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                </div>
                                <input type="time" id="appointment_end_{{$record->id}}" name="appointment_end" required class="form-control @if($errors->has('update')) @error('appointment_end') is-invalid @enderror @endif"  value="{{ $errors->has('update') ? old('appointment_end') : $record->appointment_end }}">
                            </div>
                        </div>
                    </fieldset>
                </form>
            </div>
            <div class="modal-footer py-1">
                <button onclick="sendUpdateAppointment({{$record->id}})" class="btn btn-success btn-sm">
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