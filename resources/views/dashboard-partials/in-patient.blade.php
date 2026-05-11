<div class="row">
    <div class="col-lg-3 col-sm-12">
        <div class="card">
            <div class="card-header  text-light py-2" style=" background-color: gray;{{ $owner->background}};">
                <h6 class="text-center m-0">Today's In-Patient Clinic</h6>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-unbordered mb-3">
                    @if ($owner)
                        @foreach ($owner?->in_patient_clinic as $item)
                            <li class="list-group-item py-2">
                                <i class="fas fa-clinic-medical mr-1"></i><b>{{$item}}</b> <a class="float-right">{{ $inPatientAppointments->has($item) ? $inPatientAppointments[$item] : '0' }}</a>
                            </li>
                        @endforeach
                    @else
                        @if (!$owner?->in_patient_clinic)
                            <li class="list-group-item py-2">
                                <i class="fas fa-clinic-medical mr-1"></i><b>No Clinic Details Yet</b> <a class="float-right">0</a>
                            </li>
                        @endif
                    @endif
                </ul>
            </div>
        </div>
    </div>
    <div class="col-lg-9 col-sm-12">
        <div class="card">
            <div class="card-header  text-light py-2" style=" background-color:gray;{{ $owner->background}};">
                <h6 class="text-center m-0">
                    <span class="text-uppercase font-weight-bold" style="letter-spacing: 5px;">Scheduler</span>( In-Patient )
                    <span class="float-right">{{ \Carbon\Carbon::now()->format('F d, Y') }}</span>
                </h6>
            </div>
            <div class="card-body">        
                <div class="row g-2">
                    <div class="col-12">
                        <input type="input" id="go-to-date-in" class="d-none mb-1 btn btn-sm  text-white" style=" background-color:{{ $owner->background}}; color:white;" onchange="switchView('go-to-date-in')">
                        <button type="button" class="mb-1 btn btn-sm" style=" background-color:{{ $owner->background}}; color:white;" onclick="switchView('fc-dayGridDayCustomIn-button')">
                            Today
                        </button>
                        <button type="button" class="mb-1 btn btn-sm " style=" background-color:{{ $owner->background}}; color:white;" onclick="switchView('fc-dayGridWeekCustomIn-button')">
                            Week
                        </button>
                        <button type="button" class="mb-1 btn btn-sm " style=" background-color:{{ $owner->background}}; color:white;" onclick="switchView('fc-dayGridMonthCustomIn-button')">
                            Month
                        </button>
                        <button type="button" class="mb-1 btn btn-sm " style=" background-color:{{ $owner->background}}; color:white;"@can('create', \App\Models\Patients\Appointment::class) data-toggle="modal" data-target="#new-in-patient-appointment-modal" @else onclick="noAccess()" @endcan>
                            Set Appointments
                        </button>
                        <button type="button" class="mb-1 btn btn-sm " style=" background-color:{{ $owner->background}}; color:white;">
                            Confirm Appointments
                        </button>
                        <button type="button" class="mb-1 btn btn-sm " style=" background-color:{{ $owner->background}}; color:white;">
                            Consultation Request
                        </button>
                        <button type="button" class="mb-1 btn btn-sm " style=" background-color:{{ $owner->background}}; color:white;">
                            Set OPD Scheduler
                        </button>
                    </div>
                    {{-- <div class="col-lg-5 col-sm-12">
                        <input type="input" id="go-to-date-in" class="d-none mb-1 btn btn-sm btn-success text-white" onchange="switchView('go-to-date-in')">
                        <button type="button" class="mb-1 btn btn-sm btn-success" onclick="switchView('fc-timeGridDayCustomIn-button')">
                            Today
                        </button>
                        <button type="button" class="mb-1 btn btn-sm btn-success" onclick="switchView('fc-timeGridWeekCustomIn-button')">
                            Week
                        </button>
                        <button type="button" class="mb-1 btn btn-sm btn-success" onclick="switchView('fc-dayGridMonthCustomIn-button')">
                            Month
                        </button>
                    </div>
                    <div class="col-lg-7 col-sm-12 justify-content-end">
                        <button type="button" class="mb-1 btn btn-sm btn-success" @can('create', \App\Models\Patients\Appointment::class) data-toggle="modal" data-target="#new-in-patient-appointment-modal" @else onclick="noAccess()" @endcan>
                            Set Appointments
                        </button>
                        <button type="button" class="mb-1 btn btn-sm btn-success">
                            Confirm Appointments
                        </button>
                        <button type="button" class="mb-1 btn btn-sm btn-success">
                            Consultation Request
                        </button>
                        <button type="button" class="mb-1 btn btn-sm btn-success">
                            Set OPD Scheduler
                        </button>
                    </div> --}}
                </div>
                <div class="row g-2">
                    {{-- <div class="col-lg-4 col-sm-12">
                        <div class="card card-in-patient">
                            <div class="card-body py-2">
                                <ul class="list-group list-group-unbordered mb-3">
                                    @if ($owner)
                                        @foreach ($owner?->in_patient_clinic as $item)
                                            <li class="list-group-item py-2">
                                                <i class="fas fa-clinic-medical mr-1"></i><b>{{$item}}</b> <a class="float-right">{{ $inPatientAppointments->has($item) ? $inPatientAppointments[$item] : '0' }}</a>
                                            </li>
                                        @endforeach
                                    @else
                                        @if (!$owner?->in_patient_clinic)
                                            <li class="list-group-item py-2">
                                                <i class="fas fa-clinic-medical mr-1"></i><b>No Clinic Details Yet</b> <a class="float-right">0</a>
                                            </li>
                                        @endif
                                    @endif
                                </ul>
                            </div>
                        </div>
                    </div> --}}
                    <div class="col-12">
                        <div class="card card-in-patient"style=" border:2px solid #26619c">
                            <div class="card-body py-1">
                                <div id="in-patient-calendar" class="mx-auto">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('dashboard-partials.new-in-patient-appointment')
@include('dashboard-partials.in-patient-confirm-appointments')
@include('dashboard-partials.in-patient-appointment-choice')