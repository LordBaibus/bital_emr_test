<div class="row g-2 justify-content-center px-3">
    <div class="col-4">
        <fieldset id="hematology-{{$record->id}}">
            <div class="col">
                <span class="font-weight-bold text-uppercase">Hematology</span>
                <div class="form-check ml-4">
                    <input class="form-check-input" type="checkbox" value="CBC with PC" id="cbc-with-pc-{{$record->id}}"
                    @checked(in_array('CBC with PC', $record->hematology))>
                    <label class="form-check-label" for="cbc-with-pc-{{$record->id}}">CBC with PC</label>
                </div>
                <div class="form-check ml-4">
                    <input class="form-check-input" type="checkbox" value="Peripheral Blood Smear" id="peripeheral-blood-smear-{{$record->id}}"
                    @checked(in_array('Peripheral Blood Smear', $record->hematology))>
                    <label class="form-check-label" for="peripeheral-blood-smear-{{$record->id}}">Peripheral Blood Smear</label>
                </div>
            </div>
        </fieldset>

        <fieldset id="chemistry-{{$record->id}}">
            <div class="col">
                <span class="font-weight-bold text-uppercase">Chemistry</span>
                <div class="form-check ml-4">
                    <input class="form-check-input" type="checkbox" value="BUN (Pre and Post HD)" id="bun-pre-and-post-hd-{{$record->id}}"
                    @checked(in_array('BUN (Pre and Post HD)', $record->chemistry))>
                    <label class="form-check-label" for="bun-pre-and-post-hd-{{$record->id}}">BUN (Pre and Post HD)</label>
                </div>
                <div class="form-check ml-4">
                    <input class="form-check-input" type="checkbox" value="BUN" id="bun-{{$record->id}}"
                    @checked(in_array('BUN', $record->chemistry))>
                    <label class="form-check-label" for="bun-{{$record->id}}">BUN</label>
                </div>
                <div class="form-check ml-4">
                    <input class="form-check-input" type="checkbox" value="Creatinine" id="creatinine-{{$record->id}}"
                    @checked(in_array('Creatinine', $record->chemistry))>
                    <label class="form-check-label" for="creatinine-{{$record->id}}">Creatinine</label>
                </div>
                <div class="form-check ml-4">
                    <input class="form-check-input" type="checkbox" value="Na" id="na-{{$record->id}}"
                    @checked(in_array('Na', $record->chemistry))>
                    <label class="form-check-label" for="na-{{$record->id}}">Na</label>
                </div>
                <div class="form-check ml-4">
                    <input class="form-check-input" type="checkbox" value="K" id="k-{{$record->id}}"
                    @checked(in_array('K', $record->chemistry))>
                    <label class="form-check-label" for="k-{{$record->id}}">K</label>
                </div>
                <div class="form-check ml-4">
                    <input class="form-check-input" type="checkbox" value="FBS" id="fbs-{{$record->id}}"
                    @checked(in_array('FBS', $record->chemistry))>
                    <label class="form-check-label" for="fbs-{{$record->id}}">FBS</label>
                </div>
                <div class="form-check ml-4">
                    <input class="form-check-input" type="checkbox" value="Ionized Calcium" id="ionized-calcium-{{$record->id}}"
                    @checked(in_array('Ionized Calcium', $record->chemistry))>
                    <label class="form-check-label" for="ionized-calcium-{{$record->id}}">Ionized Calcium</label>
                </div>
                <div class="form-check ml-4">
                    <input class="form-check-input" type="checkbox" value="Phosphorus" id="phosphorus-{{$record->id}}"
                    @checked(in_array('Phosphorus', $record->chemistry))>
                    <label class="form-check-label" for="phosphorus-{{$record->id}}">Phosphorus</label>
                </div>
                <div class="form-check ml-4">
                    <input class="form-check-input" type="checkbox" value="Albumin" id="albumin-{{$record->id}}"
                    @checked(in_array('Albumin', $record->chemistry))>
                    <label class="form-check-label" for="albumin-{{$record->id}}">Albumin</label>
                </div>
                <div class="form-check ml-4">
                    <input class="form-check-input" type="checkbox" value="Uric Acid" id="uric-acid-{{$record->id}}"
                    @checked(in_array('Uric Acid', $record->chemistry))>
                    <label class="form-check-label" for="uric-acid-{{$record->id}}">Uric Acid</label>
                </div>
                <div class="form-check ml-4">
                    <input class="form-check-input" type="checkbox" value="Lipid Profile" id="lipid-profile-{{$record->id}}"
                    @checked(in_array('Lipid Profile', $record->chemistry))>
                    <label class="form-check-label" for="lipid-profile-{{$record->id}}">Lipid Profile</label>
                </div>
                <div class="form-check ml-4">
                    <input class="form-check-input" type="checkbox" value="SGPT" id="sgpt-{{$record->id}}"
                    @checked(in_array('SGPT', $record->chemistry))>
                    <label class="form-check-label" for="sgpt-{{$record->id}}">SGPT</label>
                </div>
                <div class="form-check ml-4">
                    <input class="form-check-input" type="checkbox" id="chemistry-others-{{$record->id}}" onchange="updateChemistryOther({{$record->id}})"
                    @checked(array_key_exists('others', $record->chemistry)) value="{{ array_key_exists('others', $record->chemistry) ? $record->chemistry['others'] : '' }}">
                    <label class="form-check-label" for="chemistry-others-{{$record->id}}">Others, please specify</label>
                    <textarea id="chemistry-others-textarea-{{$record->id}}" rows="3" class="d-block" oninput="setUpdateChemistryOtherValue(this, {{$record->id}})"
                    {{ array_key_exists('others', $record->chemistry) ? '' : 'disabled'}} value="{{ array_key_exists('others', $record->chemistry) ? $record->chemistry['others'] : '' }}"
                        >{{ array_key_exists('others', $record->chemistry) ? $record->chemistry['others'] : '' }}</textarea>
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
                        <input class="form-check-input" type="checkbox" value="12 L ECG" id="12-l-ecg-{{$record->id}}"
                        @checked(in_array('12 L ECG', $record->imaging_studies))>
                        <label class="form-check-label" for="12-l-ecg-{{$record->id}}">12 L ECG</label>
                    </div>
                    <div class="form-check ml-4">
                        <input class="form-check-input" type="checkbox" value="KUB XRAY" id="kub-xray-{{$record->id}}"
                        @checked(in_array('KUB XRAY', $record->imaging_studies))>
                        <label class="form-check-label" for="kub-xray-{{$record->id}}">KUB XRAY</label>
                    </div>
                    <div class="form-check ml-4">
                        <input class="form-check-input" type="checkbox" value="KUB Ultrasound" id="kub-ultrasound-{{$record->id}}"
                        @checked(in_array('KUB Ultrasound', $record->imaging_studies))>
                        <label class="form-check-label" for="kub-ultrasound-{{$record->id}}">KUB Ultrasound</label>
                    </div>
                    <div class="form-check ml-4">
                        <input class="form-check-input" type="checkbox" value="Ultrasound if WAB" id="ultrasound-if-wab-{{$record->id}}"
                        @checked(in_array('Ultrasound if WAB', $record->imaging_studies))>
                        <label class="form-check-label" for="ultrasound-if-wab-{{$record->id}}">Ultrasound if WAB</label>
                    </div>
                    <div class="form-check ml-4">
                        <input class="form-check-input" type="checkbox" value="CT angiography" id="ct-angiography-{{$record->id}}"
                        @checked(in_array('CT angiography', $record->imaging_studies))>
                        <label class="form-check-label" for="ct-angiography-{{$record->id}}">CT angiography</label>
                    </div>
                    <div class="form-check ml-4">
                        <input class="form-check-input" type="checkbox" value="Renal Duplex Scan" id="renal-duplex-scan-{{$record->id}}"
                        @checked(in_array('Renal Duplex Scan', $record->imaging_studies))>
                        <label class="form-check-label" for="renal-duplex-scan-{{$record->id}}">Renal Duplex Scan</label>
                    </div>
                </div>
                
                <div class="col mt-auto">
                    <div class="form-check ml-4">
                        <input class="form-check-input" type="checkbox" value="CXR PA" id="cxr-pa-{{$record->id}}"
                        @checked(in_array('CXR PA', $record->imaging_studies))>
                        <label class="form-check-label" for="cxr-pa-{{$record->id}}">CXR PA</label>
                    </div>
                    <div class="form-check ml-4">
                        <input class="form-check-input" type="checkbox" value="CT Stonogram" id="ct-stonogram-{{$record->id}}"
                        @checked(in_array('CT Stonogram', $record->imaging_studies))>
                        <label class="form-check-label" for="ct-stonogram-{{$record->id}}">CT Stonogram</label>
                    </div>
                    <div class="form-check ml-4">
                        <input class="form-check-input" type="checkbox" value="Prostate Ultrasound" id="prostate-ultrasound-{{$record->id}}"
                        @checked(in_array('Prostate Ultrasound', $record->imaging_studies))>
                        <label class="form-check-label" for="prostate-ultrasound-{{$record->id}}">Prostate Ultrasound</label>
                    </div>
                    <div class="form-check ml-4">
                        <input class="form-check-input" type="checkbox" value="2 Dechocardiography (Plain)" id="2-dechocardiography-plain-{{$record->id}}"
                        @checked(in_array('2 Dechocardiography (Plain)', $record->imaging_studies))>
                        <label class="form-check-label" for="2-dechocardiography-plain-{{$record->id}}">2 Dechocardiography (Plain)</label>
                    </div>
                    <div class="form-check ml-4">
                        <input class="form-check-input" type="checkbox" value="2 Dechocardiography (With Doppler)" id="2-dechocardiography-with-doppler-{{$record->id}}"
                        @checked(in_array('2 Dechocardiography (With Doppler)', $record->imaging_studies))>
                        <label class="form-check-label" for="2-dechocardiography-with-doppler-{{$record->id}}">2 Dechocardiography (With Doppler)</label>
                    </div>
                    <div class="form-check ml-4">
                        <input class="form-check-input" type="checkbox" id="imaging-studies-others-{{$record->id}}" onchange="updateImagingOther({{$record->id}})"
                        @checked(array_key_exists('others', $record->imaging_studies))
                        value="{{ array_key_exists('others', $record->imaging_studies) ? $record->imaging_studies['others'] : '' }}">
                        <label class="form-check-label" for="imaging-studies-others-{{$record->id}}">Others</label>
                        <input id="imaging-studies-others-input-{{$record->id}}" oninput="setUpdateImagingStudyOtherValue(this, {{$record->id}})"
                        {{ array_key_exists('others', $record->imaging_studies) ? '' : 'disabled' }} 
                        value="{{ array_key_exists('others', $record->imaging_studies) ? $record->imaging_studies['others'] : '' }}">
                    </div>
                </div>
            </div>
        </fieldset>

        <fieldset id="renal-function-test-{{$record->id}}">
            <div class="row mb-2">
                <div class="col">
                    <span class="font-weight-bold text-uppercase">Renal Function Test</span>
                    <div class="form-check ml-4">
                        <input class="form-check-input" type="checkbox" value="Nuclear GFR Scan" id="nuclear-gfr-scan-{{$record->id}}"
                        @checked(in_array('Nuclear GFR Scan', $record->renal_function_test))>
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
                        <input class="form-check-input" type="checkbox" value="Routine Urinalysis" id="routine-urinalysis-{{$record->id}}"
                        @checked(in_array('Routine Urinalysis', $record->urine_exam))>
                        <label class="form-check-label" for="routine-urinalysis-{{$record->id}}">Routine Urinalysis</label>
                    </div>
                    <div class="form-check ml-4">
                        <input class="form-check-input" type="checkbox" value="Urine RBC Morphology" id="urine-rbc-morphology-{{$record->id}}"
                        @checked(in_array('Urine RBC Morphology', $record->urine_exam))>
                        <label class="form-check-label" for="urine-rbc-morphology-{{$record->id}}">Urine RBC Morphology</label>
                    </div>
                    <div class="form-check ml-4">
                        <input class="form-check-input" type="checkbox" value="Random Urine Protein" id="random-urine-protein-{{$record->id}}"
                        @checked(in_array('Random Urine Protein', $record->urine_exam))>
                        <label class="form-check-label" for="random-urine-protein-{{$record->id}}">Random Urine Protein</label>
                    </div>
                    <div class="form-check ml-4">
                        <input class="form-check-input" type="checkbox" value="Urine AFB" id="urine-afb-{{$record->id}}"
                        @checked(in_array('Urine AFB', $record->urine_exam))>
                        <label class="form-check-label" for="urine-afb-{{$record->id}}">Urine AFB</label>
                    </div>
                </div>
                <div class="col mt-auto">
                    <div class="form-check ml-4">
                        <input class="form-check-input" type="checkbox" value="24 hour urine total protein" id="24-hour-urine-total-protein-{{$record->id}}"
                        @checked(in_array('24 hour urine total protein', $record->urine_exam))>
                        <label class="form-check-label" for="24-hour-urine-total-protein-{{$record->id}}">24 hour urine total protein</label>
                    </div>
                    <div class="form-check ml-4">
                        <input class="form-check-input" type="checkbox" value="24 hour creatinine clearance" id="24-hour-creatinine-clearance-{{$record->id}}"
                        @checked(in_array('24 hour creatinine clearance', $record->urine_exam))>
                        <label class="form-check-label" for="24-hour-creatinine-clearance-{{$record->id}}">24 hour creatinine clearance</label>
                    </div>
                    <div class="form-check ml-4">
                        <input class="form-check-input" type="checkbox" value="Urine Albumin Creatinine Ratio" id="urine-albumin-creatinine-ratio-{{$record->id}}"
                        @checked(in_array('Urine Albumin Creatinine Ratio', $record->urine_exam))>
                        <label class="form-check-label" for="urine-albumin-creatinine-ratio-{{$record->id}}">Urine Albumin Creatinine Ratio</label>
                    </div>
                    <div class="form-check ml-4">
                        <input class="form-check-input" type="checkbox" value="Urine Cytology" id="urine-cytology-{{$record->id}}"
                        @checked(in_array('Urine Cytology', $record->urine_exam))>
                        <label class="form-check-label" for="urine-cytology-{{$record->id}}">Urine Cytology</label>
                    </div>
                </div>
            </div>
        </fieldset>
    </div>
