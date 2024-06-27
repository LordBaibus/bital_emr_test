<div class="row">
    <div class="col-lg-3 col-sm-12">
        <div class="card">
            <div class="card-header bg-alphamed text-light py-2">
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
            <div class="card-header bg-alphamed text-light py-2">
                <h6 class="text-center m-0">
                    <span class="text-uppercase font-weight-bold" style="letter-spacing: 5px;">Scheduler</span>( Out-Patient )
                    <span class="float-right">{{ \Carbon\Carbon::now()->format('F d, Y') }}</span>
                </h6>
            </div>
            <div class="card-body py-2">        
                <div class="row g-2">
                    <div class="col-lg-5 col-sm-12">
                        <input type="input" id="go-to-date-out" class="d-none mb-1 btn btn-sm bg-alphamed text-white" onchange="switchView('go-to-date-out')">
                        <button type="button" class="mb-1 btn btn-sm btn-danger" onclick="switchView('fc-timeGridDayCustomOut-button')">
                            Today
                        </button>
                        <button type="button" class="mb-1 btn btn-sm btn-danger" onclick="switchView('fc-timeGridWeekCustomOut-button')">
                            Week
                        </button>
                        <button type="button" class="mb-1 btn btn-sm btn-danger" onclick="switchView('fc-dayGridMonthCustomOut-button')">
                            Month
                        </button>
                    </div>
                    <div class="col-lg-7 col-sm-12 justify-content-end">
                        <button type="button" class="mb-1 btn btn-sm btn-danger" @can('create', \App\Models\Patients\Appointment::class) data-toggle="modal" data-target="#new-out-patient-appointment-modal" @else onclick="noAccess()" @endcan>
                            Set Appointments
                        </button>
                        <button type="button" class="mb-1 btn btn-sm btn-danger">
                            Confirm Appointments
                        </button>
                        <button type="button" class="mb-1 btn btn-sm btn-danger">
                            Consultation Request
                        </button>
                        <button type="button" class="mb-1 btn btn-sm btn-danger">
                            Set OPD Scheduler
                        </button>
                    </div>
                </div>
                <div class="row g-2">
                    <div class="col-lg-4 col-sm-12">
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
                    </div>
                    <div class="col-lg-8 col-sm-12">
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