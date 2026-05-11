<div class="modal fade" id="edit-laboratory-request-modal-{{$record->id}}" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">Edit Laboratory Request</h5>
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
                    <h5 class="font-weight-bold"><u>LABORATORY REQUEST</u></h5>
                </div>

                <form id="edit-laboratory-request-form-{{$record->id}}" method="POST" action="{{ route('laboratory_requests.update', $record) }}">
                    @csrf
                    @method('PUT')

                    <div class="row px-3 mb-3" id="packages-fieldset-{{$record->id}}">
                        <div class="col-12 d-flex">
                            <span class="font-weight-bold text-uppercase">PACKAGES</span>
                            <!-- <button type="button" class="btn btn-sm btn-success ml-auto" onclick="editUpdatePackages({{$record->id}})">-->
                            <!--    Edit Packages-->
                            <!--</button> -->
                        </div>
                        @foreach($status as $statuses)
                        <div class="col-12">
                            <fieldset id="package-{{$statuses->status}}-fieldset">
                                <div class="form-check ml-4">
                                    <!-- Value contains all names from collection $a -->
                                    <input class="form-check-input" type="checkbox" 
                                    value="{{ json_encode([$record->name]) }}" 
                                           id="package-{{$statuses->status}}-{{$record->id}}" 
                                           @checked($record->packages && array_key_exists('package-' . $statuses->status, $record->packages))>
                                    <label class="form-check-label" for="package-{{$statuses->status}}-{{$record->id}}">
                                        Package {{ strtoupper($statuses->status) }} 
                                        <span id="for-package-{{$statuses->status}}-{{$record->id}}">
                                                ({{$statuses->name}})
                                        </span>
                                    </label>
                                </div>
                            </fieldset>
                        </div>
                    @endforeach
                        
                    </div>

                    <div class="row g-2 justify-content-center px-3">
                        <div class="col-4">
                            <fieldset id="hematology-{{$record->id}}">
                                <div class="col">
                                    <span class="font-weight-bold text-uppercase">Hematology</span>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="CBC with PC" id="cbc-with-pc-{{$record->id}}" @checked(in_array('CBC with PC', $record->hematology))>
                                        <label class="form-check-label" for="cbc-with-pc-{{$record->id}}">CBC with PC</label>
                                    </div>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="Peripheral Blood Smear" id="peripeheral-blood-smear-{{$record->id}}" @checked(in_array('Peripheral Blood Smear', $record->hematology))>
                                        <label class="form-check-label" for="peripeheral-blood-smear-{{$record->id}}">Peripheral Blood Smear</label>
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset id="chemistry-{{$record->id}}">
                                <div class="col">
                                    <span class="font-weight-bold text-uppercase">Chemistry</span>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="BUN (Pre and Post HD)" id="bun-pre-and-post-hd-{{$record->id}}" @checked(in_array('BUN (Pre and Post HD)', $record->chemistry))>
                                        <label class="form-check-label" for="bun-pre-and-post-hd-{{$record->id}}">BUN (Pre and Post HD)</label>
                                    </div>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="BUN" id="bun-{{$record->id}}" @checked(in_array('BUN', $record->chemistry))>
                                        <label class="form-check-label" for="bun-{{$record->id}}">BUN</label>
                                    </div>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="Creatinine" id="creatinine-{{$record->id}}" @checked(in_array('Creatinine', $record->chemistry))>
                                        <label class="form-check-label" for="creatinine-{{$record->id}}">Creatinine</label>
                                    </div>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="Na" id="na-{{$record->id}}" @checked(in_array('Na', $record->chemistry))>
                                        <label class="form-check-label" for="na-{{$record->id}}">Na</label>
                                    </div>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="K" id="k-{{$record->id}}" @checked(in_array('K', $record->chemistry))>
                                        <label class="form-check-label" for="k-{{$record->id}}">K</label>
                                    </div>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="FBS" id="fbs-{{$record->id}}" @checked(in_array('FBS', $record->chemistry))>
                                        <label class="form-check-label" for="fbs-{{$record->id}}">FBS</label>
                                    </div>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="Ionized Calcium" id="ionized-calcium-{{$record->id}}" @checked(in_array('Ionized Calcium', $record->chemistry))>
                                        <label class="form-check-label" for="ionized-calcium-{{$record->id}}">Ionized Calcium</label>
                                    </div>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="Phosphorus" id="phosphorus-{{$record->id}}" @checked(in_array('Phosphorus', $record->chemistry))>
                                        <label class="form-check-label" for="phosphorus-{{$record->id}}">Phosphorus</label>
                                    </div>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="Albumin" id="albumin-{{$record->id}}" @checked(in_array('Albumin', $record->chemistry))>
                                        <label class="form-check-label" for="albumin-{{$record->id}}">Albumin</label>
                                    </div>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="Uric Acid" id="uric-acid-{{$record->id}}" @checked(in_array('Uric Acid', $record->chemistry))>
                                        <label class="form-check-label" for="uric-acid-{{$record->id}}">Uric Acid</label>
                                    </div>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="Lipid Profile" id="lipid-profile-{{$record->id}}" @checked(in_array('Lipid Profile', $record->chemistry))>
                                        <label class="form-check-label" for="lipid-profile-{{$record->id}}">Lipid Profile</label>
                                    </div>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="SGPT" id="sgpt-{{$record->id}}" @checked(in_array('SGPT', $record->chemistry))>
                                        <label class="form-check-label" for="sgpt-{{$record->id}}">SGPT</label>
                                    </div>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="{{ array_key_exists('others', $record->chemistry) ? $record->chemistry['others'] : '' }}" id="chemistry-others-{{$record->id}}" onchange="updateChemistryOther({{$record->id}})" @checked(array_key_exists('others', $record->chemistry))>
                                        <label class="form-check-label" for="chemistry-others-{{$record->id}}">Others, please specify</label>
                                        <textarea id="chemistry-others-textarea-{{$record->id}}" rows="3" class="d-block border border-dark" {{ array_key_exists('others', $record->chemistry) ? '' : 'disabled' }} oninput="setUpdateChemistryOtherValue(this, {{$record->id}})">{{ array_key_exists('others', $record->chemistry) ? $record->chemistry['others'] : '' }}</textarea>
                                    </div>
                                </div>
                            </fieldset>
                        </div>

                        <div class="col-8">
                            <fieldset id="imaging-studies-{{$record->id}}">
                                <div class="row g-2 justify-content-center mb-2">
                                    <div class="col">
                                        <span class="font-weight-bold text-uppercase">Imaging Studies</span>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="12 L ECG" id="12-l-ecg-{{$record->id}}" @checked(in_array('12 L ECG', $record->imaging_studies))>
                                            <label class="form-check-label" for="12-l-ecg-{{$record->id}}">12 L ECG</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="KUB XRAY" id="kub-xray-{{$record->id}}" @checked(in_array('KUB XRAY', $record->imaging_studies))>
                                            <label class="form-check-label" for="kub-xray-{{$record->id}}">KUB XRAY</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="KUB Ultrasound" id="kub-ultrasound-{{$record->id}}" @checked(in_array('KUB Ultrasound', $record->imaging_studies))>
                                            <label class="form-check-label" for="kub-ultrasound-{{$record->id}}">KUB Ultrasound</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="Ultrasound if WAB" id="ultrasound-if-wab-{{$record->id}}" @checked(in_array('Ultrasound if WAB', $record->imaging_studies))>
                                            <label class="form-check-label" for="ultrasound-if-wab-{{$record->id}}">Ultrasound if WAB</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="CT angiography" id="ct-angiography-{{$record->id}}" @checked(in_array('CT angiography', $record->imaging_studies))>
                                            <label class="form-check-label" for="ct-angiography-{{$record->id}}">CT angiography</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="Renal Duplex Scan" id="renal-duplex-scan-{{$record->id}}" @checked(in_array('Renal Duplex Scan', $record->imaging_studies))>
                                            <label class="form-check-label" for="renal-duplex-scan-{{$record->id}}">Renal Duplex Scan</label>
                                        </div>
                                    </div>
                                    
                                    <div class="col mt-auto">
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="CXR PA" id="cxr-pa-{{$record->id}}" @checked(in_array('CXR PA', $record->imaging_studies))>
                                            <label class="form-check-label" for="cxr-pa-{{$record->id}}">CXR PA</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="CT Stonogram" id="ct-stonogram-{{$record->id}}" @checked(in_array('CT Stonogram', $record->imaging_studies))>
                                            <label class="form-check-label" for="ct-stonogram-{{$record->id}}">CT Stonogram</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="Prostate Ultrasound" id="prostate-ultrasound-{{$record->id}}" @checked(in_array('Prostate Ultrasound', $record->imaging_studies))>
                                            <label class="form-check-label" for="prostate-ultrasound-{{$record->id}}">Prostate Ultrasound</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="2 Dechocardiography (Plain)" id="2-dechocardiography-plain-{{$record->id}}" @checked(in_array('2 Dechocardiography (Plain)', $record->imaging_studies))>
                                            <label class="form-check-label" for="2-dechocardiography-plain-{{$record->id}}">2 Dechocardiography (Plain)</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="2 Dechocardiography (With Doppler)" id="2-dechocardiography-with-doppler-{{$record->id}}" @checked(in_array('2 Dechocardiography (With Doppler)', $record->imaging_studies))>
                                            <label class="form-check-label" for="2-dechocardiography-with-doppler-{{$record->id}}">2 Dechocardiography (With Doppler)</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="{{ array_key_exists('others', $record->imaging_studies) ? $record->imaging_studies['others'] : '' }}" id="imaging-studies-others-{{$record->id}}" onchange="updateImagingOther({{$record->id}})" @checked(array_key_exists('others', $record->imaging_studies))>
                                            <label class="form-check-label" for="imaging-studies-others-{{$record->id}}">Others</label>
                                            <input id="imaging-studies-others-input-{{$record->id}}" class="border border-dark" {{ array_key_exists('others', $record->imaging_studies) ? '' : 'disabled' }} oninput="setUpdateImagingStudyOtherValue(this, {{$record->id}})" value="{{ array_key_exists('others', $record->imaging_studies) ? $record->imaging_studies['others'] : '' }}">
                                        </div>
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset id="renal-function-test-{{$record->id}}">
                                <div class="row mb-2">
                                    <div class="col">
                                        <span class="font-weight-bold text-uppercase">Renal Function Test</span>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="Nuclear GFR Scan" id="nuclear-gfr-scan-{{$record->id}}" @checked(in_array('Nuclear GFR Scan', $record->renal_function_test))>
                                            <label class="form-check-label" for="nuclear-gfr-scan-{{$record->id}}">Nuclear GFR Scan</label>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset id="urine-exam-{{$record->id}}">
                                <div class="row g-2 justify-content-center">
                                    <div class="col">
                                        <span class="font-weight-bold text-uppercase">Urine Exam</span>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="Routine Urinalysis" id="routine-urinalysis-{{$record->id}}" @checked(in_array('Routine Urinalysis', $record->urine_exam))>
                                            <label class="form-check-label" for="routine-urinalysis-{{$record->id}}">Routine Urinalysis</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="Urine RBC Morphology" id="urine-rbc-morphology-{{$record->id}}" @checked(in_array('Urine RBC Morphology', $record->urine_exam))>
                                            <label class="form-check-label" for="urine-rbc-morphology-{{$record->id}}">Urine RBC Morphology</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="Random Urine Protein" id="random-urine-protein-{{$record->id}}" @checked(in_array('Random Urine Protein', $record->urine_exam))>
                                            <label class="form-check-label" for="random-urine-protein-{{$record->id}}">Random Urine Protein</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="Urine AFB" id="urine-afb-{{$record->id}}" @checked(in_array('Urine AFB', $record->urine_exam))>
                                            <label class="form-check-label" for="urine-afb-{{$record->id}}">Urine AFB</label>
                                        </div>
                                    </div>
                                    <div class="col mt-auto">
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="24 hour urine total protein" id="24-hour-urine-total-protein-{{$record->id}}" @checked(in_array('24 hour urine total protein', $record->urine_exam))>
                                            <label class="form-check-label" for="24-hour-urine-total-protein-{{$record->id}}">24 hour urine total protein</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="24 hour creatinine clearance" id="24-hour-creatinine-clearance-{{$record->id}}" @checked(in_array('24 hour creatinine clearance', $record->urine_exam))>
                                            <label class="form-check-label" for="24-hour-creatinine-clearance-{{$record->id}}">24 hour creatinine clearance</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="Urine Albumin Creatinine Ratio" id="urine-albumin-creatinine-ratio-{{$record->id}}" @checked(in_array('Urine Albumin Creatinine Ratio', $record->urine_exam))>
                                            <label class="form-check-label" for="urine-albumin-creatinine-ratio-{{$record->id}}">Urine Albumin Creatinine Ratio</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="Urine Cytology" id="urine-cytology-{{$record->id}}" @checked(in_array('Urine Cytology', $record->urine_exam))>
                                            <label class="form-check-label" for="urine-cytology-{{$record->id}}">Urine Cytology</label>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                        </div>
                    </div>

                    <div class="row px-4">
                        <span>
                            Please have this test done on/or before 
                            <input type="text" class="border border-dark" id="diagnostic-date-{{$record->id}}" name="diagnostic_date" value="{{ $record->diagnostic_date}}">
                            at 
                            <input type="text" class="border border-dark" id="diagnostic-at-{{$record->id}}" name="diagnostic_at" value="{{ $record->diagnostic_at }}">
                        </span>

                        <fieldset id="instruction-{{$record->id}}">
                            <div class="col">
                                <span class="font-weight-bold text-uppercase d-block">Instructions:</span>
                                <div class="form-check ml-4">
                                    <input class="form-check-input" type="checkbox" value="Nonfasting" id="nonfasting-{{$record->id}}" @checked(str_contains($record->instruction, 'Nonfasting')) onclick="updateForInstruction(this, {{$record->id}})" onchange="updateInstructionChecks(this, {{$record->id}})">
                                    <label class="form-check-label" for="nonfasting-{{$record->id}}">Nonfasting</label>
                                </div>
                                <div class="form-check ml-4 form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="Fasting" id="fasting-checkbox-{{$record->id}}" @checked(str_contains($record->instruction, 'Fasting')) onclick="updateForInstruction(this, {{$record->id}})" onchange="updateInstructionChecks(this, {{$record->id}})">
                                    <label class="form-check-label" for="fasting-checkbox-{{$record->id}}">Fasting</label>
                                </div>
                                <fieldset id="fasting-{{$record->id}}" {{ str_contains($record->instruction, 'Fasting') ? '' : 'disabled' }} class="d-inline">
                                    <div class="form-check ml-4 form-check-inline">
                                        <input class="form-check-input" type="checkbox" value="6 Hours" id="6-hours-{{$record->id}}" @checked(str_contains($record->instruction, '6 hours')) onclick="updateForFasting(this, {{$record->id}})">
                                        <label class="form-check-label" for="6-hours-{{$record->id}}">6 Hours</label>
                                    </div>
                                    <div class="form-check ml-4 form-check-inline">
                                        <input class="form-check-input" type="checkbox" value="8 Hours" id="8-hours-{{$record->id}}" @checked(str_contains($record->instruction, '8 Hours')) onclick="updateForFasting(this, {{$record->id}})">
                                        <label class="form-check-label" for="8-hours-{{$record->id}}">8 Hours</label>
                                    </div>
                                    <div class="form-check ml-4 form-check-inline">
                                        <input class="form-check-input" type="checkbox" value="10 Hours" id="10-hours-{{$record->id}}" @checked(str_contains($record->instruction, '10 Hours')) onclick="updateForFasting(this, {{$record->id}})">
                                        <label class="form-check-label" for="10-hours-{{$record->id}}">10 Hours</label>
                                    </div>
                                </fieldset>
                                <div class="form-check ml-4">
                                    <input class="form-check-input" type="checkbox" value=""
                                     
                                   onchange="updateInstructionChecks(this, {{$record->id}})">
                                    <label class="form-check-label" for="instructions-others-{{$record->id}}">Others</label>
                                    <input id="instructions-others-input-{{$record->id}}" 
                                       
                                        class="d-block border border-dark" oninput="setUpdateInstructionOtherValue(this, {{$record->id}})" 
                                        value="{{ str_contains($record->instruction, '') ? '' : (str_contains($record->instruction, '') ? '' : $record->instruction) }}">
                                </div>
                            </div>
                        </fieldset>
                    </div>

                    <input type="hidden" name="patient" value="{{ $patient->id }}">
                    <input type="hidden" name="hematology" id="hematology-input-{{$record->id}}" value="">
                    <input type="hidden" name="chemistry" id="chemistry-input-{{$record->id}}" value="">
                    <input type="hidden" name="imaging_studies" id="imaging-studies-input-{{$record->id}}" value="">
                    <input type="hidden" name="renal_function_test" id="renal-function-test-input-{{$record->id}}" value="">
                    <input type="hidden" name="urine_exam" id="urine-exam-input-{{$record->id}}" value="">
                    <input type="hidden" name="instruction" id="instruction-input-{{$record->id}}" value="">
                    <input type="hidden" name="packages" id="packages-input-{{$record->id}}" value="">

                </form>
            </div>
            <div class="modal-footer py-1">
                <button onclick="sendUpdateLaboratoryRequest({{$record->id}})" class="btn btn-success btn-sm">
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


<div class="modal fade" id="edit-packages-modal-{{$record->id}}" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">Edit Packages</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group row">
                    <label for="package-selection-{{$record->id}}" class="col-form-label">Which package do you want to edit ?</label>
                    <select id="package-selection-{{$record->id}}" class="form-control form-control-sm col-lg-6 col-sm-12" onchange="showUpdateAddButton(this, {{$record->id}})">
                        <option disabled selected>Select package</option>
                        <option value="package-a">Package A</option>
                        <option value="package-b">Package B</option>
                        <option value="package-c">Package C</option>
                        <option value="package-d">Package D</option>
                        <option value="package-e">Package E</option>
                    </select>
                    <button type="button" onclick="addUpdateInputItem({{$record->id}})" class="btn btn-sm btn-primary ml-auto" style="display: none;" id="add-package-item-btn-{{$record->id}}">
                        Add Item
                    </button>
                </div>
                <span id="item-count-{{$record->id}}" class="d-none">0</span>
                <div class="row" id="input-container-{{$record->id}}">

                </div>
            </div>
            <div class="modal-footer py-1">
                <button onclick="applyUpdatePackage({{$record->id}})" class="btn btn-success btn-sm">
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