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
                    <textarea id="chemistry-others-textarea" rows="3" class="d-block" disabled oninput="setNewChemistryOtherValue(this)"></textarea>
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
                        <input id="imaging-studies-others-input" disabled oninput="setNewImagingStudyOtherValue(this)">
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

<hr>

<div class="row">
    <fieldset id="therapeutic">
        <span class="mx-1">Therapeutic:</span>
        <div class="form-check form-check-inline mr-1">
            <input class="form-check-input" type="checkbox" value="Oxygen" id="oxygen" onchange="document.querySelector('#inhalation-via').toggleAttribute('disabled'); document.querySelector('#inhalation-via').focus(); document.querySelector('#inhalation-via').value = '' ">
            <label class="form-check-label" for="oxygen">Oxygen</label>
        </div>
        <span>Inhalation via</span>
        <input type="text" id="inhalation-via" disabled>
        <div class="form-check form-check-inline mr-1">
            <input class="form-check-input" type="checkbox" value="Nasal Cannula" id="nasal-cannula">
            <label class="form-check-label" for="nasal-cannula">Nasal Cannula</label>
        </div>
        <div class="form-check form-check-inline mr-1">
            <input class="form-check-input" type="checkbox" value="" id="lpm"  onchange="document.querySelector('#for-lpm').toggleAttribute('disabled'); document.querySelector('#for-lpm').focus(); document.querySelector('#for-lpm').value = '' ">
        </div>
        <input type="text" id="for-lpm" disabled class="d-inline" style="width: 100px;">
        <label class="form-check-label" for="lpm">Lpm</label>
        <div class="row g-3 justify-content-end">
            <div class="col-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="%FiO2" id="%fi02">
                    <label class="form-check-label" for="%fi02">%FiO2</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="Venturi Mask" id="venturi-mask">
                    <label class="form-check-label" for="venturi-mask">Venturi Mask</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="" id="others" onchange="document.querySelector('#for-others').toggleAttribute('disabled'); document.querySelector('#for-others').focus(); document.querySelector('#for-others').value = '' ">
                    <label class="form-check-label" for="others">Others</label>
                    <input type="text" id="for-others" disabled class="w-auto">
                </div>
            </div>
        </div>
    </fieldset>
</div>

<div class="row px-3">
    <div class="col-sm-12">
        <fieldset id="iv-fluid">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="IV Fluid" id="iv-fluid-checkbox">
                <label class="form-check-label" for="iv-fluid-checkbox">IV Fluid :</label>
            </div>
            <div class="row g-2 justify-content-center">
                <div class="col-7 pl-5">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="PNSS 1L x" id="pnss-1l-x" onchange="document.querySelector('#for-pnss-1l-x').toggleAttribute('disabled'); document.querySelector('#for-pnss-1l-x').focus(); document.querySelector('#for-pnss-1l-x').value='' ">
                        <label class="form-check-label mr-1" for="pnss-1l-x">PNSS 1L x</label>
                        <input type="text" id="for-pnss-1l-x" class="d-inline" style="border: none; border-bottom: 1px solid black;" disabled>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="D5 0.3 NaCl x" id="d5-03-nacl-x" onchange="document.querySelector('#for-d5-03-nacl-x').toggleAttribute('disabled'); document.querySelector('#for-d5-03-nacl-x').focus(); document.querySelector('#for-d5-03-nacl-x').value='' ">
                        <label class="form-check-label mr-1" for="d5-03-nacl-x">D5 0.3 NaCl x</label>
                        <input type="text" id="for-d5-03-nacl-x" class="d-inline" style="border: none; border-bottom: 1px solid black;" disabled>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="D5 0.9 NaCl x" id="d5-09-nacl-x" onchange="document.querySelector('#for-d5-09-nacl-x').toggleAttribute('disabled'); document.querySelector('#for-d5-09-nacl-x').focus(); document.querySelector('#for-d5-09-nacl-x').value='' ">
                        <label class="form-check-label mr-1" for="d5-09-nacl-x">D5 0.9 NaCl x</label>
                        <input type="text" id="for-d5-09-nacl-x" class="d-inline" style="border: none; border-bottom: 1px solid black;" disabled>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="D5 Water 50ml x" id="d5-water-50ml-x" onchange="document.querySelector('#for-d5-water-50ml-x').toggleAttribute('disabled'); document.querySelector('#for-d5-water-50ml-x').focus(); document.querySelector('#for-d5-water-50ml-x').value='' ">
                        <label class="form-check-label mr-1" for="d5-water-50ml-x">D5 Water 50ml x</label>
                        <input type="text" id="for-d5-water-50ml-x" class="d-inline" style="border: none; border-bottom: 1px solid black;" disabled>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="D5 Water 1L x" id="d5-water-1l-x" onchange="document.querySelector('#for-d5-water-1l-x').toggleAttribute('disabled'); document.querySelector('#for-d5-water-1l-x').focus(); document.querySelector('#for-d5-water-1l-x').value='' ">
                        <label class="form-check-label mr-1" for="d5-water-1l-x">D5 Water 1L x</label>
                        <input type="text" id="for-d5-water-1l-x" class="d-inline" style="border: none; border-bottom: 1px solid black;" disabled>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="D5 NM 1L x" id="d5-nm-1l-x" onchange="document.querySelector('#for-d5-nm-1l-x').toggleAttribute('disabled'); document.querySelector('#for-d5-nm-1l-x').focus(); document.querySelector('#for-d5-nm-1l-x').value='' ">
                        <label class="form-check-label mr-1" for="d5-nm-1l-x">D5 NM 1L x</label>
                        <input type="text" id="for-d5-nm-1l-x" class="d-inline" style="border: none; border-bottom: 1px solid black;" disabled>
                    </div>
                </div>
                <div class="col-5">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="10 cc/hr" id="10-cc-hr">
                        <label class="form-check-label" for="10-cc-hr">10 cc/hr</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="20 cc/hr" id="20-cc-hr">
                        <label class="form-check-label" for="20-cc-hr">20 cc/hr</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="40 cc/hr" id="40-cc-hr">
                        <label class="form-check-label" for="40-cc-hr">40 cc/hr</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="60 cc/hr" id="60-cc-hr">
                        <label class="form-check-label" for="60-cc-hr">60 cc/hr</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="80 cc/hr" id="80-cc-hr">
                        <label class="form-check-label" for="80-cc-hr">80 cc/hr</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="100 cc/hr" id="100-cc-hr">
                        <label class="form-check-label" for="100-cc-hr">100 cc/hr</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="120 cc/hr" id="120-cc-hr">
                        <label class="form-check-label" for="120-cc-hr">120 cc/hr</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="150 cc/hr" id="150-cc-hr">
                        <label class="form-check-label" for="150-cc-hr">150 cc/hr</label>
                    </div>
                </div>
            </div>

            <div class="form-check mt-3">
                <input class="form-check-input" type="checkbox" value="Insert Heplock" id="insert-heplock">
                <label class="form-check-label" for="insert-heplock">Insert Heplock</label>
            </div>
        </fieldset>
    </div>
</div>

<hr>