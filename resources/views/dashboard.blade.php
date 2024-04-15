@extends('layouts.main')

@section('content')

<div class="container">
    
    <div id="calendar" class="mx-auto">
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

<script type="module">
    let calendar

    $(function() {
        const calendarEl = document.querySelector('#calendar')
        calendar = new FullCalendar.Calendar(calendarEl, {
            headerToolbar: {
                start: 'dayGridMonthCustom,timeGridWeekCustom,timeGridDayCustom',
                center: 'title',
                end: 'prev,next,addEventButton'
            },
            customButtons: {
                dayGridMonthCustom: {
                    text: 'Month',
                    click: () => {
                        calendar.changeView('dayGridMonth', Date.now())
                    }
                },
                timeGridWeekCustom: {
                    text: 'Week',
                    click: () => {
                        calendar.changeView('timeGridWeek', Date.now())
                    }
                },
                timeGridDayCustom: {
                    text: 'Day',
                    click: () => {
                        calendar.changeView('timeGridDay', Date.now())
                    }
                },
                addEventButton: {
                    text: 'Add Appointment',
                    click: () => {
                        $('#new-appointment-modal').modal('show')
                    }
                }
            },
            titleFormat: {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            },
            themeSystem: 'bootstrap5',
            height: 570,
            dateClick: function(info) {
                calendar.changeView('timeGridDay', info.date)
            },
            views: {
                dayGridMonth: {
                    fixedWeekCount: false,
                    showNonCurrentDates: false,
                    dayMaxEvents: 1,
                    eventClick: function(info) {
                        info.jsEvent.preventDefault()
                        calendar.changeView('timeGridDay', info.event.start)
                        $('.popover').remove();
                    }
                },
                timeGridDay: {
                    eventMinHeight: 20,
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
                }

            },
            events: {
                url: '/get-appointments',
            }
            
        })

        calendar.render()

        $('#patient').select2({
            dropdownParent: $('#new-appointment-modal'),
            width: '70%',
            placeholder: 'Select patient'
        })
    })

    $('#appointment_date').datepicker()

    setInterval(() => {
        calendar.refetchEvents()
    }, 60000);

    $('#new-appointment-modal').on('shown.bs.modal', function(event) {
        $('#patient').select2('open')
        document.querySelector('input.select2-search__field').focus()
    })
</script>

@endsection