

<?php $__env->startSection('content'); ?>

<div class="content">

    <div class="container-fluid">

        <div class="row">
            <div class="card col-12 mt-2 card-outline card-alphamed">
                <div class="card-body py-2">
                    <div class="row align-items-center">
                        <h2 class="m-0 p-0"><?php echo e($owner ? "{$owner?->full_name}, {$owner?->title}," : 'No Owner Details Yet'); ?></h2>
                        <span class="mx-3">--</span>
                        <h5 class="m-0 p-0"><?php echo e($owner ? "{$owner?->specialty}" : 'No Owner Details Yet'); ?></h5>
                    </div>
                </div>
            </div>
        </div>

        <?php echo $__env->make('dashboard-partials.out-patient', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <?php echo $__env->make('dashboard-partials.in-patient', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        
    </div>
</div>
<style>
    .card-out-patient, .card-collection {
    border: 2px solid <?php echo e($owner->background ?? '#28a745'); ?>;
}


    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<?php if(session('status') === 'saved'): ?>
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Schedule has been saved!'
        })
    })
</script>
<?php elseif(session('status') === 'updated'): ?>
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Schedule has been updated!'
        })
    })
</script>
<?php elseif(session('status') === 'deleted'): ?>
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Schedule has been deleted!'
        })
    })
</script>
<?php endif; ?>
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
}).next('.ui-datepicker-trigger').css({
    'background-color': '<?php echo e($owner->background); ?>',
    'color': 'white'
}).addClass('mb-1 btn btn-sm');

        $('#go-to-date-in').datepicker({
            changeYear: true,
            changeMonth: true,
            showOn: 'button',
            buttonText: 'Go To Date',
            dateFormat: 'yy-mm-dd'
        }).next('.ui-datepicker-trigger').css({
    'background-color': '<?php echo e($owner->background); ?>',
    'color': 'white'
}).addClass('mb-1 btn btn-sm');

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
            height: 300,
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
                    slotDuration: '00:10:00',
                    slotEventOverlap: false,
                    slotMinTime: '06:00:00',
                    slotMaxTime: '18:00:00',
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
                        console.log(info.event)
                        $(`#appointment-choice-${info.event.extendedProps.appointment}`).modal('show')

                        //$(`#edit-appointment-modal-${info.event.extendedProps.appointment}`).modal('show')
                        // if (info.event.url) {
                        //     setTimeout(() => {
                        //         window.open(info.event.url, '_self')
                        //     }, 2000);
                        // }
                    }
                },
                timeGridWeek: {
                    slotDuration: '00:10:00',
                    slotEventOverlap: false,
                    slotMinTime: '06:00:00',
                    slotMaxTime: '18:00:00',
                    eventMinHeight: 20,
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
                start: 'goToDateButtonIn,dayGridMonthCustomIn,dayGridWeekCustomIn,dayGridDayCustomIn',
                end: 'prev,next,addEventButton'
            },
            //headerToolbar: false,
            initialView: 'dayGridDay',
            customButtons: {
                goToDateButtonIn: {
                    text: 'Go To Date',
                    click: () => {
                        inPatientCalendar.changeView('dayGridDay', $('#go-to-date-in').val())
                    }
                },
                dayGridMonthCustomIn: {
                    text: 'Month',
                    click: () => {
                        inPatientCalendar.changeView('dayGridMonth', Date.now())
                    }
                },
                dayGridWeekCustomIn: {
                    text: 'Week',
                    click: () => {
                        inPatientCalendar.changeView('dayGridWeek', Date.now())
                    }
                },
                dayGridDayCustomIn: {
                    text: 'Day',
                    click: () => {
                        inPatientCalendar.changeView('dayGridDay', Date.now())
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
            height: 300,
            dateClick: function(info) {
                inPatientCalendar.changeView('dayGridDay', info.date)
            },
            views: {
                dayGridMonth: {
                    displayEventTime: false,
                    eventMinHeight: 20,
                    fixedWeekCount: false,
                    showNonCurrentDates: false,
                    dayMaxEvents: 1,
                    eventClick: function(info) {
                        info.jsEvent.preventDefault()
                        inPatientCalendar.changeView('dayGridDay', info.event.start)
                        $('.popover').remove();
                    }
                },
                dayGridDay: {
                    dayHeaderFormat: {
                        year: 'numeric',
                        month: 'long',
                        day: '2-digit',
                        weekday: 'long'
                    },
                    displayEventTime: false,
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
                        $(`#in-patient-appointment-choice-${info.event.extendedProps.appointment}`).modal('show')
                        // if (info.event.url) {
                        //     setTimeout(() => {
                        //         window.open(info.event.url, '_self')
                        //     }, 2000);
                        // }
                    }
                },
                dayGridWeek: {
                    displayEventTime: false,
                    eventMinHeight: 20,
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

    function sendUpdateAppointment(recordId) {
        const updateAppointmentForm = $(`#edit-appointment-form-${recordId}`)

        updateAppointmentForm.validate({
            errorPlacement: $.noop
        })
        
        if(updateAppointmentForm.valid()) {
            updateAppointmentForm.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }

    function editAppointmentModal(recordId) {
        $(`#edit-appointment-modal-${recordId}`).modal('show')
    }

    function editInPatientAppointmentModal(recordId) {
        $(`#in-patient-edit-appointment-modal-${recordId}`).modal('show')
    }

    function deleteAppointmentModal(recordId) {
        Swal.fire({
            title: 'Delete Record?',
            icon: 'warning',
            text: 'Are you sure you want to delete this appointment record?',
            allowOutsideClick: false,
            showConfirmButton: true,
            confirmButtonText: 'Delete',
            confirmButtonColor: '#dc3545',
            showCancelButton: true,
            focusCancel: true,
        }).then(result => {
            if(result.isConfirmed) {
                $(`#delete-appointment-form-${recordId}`).submit()
            }
        })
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

        } else if(viewName === 'fc-dayGridDayCustomIn-button') {
            $('.fc-dayGridDayCustomIn-button').trigger('click')

        } else if(viewName === 'fc-dayGridWeekCustomIn-button') {
            $('.fc-dayGridWeekCustomIn-button').trigger('click')

        } else if(viewName === 'fc-dayGridMonthCustomIn-button') {
            $('.fc-dayGridMonthCustomIn-button').trigger('click')

        } else if(viewName === 'go-to-date-in') {
            $('.fc-goToDateButtonIn-button').trigger('click')

        }
    }

    
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\PC\Desktop\project\alphamed-emr\resources\views/dashboard.blade.php ENDPATH**/ ?>