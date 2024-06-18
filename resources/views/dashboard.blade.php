@extends('layouts.main')

@section('content')

<div class="content">

    <div class="container-fluid">

        <div class="row">
            <div class="card col-12 mt-2 card-outline card-alphamed">
                <div class="card-body py-2">
                    <div class="row">
                        <h2 class="m-0 p-0">Owner</h2>
                    </div>
                    <div class="row">
                        <h5 class="m-0 p-0">Title</h5>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-3 col-sm-12">
                <div class="card">
                    <div class="card-header bg-alphamed text-light py-2">
                        <h6 class="text-center m-0">Today's Out-Patient Clinic</h6>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-unbordered mb-3">
                            <li class="list-group-item py-2">
                                <i class="fas fa-clinic-medical mr-1"></i><b>Online Clinic</b> <a class="float-right">0</a>
                            </li>
                            <li class="list-group-item py-2">
                                <i class="fas fa-clinic-medical mr-1"></i><b>Greencity Medical Center</b> <a class="float-right">0</a>
                            </li>
                            <li class="list-group-item py-2">
                                <i class="fas fa-clinic-medical mr-1"></i><b>St. John Paul II Medical Center</b> <a class="float-right">0</a>
                            </li>
                            <li class="list-group-item py-2">
                                <i class="fas fa-clinic-medical mr-1"></i><b>Alphamed</b> <a class="float-right">0</a>
                            </li>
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
                                <button type="button" class="mb-1 btn btn-sm bg-alphamed text-white" onclick="switchView('fc-timeGridDayCustomOut-button')">
                                    Today
                                </button>
                                <button type="button" class="mb-1 btn btn-sm bg-alphamed text-white" onclick="switchView('fc-timeGridWeekCustomOut-button')">
                                    Week
                                </button>
                                <button type="button" class="mb-1 btn btn-sm bg-alphamed text-white" onclick="switchView('fc-dayGridMonthCustomOut-button')">
                                    Month
                                </button>
                            </div>
                            <div class="col-lg-7 col-sm-12 justify-content-end">
                                <button type="button" class="mb-1 btn btn-sm bg-alphamed text-white">
                                    Set Appointments
                                </button>
                                <button type="button" class="mb-1 btn btn-sm bg-alphamed text-white">
                                    Confirm Appointments
                                </button>
                                <button type="button" class="mb-1 btn btn-sm bg-alphamed text-white">
                                    Consultation Request
                                </button>
                                <button type="button" class="mb-1 btn btn-sm bg-alphamed text-white">
                                    Set OPD Scheduler
                                </button>
                            </div>
                        </div>
                        <div class="row g-2">
                            <div class="col-lg-4 col-sm-12">
                                <div class="card card-out-patient">
                                    <div class="card-body py-2">
                                        <ul class="list-group list-group-unbordered mb-3">
                                            <li class="list-group-item py-1">
                                                <i class="fas fa-clinic-medical mr-1"></i></i><b>Online Clinic</b> <a class="float-right">0</a>
                                            </li>
                                            <li class="list-group-item py-1">
                                                <i class="fas fa-clinic-medical mr-1"></i><b>Greencity Medical Center</b> <a class="float-right">0</a>
                                            </li>
                                            <li class="list-group-item py-1">
                                                <i class="fas fa-clinic-medical mr-1"></i><b>St. John Paul II Medical Center</b> <a class="float-right">0</a>
                                            </li>
                                            <li class="list-group-item py-1">
                                                <i class="fas fa-clinic-medical mr-1"></i><b>Alphamed</b> <a class="float-right">0</a>
                                            </li>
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

        <div class="row">
            <div class="col-lg-3 col-sm-12">
                <div class="card">
                    <div class="card-header bg-success text-light py-2">
                        <h6 class="text-center m-0">Today's In-Patient Clinic</h6>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-unbordered mb-3">
                            <li class="list-group-item py-2">
                                <i class="fas fa-clinic-medical mr-1"></i><b>Online Clinic</b> <a class="float-right">0</a>
                            </li>
                            <li class="list-group-item py-2">
                                <i class="fas fa-clinic-medical mr-1"></i><b>Greencity Medical Center</b> <a class="float-right">0</a>
                            </li>
                            <li class="list-group-item py-2">
                                <i class="fas fa-clinic-medical mr-1"></i><b>St. John Paul II Medical Center</b> <a class="float-right">0</a>
                            </li>
                            <li class="list-group-item py-2">
                                <i class="fas fa-clinic-medical mr-1"></i><b>Alphamed</b> <a class="float-right">0</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-9 col-sm-12">
                <div class="card">
                    <div class="card-header bg-success text-light py-2">
                        <h6 class="text-center m-0">
                            <span class="text-uppercase font-weight-bold" style="letter-spacing: 5px;">Scheduler</span>( In-Patient )
                            <span class="float-right">{{ \Carbon\Carbon::now()->format('F d, Y') }}</span>
                        </h6>
                    </div>
                    <div class="card-body">        
                        <div class="row g-2">
                            <div class="col-lg-5 col-sm-12">
                                <input type="input" id="go-to-date-in" class="d-none mb-1 btn btn-sm bg-success text-white" onchange="switchView('go-to-date-in')">
                                <button type="button" class="mb-1 btn btn-sm bg-success text-white" onclick="switchView('fc-timeGridDayCustomIn-button')">
                                    Today
                                </button>
                                <button type="button" class="mb-1 btn btn-sm bg-success text-white" onclick="switchView('fc-timeGridWeekCustomIn-button')">
                                    Week
                                </button>
                                <button type="button" class="mb-1 btn btn-sm bg-success text-white" onclick="switchView('fc-dayGridMonthCustomIn-button')">
                                    Month
                                </button>
                            </div>
                            <div class="col-lg-7 col-sm-12 justify-content-end">
                                <button type="button" class="mb-1 btn btn-sm bg-success text-white">
                                    Set Appointments
                                </button>
                                <button type="button" class="mb-1 btn btn-sm bg-success text-white">
                                    Confirm Appointments
                                </button>
                                <button type="button" class="mb-1 btn btn-sm bg-success text-white">
                                    Consultation Request
                                </button>
                                <button type="button" class="mb-1 btn btn-sm bg-success text-white">
                                    Set OPD Scheduler
                                </button>
                            </div>
                        </div>
                        <div class="row g-2">
                            <div class="col-lg-4 col-sm-12">
                                <div class="card card-in-patient">
                                    <div class="card-body py-2">
                                        <ul class="list-group list-group-unbordered mb-3">
                                            <li class="list-group-item py-1">
                                                <i class="fas fa-clinic-medical mr-1"></i></i><b>Online Clinic</b> <a class="float-right">0</a>
                                            </li>
                                            <li class="list-group-item py-1">
                                                <i class="fas fa-clinic-medical mr-1"></i><b>Greencity Medical Center</b> <a class="float-right">0</a>
                                            </li>
                                            <li class="list-group-item py-1">
                                                <i class="fas fa-clinic-medical mr-1"></i><b>St. John Paul II Medical Center</b> <a class="float-right">0</a>
                                            </li>
                                            <li class="list-group-item py-1">
                                                <i class="fas fa-clinic-medical mr-1"></i><b>Alphamed</b> <a class="float-right">0</a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-8 col-sm-12">
                                <div class="card card-in-patient">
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

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-alphamed text-light py-2">
                        <h6 class="text-center m-0">Collections Window</h6>
                    </div>
                    <div class="card-body">
                        <div class="row g-2">
                            <div class="col-2">
                                <span>Set Condition:</span>
                            </div>
                            <div class="col-10">
                                <div class="row align-items-center mb-2">
                                    <div class="col-6">
                                        <span class="mr-3">Type of Patient:</span>
                                        <button type="button" class="btn btn-sm border-dark mr-3">
                                            Out-Patient
                                        </button>
                                        <button type="button" class="btn btn-sm border-dark mr-3">
                                            In-Patient
                                        </button>
                                        <button type="button" class="btn btn-sm border-dark px-4">
                                            All
                                        </button>
                                    </div>
                                    <div class="col-6 form-inline">
                                        <span class="col-2">Set Date:</span>
                                        <div class="col-5 input-group input-group-sm">
                                            <input type="text" class="form-control form-control-sm" placeholder="mm/dd/yyyy">
                                            <div class="input-group-append">
                                                <span class="input-group-text">
                                                    <i class="fas fa-calendar"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-5 input-group input-group-sm">
                                            <input type="text" class="form-control form-control-sm" placeholder="mm/dd/yyyy">
                                            <div class="input-group-append">
                                                <span class="input-group-text">
                                                    <i class="fas fa-calendar"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row align-items-center mb-2">
                                    <div class="col-6">
                                        <span class="mr-3">Transaction:</span>
                                        <button type="button" class="btn btn-sm border-dark mr-3">
                                            Cash
                                        </button>
                                        <button type="button" class="btn btn-sm border-dark mr-3">
                                            HMO / Deferred
                                        </button>
                                        <button type="button" class="btn btn-sm border-dark px-4">
                                            All
                                        </button>
                                    </div>
                                    <div class="col-6">
                                        <span class="mr-3">Type of Item:</span>
                                        <button type="button" class="btn btn-sm border-dark mr-3">
                                            Services
                                        </button>
                                        <button type="button" class="btn btn-sm border-dark mr-3">
                                            Goods
                                        </button>
                                        <button type="button" class="btn btn-sm border-dark px-4">
                                            All
                                        </button>
                                    </div>
                                </div>
                                <div class="row align-items-center mb-2">
                                    <div class="col-6 form-inline">
                                        <span class="col-4 px-0">If HMO, Type of HMO</span>
                                        <select id="" class="col-6 form-control form-control-sm">
                                            <option selected disabled>Select HMO</option>
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <span class="mr-3">Status of Collections:</span>
                                        <button type="button" class="btn btn-sm border-dark mr-3">
                                            Settled
                                        </button>
                                        <button type="button" class="btn btn-sm border-dark mr-3">
                                            Unsettled
                                        </button>
                                        <button type="button" class="btn btn-sm border-dark px-4">
                                            All
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="card card-collection">
                                    <div class="card-body pb-0">
                                        <div class="row g-4">
                                            <div class="col-2">
                                                <div>Type of Transaction:</div>
                                                <div>Type of Patients:</div>
                                                <div>Date:</div>
                                            </div>
                                            <div class="col-4">
                                                <div>HMO, Medicard</div>
                                                <div>Out-Patient</div>
                                                <div>May 1, 2024 to May 31, 2024</div>
                                            </div>
                                            <div class="col-2">
                                                <div>Type of Item:</div>
                                                <div>Status of Collection:</div>
                                            </div>
                                            <div class="col-4">
                                                <div>All</div>
                                                <div>Unsettled</div>
                                            </div>
                                        </div>
                                        <div class="row mt-5">
                                            <table class="table table-bordered table-striped table-hover card-out-patient">
                                                <thead>
                                                    <tr>
                                                        <th>Name</th>
                                                        <th>Transaction</th>
                                                        <th>Type of Patient</th>
                                                        <th>Type of Item</th>
                                                        <th>Qty</th>
                                                        <th>Date</th>
                                                        <th>Status</th>
                                                        <th>Cost</th>
                                                        <th>Amount</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php
                                                        $sample = [1, 2, 5, 1];
                                                        $total = 0;
                                                    @endphp
                                                    @foreach (range(1, 4) as $index => $item)
                                                        <tr>
                                                            <td>{{ $index + 1 }} Juan Dela Cruz</td>
                                                            <td>HMO, Medicard</td>
                                                            <td>OPD</td>
                                                            <td>Service (Consultation)</td>
                                                            <td>{{ $sample[$index] }}</td>
                                                            <td>May {{ rand(1, 31) }}, 2024</td>
                                                            <td>Unsettled</td>
                                                            <td>&#8369; 700.00</td>
                                                            <td>&#8369; @php $total += $sample[$index] * 700 @endphp {{ number_format(($sample[$index] * 700), 2, '.', ',') }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                                <tfoot>
                                                    <tr class="font-weight-bold">
                                                        <td>Total</td>
                                                        <td colspan="7"></td>
                                                        <td>&#8369; {{ number_format($total, 2, '.', ',') }}</td>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                            <div class="row">
                                                <button type="button" class="btn btn-sm btn-dark w-auto ml-2">
                                                    <i class="fas fa-plus px-1"></i>
                                                    Add Diagnosis
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer pt-0 d-flex justify-content-end">
                                        <button type="button" class="btn btn-sm btn-primary w-auto mx-1">
                                            <i class="fas fa-eye px-1"></i>
                                            Preview
                                        </button>
                                        <button type="button" class="btn btn-sm btn-primary w-auto mx-1">
                                            <i class="fas fa-print px-1"></i>
                                            Print
                                        </button>
                                        <button type="button" class="btn btn-sm btn-success w-auto mx-1">
                                            <i class="fas fa-check px-1"></i>
                                            Save
                                        </button>
                                        <button type="button" class="btn btn-sm btn-danger w-auto mx-1">
                                            <i class="fas fa-arrow-left px-1"></i>
                                            Back
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    
        <div class="modal fade" id="new-appointment-modal" tabindex="-1">
            <div class="modal-dialog modal-dialog-scrollable">
                <div class="modal-content text-left">
                    <div class="modal-header bg-alphamed p-2 text-white align-items-center">
                        <h5 class="modal-title">New Appointment</h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" class="mr-1">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row my-2 justify-content-center">
                            <h5 class="font-weight-bold"><u>APPOINTMENT</u></h5>
                        </div>
        
                        <form id="new-appointment-form" method="POST" action="{{ route('appointments.save')}}">
                            @csrf
                            <label class="d-block fw-bold" for="patient">Patient:</label>
                            <select class="form-cntrol form-control-sm" name="patient" id="patient">
                                <option></option>
                                @foreach ($patients as $patient)
                                    <option value="{{ $patient->id }}">{{ strtoupper($patient->full_name) }}</option>
                                @endforeach
                            </select>
                            
                            <a role="button" class="btn btn-sm btn-dark" href="{{ route('patients.create') }}">
                                Add New Patient
                            </a>
        
                            <div class="form-group row mb-2">
                                <label for="appointment_for" class="col-sm-5 col-form-label col-form-label-sm"><span class="text-danger">*</span> Appointment For:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <input type="text" id="appointment_for" name="appointment_for" required class="form-control @if($errors->has('store')) @error('appointment_for') is-invalid @enderror @endif" placeholder="Appointment For" value="{{ $errors->has('store') ? old('appointment_for') : '' }}">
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
                                    <input type="time" id="appointment_end" name="appointment_end" required class="form-control @if($errors->has('store')) @error('appointment_end') is-invalid @enderror @endif"  value="{{ $errors->has('store') ? old('appointment_end') : Carbon\Carbon::now()->addMinutes(5)->format('H:i') }}">
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer py-1">
                        <button type="submit" class="btn btn-sm btn-success w-auto mx-1" form="new-appointment-form">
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
    </div>
