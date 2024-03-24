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
                    <form id="new-appointment-form" method="POST" action="{{ route('appointments.dashboard_save')}}">
                        @csrf

                        <label class="d-block fw-bold" for="patient">Patient:</label>
                        <select class="form-cntrol form-control-sm" name="patient" id="patient">
                            <option></option>
                            @foreach ($patients as $patient)
                                <option value="{{ $patient->id }}">{{ Str::upper($patient->full_name) }}</option>
                            @endforeach
                        </select>

                        <a role="button" class="btn btn-sm btn-dark" href="{{ route('patients.create') }}">
                            Add New Patient
                        </a>

                        <label class="mt-3 d-block font-weight-bold" for="appointment_name">Appointment For:</label>
                        <input class="form-control form-control-sm" type="text" name="appointment_name" id="appointment_name">

                        <label class="mt-3 d-block font-weight-bold" for="appointment_date">Appointment Date:</label>
                        <input class="form-control form-control-sm" type="text" name="appointment_date" id="appointment_date" value="{{Carbon\Carbon::now()->format('m/d/Y')}}">

                        <label class="mt-3 d-block font-weight-bold" for="appointment_start_time">From:</label>
                        <input class="form-control form-control-sm" type="time" name="appointment_start_time" id="appointment_start_time" value="{{Carbon\Carbon::now()->format('H:i')}}">

                        <label class="mt-3 d-block font-weight-bold" for="appointment_end_time">To:</label>
                        <input class="form-control form-control-sm" type="time" name="appointment_end_time" id="appointment_end_time">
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
            // eventClick: function(info) {
            //     calendar.changeView('dayGridDay', info.event.start)
            //     $('.popover').remove();
            // }
            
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

</script>

@endsection