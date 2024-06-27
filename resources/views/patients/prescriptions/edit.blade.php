<div class="modal fade" id="edit-prescription-modal-{{$record->id}}" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">Edit Prescription Record</h5>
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
                    <h5 class="font-weight-bold"><u>PRESCRIPTIONS</u></h5>
                </div>

                <form id="edit-prescription-form-{{$record->id}}" method="POST" action="{{ route('prescriptions.update', $record) }}" autocomplete="on">
                    @csrf
                    @method('PUT')

                    <input type="hidden" name="medication" id="input-meds-{{$record->id}}" value="">
                    <input type="hidden" name="quantity" id="input-qty-{{$record->id}}" value="">
                    <input type="hidden" name="am" id="input-morning-{{$record->id}}" value="">
                    <input type="hidden" name="nn" id="input-noon-{{$record->id}}" value="">
                    <input type="hidden" name="pm" id="input-eve-{{$record->id}}" value="">
                    <input type="hidden" name="bedtime" id="input-sleep-{{$record->id}}" value="">
                    <input type="hidden" name="remarks" id="input-rems-{{$record->id}}" value="">
                    <input type="hidden" name="patient" value="{{$patient->id}}">
                    <input type="hidden" name="update_option" id="update-option-{{$record->id}}" value="">

                    <div class="form-group row g-2 mb-2 justify-content-end">
                        <div class="col-lg-4 col-sm-6">
                            <label for="date_prescribed_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Date Prescribed:</label>
                            <div class="col-sm-12 input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                </div>
                                <input type="text" id="date_prescribed_{{$record->id}}" name="date_prescribed" required 
                                class="form-control @if($errors->has('store')) @error('date_prescribed') is-invalid @enderror @endif" 
                                placeholder="mm/dd/yyyy" autocomplete="off" 
                                value="{{ $errors->has('store') ? old('date_prescribed') : $record->date_prescribed->format('m/d/Y') }}">
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-6">
                            <label for="appointment_date_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm">Appointment Date:</label>
                            <div class="col-sm-12 input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                </div>
                                <input type="text" id="appointment_date_{{$record->id}}" name="appointment_date" 
                                class="form-control @if($errors->has('store')) @error('appointment_date') is-invalid @enderror @endif" 
                                placeholder="mm/dd/yyyy" autocomplete="off" 
                                value="{{ $errors->has('store') ? old('appointment_date') : ($record->appointment_date ? $record->appointment_date->format('m/d/Y') : '') }}" >
                            </div>
                        </div>
                    </div>
                    <div class="row mt-2" style="max-height: 290px; overflow-y: auto;">
                        <table class="table table-sm table-bordered table-striped text-start" id="prescription-table-{{$record->id}}" style="font-size: 0.9rem;">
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
                                @php
                                    $data = $record->medication;
                                    $itemCount = count($data);
                                @endphp
                                @foreach (range(0, $itemCount - 1) as $index)
                                    <tr id="edited_row{{$index + 1}}">
                                        <td>
                                            <input class="form-control form-control-sm" type="text" name="medinput" id="meds{{$index + 1}}" value="{{$record->medication ? $record->medication[$index] : ''}}" oninput="this.value = this.value.toUpperCase()">
                                        </td>
                                        <td>
                                            <input class="form-control form-control-sm" type="text" name="qtyinput" id="qty{{$index + 1}}" value="{{$record->quantity ? $record->quantity[$index] : 0}}" oninput="this.value = this.value.toUpperCase()">
                                        </td>
                                        <td>
                                            <input class="form-control form-control-sm" type="text" name="aminput" id="editAM{{$index + 1}}" value="{{$record->am ? $record->am[$index] : 0}}" oninput="this.value = this.value.toUpperCase()">
                                        </td>
                                        <td>
                                            <input class="form-control form-control-sm" type="text" name="nninput" id="editNN{{$index + 1}}" value="{{$record->nn ? $record->nn[$index] : 0}}" oninput="this.value = this.value.toUpperCase()">
                                        </td>
                                        <td>
                                            <input class="form-control form-control-sm" type="text" name="pminput" id="editPM{{$index + 1}}" value="{{$record->pm ? $record->pm[$index] : 0}}" oninput="this.value = this.value.toUpperCase()">
                                        </td>
                                        <td>
                                            <input class="form-control form-control-sm" type="text" name="bedinput" id="editBed{{$index + 1}}" value="{{$record->bedtime ? $record->bedtime[$index] : 0}}" oninput="this.value = this.value.toUpperCase()">
                                        </td>
                                        <td>
                                            <input class="form-control form-control-sm" type="text" name="remarksinput" id="editRemarks{{$index + 1}}" value="{{$record->remarks ? $record->remarks[$index] : ''}}" oninput="this.value = this.value.toUpperCase()">
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-danger w-auto" onclick="deleteUpdateRow('edited_row{{$index + 1}}', {{$record->id}})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </form>
            </div>
            <div class="modal-footer py-1">
                <button onclick="sendUpdatePrescription({{$record->id}})" class="btn btn-success btn-sm">
                    <i class="fas fa-check px-1"></i>
                    Save
                </button>
                <button onclick="addUpdateRow({{$record->id}})" class="btn btn-primary btn-sm">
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