<div class="modal fade" id="new-laboratory-request-modal" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">New Laboratory Request</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row g-3 justify-content-center">
                    <div class="col-auto">
                        <span class="font-weight-bold">Name:</span>
                        <span class="border-bottom border-dark text-wrap px-2"> <?php echo e($patient->full_name); ?> </span>
                    </div>
                    <div class="col-auto">
                        <span class="font-weight-bold">Age:</span>
                        <span class="border-bottom border-dark text-wrap px-2"><?php echo e($patient->age); ?></span>
                    </div>
                    <div class="col">
                        <span class="font-weight-bold">Address:</span>
                        <span class="border-bottom border-dark px-2"> <?php echo e($patient->address); ?> </span>
                    </div>
                </div>

                <div class="row mt-3 mb-2 justify-content-center">
                    <h5 class="font-weight-bold"><u>LABORATORY REQUEST</u></h5>
                </div>

                <form id="new-laboratory-request-form" method="POST" action="<?php echo e(route('laboratory_requests.save')); ?>">
                    <?php echo csrf_field(); ?>

                    <div class="row px-3 mb-3" id="packages-fieldset">
                        <div class="col-12 d-flex">
                            <span class="font-weight-bold text-uppercase">PACKAGES</span>
                        </div>
                        <?php $__currentLoopData = $status; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-12">
                            <fieldset id="package-<?php echo e($record->status); ?>-fieldset">
                                <div class="form-check ml-4">
                                    <input class="form-check-input" type="checkbox" 
                                           value="<?php echo e(json_encode([$record->name])); ?>" 
                                           id="package-<?php echo e($record->status); ?>">
                                    
                                    <label class="form-check-label" for="package-<?php echo e($record->status); ?>">
                                        Package <?php echo e(strtoupper($record->status)); ?> 
                                        <span id="for-package-<?php echo e($record->status); ?>">
                                            (<?php echo e($record->name); ?>)
                                        </span>
                                    </label>
                                </div>
                            </fieldset>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    
                    </div>

                    <div class="row g-2 justify-content-center px-3">
                        <div class="col-4">
                            
                            <fieldset id="hematology">
                                <div class="col">
                                    <span class="font-weight-bold text-uppercase">Hematology</span>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="CBC with PC" id="cbc-with-pc">
                                        <label class="form-check-label" for="cbc-with-pc">CBC with PC</label>
                                    </div>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="Peripheral Blood Smear" id="peripeheral-blood-smear">
                                        <label class="form-check-label" for="peripeheral-blood-smear">Peripheral Blood Smear</label>
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset id="chemistry">
                                <div class="col">
                                    <span class="font-weight-bold text-uppercase">Chemistry</span>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="BUN (Pre and Post HD)" id="bun-pre-and-post-hd">
                                        <label class="form-check-label" for="bun-pre-and-post-hd">BUN (Pre and Post HD)</label>
                                    </div>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="BUN" id="bun">
                                        <label class="form-check-label" for="bun">BUN</label>
                                    </div>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="Creatinine" id="creatinine">
                                        <label class="form-check-label" for="creatinine">Creatinine</label>
                                    </div>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="Na" id="na">
                                        <label class="form-check-label" for="na">Na</label>
                                    </div>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="K" id="k">
                                        <label class="form-check-label" for="k">K</label>
                                    </div>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="FBS" id="fbs">
                                        <label class="form-check-label" for="fbs">FBS</label>
                                    </div>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="Ionized Calcium" id="ionized-calcium">
                                        <label class="form-check-label" for="ionized-calcium">Ionized Calcium</label>
                                    </div>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="Phosphorus" id="phosphorus">
                                        <label class="form-check-label" for="phosphorus">Phosphorus</label>
                                    </div>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="Albumin" id="albumin">
                                        <label class="form-check-label" for="albumin">Albumin</label>
                                    </div>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="Uric Acid" id="uric-acid">
                                        <label class="form-check-label" for="uric-acid">Uric Acid</label>
                                    </div>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="Lipid Profile" id="lipid-profile">
                                        <label class="form-check-label" for="lipid-profile">Lipid Profile</label>
                                    </div>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="SGPT" id="sgpt">
                                        <label class="form-check-label" for="sgpt">SGPT</label>
                                    </div>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="" id="chemistry-others" onchange="newChemistryOther()">
                                        <label class="form-check-label" for="chemistry-others">Others, please specify</label>
                                        <textarea id="chemistry-others-textarea" rows="3" class="d-block border border-dark" disabled oninput="setNewChemistryOtherValue(this)"></textarea>
                                    </div>
                                </div>
                            </fieldset>
                        </div>

                        <div class="col-8">
                            <fieldset id="imaging-studies">
                                <div class="row g-2 justify-content-center mb-2">
                                    <div class="col">
                                        <span class="font-weight-bold text-uppercase">Imaging Studies</span>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="12 L ECG" id="12-l-ecg">
                                            <label class="form-check-label" for="12-l-ecg">12 L ECG</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="KUB XRAY" id="kub-xray">
                                            <label class="form-check-label" for="kub-xray">KUB XRAY</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="KUB Ultrasound" id="kub-ultrasound">
                                            <label class="form-check-label" for="kub-ultrasound">KUB Ultrasound</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="Ultrasound if WAB" id="ultrasound-if-wab">
                                            <label class="form-check-label" for="ultrasound-if-wab">Ultrasound if WAB</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="CT angiography" id="ct-angiography">
                                            <label class="form-check-label" for="ct-angiography">CT angiography</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="Renal Duplex Scan" id="renal-duplex-scan">
                                            <label class="form-check-label" for="renal-duplex-scan">Renal Duplex Scan</label>
                                        </div>
                                    </div>
                                    
                                    <div class="col mt-auto">
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="CXR PA" id="cxr-pa">
                                            <label class="form-check-label" for="cxr-pa">CXR PA</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="CT Stonogram" id="ct-stonogram">
                                            <label class="form-check-label" for="ct-stonogram">CT Stonogram</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="Prostate Ultrasound" id="prostate-ultrasound">
                                            <label class="form-check-label" for="prostate-ultrasound">Prostate Ultrasound</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="2 Dechocardiography (Plain)" id="2-dechocardiography-plain">
                                            <label class="form-check-label" for="2-dechocardiography-plain">2 Dechocardiography (Plain)</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="2 Dechocardiography (With Doppler)" id="2-dechocardiography-with-doppler">
                                            <label class="form-check-label" for="2-dechocardiography-with-doppler">2 Dechocardiography (With Doppler)</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="" id="imaging-studies-others" onchange="newImagingOther()">
                                            <label class="form-check-label" for="imaging-studies-others">Others</label>
                                            <input id="imaging-studies-others-input" class="border border-dark" disabled oninput="setNewImagingStudyOtherValue(this)">
                                        </div>
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset id="renal-function-test">
                                <div class="row mb-2">
                                    <div class="col">
                                        <span class="font-weight-bold text-uppercase">Renal Function Test</span>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="Nuclear GFR Scan" id="nuclear-gfr-scan">
                                            <label class="form-check-label" for="nuclear-gfr-scan">Nuclear GFR Scan</label>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset id="urine-exam">
                                <div class="row g-2 justify-content-center">
                                    <div class="col">
                                        <span class="font-weight-bold text-uppercase">Urine Exam</span>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="Routine Urinalysis" id="routine-urinalysis">
                                            <label class="form-check-label" for="routine-urinalysis">Routine Urinalysis</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="Urine RBC Morphology" id="urine-rbc-morphology">
                                            <label class="form-check-label" for="urine-rbc-morphology">Urine RBC Morphology</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="Random Urine Protein" id="random-urine-protein">
                                            <label class="form-check-label" for="random-urine-protein">Random Urine Protein</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="Urine AFB" id="urine-afb">
                                            <label class="form-check-label" for="urine-afb">Urine AFB</label>
                                        </div>
                                    </div>
                                    <div class="col mt-auto">
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="24 hour urine total protein" id="24-hour-urine-total-protein">
                                            <label class="form-check-label" for="24-hour-urine-total-protein">24 hour urine total protein</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="24 hour creatinine clearance" id="24-hour-creatinine-clearance">
                                            <label class="form-check-label" for="24-hour-creatinine-clearance">24 hour creatinine clearance</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="Urine Albumin Creatinine Ratio" id="urine-albumin-creatinine-ratio">
                                            <label class="form-check-label" for="urine-albumin-creatinine-ratio">Urine Albumin Creatinine Ratio</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="Urine Cytology" id="urine-cytology">
                                            <label class="form-check-label" for="urine-cytology">Urine Cytology</label>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                        </div>
                    </div>

                    <div class="row px-4">
                        <span>
                            Please have this test done on/or before 
                            <input type="text" id="diagnostic-date" name="diagnostic_date" class="border border-dark">
                            at 
                            <input type="text" id="diagnostic-at" name="diagnostic_at" class="border border-dark">
                        </span>

                        <fieldset id="instruction">
                            <div class="col">
                                <span class="font-weight-bold text-uppercase d-block">Instructions:</span>
                                <div class="form-check ml-4">
                                    <input class="form-check-input" type="checkbox" value="Nonfasting" id="nonfasting" onclick="newForInstruction(this)" onchange="newInstructionChecks(this)">
                                    <label class="form-check-label" for="nonfasting">Nonfasting</label>
                                </div>
                                <div class="form-check ml-4 form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="Fasting" id="fasting-checkbox" onclick="newForInstruction(this)" onchange="newInstructionChecks(this)">
                                    <label class="form-check-label" for="fasting-checkbox">Fasting</label>
                                </div>
                                <fieldset id="fasting" disabled class="d-inline">
                                    <div class="form-check ml-4 form-check-inline">
                                        <input class="form-check-input" type="checkbox" value="6 Hours" id="6-hours" onclick="newForFasting(this)">
                                        <label class="form-check-label" for="6-hours">6 Hours</label>
                                    </div>
                                    <div class="form-check ml-4 form-check-inline">
                                        <input class="form-check-input" type="checkbox" value="8 Hours" id="8-hours" onclick="newForFasting(this)">
                                        <label class="form-check-label" for="8-hours">8 Hours</label>
                                    </div>
                                    <div class="form-check ml-4 form-check-inline">
                                        <input class="form-check-input" type="checkbox" value="10 Hours" id="10-hours" onclick="newForFasting(this)">
                                        <label class="form-check-label" for="10-hours">10 Hours</label>
                                    </div>
                                </fieldset>
                                <div class="form-check ml-4">
                                    <input class="form-check-input" type="checkbox" value="" id="instructions-others" onchange="newInstructionChecks(this)">
                                    <label class="form-check-label" for="instructions-others">Others</label>
                                    <input id="instructions-others-input" disabled class="d-block border border-dark" oninput="setNewInstructionOtherValue(this)">
                                </div>
                            </div>
                        </fieldset>
                    </div>

                    <input type="hidden" name="patient" value="<?php echo e($patient->id); ?>">
                    <input type="hidden" name="hematology" id="hematology-input" value="">
                    <input type="hidden" name="chemistry" id="chemistry-input" value="">
                    <input type="hidden" name="imaging_studies" id="imaging-studies-input" value="">
                    <input type="hidden" name="renal_function_test" id="renal-function-test-input" value="">
                    <input type="hidden" name="urine_exam" id="urine-exam-input" value="">
                    <input type="hidden" name="instruction" id="instruction-input" value="">
                    <input type="hidden" name="packages" id="packages-input" value="">

                </form>
            </div>
            <div class="modal-footer py-1">
                <button onclick="sendNewLaboratoryRequest()" class="btn btn-success btn-sm">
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

<div class="modal fade" id="edit-packages-modal" data-backdrop="static" data-keyboard="false">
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
                    <label for="package-selection" class="col-form-label">Which package do you want to edit ?</label>
                    <select id="package-selection" class="form-control form-control-sm col-lg-6 col-sm-12" onchange="showAddButton(this)">
                        <option disabled selected>Select package</option>
                        <option value="package-a">Package A</option>
                        <option value="package-b">Package B</option>
                        <option value="package-c">Package C</option>
                        <option value="package-d">Package D</option>
                        <option value="package-e">Package E</option>
                    </select>
                    <button type="button" onclick="addInputItem()" class="btn btn-sm btn-primary ml-auto" style="display: none;" id="add-package-item-btn">
                        Add Item
                    </button>
                </div>
                <span id="item-count" class="d-none">0</span>
                <div class="row" id="input-container">

                </div>
            </div>
            <div class="modal-footer py-1">
                <button onclick="applyPackage()" class="btn btn-success btn-sm">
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
</div><?php /**PATH C:\Users\PC\Desktop\project\bital_emr\resources\views/patients/laboratory-requests/create.blade.php ENDPATH**/ ?>