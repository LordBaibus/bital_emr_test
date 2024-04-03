<fieldset id="other-data" class="px-3">

    <div class="row">For Emergency Hemodialysis once with consent</div>
    <div class="row">Refer to</div>

    <fieldset id="doctor-referral">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="dr-steven-charo" value="Dr. Steven Charo" onclick="selectDoctorReferral(this)">
            <label class="form-check-label" for="dr-steven-charo">Dr. Steven Charo</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="dr-arnel-ayro" value="Dr. Arnel Ayro" onclick="selectDoctorReferral(this)">
            <label class="form-check-label" for="dr-arnel-ayro">Dr. Arnel Ayro</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="dr-patrick-maglaya" value="Dr. Patrick Maglaya" onclick="selectDoctorReferral(this)">
            <label class="form-check-label" for="dr-patrick-maglaya">Dr. Patrick Maglaya</label>
        </div>
    </fieldset>

    <div class="row">Emergency Dialysis Prescription</div>

    <fieldset id="emergency-dialysis-prescription">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="bicarbonate-bath" value="Bicarbonate Bath" onchange="document.querySelector('#duration').toggleAttribute('disabled'); document.querySelector('#duration').focus()">
            <label class="form-check-label" for="bicarbonate-bath">Bicarbonate Bath</label>
        </div>
        
        <div class="row">
            <span>Duration</span>
            <input class="mx-2" type="text" id="duration" disabled style="border: none; border-bottom: 1px solid black;">
            <span>Hours</span>
        </div>
    </fieldset>

    <div class="row mt-2">Anticoagulant:</div>

    <fieldset id="anticoagulant-fieldset">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="no-heparin" value="No Heparin">
            <label class="form-check-label" for="no-heparin">No Heparin</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="lmwh" value="LMWH" onchange="document.querySelector('#for-lmwh').toggleAttribute('disabled'); document.querySelector('#for-lmwh').focus()">
            <label class="form-check-label" for="lmwh">LMWH</label>
            <input class="mx-2" type="text" id="for-lmwh" disabled style="border: none; border-bottom: 1px solid black;">
            cc
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="unfractionated-heparin-dose" value="Unfractionated Heparin Dose">
            <label class="form-check-label" for="unfractionated-heparin-dose">Unfractionated Heparin Dose</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="standard-dose" value="Standard Dose: 2000 'U' then" onchange="document.querySelector('#for-standard-dose').toggleAttribute('disabled'); document.querySelector('#for-standard-dose').focus()">
            <label class="form-check-label" for="standard-dose">Standard Dose: 2000 'U' then</label>
            <input class="mx-2" type="text" id="for-standard-dose" disabled style="border: none; border-bottom: 1px solid black;">
            'U'/hr
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="tight-heparization" value="Tight Heparization: 1000 'U' then" onchange="document.querySelector('#for-tight-heparization').toggleAttribute('disabled'); document.querySelector('#for-tight-heparization').focus()">
            <label class="form-check-label" for="tight-heparization">Tight Heparization: 1000 'U' then</label>
            <input class="mx-2" type="text" id="for-tight-heparization" disabled style="border: none; border-bottom: 1px solid black;">
            'U'/hr
        </div>
    </fieldset>
    
    <div class="row mt-2">Dialyzer:</div>

    <div class="row">LowFlux Dialyzer</div>

    <fieldset id="lowflux-dialyzer-fieldset">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="f6-dialyzer" value="F6 Dialyzer">
            <label class="form-check-label" for="f6-dialyzer">F6 Dialyzer</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="f7-dialyzer" value="F7 Dialyzer">
            <label class="form-check-label" for="f7-dialyzer">F7 Dialyzer</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="f8-dialyzer" value="F8 Dialyzer">
            <label class="form-check-label" for="f8-dialyzer">F8 Dialyzer</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="lops-15" value="LOPS 15">
            <label class="form-check-label" for="lops-15">LOPS 15</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="lops-18" value="LOPS 18">
            <label class="form-check-label" for="lops-18">LOPS 18</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="lops-20" value="LOPS 20">
            <label class="form-check-label" for="lops-20">LOPS 20</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="others-low-flux" value="" onchange="document.querySelector('#for-others-low-flux').toggleAttribute('disabled'); document.querySelector('#for-others-low-flux').focus()">
            <label class="form-check-label" for="others-low-flux">Others</label>
            <input class="mx-2" type="text" id="for-others-low-flux" disabled style="border: none; border-bottom: 1px solid black;">
        </div>
    </fieldset>
    
    <div class="row mt-1">HiFlux Dialyzer</div>

    <fieldset id="hiflux-dialyzer-fieldset">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="hf80s" value="HF80s">
            <label class="form-check-label" for="hf80s">HF80s</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="hf120s" value="HF120s">
            <label class="form-check-label" for="hf120s">HF120s</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="hips-18" value="HIPS 18">
            <label class="form-check-label" for="hips-18">HIPS 18</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="hips-20" value="HIPS 20">
            <label class="form-check-label" for="hips-20">HIPS 20</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="others-hi-flux" value="" onchange="document.querySelector('#for-others-hi-flux').toggleAttribute('disabled'); document.querySelector('#for-others-hi-flux').focus()">
            <label class="form-check-label" for="others-hi-flux">Others</label>
            <input class="mx-2" type="text" id="for-others-hi-flux" disabled style="border: none; border-bottom: 1px solid black;">
        </div>
    </fieldset>

    <fieldset id="other-data-fieldset">
        <div class="form-check mt-2">
            <input class="form-check-input" type="checkbox" id="refer-to" value="Refer to" onchange="document.querySelector('#for-refer-to').toggleAttribute('disabled'); document.querySelector('#for-refer-to').focus()">
            <label class="form-check-label" for="refer-to">Refer to</label>
            <input class="mx-2" type="text" id="for-refer-to" disabled style="border: none; border-bottom: 1px solid black;">
            for evaluation & comanagement
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="inform-me-once-admitted" value="Inform me once admitted">
            <label class="form-check-label" for="inform-me-once-admitted">Inform me once admitted</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="mrod-to-do-database" value="MROD to do database">
            <label class="form-check-label" for="mrod-to-do-database">MROD to do database</label>
        </div>
    </fieldset>

</fieldset>
