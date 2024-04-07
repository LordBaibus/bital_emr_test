<div class="modal fade" id="edit-admitting-order-modal-{{$record->id}}" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed p-2 text-white align-items-center">
                <h5 class="modal-title">Edit Admitting Order</h5>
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
                        <span class="border-bottom border-dark text-wrap px-2"> {{ $patient->full_name }} </span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-2">
                        <span class="font-weight-bold">Age:</span>
                    </div>
                    <div class="col">
                        <span class="border-bottom border-dark text-wrap px-2">{{ $patient->age }}</span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-2">
                        <span class="font-weight-bold">Address:</span>
                    </div>
                    <div class="col">
                        <span class="border-bottom border-dark px-2"> {{ $patient->address }} </span>
                    </div>
                </div>
                <div class="row my-4 justify-content-center">
                    <h5 class="font-weight-bold"><u>ADMITTING ORDER</u></h5>
                </div>

                <form id="edit-admitting-order-form-{{$record->id}}" method="POST" action="{{ route('admitting_orders.update', $record) }}" autocomplete="on">
                    @csrf
                    @method('PUT')
                    
                    @include('patients.admitting-orders.partials.edit-diagnostics')
                    @include('patients.admitting-orders.partials.edit-oral-medication')
                    @include('patients.admitting-orders.partials.edit-others')


                    <input type="hidden" name="patient" value="{{$patient->id}}">
                    <input type="hidden" name="hematology" id="hematology-input-field-{{$record->id}}" value="">
                    <input type="hidden" name="chemistry" id="chemistry-input-field-{{$record->id}}" value="">
                    <input type="hidden" name="imaging_studies" id="imaging-studies-input-field-{{$record->id}}" value="">
                    <input type="hidden" name="renal_function_test" id="renal-function-test-input-field-{{$record->id}}" value="">
                    <input type="hidden" name="urine_exam" id="urine-exam-input-field-{{$record->id}}" value="">
                    <input type="hidden" name="therapeutic" id="therapeutic-input-field-{{$record->id}}" value="">
                    <input type="hidden" name="iv_fluid" id="iv-fluid-input-field-{{$record->id}}" value="">
                    <input type="hidden" name="oral_medications" id="oral-medication-input-field-{{$record->id}}" value="">
                    <input type="hidden" name="doctor_referral" id="doctor-referral-input-field-{{$record->id}}" value="">
                    <input type="hidden" name="emergency_dialysis" id="emergency-dialysis-input-field-{{$record->id}}" value="">
                    <input type="hidden" name="anticoagulant" id="anticoagulant-input-field-{{$record->id}}" value="">
                    <input type="hidden" name="lowflux_dialyzer" id="lowflux-dialyzer-input-field-{{$record->id}}" value="">
                    <input type="hidden" name="hiflux_dialyzer" id="hiflux-dialyzer-input-field-{{$record->id}}" value="">
                    <input type="hidden" name="comanagement" id="comanagement-input-field-{{$record->id}}" value="">

                </form>
            </div>
            <div class="modal-footer py-1">
                <button onclick="sendUpdateAdmittingOrder({{$record->id}})" class="btn btn-success btn-sm">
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