</div>

<hr>

<div class="row">
    <fieldset id="therapeutic-{{$record->id}}">
        <span class="mx-1">Therapeutic:</span>
        <div class="form-check form-check-inline mr-1">
            <input class="form-check-input" type="checkbox" value="Oxygen" id="oxygen-{{$record->id}}" onchange="document.querySelector('#inhalation-via-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#inhalation-via-{{$record->id}}').focus(); document.querySelector('#inhalation-via-{{$record->id}}').value = '' "
            @checked(in_array('Oxygen', $record->therapeutic))>
            <label class="form-check-label" for="oxygen-{{$record->id}}">Oxygen</label>
        </div>
        <span>Inhalation via</span>
        <input type="text" id="inhalation-via-{{$record->id}}" {{ array_key_exists('inhalation', $record->therapeutic) ? '' : 'disabled' }}
        value="{{ array_key_exists('inhalation', $record->therapeutic) ? $record->therapeutic['inhalation'] : '' }}">
        <div class="form-check form-check-inline mr-1">
            <input class="form-check-input" type="checkbox" value="Nasal Cannula" id="nasal-cannula-{{$record->id}}"
            @checked(in_array('Nasal Cannula', $record->therapeutic))>
            <label class="form-check-label" for="nasal-cannula-{{$record->id}}">Nasal Cannula</label>
        </div>
        <div class="form-check form-check-inline mr-1">
            <input class="form-check-input" type="checkbox" value="" id="lpm-{{$record->id}}"  onchange="document.querySelector('#for-lpm-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#for-lpm-{{$record->id}}').focus(); document.querySelector('#for-lpm-{{$record->id}}').value = '' "
            @checked(array_key_exists('lpm', $record->therapeutic))>
        </div>
        <input type="text" id="for-lpm-{{$record->id}}" class="d-inline" style="width: 100px;"
        {{ array_key_exists('lpm', $record->therapeutic) ? '' : 'disabled' }}
        value="{{ array_key_exists('lpm', $record->therapeutic) ? $record->therapeutic['lpm'] : '' }}">
        <label class="form-check-label" for="lpm-{{$record->id}}">Lpm</label>
        <div class="row g-3 justify-content-end">
            <div class="col-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="%FiO2" id="%fi02-{{$record->id}}"
                    @checked(in_array('%FiO2', $record->therapeutic))>
                    <label class="form-check-label" for="%fi02-{{$record->id}}">%FiO2</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="Venturi Mask" id="venturi-mask-{{$record->id}}"
                    @checked(in_array('Venturi Mask', $record->therapeutic))>
                    <label class="form-check-label" for="venturi-mask-{{$record->id}}">Venturi Mask</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="others-{{$record->id}}" value="" onchange="document.querySelector('#for-others-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#for-others-{{$record->id}}').focus(); document.querySelector('#for-others-{{$record->id}}').value = '' "
                    @checked(array_key_exists('others', $record->therapeutic))
                    value="{{ array_key_exists('others', $record->therapeutic) ? $record->therapeutic['others'] : '' }}">
                    <label class="form-check-label" for="others-{{$record->id}}">Others</label>
                    <input type="text" id="for-others-{{$record->id}}" class="w-auto" 
                    {{ array_key_exists('others', $record->therapeutic) ? '' : 'disabled' }}
                    value="{{ array_key_exists('others', $record->therapeutic) ? $record->therapeutic['others'] : '' }}">
                </div>
            </div>
        </div>
    </fieldset>
