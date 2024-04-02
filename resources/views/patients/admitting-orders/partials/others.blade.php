<fieldset id="other-data" class="px-3">

    <div class="row">For Emergency Hemodialysis once with consent</div>
    <div class="row">Refer to</div>

    <div class="form-check">
        <input class="form-check-input" type="checkbox" id="dr-steven-charo" value="Dr. Steven Charo">
        <label class="form-check-label" for="dr-steven-charo">Dr. Steven Charo</label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="checkbox" id="dr-arnel-ayro" value="Dr. Arnel Ayro">
        <label class="form-check-label" for="dr-arnel-ayro">Dr. Arnel Ayro</label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="checkbox" id="dr-patrick-maglaya" value="Dr. Patrick Maglaya">
        <label class="form-check-label" for="dr-patrick-maglaya">Dr. Patrick Maglaya</label>
    </div>

    <div class="row">Emergency Dialysis Prescription</div>

    <div class="form-check">
        <input class="form-check-input" type="checkbox" id="bicarbonate-bath" value="Bicarbonate Bath">
        <label class="form-check-label" for="bicarbonate-bath">Bicarbonate Bath</label>
    </div>
    
    <div class="row">
        <span>Duration</span>
        <input class="mx-2" type="text" id="duration" disabled style="border: none; border-bottom: 1px solid black;">
        <span>Hours</span>
    </div>

    <div class="row mt-3">Anticoagulant:</div>

    <div class="form-check">
        <input class="form-check-input" type="checkbox" id="lmwh" value="LMWH">
        <label class="form-check-label" for="lmwh">LMWH</label>
    </div>

</fieldset>


<hr>

