@extends('layouts.main')

@section('content')

<div class="content">

    <div class="container-fluid">

        <div class="row">
            <div class="card col-12 mt-2 card-outline card-alphamed">
                <div class="card-body py-2">
                    <div class="row">
                        <h2 class="m-0 p-0">{{ $owner ? "{$owner?->full_name}, {$owner?->title}," : 'No Owner Details Yet'}}</h2>
                    </div>
                    <div class="row">
                        <h5 class="m-0 p-0">{{ $owner ? "{$owner?->specialty}" : 'No Owner Details Yet'}}</h5>
                    </div>
                </div>
            </div>
        </div>

        @include('dashboard-partials.out-patient')

        @include('dashboard-partials.in-patient')
        
    </div>
</div>

@endsection

@section('scripts')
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
        }).next('.ui-datepicker-trigger').addClass('mb-1 btn btn-sm btn-danger')

        $('#go-to-date-in').datepicker({
            changeYear: true,
            changeMonth: true,
            showOn: 'button',
            buttonText: 'Go To Date',
            dateFormat: 'yy-mm-dd'
        }).next('.ui-datepicker-trigger').addClass('mb-1 btn btn-sm btn-success')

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
                url: '/get-out-patient-appointments',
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
                url: '/get-in-patient-appointments',
            }
            
        })

        inPatientCalendar.render()

        $('#out-patient-patient').select2({
            dropdownParent: $('#new-out-patient-appointment-modal'),
            width: '70%',
            placeholder: 'Select patient'
        })
        $('#in-patient-patient').select2({
            dropdownParent: $('#new-in-patient-appointment-modal'),
            width: '70%',
            placeholder: 'Select patient'
        })
    })

    

    $('#out-patient-appointment_date').datepicker()

    setInterval(() => {
        outPatientCalendar.refetchEvents()
    }, 60000);

    $('#new-out-patient-appointment-modal').on('shown.bs.modal', function(event) {
        $('#out-patient-patient').select2('open')
        document.querySelector('input.select2-search__field').focus()
    })

    $('#in-patient-appointment_date').datepicker()

    setInterval(() => {
        inPatientCalendar.refetchEvents()
    }, 60000);

    $('#new-in-patient-appointment-modal').on('shown.bs.modal', function(event) {
        $('#in-patient-patient').select2('open')
        document.querySelector('input.select2-search__field').focus()
    })
</script>

<script>
    function sendNewAppointment(string) {
        let newAppointmentForm

        if(string === 'out-patient') {
            newAppointmentForm = $('#new-out-patient-appointment-form')
        }
        if(string === 'in-patient') {
            newAppointmentForm = $('#new-in-patient-appointment-form')
        }
        
        newAppointmentForm.validate({
            errorPlacement: $.noop
        })
        
        if(newAppointmentForm.valid()) {
            newAppointmentForm.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }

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