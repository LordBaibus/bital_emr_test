<div class="modal fade" id="edit-laboratory-request-modal-<?php echo e($record->id); ?>" data-backdrop="static" data-keyboard="false" tabindex="-1">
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

                <form id="edit-laboratory-request-form-<?php echo e($record->id); ?>" method="POST" action="<?php echo e(route('laboratory_requests.update', $record)); ?>">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    <div class="row px-3 mb-3" id="packages-fieldset-<?php echo e($record->id); ?>">
                        <div class="col-12 d-flex">
                            <span class="font-weight-bold text-uppercase">PACKAGES</span>
                            <!-- <button type="button" class="btn btn-sm btn-success ml-auto" onclick="editUpdatePackages(<?php echo e($record->id); ?>)">-->
                            <!--    Edit Packages-->
                            <!--</button> -->
                        </div>
                        <?php $__currentLoopData = $status; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $statuses): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-12">
                            <fieldset id="package-<?php echo e($statuses->status); ?>-fieldset">
                                <div class="form-check ml-4">
                                    <!-- Value contains all names from collection $a -->
                                    <input class="form-check-input" type="checkbox" 
                                    value="<?php echo e(json_encode([$record->name])); ?>" 
                                           id="package-<?php echo e($statuses->status); ?>-<?php echo e($record->id); ?>" 
                                           <?php if($record->packages && array_key_exists('package-' . $statuses->status, $record->packages)): echo 'checked'; endif; ?>>
                                    <label class="form-check-label" for="package-<?php echo e($statuses->status); ?>-<?php echo e($record->id); ?>">
                                        Package <?php echo e(strtoupper($statuses->status)); ?> 
                                        <span id="for-package-<?php echo e($statuses->status); ?>-<?php echo e($record->id); ?>">
                                                (<?php echo e($statuses->name); ?>)
                                        </span>
                                    </label>
                                </div>
                            </fieldset>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        
                    </div>

                    <div class="row g-2 justify-content-center px-3">
                        <div class="col-4">
                            <fieldset id="hematology-<?php echo e($record->id); ?>">
                                <div class="col">
                                    <span class="font-weight-bold text-uppercase">Hematology</span>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="CBC with PC" id="cbc-with-pc-<?php echo e($record->id); ?>" <?php if(in_array('CBC with PC', $record->hematology)): echo 'checked'; endif; ?>>
                                        <label class="form-check-label" for="cbc-with-pc-<?php echo e($record->id); ?>">CBC with PC</label>
                                    </div>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="Peripheral Blood Smear" id="peripeheral-blood-smear-<?php echo e($record->id); ?>" <?php if(in_array('Peripheral Blood Smear', $record->hematology)): echo 'checked'; endif; ?>>
                                        <label class="form-check-label" for="peripeheral-blood-smear-<?php echo e($record->id); ?>">Peripheral Blood Smear</label>
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset id="chemistry-<?php echo e($record->id); ?>">
                                <div class="col">
                                    <span class="font-weight-bold text-uppercase">Chemistry</span>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="BUN (Pre and Post HD)" id="bun-pre-and-post-hd-<?php echo e($record->id); ?>" <?php if(in_array('BUN (Pre and Post HD)', $record->chemistry)): echo 'checked'; endif; ?>>
                                        <label class="form-check-label" for="bun-pre-and-post-hd-<?php echo e($record->id); ?>">BUN (Pre and Post HD)</label>
                                    </div>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="BUN" id="bun-<?php echo e($record->id); ?>" <?php if(in_array('BUN', $record->chemistry)): echo 'checked'; endif; ?>>
                                        <label class="form-check-label" for="bun-<?php echo e($record->id); ?>">BUN</label>
                                    </div>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="Creatinine" id="creatinine-<?php echo e($record->id); ?>" <?php if(in_array('Creatinine', $record->chemistry)): echo 'checked'; endif; ?>>
                                        <label class="form-check-label" for="creatinine-<?php echo e($record->id); ?>">Creatinine</label>
                                    </div>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="Na" id="na-<?php echo e($record->id); ?>" <?php if(in_array('Na', $record->chemistry)): echo 'checked'; endif; ?>>
                                        <label class="form-check-label" for="na-<?php echo e($record->id); ?>">Na</label>
                                    </div>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="K" id="k-<?php echo e($record->id); ?>" <?php if(in_array('K', $record->chemistry)): echo 'checked'; endif; ?>>
                                        <label class="form-check-label" for="k-<?php echo e($record->id); ?>">K</label>
                                    </div>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="FBS" id="fbs-<?php echo e($record->id); ?>" <?php if(in_array('FBS', $record->chemistry)): echo 'checked'; endif; ?>>
                                        <label class="form-check-label" for="fbs-<?php echo e($record->id); ?>">FBS</label>
                                    </div>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="Ionized Calcium" id="ionized-calcium-<?php echo e($record->id); ?>" <?php if(in_array('Ionized Calcium', $record->chemistry)): echo 'checked'; endif; ?>>
                                        <label class="form-check-label" for="ionized-calcium-<?php echo e($record->id); ?>">Ionized Calcium</label>
                                    </div>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="Phosphorus" id="phosphorus-<?php echo e($record->id); ?>" <?php if(in_array('Phosphorus', $record->chemistry)): echo 'checked'; endif; ?>>
                                        <label class="form-check-label" for="phosphorus-<?php echo e($record->id); ?>">Phosphorus</label>
                                    </div>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="Albumin" id="albumin-<?php echo e($record->id); ?>" <?php if(in_array('Albumin', $record->chemistry)): echo 'checked'; endif; ?>>
                                        <label class="form-check-label" for="albumin-<?php echo e($record->id); ?>">Albumin</label>
                                    </div>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="Uric Acid" id="uric-acid-<?php echo e($record->id); ?>" <?php if(in_array('Uric Acid', $record->chemistry)): echo 'checked'; endif; ?>>
                                        <label class="form-check-label" for="uric-acid-<?php echo e($record->id); ?>">Uric Acid</label>
                                    </div>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="Lipid Profile" id="lipid-profile-<?php echo e($record->id); ?>" <?php if(in_array('Lipid Profile', $record->chemistry)): echo 'checked'; endif; ?>>
                                        <label class="form-check-label" for="lipid-profile-<?php echo e($record->id); ?>">Lipid Profile</label>
                                    </div>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="SGPT" id="sgpt-<?php echo e($record->id); ?>" <?php if(in_array('SGPT', $record->chemistry)): echo 'checked'; endif; ?>>
                                        <label class="form-check-label" for="sgpt-<?php echo e($record->id); ?>">SGPT</label>
                                    </div>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="checkbox" value="<?php echo e(array_key_exists('others', $record->chemistry) ? $record->chemistry['others'] : ''); ?>" id="chemistry-others-<?php echo e($record->id); ?>" onchange="updateChemistryOther(<?php echo e($record->id); ?>)" <?php if(array_key_exists('others', $record->chemistry)): echo 'checked'; endif; ?>>
                                        <label class="form-check-label" for="chemistry-others-<?php echo e($record->id); ?>">Others, please specify</label>
                                        <textarea id="chemistry-others-textarea-<?php echo e($record->id); ?>" rows="3" class="d-block border border-dark" <?php echo e(array_key_exists('others', $record->chemistry) ? '' : 'disabled'); ?> oninput="setUpdateChemistryOtherValue(this, <?php echo e($record->id); ?>)"><?php echo e(array_key_exists('others', $record->chemistry) ? $record->chemistry['others'] : ''); ?></textarea>
                                    </div>
                                </div>
                            </fieldset>
                        </div>

                        <div class="col-8">
                            <fieldset id="imaging-studies-<?php echo e($record->id); ?>">
                                <div class="row g-2 justify-content-center mb-2">
                                    <div class="col">
                                        <span class="font-weight-bold text-uppercase">Imaging Studies</span>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="12 L ECG" id="12-l-ecg-<?php echo e($record->id); ?>" <?php if(in_array('12 L ECG', $record->imaging_studies)): echo 'checked'; endif; ?>>
                                            <label class="form-check-label" for="12-l-ecg-<?php echo e($record->id); ?>">12 L ECG</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="KUB XRAY" id="kub-xray-<?php echo e($record->id); ?>" <?php if(in_array('KUB XRAY', $record->imaging_studies)): echo 'checked'; endif; ?>>
                                            <label class="form-check-label" for="kub-xray-<?php echo e($record->id); ?>">KUB XRAY</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="KUB Ultrasound" id="kub-ultrasound-<?php echo e($record->id); ?>" <?php if(in_array('KUB Ultrasound', $record->imaging_studies)): echo 'checked'; endif; ?>>
                                            <label class="form-check-label" for="kub-ultrasound-<?php echo e($record->id); ?>">KUB Ultrasound</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="Ultrasound if WAB" id="ultrasound-if-wab-<?php echo e($record->id); ?>" <?php if(in_array('Ultrasound if WAB', $record->imaging_studies)): echo 'checked'; endif; ?>>
                                            <label class="form-check-label" for="ultrasound-if-wab-<?php echo e($record->id); ?>">Ultrasound if WAB</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="CT angiography" id="ct-angiography-<?php echo e($record->id); ?>" <?php if(in_array('CT angiography', $record->imaging_studies)): echo 'checked'; endif; ?>>
                                            <label class="form-check-label" for="ct-angiography-<?php echo e($record->id); ?>">CT angiography</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="Renal Duplex Scan" id="renal-duplex-scan-<?php echo e($record->id); ?>" <?php if(in_array('Renal Duplex Scan', $record->imaging_studies)): echo 'checked'; endif; ?>>
                                            <label class="form-check-label" for="renal-duplex-scan-<?php echo e($record->id); ?>">Renal Duplex Scan</label>
                                        </div>
                                    </div>
                                    
                                    <div class="col mt-auto">
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="CXR PA" id="cxr-pa-<?php echo e($record->id); ?>" <?php if(in_array('CXR PA', $record->imaging_studies)): echo 'checked'; endif; ?>>
                                            <label class="form-check-label" for="cxr-pa-<?php echo e($record->id); ?>">CXR PA</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="CT Stonogram" id="ct-stonogram-<?php echo e($record->id); ?>" <?php if(in_array('CT Stonogram', $record->imaging_studies)): echo 'checked'; endif; ?>>
                                            <label class="form-check-label" for="ct-stonogram-<?php echo e($record->id); ?>">CT Stonogram</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="Prostate Ultrasound" id="prostate-ultrasound-<?php echo e($record->id); ?>" <?php if(in_array('Prostate Ultrasound', $record->imaging_studies)): echo 'checked'; endif; ?>>
                                            <label class="form-check-label" for="prostate-ultrasound-<?php echo e($record->id); ?>">Prostate Ultrasound</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="2 Dechocardiography (Plain)" id="2-dechocardiography-plain-<?php echo e($record->id); ?>" <?php if(in_array('2 Dechocardiography (Plain)', $record->imaging_studies)): echo 'checked'; endif; ?>>
                                            <label class="form-check-label" for="2-dechocardiography-plain-<?php echo e($record->id); ?>">2 Dechocardiography (Plain)</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="2 Dechocardiography (With Doppler)" id="2-dechocardiography-with-doppler-<?php echo e($record->id); ?>" <?php if(in_array('2 Dechocardiography (With Doppler)', $record->imaging_studies)): echo 'checked'; endif; ?>>
                                            <label class="form-check-label" for="2-dechocardiography-with-doppler-<?php echo e($record->id); ?>">2 Dechocardiography (With Doppler)</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="<?php echo e(array_key_exists('others', $record->imaging_studies) ? $record->imaging_studies['others'] : ''); ?>" id="imaging-studies-others-<?php echo e($record->id); ?>" onchange="updateImagingOther(<?php echo e($record->id); ?>)" <?php if(array_key_exists('others', $record->imaging_studies)): echo 'checked'; endif; ?>>
                                            <label class="form-check-label" for="imaging-studies-others-<?php echo e($record->id); ?>">Others</label>
                                            <input id="imaging-studies-others-input-<?php echo e($record->id); ?>" class="border border-dark" <?php echo e(array_key_exists('others', $record->imaging_studies) ? '' : 'disabled'); ?> oninput="setUpdateImagingStudyOtherValue(this, <?php echo e($record->id); ?>)" value="<?php echo e(array_key_exists('others', $record->imaging_studies) ? $record->imaging_studies['others'] : ''); ?>">
                                        </div>
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset id="renal-function-test-<?php echo e($record->id); ?>">
                                <div class="row mb-2">
                                    <div class="col">
                                        <span class="font-weight-bold text-uppercase">Renal Function Test</span>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="Nuclear GFR Scan" id="nuclear-gfr-scan-<?php echo e($record->id); ?>" <?php if(in_array('Nuclear GFR Scan', $record->renal_function_test)): echo 'checked'; endif; ?>>
                                            <label class="form-check-label" for="nuclear-gfr-scan-<?php echo e($record->id); ?>">Nuclear GFR Scan</label>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset id="urine-exam-<?php echo e($record->id); ?>">
                                <div class="row g-2 justify-content-center">
                                    <div class="col">
                                        <span class="font-weight-bold text-uppercase">Urine Exam</span>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="Routine Urinalysis" id="routine-urinalysis-<?php echo e($record->id); ?>" <?php if(in_array('Routine Urinalysis', $record->urine_exam)): echo 'checked'; endif; ?>>
                                            <label class="form-check-label" for="routine-urinalysis-<?php echo e($record->id); ?>">Routine Urinalysis</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="Urine RBC Morphology" id="urine-rbc-morphology-<?php echo e($record->id); ?>" <?php if(in_array('Urine RBC Morphology', $record->urine_exam)): echo 'checked'; endif; ?>>
                                            <label class="form-check-label" for="urine-rbc-morphology-<?php echo e($record->id); ?>">Urine RBC Morphology</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="Random Urine Protein" id="random-urine-protein-<?php echo e($record->id); ?>" <?php if(in_array('Random Urine Protein', $record->urine_exam)): echo 'checked'; endif; ?>>
                                            <label class="form-check-label" for="random-urine-protein-<?php echo e($record->id); ?>">Random Urine Protein</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="Urine AFB" id="urine-afb-<?php echo e($record->id); ?>" <?php if(in_array('Urine AFB', $record->urine_exam)): echo 'checked'; endif; ?>>
                                            <label class="form-check-label" for="urine-afb-<?php echo e($record->id); ?>">Urine AFB</label>
                                        </div>
                                    </div>
                                    <div class="col mt-auto">
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="24 hour urine total protein" id="24-hour-urine-total-protein-<?php echo e($record->id); ?>" <?php if(in_array('24 hour urine total protein', $record->urine_exam)): echo 'checked'; endif; ?>>
                                            <label class="form-check-label" for="24-hour-urine-total-protein-<?php echo e($record->id); ?>">24 hour urine total protein</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="24 hour creatinine clearance" id="24-hour-creatinine-clearance-<?php echo e($record->id); ?>" <?php if(in_array('24 hour creatinine clearance', $record->urine_exam)): echo 'checked'; endif; ?>>
                                            <label class="form-check-label" for="24-hour-creatinine-clearance-<?php echo e($record->id); ?>">24 hour creatinine clearance</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="Urine Albumin Creatinine Ratio" id="urine-albumin-creatinine-ratio-<?php echo e($record->id); ?>" <?php if(in_array('Urine Albumin Creatinine Ratio', $record->urine_exam)): echo 'checked'; endif; ?>>
                                            <label class="form-check-label" for="urine-albumin-creatinine-ratio-<?php echo e($record->id); ?>">Urine Albumin Creatinine Ratio</label>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="checkbox" value="Urine Cytology" id="urine-cytology-<?php echo e($record->id); ?>" <?php if(in_array('Urine Cytology', $record->urine_exam)): echo 'checked'; endif; ?>>
                                            <label class="form-check-label" for="urine-cytology-<?php echo e($record->id); ?>">Urine Cytology</label>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                        </div>
                    </div>

                    <div class="row px-4">
                        <span>
                            Please have this test done on/or before 
                            <input type="text" class="border border-dark" id="diagnostic-date-<?php echo e($record->id); ?>" name="diagnostic_date" value="<?php echo e($record->diagnostic_date); ?>">
                            at 
                            <input type="text" class="border border-dark" id="diagnostic-at-<?php echo e($record->id); ?>" name="diagnostic_at" value="<?php echo e($record->diagnostic_at); ?>">
                        </span>

                        <fieldset id="instruction-<?php echo e($record->id); ?>">
                            <div class="col">
                                <span class="font-weight-bold text-uppercase d-block">Instructions:</span>
                                <div class="form-check ml-4">
                                    <input class="form-check-input" type="checkbox" value="Nonfasting" id="nonfasting-<?php echo e($record->id); ?>" <?php if(str_contains($record->instruction, 'Nonfasting')): echo 'checked'; endif; ?> onclick="updateForInstruction(this, <?php echo e($record->id); ?>)" onchange="updateInstructionChecks(this, <?php echo e($record->id); ?>)">
                                    <label class="form-check-label" for="nonfasting-<?php echo e($record->id); ?>">Nonfasting</label>
                                </div>
                                <div class="form-check ml-4 form-check-inline">
                                    <input class="form-check-input" type="checkbox" value="Fasting" id="fasting-checkbox-<?php echo e($record->id); ?>" <?php if(str_contains($record->instruction, 'Fasting')): echo 'checked'; endif; ?> onclick="updateForInstruction(this, <?php echo e($record->id); ?>)" onchange="updateInstructionChecks(this, <?php echo e($record->id); ?>)">
                                    <label class="form-check-label" for="fasting-checkbox-<?php echo e($record->id); ?>">Fasting</label>
                                </div>
                                <fieldset id="fasting-<?php echo e($record->id); ?>" <?php echo e(str_contains($record->instruction, 'Fasting') ? '' : 'disabled'); ?> class="d-inline">
                                    <div class="form-check ml-4 form-check-inline">
                                        <input class="form-check-input" type="checkbox" value="6 Hours" id="6-hours-<?php echo e($record->id); ?>" <?php if(str_contains($record->instruction, '6 hours')): echo 'checked'; endif; ?> onclick="updateForFasting(this, <?php echo e($record->id); ?>)">
                                        <label class="form-check-label" for="6-hours-<?php echo e($record->id); ?>">6 Hours</label>
                                    </div>
                                    <div class="form-check ml-4 form-check-inline">
                                        <input class="form-check-input" type="checkbox" value="8 Hours" id="8-hours-<?php echo e($record->id); ?>" <?php if(str_contains($record->instruction, '8 Hours')): echo 'checked'; endif; ?> onclick="updateForFasting(this, <?php echo e($record->id); ?>)">
                                        <label class="form-check-label" for="8-hours-<?php echo e($record->id); ?>">8 Hours</label>
                                    </div>
                                    <div class="form-check ml-4 form-check-inline">
                                        <input class="form-check-input" type="checkbox" value="10 Hours" id="10-hours-<?php echo e($record->id); ?>" <?php if(str_contains($record->instruction, '10 Hours')): echo 'checked'; endif; ?> onclick="updateForFasting(this, <?php echo e($record->id); ?>)">
                                        <label class="form-check-label" for="10-hours-<?php echo e($record->id); ?>">10 Hours</label>
                                    </div>
                                </fieldset>
                                <div class="form-check ml-4">
                                    <input class="form-check-input" type="checkbox" value=""
                                     
                                   onchange="updateInstructionChecks(this, <?php echo e($record->id); ?>)">
                                    <label class="form-check-label" for="instructions-others-<?php echo e($record->id); ?>">Others</label>
                                    <input id="instructions-others-input-<?php echo e($record->id); ?>" 
                                       
                                        class="d-block border border-dark" oninput="setUpdateInstructionOtherValue(this, <?php echo e($record->id); ?>)" 
                                        value="<?php echo e(str_contains($record->instruction, '') ? '' : (str_contains($record->instruction, '') ? '' : $record->instruction)); ?>">
                                </div>
                            </div>
                        </fieldset>
                    </div>

                    <input type="hidden" name="patient" value="<?php echo e($patient->id); ?>">
                    <input type="hidden" name="hematology" id="hematology-input-<?php echo e($record->id); ?>" value="">
                    <input type="hidden" name="chemistry" id="chemistry-input-<?php echo e($record->id); ?>" value="">
                    <input type="hidden" name="imaging_studies" id="imaging-studies-input-<?php echo e($record->id); ?>" value="">
                    <input type="hidden" name="renal_function_test" id="renal-function-test-input-<?php echo e($record->id); ?>" value="">
                    <input type="hidden" name="urine_exam" id="urine-exam-input-<?php echo e($record->id); ?>" value="">
                    <input type="hidden" name="instruction" id="instruction-input-<?php echo e($record->id); ?>" value="">
                    <input type="hidden" name="packages" id="packages-input-<?php echo e($record->id); ?>" value="">

                </form>
            </div>
            <div class="modal-footer py-1">
                <button onclick="sendUpdateLaboratoryRequest(<?php echo e($record->id); ?>)" class="btn btn-success btn-sm">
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