</div>

<div class="row px-3">
    <div class="col-sm-12">
        <fieldset id="iv-fluid-{{$record->id}}">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="IV Fluid" id="iv-fluid-checkbox-{{$record->id}}"
                @checked(in_array('IV Fluid', $record->iv_fluid))>
                <label class="form-check-label" for="iv-fluid-checkbox-{{$record->id}}">IV Fluid :</label>
            </div>
            <div class="row g-2 justify-content-center">
                <div class="col-7 pl-5">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="PNSS 1L x" id="pnss-1l-x-{{$record->id}}" onchange="document.querySelector('#for-pnss-1l-x-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#for-pnss-1l-x-{{$record->id}}').focus(); document.querySelector('#for-pnss-1l-x-{{$record->id}}').value='' "
                        @checked(in_array('PNSS 1L x', $record->iv_fluid))>
                        <label class="form-check-label mr-1" for="pnss-1l-x-{{$record->id}}">PNSS 1L x</label>
                        <input type="text" id="for-pnss-1l-x-{{$record->id}}" class="d-inline" style="border: none; border-bottom: 1px solid black;"
                        {{ array_key_exists('for-pnss-1l', $record->iv_fluid) ? '' : 'disabled'}}
                        value="{{ array_key_exists('for-pnss-1l', $record->iv_fluid) ? $record->iv_fluid['for-pnss-1l'] : '' }}">
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="D5 0.3 NaCl x" id="d5-03-nacl-x-{{$record->id}}" onchange="document.querySelector('#for-d5-03-nacl-x-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#for-d5-03-nacl-x-{{$record->id}}').focus(); document.querySelector('#for-d5-03-nacl-x-{{$record->id}}').value='' "
                        @checked(in_array('D5 0.3 NaCl x', $record->iv_fluid))>
                        <label class="form-check-label mr-1" for="d5-03-nacl-x-{{$record->id}}">D5 0.3 NaCl x</label>
                        <input type="text" id="for-d5-03-nacl-x-{{$record->id}}" class="d-inline" style="border: none; border-bottom: 1px solid black;"
                        {{ array_key_exists('for-d5-03-nacl', $record->iv_fluid) ? '' : 'disabled'}}
                        value="{{ array_key_exists('for-d5-03-nacl', $record->iv_fluid) ? $record->iv_fluid['for-d5-03-nacl'] : '' }}">
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="D5 0.9 NaCl x" id="d5-09-nacl-x-{{$record->id}}" onchange="document.querySelector('#for-d5-09-nacl-x-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#for-d5-09-nacl-x-{{$record->id}}').focus(); document.querySelector('#for-d5-09-nacl-x-{{$record->id}}').value='' "
                        @checked(in_array('D5 0.9 NaCl x', $record->iv_fluid))>
                        <label class="form-check-label mr-1" for="d5-09-nacl-x-{{$record->id}}">D5 0.9 NaCl x</label>
                        <input type="text" id="for-d5-09-nacl-x-{{$record->id}}" class="d-inline" style="border: none; border-bottom: 1px solid black;"
                        {{ array_key_exists('for-d5-09-nacl', $record->iv_fluid) ? '' : 'disabled'}}
                        value="{{ array_key_exists('for-d5-09-nacl', $record->iv_fluid) ? $record->iv_fluid['for-d5-09-nacl'] : '' }}">
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="D5 Water 50ml x" id="d5-water-50ml-x-{{$record->id}}" onchange="document.querySelector('#for-d5-water-50ml-x-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#for-d5-water-50ml-x-{{$record->id}}').focus(); document.querySelector('#for-d5-water-50ml-x-{{$record->id}}').value='' "
                        @checked(in_array('D5 Water 50ml x', $record->iv_fluid))>
                        <label class="form-check-label mr-1" for="d5-water-50ml-x-{{$record->id}}">D5 Water 50ml x</label>
                        <input type="text" id="for-d5-water-50ml-x-{{$record->id}}" class="d-inline" style="border: none; border-bottom: 1px solid black;"
                        {{ array_key_exists('for-d5-water-50ml', $record->iv_fluid) ? '' : 'disabled'}}
                        value="{{ array_key_exists('for-d5-water-50ml', $record->iv_fluid) ? $record->iv_fluid['for-d5-water-50ml'] : '' }}">
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="D5 Water 1L x" id="d5-water-1l-x-{{$record->id}}" onchange="document.querySelector('#for-d5-water-1l-x-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#for-d5-water-1l-x-{{$record->id}}').focus(); document.querySelector('#for-d5-water-1l-x-{{$record->id}}').value='' "
                        @checked(in_array('D5 Water 1L x', $record->iv_fluid))>
                        <label class="form-check-label mr-1" for="d5-water-1l-x-{{$record->id}}">D5 Water 1L x</label>
                        <input type="text" id="for-d5-water-1l-x-{{$record->id}}" class="d-inline" style="border: none; border-bottom: 1px solid black;"
                        {{ array_key_exists('for-d5-water-1l', $record->iv_fluid) ? '' : 'disabled'}}
                        value="{{ array_key_exists('for-d5-water-1l', $record->iv_fluid) ? $record->iv_fluid['for-d5-water-1l'] : '' }}">
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="D5 NM 1L x" id="d5-nm-1l-x-{{$record->id}}" onchange="document.querySelector('#for-d5-nm-1l-x-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#for-d5-nm-1l-x-{{$record->id}}').focus(); document.querySelector('#for-d5-nm-1l-x-{{$record->id}}').value='' "
                        @checked(in_array('D5 NM 1L x', $record->iv_fluid))>
                        <label class="form-check-label mr-1" for="d5-nm-1l-x-{{$record->id}}">D5 NM 1L x</label>
                        <input type="text" id="for-d5-nm-1l-x-{{$record->id}}" class="d-inline" style="border: none; border-bottom: 1px solid black;"
                        {{ array_key_exists('for-d5-nm-1l', $record->iv_fluid) ? '' : 'disabled'}}
                        value="{{ array_key_exists('for-d5-nm-1l', $record->iv_fluid) ? $record->iv_fluid['for-d5-nm-1l'] : '' }}">
                    </div>
                </div>
                <div class="col-5">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="10 cc/hr" id="10-cc-hr-{{$record->id}}"
                        @checked(in_array('10 cc/hr', $record->iv_fluid))>
                        <label class="form-check-label" for="10-cc-hr-{{$record->id}}">10 cc/hr</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="20 cc/hr" id="20-cc-hr-{{$record->id}}"
                        @checked(in_array('20 cc/hr', $record->iv_fluid))>
                        <label class="form-check-label" for="20-cc-hr-{{$record->id}}">20 cc/hr</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="40 cc/hr" id="40-cc-hr-{{$record->id}}"
                        @checked(in_array('40 cc/hr', $record->iv_fluid))>
                        <label class="form-check-label" for="40-cc-hr-{{$record->id}}">40 cc/hr</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="60 cc/hr" id="60-cc-hr-{{$record->id}}"
                        @checked(in_array('60 cc/hr', $record->iv_fluid))>
                        <label class="form-check-label" for="60-cc-hr-{{$record->id}}">60 cc/hr</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="80 cc/hr" id="80-cc-hr-{{$record->id}}"
                        @checked(in_array('80 cc/hr', $record->iv_fluid))>
                        <label class="form-check-label" for="80-cc-hr-{{$record->id}}">80 cc/hr</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="100 cc/hr" id="100-cc-hr-{{$record->id}}"
                        @checked(in_array('100 cc/hr', $record->iv_fluid))>
                        <label class="form-check-label" for="100-cc-hr-{{$record->id}}">100 cc/hr</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="120 cc/hr" id="120-cc-hr-{{$record->id}}"
                        @checked(in_array('120 cc/hr', $record->iv_fluid))>
                        <label class="form-check-label" for="120-cc-hr-{{$record->id}}">120 cc/hr</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="150 cc/hr" id="150-cc-hr-{{$record->id}}"
                        @checked(in_array('150 cc/hr', $record->iv_fluid))>
                        <label class="form-check-label" for="150-cc-hr-{{$record->id}}">150 cc/hr</label>
                    </div>
                </div>
            </div>

            <div class="form-check mt-3">
                <input class="form-check-input" type="checkbox" value="Insert Heplock" id="insert-heplock-{{$record->id}}"
                @checked(in_array('Insert Heplock', $record->iv_fluid))>
                <label class="form-check-label" for="insert-heplock-{{$record->id}}">Insert Heplock</label>
            </div>
        </fieldset>
    </div>
</div>

<hr>