</div>

<script type="module">
    let outPatientCalendar
    let inPatientCalendar

    $(function() {

        $('#go-to-date-out').datepicker({
            changeYear: true,
            changeMonth: true,
            showOn: 'button',
            buttonText: 'Go To Date',
            buttonId: 'btnDate',
            dateFormat: 'yy-mm-dd'
        })

        $('#go-to-date-in').datepicker({
            changeYear: true,
            changeMonth: true,
            showOn: 'button',
            buttonText: 'Go To Date',
            dateFormat: 'yy-mm-dd'
        })

        const outPatient = document.querySelector('#out-patient-calendar')
        outPatientCalendar = new FullCalendar.Calendar(outPatient, {
            headerToolbar: {
                start: 'goToDateButtonOut,dayGridMonthCustomOut,timeGridWeekCustomOut,timeGridDayCustomOut',
                end: 'prev,next,addEventButton'
            },
            //headerToolbar: false,
            initialView: 'timeGridDay',
            customButtons: {
                goToDateButtonOut: {
                    text: 'Go To Date',
                    click: () => {
                        outPatientCalendar.changeView('timeGridDay', $('#go-to-date-out').val())
                    }
                },
                dayGridMonthCustomOut: {
                    text: 'Month',
                    click: () => {
                        outPatientCalendar.changeView('dayGridMonth', Date.now())
                    }
                },
                timeGridWeekCustomOut: {
                    text: 'Week',
                    click: () => {
                        outPatientCalendar.changeView('timeGridWeek', Date.now())
                    }
                },
                timeGridDayCustomOut: {
                    text: 'Day',
                    click: () => {
                        outPatientCalendar.changeView('timeGridDay', Date.now())
                    }
                },
                addEventButtonOut: {
                    text: 'Add Appointment',
                    click: () => {
                        $('#new-appointment-modal').modal('show')
                    }
                }
            },
            themeSystem: 'bootstrap5',
            height: 200,
            dateClick: function(info) {
                outPatientCalendar.changeView('timeGridDay', info.date)
            },
            views: {
                dayGridMonth: {
                    fixedWeekCount: false,
                    showNonCurrentDates: false,
                    dayMaxEvents: 1,
                    eventClick: function(info) {
                        info.jsEvent.preventDefault()
                        outPatientCalendar.changeView('timeGridDay', info.event.start)
                        $('.popover').remove();
                    }
                },
                timeGridDay: {
                    dayHeaderFormat: {
                        year: 'numeric',
                        month: 'long',
                        day: '2-digit',
                        weekday: 'long'
                    },
                    eventMinHeight: 20,
                    allDaySlot: false,
                    eventClick: function(info) {
                        info.jsEvent.preventDefault()
                        $.ajax({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            type: 'POST',
                            url: '/set-session/'+info.event.extendedProps.patient,
                            success: function() {
                                console.log('session set successfuly')
                            }
                        })
                        if (info.event.url) {
                            setTimeout(() => {
                                window.open(info.event.url, '_self')
                            }, 2000);
                        }
                    }
                },
                timeGridWeek: {
                    allDaySlot: false,
                }

            },
            events: {
                url: '/get-appointments',
            }
            
        })

        outPatientCalendar.render()

        const inPatient = document.querySelector('#in-patient-calendar')
        inPatientCalendar = new FullCalendar.Calendar(inPatient, {
            headerToolbar: {
                start: 'goToDateButtonIn,dayGridMonthCustomIn,timeGridWeekCustomIn,timeGridDayCustomIn',
                end: 'prev,next,addEventButton'
            },
            //headerToolbar: false,
            initialView: 'timeGridDay',
            customButtons: {
                goToDateButtonIn: {
                    text: 'Go To Date',
                    click: () => {
                        inPatientCalendar.changeView('timeGridDay', $('#go-to-date-in').val())
                    }
                },
                dayGridMonthCustomIn: {
                    text: 'Month',
                    click: () => {
                        inPatientCalendar.changeView('dayGridMonth', Date.now())
                    }
                },
                timeGridWeekCustomIn: {
                    text: 'Week',
                    click: () => {
                        inPatientCalendar.changeView('timeGridWeek', Date.now())
                    }
                },
                timeGridDayCustomIn: {
                    text: 'Day',
                    click: () => {
                        inPatientCalendar.changeView('timeGridDay', Date.now())
                    }
                },
                addEventButtonIn: {
                    text: 'Add Appointment',
                    click: () => {
                        $('#new-appointment-modal').modal('show')
                    }
                }
            },
            themeSystem: 'bootstrap5',
            height: 200,
            dateClick: function(info) {
                inPatientCalendar.changeView('timeGridDay', info.date)
            },
            views: {
                dayGridMonth: {
                    fixedWeekCount: false,
                    showNonCurrentDates: false,
                    dayMaxEvents: 1,
                    eventClick: function(info) {
                        info.jsEvent.preventDefault()
                        inPatientCalendar.changeView('timeGridDay', info.event.start)
                        $('.popover').remove();
                    }
                },
                timeGridDay: {
                    dayHeaderFormat: {
                        year: 'numeric',
                        month: 'long',
                        day: '2-digit',
                        weekday: 'long'
                    },
                    eventMinHeight: 20,
                    allDaySlot: false,
                    eventClick: function(info) {
                        info.jsEvent.preventDefault()
                        $.ajax({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            type: 'POST',
                            url: '/set-session/'+info.event.extendedProps.patient,
                            success: function() {
                                console.log('session set successfuly')
                            }
                        })
                        if (info.event.url) {
                            setTimeout(() => {
                                window.open(info.event.url, '_self')
                            }, 2000);
                        }
                    }
                },
                timeGridWeek: {
                    allDaySlot: false,
                }

            },
            events: {
                url: '/get-appointments',
            }
            
        })

        inPatientCalendar.render()

        $('#patient').select2({
            dropdownParent: $('#new-appointment-modal'),
            width: '70%',
            placeholder: 'Select patient'
        })
    })

    

    $('#appointment_date').datepicker()

    setInterval(() => {
        outPatientCalendar.refetchEvents()
    }, 60000);

    $('#new-appointment-modal').on('shown.bs.modal', function(event) {
        $('#patient').select2('open')
        document.querySelector('input.select2-search__field').focus()
    })
</script>

<script>
    function switchView(viewName) {
        if(viewName === 'fc-timeGridDayCustomOut-button') {
            $('.fc-timeGridDayCustomOut-button').trigger('click')

        } else if(viewName === 'fc-timeGridWeekCustomOut-button') {
            $('.fc-timeGridWeekCustomOut-button').trigger('click')

        } else if(viewName === 'fc-dayGridMonthCustomOut-button') {
            $('.fc-dayGridMonthCustomOut-button').trigger('click')

        } else if(viewName === 'go-to-date-out') {
            $('.fc-goToDateButtonOut-button').trigger('click')

        } else if(viewName === 'fc-timeGridDayCustomIn-button') {
            $('.fc-timeGridDayCustomIn-button').trigger('click')

        } else if(viewName === 'fc-timeGridWeekCustomIn-button') {
            $('.fc-timeGridWeekCustomIn-button').trigger('click')

        } else if(viewName === 'fc-dayGridMonthCustomIn-button') {
            $('.fc-dayGridMonthCustomIn-button').trigger('click')

        } else if(viewName === 'go-to-date-in') {
            $('.fc-goToDateButtonIn-button').trigger('click')

        }
    }
</script>

@endsection