<div class="modal fade" id="edit-packages-modal-<?php echo e($record->id); ?>" data-backdrop="static" data-keyboard="false">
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
                    <label for="package-selection-<?php echo e($record->id); ?>" class="col-form-label">Which package do you want to edit ?</label>
                    <select id="package-selection-<?php echo e($record->id); ?>" class="form-control form-control-sm col-lg-6 col-sm-12" onchange="showUpdateAddButton(this, <?php echo e($record->id); ?>)">
                        <option disabled selected>Select package</option>
                        <option value="package-a">Package A</option>
                        <option value="package-b">Package B</option>
                        <option value="package-c">Package C</option>
                        <option value="package-d">Package D</option>
                        <option value="package-e">Package E</option>
                    </select>
                    <button type="button" onclick="addUpdateInputItem(<?php echo e($record->id); ?>)" class="btn btn-sm btn-primary ml-auto" style="display: none;" id="add-package-item-btn-<?php echo e($record->id); ?>">
                        Add Item
                    </button>
                </div>
                <span id="item-count-<?php echo e($record->id); ?>" class="d-none">0</span>
                <div class="row" id="input-container-<?php echo e($record->id); ?>">

                </div>
            </div>
            <div class="modal-footer py-1">
                <button onclick="applyUpdatePackage(<?php echo e($record->id); ?>)" class="btn btn-success btn-sm">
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
</div><?php /**PATH C:\Users\PC\Desktop\project\bital_emr\resources\views/patients/laboratory-requests/edit.blade.php ENDPATH**/ ?>