<fieldset id="other_data_inputs">
    <div class="row px-3">

        <span class="px-0">For Emergency Hemodialysis once with consent</span>
        <span class="px-0">Refer to</span>

        <span class="form-check labrequest">
            <input class="form-check-input" type="checkbox" value="Dr. Steven Charo" id="dr_steven_charo" name="refer_to" onclick="referTo(this)">
            <label class="form-check-label" for="dr_steven_charo">Dr. Steven Charo</label>
        </span>

        <span class="form-check labrequest">
            <input class="form-check-input" type="checkbox" value="Dr. Arnel Ayro" id="dr_arnel_ayro" name="refer_to" onclick="referTo(this)">
            <label class="form-check-label" for="dr_arnel_ayro">Dr. Arnel Ayro</label>
        </span>

        <span class="form-check labrequest">
            <input class="form-check-input" type="checkbox" value="Dr. Patrick Maglaya" id="dr_patrick_maglaya" name="refer_to" onclick="referTo(this)">
            <label class="form-check-label" for="dr_patrick_maglaya">Dr. Patrick Maglaya</label>
        </span>

        <span class="px-0 mt-3">Emergency Dialysis Prescription</span>

        <span class="form-check labrequest">
            <input class="form-check-input" type="checkbox" value="Bicarbonate Bath" id="bicarbonate_bath" onchange="document.querySelector('#bicarbonate_bath_duration').toggleAttribute('disabled'); document.querySelector('#bicarbonate_bath_duration').value = ''">
            <label class="form-check-label" for="bicarbonate_bath">Bicarbonate Bath</label>
        </span>

        <span class="px-0">
            Duration: 
            <input id="bicarbonate_bath_duration" type="text" name="bicarbonate_bath_duration" class="underlinedInput" style="border: none; border-bottom: 1px solid black; margin-left: 5px;" disabled> 
            Hours
        </span>

        <span class="px-0 mt-3">Anticoagulant :</span>

        <span class="form-check labrequest">
            <input class="form-check-input" type="checkbox" value="No Heparin" id="no_heparin" name="anticoagulant" onclick="anticoagulant(this)">
            <label class="form-check-label" for="no_heparin">No Heparin</label>
        </span>

        <span class="form-check labrequest">
            <input class="form-check-input" type="checkbox" value="LMWH" id="lmwh" name="anticoagulant" onclick="anticoagulant(this)" onchange="document.querySelector('#lmwh_count').toggleAttribute('disabled'); document.querySelector('#lmwh_count').value = ''">
            <label class="form-check-label" for="lmwh">LMWH</label>
            <input id="lmwh_count" type="text" name="anticoagulant_count" class="underlinedInput" style="border: none; border-bottom: 1px solid black; margin-left: 5px;" disabled> 
            cc
        </span>

        <span class="form-check labrequest">
            <input class="form-check-input" type="checkbox" value="Unfractionated Heparin Dose" id="unfractioned_heparin" name="anticoagulant" onclick="anticoagulant(this)">
            <label class="form-check-label" for="unfractioned_heparin">Unfractionated Heparin Dose</label>
        </span>

        <span class="form-check labrequest">
            <input class="form-check-input" type="checkbox" value="Standard Dose: 2000 'U' then " id="standard_dose" name="anticoagulant" onclick="anticoagulant(this)" onchange="document.querySelector('#standard_dose_count').toggleAttribute('disabled'); document.querySelector('#standard_dose_count').value = ''">
            <label class="form-check-label" for="standard_dose">Standard Dose: 2000 'U' then </label>
            <input id="standard_dose_count" name="anticoagulant_count" type="text" class="underlinedInput" style="border: none; border-bottom: 1px solid black; margin-left: 5px;" disabled> 
            'U'/hr
        </span>

        <span class="form-check labrequest">
            <input class="form-check-input" type="checkbox" value="Tight Heparization: 1000 'U' then " id="tight_heparization" name="anticoagulant" onclick="anticoagulant(this)" onchange="document.querySelector('#tight_heparization_count').toggleAttribute('disabled'); document.querySelector('#tight_heparization_count').value = ''">
            <label class="form-check-label" for="tight_heparization">Tight Heparization: 1000 'U' then </label>
            <input id="tight_heparization_count" name="anticoagulant_count" type="text" class="underlinedInput" style="border: none; border-bottom: 1px solid black; margin-left: 5px;" disabled> 
            'U'/hr
        </span>

        <span class="px-0 mt-3">Dialyzer : Low Flux Dialyzer</span>

        <span class="form-check labrequest">
            <input class="form-check-input" type="checkbox" value="F6 dialyzer" id="f6_dialyzer" name="low_flux_dialyzer" onclick="forLowDialyzer(this)">
            <label class="form-check-label" for="f6_dialyzer">F6 dialyzer</label>
        </span>

        <span class="form-check labrequest">
            <input class="form-check-input" type="checkbox" value="F7 dialyzer" id="f7_dialyzer" name="low_flux_dialyzer" onclick="forLowDialyzer(this)">
            <label class="form-check-label" for="f7_dialyzer">F7 dialyzer</label>
        </span>

        <span class="form-check labrequest">
            <input class="form-check-input" type="checkbox" value="F8 dialyzer" id="f8_dialyzer" name="low_flux_dialyzer" onclick="forLowDialyzer(this)">
            <label class="form-check-label" for="f8_dialyzer">F8 dialyzer</label>
        </span>

        <span class="form-check labrequest">
            <input class="form-check-input" type="checkbox" value="LOPS 15" id="lops_15" name="low_flux_dialyzer" onclick="forLowDialyzer(this)">
            <label class="form-check-label" for="lops_15">LOPS 15</label>
        </span>

        <span class="form-check labrequest">
            <input class="form-check-input" type="checkbox" value="LOPS 18" id="lops_18" name="low_flux_dialyzer" onclick="forLowDialyzer(this)">
            <label class="form-check-label" for="lops_18">LOPS 18</label>
        </span>

        <span class="form-check labrequest">
            <input class="form-check-input" type="checkbox" value="LOPS 18" id="lops_20" name="low_flux_dialyzer" onclick="forLowDialyzer(this)">
            <label class="form-check-label" for="lops_20">LOPS 20</label>
        </span>

        <span class="form-check labrequest">
            <input class="form-check-input" type="checkbox" id="for_low_flux" name="low_flux_dialyzer" onclick="forLowDialyzer(this)" onchange="document.querySelector('#for_low_flux_dialyzer').toggleAttribute('disabled'); document.querySelector('#for_low_flux_dialyzer').value = ''">
            <label class="form-check-label" for="for_low_flux">Others </label>
            <input id="for_low_flux_dialyzer" name="for_low_flux_dialyzer" type="text" class="underlinedInput" style="border: none; border-bottom: 1px solid black; margin-left: 5px;" disabled>
        </span>

        <span class="px-0 mt-3">Hiflux Dialyzer</span>

        <span class="form-check labrequest">
            <input class="form-check-input" type="checkbox" value="HF80s" id="hf80s" name="hiflux_dialyzer" onclick="forHifluxDialyzer(this)">
            <label class="form-check-label" for="hf80s">HF80s</label>
        </span>

        <span class="form-check labrequest">
            <input class="form-check-input" type="checkbox" value="HF120s" id="hf120s" name="hiflux_dialyzer" onclick="forHifluxDialyzer(this)">
            <label class="form-check-label" for="hf120s">HF120s</label>
        </span>

        <span class="form-check labrequest">
            <input class="form-check-input" type="checkbox" value="HIPS 18" id="hips18" name="hiflux_dialyzer" onclick="forHifluxDialyzer(this)">
            <label class="form-check-label" for="hips18">HIPS 18</label>
        </span>

        <span class="form-check labrequest">
            <input class="form-check-input" type="checkbox" value="HIPS 20" id="hips20" name="hiflux_dialyzer" onclick="forHifluxDialyzer(this)">
            <label class="form-check-label" for="hips20">HIPS 20</label>
        </span>

        <span class="form-check labrequest">
            <input class="form-check-input" type="checkbox" id="for_hiflux" name="hiflux_dialyzer" onclick="forHifluxDialyzer(this)" onchange="document.querySelector('#for_hiflux_dialyzer').toggleAttribute('disabled'); document.querySelector('#for_hiflux_dialyzer').value = ''">
            <label class="form-check-label" for="for_hiflux">Others </label>
            <input id="for_hiflux_dialyzer" name="for_hiflux_dialyzer" type="text" class="underlinedInput" style="border: none; border-bottom: 1px solid black; margin-left: 5px;" disabled>
        </span>
        
        <span class="form-check labrequest mt-3">
            <input class="form-check-input" type="checkbox" id="refer_to_management" name="refer_to_management" onchange="document.querySelector('#evaluation_and_comanagement').toggleAttribute('disabled'); document.querySelector('#evaluation_and_comanagement').value = ''">
            <label class="form-check-label" for="refer_to_management">Refer to </label>
            <input id="evaluation_and_comanagement" type="text" name="evaluation_and_comanagement" class="underlinedInput" style="border: none; border-bottom: 1px solid black; margin-left: 5px;" disabled>
            for evaluation and co-management
        </span>

        <span class="form-check labrequest">
            <input class="form-check-input" type="checkbox" value="Inform me once admitted" id="inform" name="inform">
            <label class="form-check-label" for="inform">Inform me once admitted</label>
        </span>

        <span class="form-check labrequest">
            <input class="form-check-input" type="checkbox" value="MROD to do database" id="mrod_to_do_database" name="mrod_to_do_database">
            <label class="form-check-label" for="mrod_to_do_database">MROD to do database</label>
        </span>

    </div>
</fieldset>