<div class="modal fade" id="new-prescription-modal" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed p-2 text-white align-items-center">
                <h5 class="modal-title">New Prescription Record</h5>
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
                    <h5 class="font-weight-bold"><u>PRESCRIPTIONS</u></h5>
                </div>
                <form id="new-prescription-form" method="POST" action="{{ route('prescriptions.save') }}" autocomplete="on">
                    @csrf

                    <input type="hidden" name="medication" id="input-meds" value="">
                    <input type="hidden" name="quantity" id="input-qty" value="">
                    <input type="hidden" name="am" id="input-morning" value="">
                    <input type="hidden" name="nn" id="input-noon" value="">
                    <input type="hidden" name="pm" id="input-eve" value="">
                    <input type="hidden" name="bedtime" id="input-sleep" value="">
                    <input type="hidden" name="remarks" id="input-rems" value="">
                    <input type="hidden" name="patient" value="{{$patient->id}}">

                    <div class="form-group row g-2 mb-2 justify-content-end">
                        <div class="col-lg-4 col-sm-6">
                            <label for="date_prescribed" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Date Prescribed:</label>
                            <div class="col-sm-12 input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                </div>
                                <input type="text" id="date_prescribed" name="date_prescribed" required 
                                class="form-control @if($errors->has('store')) @error('date_prescribed') is-invalid @enderror @endif" 
                                placeholder="mm/dd/yyyy" autocomplete="off" 
                                value="{{ $errors->has('store') ? old('date_prescribed') : Carbon\Carbon::now()->format('m/d/Y') }}">
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-6">
                            <label for="appointment_date" class="col-sm-12 col-form-label col-form-label-sm">Appointment Date:</label>
                            <div class="col-sm-12 input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                </div>
                                <input type="text" id="appointment_date" name="appointment_date" 
                                class="form-control @if($errors->has('store')) @error('appointment_date') is-invalid @enderror @endif" 
                                placeholder="mm/dd/yyyy" autocomplete="off" 
                                value="{{ $errors->has('store') ? old('appointment_date') : '' }}" >
                            </div>
                        </div>
                    </div>
                    <div class="row mt-2" style="max-height: 350px; overflow-y: auto;">
                        <table class="table table-sm table-bordered table-striped text-start" id="prescription-table" style="font-size: 0.9rem;">
                            <thead class="table-dark" style="position: sticky; top: 0; left: 0; right: 0; margin: 0;">
                                <tr>
                                    <th style="width: 20%;">Medication</th>
                                    <th style="width: 10%;">Qty</th>
                                    <th style="width: 10%;">AM</th>
                                    <th style="width: 10%;">NN</th>
                                    <th style="width: 10%;">PM</th>
                                    <th style="width: 10%;">Bedtime</th>
                                    <th style="width: 30%;">Remarks</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr id="row1">
                                    <td>
                                        <input class="form-control form-control-sm" type="text" name="medinput" id="medication" oninput="this.value = this.value.toUpperCase()">
                                    </td>
                                    <td>
                                        <input class="form-control form-control-sm" type="text" name="qtyinput" id="quantity" oninput="this.value = this.value.toUpperCase()">
                                    </td>
                                    <td>
                                        <input class="form-control form-control-sm" type="text" name="aminput" id="am" oninput="this.value = this.value.toUpperCase()">
                                    </td>
                                    <td>
                                        <input class="form-control form-control-sm" type="text" name="nninput" id="nn" oninput="this.value = this.value.toUpperCase()">
                                    </td>
                                    <td>
                                        <input class="form-control form-control-sm" type="text" name="pminput" id="pm" oninput="this.value = this.value.toUpperCase()">
                                    </td>
                                    <td>
                                        <input class="form-control form-control-sm" type="text" name="bedinput" id="bedtime" oninput="this.value = this.value.toUpperCase()">
                                    </td>
                                    <td>
                                        <input class="form-control form-control-sm" type="text" name="remarksinput" id="remarks" oninput="this.value = this.value.toUpperCase()">
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-danger w-auto" onclick="deleteRow('row1')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </form>
            </div>
            <div class="modal-footer py-1">
                <button onclick="sendNewPrescription()" class="btn btn-success btn-sm">
                    <i class="fas fa-check px-1"></i>
                    Save
                </button>
                <button onclick="addNewRow()" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus-circle px-1"></i>
                    Add Row
                </button>
                <button class="btn btn-danger btn-sm" data-dismiss="modal">
                    <i class="fas fa-times px-1"></i>
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>