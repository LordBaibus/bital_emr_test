<div class="modal fade" id="confirm-out-patient-appointments" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header  p-2 text-white align-items-center" style=" background-color:{{ $owner->background}}; color:white;">
                <h5 class="modal-title">Today's Out-Patient Appointments</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Clinic</th>
                            <th>Appointment Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($outPatientAppointmentsToday as $item)
                            <tr>
                                <td class="text-nowrap">{{ $item->patient?->full_name }}</td>
                                <td class="text-nowrap">{{ $item->clinic }}</td>
                                <td class="text-nowrap">{{ $item->appointment_time }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-nowrap">No Out-Patient appointments for today</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="modal-footer py-1">
                <button type="button" class="btn btn-sm btn-danger w-auto mx-1" data-dismiss="modal">
                    <i class="fas fa-arrow-left px-1"></i>
                    Back
                </button>
            </div>
        </div>
    </div>
</div>