<div class="modal fade" id="new-admitting-order-modal" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">New Admitting Order</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row g-3 justify-content-center">
                    <div class="col-auto">
                        <span class="font-weight-bold">Name:</span>
                        <span class="border-bottom border-dark text-wrap px-2"> {{ $patient->full_name }} </span>
                    </div>
                    <div class="col-auto">
                        <span class="font-weight-bold">Age:</span>
                        <span class="border-bottom border-dark text-wrap px-2">{{ $patient->age }}</span>
                    </div>
                    <div class="col">
                        <span class="font-weight-bold">Address:</span>
                        <span class="border-bottom border-dark px-2"> {{ $patient->address }} </span>
                    </div>
                </div>

                <div class="row mt-3 mb-2 justify-content-center">
                    <h5 class="font-weight-bold"><u>ADMITTING ORDER</u></h5>
                </div>

                <form id="new-admitting-order-form" method="POST" action="{{ route('admitting_orders.save') }}" autocomplete="on">
                    @csrf

                    <div class="form-inline mb-2">
                        <label class="col-form-label mr-2" for="date_created">Date</label>
                        <input type="text" class="form-control form-control-sm border border-dark" name="date_created" id="date_created" value="{{ \Carbon\Carbon::now()->format('m/d/Y') }}" required="required" placeholder="MM/DD/YYYY" autocomplete="off">
                    </div>

                    @include('patients.admitting-orders.partials.new-diagnostics')
                    @include('patients.admitting-orders.partials.new-medication')
                    @include('patients.admitting-orders.partials.new-others')

                    <input type="hidden" name="patient" value="{{$patient->id}}">
                    <input type="hidden" name="diet" id="diet-input-field" value="">
                    <input type="hidden" name="monitor" id="monitor-input-field" value="">
                    <input type="hidden" name="iv_fluid" id="iv-fluid-input-field" value="">
                    <input type="hidden" name="hematology" id="hematology-input-field" value="">
                    <input type="hidden" name="chemistry" id="chemistry-input-field" value="">
                    <input type="hidden" name="imaging_studies" id="imaging-studies-input-field" value="">
                    <input type="hidden" name="microscopy" id="microscopy-input-field" value="">
                    <input type="hidden" name="others" id="others-input-field" value="">
                    <input type="hidden" name="second_others" id="second-others-input-field" value="">
                    <input type="hidden" name="medications" id="input-meds" value="">
                    <input type="hidden" name="medicationremark" id="input-medremark" value="">
                    <input type="hidden" name="oxygenation" id="oxygenation-input-field" value="">
                    <input type="hidden" name="procedures" id="procedures-input-field" value="">
                    <input type="hidden" name="referral_for_consult" id="referral-for-consult-input-field" value="">
                    <input type="hidden" name="referral_for_comanagement" id="referral-for-comanagement-input-field" value="">
                </form>
            </div>
            <div class="modal-footer py-1">
                

                <button onclick="sendNewAdmittingOrder()" class="btn btn-success btn-sm">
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



<div class="modal fade" id="add-medications-modal" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">Add Medication</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="add-medication">What medication would you like to add?</label>
                    <input type="text" class="form-control form-control-sm border border-dark" id="add-medication" >
                </div>
            </div>
            <div class="modal-footer py-1">
                <button onclick="applyMedication()" class="btn btn-success btn-sm">
                    <i class="fas fa-check px-1"></i>
                    Apply Changes
                </button>
                <button class="btn btn-danger btn-sm" data-dismiss="modal">
                    <i class="fas fa-times px-1"></i>
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>