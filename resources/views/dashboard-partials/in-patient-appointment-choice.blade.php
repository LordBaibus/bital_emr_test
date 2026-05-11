@foreach ($inPatientAppointmentsToday as $appointment)
    <div class="modal fade" id="in-patient-appointment-choice-{{$appointment->id}}">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content text-left">
                <div class="modal-header px-2 py-1 text-white align-items-center" style=" background-color:{{ $owner->background}};">
                    <h5 class="modal-title">Action</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true" class="mr-1">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <h5 class="font-weight-bold">What do you want to do with this record ?</h5>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <button type="button" class="btn btn-sm btn-primary" @can('viewAny', \App\Models\Patients\VisitingRecord::class) onclick="window.location = `{{route('visiting_records.view', $appointment->patient)}}`" @else onclick="noAccess()" @endcan>
                                <i class="fas fa-link"></i>
                                Go To Visiting Record
                            </button>
                            <button type="button" class="btn btn-sm btn-success" @can('edit', $appointment) onclick="editInPatientAppointmentModal({{$appointment->id}})" @else onclick="noAccess()" @endcan>
                                <i class="fas fa-edit"></i>
                                Edit Appointment
                            </button>
                            <button type="button" class="btn btn-sm btn-danger" @can('delete', $appointment) onclick="deleteAppointmentModal({{$appointment->id}})" @else onclick="noAccess()" @endcan>
                                <i class="fas fa-trash"></i>
                                Delete Appointment
                            </button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-1">
                    <button class="btn btn-sm btn-danger" data-dismiss="modal">
                        <i class="fas fa-times px-1"></i>
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="in-patient-edit-appointment-modal-{{$appointment->id}}" data-backdrop="static" data-keyboard="false" tabindex="-1">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content text-left">
                <div class="modal-header  px-2 py-1 text-white align-items-center" style=" background-color:{{ $owner->background}};">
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
                            <span class="border-bottom border-dark text-wrap px-2"> {{ $appointment?->patient->full_name }} </span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-2">
                            <span class="font-weight-bold">Age:</span>
                        </div>
                        <div class="col">
                            <span class="border-bottom border-dark text-wrap px-2">{{ $appointment?->patient->age }}</span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-2">
                            <span class="font-weight-bold">Address:</span>
                        </div>
                        <div class="col">
                            <span class="border-bottom border-dark px-2"> {{ $appointment?->patient->address }} </span>
                        </div>
                    </div>
                    <div class="row my-4 justify-content-center">
                        <h5 class="font-weight-bold"><u>APPOINTMENT</u></h5>
                    </div>

                    <form id="edit-appointment-form-{{$appointment->id}}" method="POST" action="{{ route('appointments.update', $appointment)}}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="patient" value="{{$appointment?->patient->id}}">

                        <div class="form-group row mb-2">
                            <label for="clinic_{{$appointment->id}}" class="col-sm-5 col-form-label col-form-label-sm"><span class="text-danger">*</span> Clinic:</label>
                            <div class="col-sm-12 input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-file"></i></span>
                                </div>
                                <select name="clinic" id="clinic_{{$appointment->id}}" class="form-control @if($errors->has('update')) @error('clinic') is-invalid @enderror @endif" required>
                                    <option disabled selected>Select clinic for appointment</option>
                                    @if ($owner)
                                        @foreach ($owner?->clinic as $item)
                                            <option value="{{$item}}" @selected($errors->has('update') ? (old('clinic') === $item) : ($appointment->clinic === $item))>{{ $item }}</option>
                                        @endforeach
                                    @else
                                        <option disabled>No owner details yet, please add</option>
                                    @endif
                                </select>
                            </div>
                        </div>

                        <div class="form-group row mb-2">
                            <label for="appointment_for_{{$appointment->id}}" class="col-sm-5 col-form-label col-form-label-sm"><span class="text-danger">*</span> Appointment For:</label>
                            <div class="col-sm-12 input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-file"></i></span>
                                </div>
                                {{-- <input type="text" id="appointment_for_{{$record->id}}" name="appointment_for" required class="form-control @if($errors->has('update')) @error('appointment_for') is-invalid @enderror @endif" placeholder="Appointment For" value="{{ $errors->has('update') ? old('appointment_for') : $record->appointment_for }}"> --}}
                                <select name="appointment_for" id="appointment_for_{{$appointment->id}}" class="form-control @if($errors->has('update')) @error('appointment_for') is-invalid @enderror @endif ">
                                    <option disabled>Select appointment for</option>
                                    <option @selected($errors->has('update') ? (old('appointment_for') === 'In-Patient') : ($appointment->appointment_for === 'In-Patient')) value="In-Patient">In-Patient</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row mb-2">
                            <label for="appointment_date_{{$appointment->id}}" class="col-sm-5 col-form-label col-form-label-sm"><span class="text-danger">*</span> Appointment Date:</label>
                            <div class="col-sm-12 input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                </div>
                                <input type="text" id="appointment_date_{{$appointment->id}}" name="appointment_date" required class="form-control @if($errors->has('update')) @error('appointment_date') is-invalid @enderror @endif" placeholder="mm/dd/yy" value="{{ $errors->has('update') ? old('appointment_date') : $appointment->appointment_date->format('m/d/Y') }}">
                            </div>
                        </div>

                        <div class="form-group row mb-2 d-none">
                            <label for="appointment_start_{{$appointment->id}}" class="col-sm-5 col-form-label col-form-label-sm"><span class="text-danger">*</span> Appointment Start:</label>
                            <div class="col-sm-12 input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                </div>
                                <input type="time" id="appointment_start_{{$appointment->id}}" name="appointment_start" required class="form-control @if($errors->has('update')) @error('appointment_start') is-invalid @enderror @endif"  value="{{ $errors->has('update') ? old('appointment_start') : $appointment->appointment_start }}">
                            </div>
                        </div>

                        <div class="form-group row mb-2 d-none">
                            <label for="appointment_end_{{$appointment->id}}" class="col-sm-5 col-form-label col-form-label-sm"><span class="text-danger">*</span> Appointment End:</label>
                            <div class="col-sm-12 input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                </div>
                                <input type="time" id="appointment_end_{{$appointment->id}}" name="appointment_end" required class="form-control @if($errors->has('update')) @error('appointment_end') is-invalid @enderror @endif"  value="{{ $errors->has('update') ? old('appointment_end') : $appointment->appointment_end }}">
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer py-1">
                    <button onclick="sendUpdateAppointment({{$appointment->id}})" class="btn btn-success btn-sm">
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

    <form id="delete-appointment-form-{{$appointment->id}}" method="POST" action="{{ route('appointments.delete', $appointment) }}">
        @csrf
        @method('delete')
    </form>
@endforeach