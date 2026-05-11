<div class="row">
    <div class="col-lg-3 col-sm-12">
        <div class="card">
            <div class="card-header  text-light py-2" style=" background-color: gray;{{ $owner->background}}; color:white;">
                <h6 class="text-center m-0">Today's Out-Patient Clinic</h6>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-unbordered mb-3">
                    @if ($owner)
                        @foreach ($owner?->clinic as $item)
                            <li class="list-group-item py-2">
                                <i class="fas fa-clinic-medical mr-1"></i><b>{{$item}}</b> <a class="float-right">{{ $outPatientAppointments->has($item) ? $outPatientAppointments[$item] : '0' }}</a>
                            </li>
                        @endforeach
                    @else
                        @if (!$owner?->clinic)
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
            <div class="card-header text-light py-2" style=" background-color: gray;{{ $owner->background}}; color:white;">
                <h6 class="text-center m-0">
                    <span class="text-uppercase font-weight-bold" style="letter-spacing: 5px;">Scheduler</span>( Out-Patient )
                    <span class="float-right">{{ \Carbon\Carbon::now()->format('F d, Y') }}</span>
                </h6>
            </div>
            <div class="card-body py-2">        
                <div class="row g-2">
                    <div class="col-12">
                        <input type="input" id="go-to-date-out" class="d-none mb-1 btn btn-sm  text-white" onchange="switchView('go-to-date-out')">
                        <button type="button" class="mb-1 btn btn-sm "  style=" background-color:{{ $owner->background}}; color:white;"onclick="switchView('fc-timeGridDayCustomOut-button')">
                            Today
                        </button>
                        <button type="button" class="mb-1 btn btn-sm "  style=" background-color:{{ $owner->background}}; color:white;"onclick="switchView('fc-timeGridWeekCustomOut-button')">
                            Week
                        </button>
                        <button type="button" class="mb-1 btn btn-sm " style=" background-color:{{ $owner->background}}; color:white;" onclick="switchView('fc-dayGridMonthCustomOut-button')">
                            Month
                        </button>
                        <button type="button" class="mb-1 btn btn-sm "  style=" background-color:{{ $owner->background}}; color:white;"@can('create', \App\Models\Patients\Appointment::class) data-toggle="modal" data-target="#new-out-patient-appointment-modal" @else onclick="noAccess()" @endcan>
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
                    {{-- <div class="col-lg-4 col-sm-12">
                        <input type="input" id="go-to-date-out" class="d-none mb-1 btn btn-sm  text-white" onchange="switchView('go-to-date-out')">
                        <button type="button" class="mb-1 btn btn-sm " onclick="switchView('fc-timeGridDayCustomOut-button')">
                            Today
                        </button>
                        <button type="button" class="mb-1 btn btn-sm " onclick="switchView('fc-timeGridWeekCustomOut-button')">
                            Week
                        </button>
                        <button type="button" class="mb-1 btn btn-sm " onclick="switchView('fc-dayGridMonthCustomOut-button')">
                            Month
                        </button>
                    </div>
                    <div class="col-lg-8 col-sm-12 justify-content-end">
                        <button type="button" class="mb-1 btn btn-sm " @can('create', \App\Models\Patients\Appointment::class) data-toggle="modal" data-target="#new-out-patient-appointment-modal" @else onclick="noAccess()" @endcan>
                            Set Appointments
                        </button>
                        <button type="button" class="mb-1 btn btn-sm ">
                            Confirm Appointments
                        </button>
                        <button type="button" class="mb-1 btn btn-sm ">
                            Consultation Request
                        </button>
                        <button type="button" class="mb-1 btn btn-sm ">
                            Set OPD Scheduler
                        </button>
                    </div> --}}
                </div>
                <div class="row">
                    {{-- <div class="col-lg-4 col-sm-12">
                        <div class="card card-out-patient">
                            <div class="card-body py-2">
                                <ul class="list-group list-group-unbordered mb-3">
                                    @if ($owner)
                                        @foreach ($owner?->clinic as $item)
                                            <li class="list-group-item py-2">
                                                <i class="fas fa-clinic-medical mr-1"></i><b>{{$item}}</b> <a class="float-right">{{ $outPatientAppointments->has($item) ? $outPatientAppointments[$item] : '0' }}</a>
                                            </li>
                                        @endforeach
                                    @else
                                        @if (!$owner?->clinic)
                                            <li class="list-group-item py-2">
                                                <i class="fas fa-clinic-medical mr-1"></i><b>No Clinic Details Yet</b> <a class="float-right">0</a>
                                            </li>
                                        @endif
                                    @endif
                                </ul>
                            </div>
                        </div>
                    </div> --}}
                    <div class="col-lg-12">
                        <div class="card card-out-patient">
                            <div class="card-body py-1">
                                <div id="out-patient-calendar" class="mx-auto">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('dashboard-partials.new-out-patient-appointment')
@include('dashboard-partials.out-patient-confirm-appointments')
@include('dashboard-partials.out-patient-appointment-choice')