<fieldset id="other-data-{{$record->id}}" class="px-3">

    <div class="row">For Emergency Hemodialysis once with consent</div>
    <div class="row">Refer to</div>

    <fieldset id="doctor-referral-{{$record->id}}">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="dr-steven-charo-{{$record->id}}" value="Dr. Steven Charo" onclick="selectUpdateDoctorReferral(this, {{$record->id}})"
            @checked(in_array('Dr. Steven Charo', $record->doctor_referral))>
            <label class="form-check-label" for="dr-steven-charo-{{$record->id}}">Dr. Steven Charo</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="dr-arnel-ayro-{{$record->id}}" value="Dr. Arnel Ayro" onclick="selectUpdateDoctorReferral(this, {{$record->id}})"
            @checked(in_array('Dr. Arnel Ayro', $record->doctor_referral))>
            <label class="form-check-label" for="dr-arnel-ayro-{{$record->id}}">Dr. Arnel Ayro</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="dr-patrick-maglaya-{{$record->id}}" value="Dr. Patrick Maglaya" onclick="selectUpdateDoctorReferral(this, {{$record->id}})"
            @checked(in_array('Dr. Patrick Maglaya', $record->doctor_referral))>
            <label class="form-check-label" for="dr-patrick-maglaya-{{$record->id}}">Dr. Patrick Maglaya</label>
        </div>
    </fieldset>

    <div class="row">Emergency Dialysis Prescription</div>

    <fieldset id="emergency-dialysis-prescription-{{$record->id}}">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="bicarbonate-bath-{{$record->id}}" value="Bicarbonate Bath" onchange="document.querySelector('#duration-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#duration-{{$record->id}}').focus(); document.querySelector('#duration-{{$record->id}}').value='' "
            @checked(in_array('Bicarbonate Bath', $record->emergency_dialysis))>
            <label class="form-check-label" for="bicarbonate-bath-{{$record->id}}">Bicarbonate Bath</label>
        </div>
        
        <div class="row">
            <span>Duration</span>
            <input class="mx-2" type="text" id="duration-{{$record->id}}" style="border: none; border-bottom: 1px solid black;"
            {{ array_key_exists('duration', $record->emergency_dialysis) ? '' : 'disabled' }}
            value="{{ array_key_exists('duration', $record->emergency_dialysis) ? $record->emergency_dialysis['duration'] : '' }}">
            <span>Hours</span>
        </div>
    </fieldset>

    <div class="row mt-2">Anticoagulant:</div>

    <fieldset id="anticoagulant-fieldset-{{$record->id}}">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="no-heparin-{{$record->id}}" value="No Heparin"
            @checked(in_array('No Heparin', $record->anticoagulant))>
            <label class="form-check-label" for="no-heparin-{{$record->id}}">No Heparin</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="lmwh-{{$record->id}}" value="LMWH" onchange="document.querySelector('#for-lmwh-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#for-lmwh-{{$record->id}}').focus(); document.querySelector('#for-lmwh-{{$record->id}}').value='' "
            @checked(array_key_exists('lmwh', $record->anticoagulant))>
            <label class="form-check-label" for="lmwh-{{$record->id}}">LMWH</label>
            <input class="mx-2" type="text" id="for-lmwh-{{$record->id}}" style="border: none; border-bottom: 1px solid black;"
            {{ array_key_exists('lmwh', $record->anticoagulant) ? '' : 'disabled' }}
            value="{{ array_key_exists('lmwh', $record->anticoagulant) ? str_replace('LMWH ', '', $record->anticoagulant['lmwh']) : '' }}">
            cc
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="unfractionated-heparin-dose-{{$record->id}}" value="Unfractionated Heparin Dose"
            @checked(in_array('Unfractionated Heparin Dose', $record->anticoagulant))>
            <label class="form-check-label" for="unfractionated-heparin-dose-{{$record->id}}">Unfractionated Heparin Dose</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="standard-dose-{{$record->id}}" value="Standard Dose: 2000 'U' then" onchange="document.querySelector('#for-standard-dose-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#for-standard-dose-{{$record->id}}').focus(); document.querySelector('#for-standard-dose-{{$record->id}}').value='' "
            @checked(array_key_exists('standard-dose', $record->anticoagulant))>
            <label class="form-check-label" for="standard-dose-{{$record->id}}">Standard Dose: 2000 'U' then</label>
            @php
                array_key_exists('standard-dose', $record->anticoagulant) 
                ? $temp = explode(' ', $record->anticoagulant['standard-dose'])
                : $temp = ''
            @endphp
            <input class="mx-2" type="text" id="for-standard-dose-{{$record->id}}" style="border: none; border-bottom: 1px solid black;"
            {{ array_key_exists('standard-dose', $record->anticoagulant) ? '' : 'disabled' }}
            value="{{ array_key_exists('standard-dose', $record->anticoagulant) ? ($temp !== '' ? end($temp) : '') : '' }}">
            'U'/hr
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="tight-heparization-{{$record->id}}" value="Tight Heparization: 1000 'U' then" onchange="document.querySelector('#for-tight-heparization-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#for-tight-heparization-{{$record->id}}').focus(); document.querySelector('#for-tight-heparization-{{$record->id}}').value='' "
            @checked(array_key_exists('tight-heparization', $record->anticoagulant))>
            <label class="form-check-label" for="tight-heparization-{{$record->id}}">Tight Heparization: 1000 'U' then</label>
            @php
                array_key_exists('tight-heparization', $record->anticoagulant) 
                ? $temp = explode(' ', $record->anticoagulant['tight-heparization'])
                : $temp = ''
            @endphp
            <input class="mx-2" type="text" id="for-tight-heparization-{{$record->id}}" style="border: none; border-bottom: 1px solid black;"
            {{ array_key_exists('tight-heparization', $record->anticoagulant) ? '' : 'disabled' }}
            value="{{ array_key_exists('tight-heparization', $record->anticoagulant) ? ($temp !== '' ? end($temp) : '') : '' }}">
            'U'/hr
        </div>
    </fieldset>
    
    <div class="row mt-2">Dialyzer:</div>

    <div class="row">LowFlux Dialyzer</div>

    <fieldset id="lowflux-dialyzer-fieldset-{{$record->id}}">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="f6-dialyzer-{{$record->id}}" value="F6 Dialyzer"
            @checked(in_array('F6 Dialyzer', $record->lowflux_dialyzer))>
            <label class="form-check-label" for="f6-dialyzer-{{$record->id}}">F6 Dialyzer</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="f7-dialyzer-{{$record->id}}" value="F7 Dialyzer"
            @checked(in_array('F7 Dialyzer', $record->lowflux_dialyzer))>
            <label class="form-check-label" for="f7-dialyzer-{{$record->id}}">F7 Dialyzer</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="f8-dialyzer-{{$record->id}}" value="F8 Dialyzer"
            @checked(in_array('F8 Dialyzer', $record->lowflux_dialyzer))>
            <label class="form-check-label" for="f8-dialyzer-{{$record->id}}">F8 Dialyzer</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="lops-15-{{$record->id}}" value="LOPS 15"
            @checked(in_array('LOPS 15', $record->lowflux_dialyzer))>
            <label class="form-check-label" for="lops-15-{{$record->id}}">LOPS 15</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="lops-18-{{$record->id}}" value="LOPS 18"
            @checked(in_array('LOPS 18', $record->lowflux_dialyzer))>
            <label class="form-check-label" for="lops-18-{{$record->id}}">LOPS 18</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="lops-20-{{$record->id}}" value="LOPS 20"
            @checked(in_array('LOPS 20', $record->lowflux_dialyzer))>
            <label class="form-check-label" for="lops-20-{{$record->id}}">LOPS 20</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="others-low-flux-{{$record->id}}" value="" onchange="document.querySelector('#for-others-low-flux-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#for-others-low-flux-{{$record->id}}').focus(); document.querySelector('#for-others-low-flux-{{$record->id}}').value='' "
            @checked(array_key_exists('others', $record->lowflux_dialyzer))>
            <label class="form-check-label" for="others-low-flux-{{$record->id}}">Others</label>
            <input class="mx-2" type="text" id="for-others-low-flux-{{$record->id}}" style="border: none; border-bottom: 1px solid black;"
            {{ array_key_exists('others', $record->lowflux_dialyzer) ? '' : 'disabled' }}
            value="{{ array_key_exists('others', $record->lowflux_dialyzer) ? $record->lowflux_dialyzer['others'] : '' }}">
        </div>
    </fieldset>
    
    <div class="row mt-1">HiFlux Dialyzer</div>

    <fieldset id="hiflux-dialyzer-fieldset-{{$record->id}}">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="hf80s-{{$record->id}}" value="HF80s"
            @checked(in_array('HF80s', $record->hiflux_dialyzer))>
            <label class="form-check-label" for="hf80s-{{$record->id}}">HF80s</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="hf120s-{{$record->id}}" value="HF120s"
            @checked(in_array('HF120s', $record->hiflux_dialyzer))>
            <label class="form-check-label" for="hf120s-{{$record->id}}">HF120s</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="hips-18-{{$record->id}}" value="HIPS 18"
            @checked(in_array('HIPS 18', $record->hiflux_dialyzer))>
            <label class="form-check-label" for="hips-18-{{$record->id}}">HIPS 18</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="hips-20-{{$record->id}}" value="HIPS 20"
            @checked(in_array('HIPS 20', $record->hiflux_dialyzer))>
            <label class="form-check-label" for="hips-20-{{$record->id}}">HIPS 20</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="others-hi-flux-{{$record->id}}" value="" onchange="document.querySelector('#for-others-hi-flux-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#for-others-hi-flux-{{$record->id}}').focus(); document.querySelector('#for-others-hi-flux-{{$record->id}}').value='' "
            @checked(array_key_exists('others', $record->hiflux_dialyzer))>
            <label class="form-check-label" for="others-hi-flux-{{$record->id}}">Others</label>
            <input class="mx-2" type="text" id="for-others-hi-flux-{{$record->id}}" style="border: none; border-bottom: 1px solid black;"
            {{ array_key_exists('others', $record->hiflux_dialyzer) ? '' : 'disabled' }}
            value="{{ array_key_exists('others', $record->hiflux_dialyzer) ? $record->hiflux_dialyzer['others'] : '' }}">
        </div>
    </fieldset>

    <fieldset id="other-data-fieldset-{{$record->id}}">
        <div class="form-check mt-2">
            <input class="form-check-input" type="checkbox" id="refer-to-{{$record->id}}" value="Refer to" onchange="document.querySelector('#for-refer-to-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#for-refer-to-{{$record->id}}').focus(); document.querySelector('#for-refer-to-{{$record->id}}').value='' "
            @checked(array_key_exists('refer-to', $record->comanagement))>
            <label class="form-check-label" for="refer-to-{{$record->id}}">Refer to</label>
            <input class="mx-2" type="text" id="for-refer-to-{{$record->id}}" style="border: none; border-bottom: 1px solid black;"
            {{ array_key_exists('refer-to', $record->comanagement) ? '' : 'disabled' }}
            value="{{ array_key_exists('refer-to', $record->comanagement) ? $record->comanagement['refer-to'] : '' }}">
            for evaluation & comanagement
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="inform-me-once-admitted-{{$record->id}}" value="Inform me once admitted"
            @checked(in_array('Inform me once admitted', $record->comanagement))>
            <label class="form-check-label" for="inform-me-once-admitted-{{$record->id}}">Inform me once admitted</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="mrod-to-do-database-{{$record->id}}" value="MROD to do database"
            @checked(in_array('MROD to do database', $record->comanagement))>
            <label class="form-check-label" for="mrod-to-do-database-{{$record->id}}">MROD to do database</label>
        </div>
    </fieldset>

</fieldset>
