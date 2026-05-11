<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-5">
            <fieldset id="diet-fieldset-{{$record->id}}" class="mb-2">
                <span class="font-weight-bold text-uppercase">DIET</span>
                <div class="form-check ml-2">
                    <input class="form-check-input" type="checkbox" value="Diet as tolerated" id="diet-as-tolerated-{{$record->id}}"
                        @checked(in_array('Diet as tolerated', $record->diet))>
                    <label class="form-check-label" for="diet-as-tolerated-{{$record->id}}">Diet as tolerated</label>
                </div>
                <div class="form-check ml-2">
                    <input class="form-check-input" type="checkbox" value="Low salt and low fat diet" id="low-salt-and-low-fat-diet-{{$record->id}}"
                        @checked(in_array('Low salt and low fat diet', $record->diet))>
                    <label class="form-check-label" for="low-salt-and-low-fat-diet-{{$record->id}}">Low salt and low fat diet</label>
                </div>
                <div class="form-check ml-2">
                    <input class="form-check-input" type="checkbox" value="Diabetic diet" id="diabetic-diet-{{$record->id}}"
                        @checked(in_array('Diabetic diet', $record->diet))>
                    <label class="form-check-label" for="diabetic-diet-{{$record->id}}">Diabetic diet</label>
                </div>
                <div class="form-check ml-2">
                    <input class="form-check-input" type="checkbox" value="Renal diet" id="renal-diet-{{$record->id}}"
                        @checked(in_array('Renal diet', $record->diet))>
                    <label class="form-check-label" for="renal-diet-{{$record->id}}">Renal diet</label>
                </div>
                <div class="form-check-inline ml-2">
                    <input class="form-check-input" type="checkbox" value="{{ array_key_exists('diet-others', $record->diet) ? $record->diet['diet-others'] : '' }}" id="diet-others-{{$record->id}}" onchange="toggleUpdateOthersInput('diet-others', {{$record->id}})"
                        @checked(array_key_exists('diet-others', $record->diet))>
                    <label class="form-check-label" for="diet-others-{{$record->id}}">Others:</label>
                    <input id="diet-others-input-{{$record->id}}" class="w-100 ml-2 border border-dark" {{ !array_key_exists('diet-others', $record->diet) ? 'disabled' : '' }} 
                        value="{{ array_key_exists('diet-others', $record->diet) ? $record->diet['diet-others'] : '' }}" oninput="setUpdateOthersCheckboxValue(this)">
                </div>
            </fieldset>
            <fieldset id="monitor-fieldset-{{$record->id}}" class="mb-2">
                <span class="font-weight-bold text-uppercase">MONITOR</span>
                <div class="form-check ml-2">
                    <input class="form-check-input" type="checkbox" value="Monitor VS q shift and record" id="monitor-vs-q-shift-and-record-{{$record->id}}"
                        @checked(in_array('Monitor VS q shift and record', $record->monitor))>
                    <label class="form-check-label" for="monitor-vs-q-shift-and-record-{{$record->id}}">Monitor VS q shift and record</label>
                </div>
                <div class="form-check ml-2">
                    <input class="form-check-input" type="checkbox" value="Monitor I and O q shift and record" id="monitor-i-and-o-q-shift-and-record-{{$record->id}}"
                        @checked(in_array('Monitor I and O q shift and record', $record->monitor))>
                    <label class="form-check-label" for="monitor-i-and-o-q-shift-and-record-{{$record->id}}">Monitor I and O q shift and record</label>
                </div>
                <div class="form-check ml-2">
                    <input class="form-check-input" type="checkbox" value="Monitor I and O accurately cc/cc" id="monitor-i-and-o-accurately-cc-cc-{{$record->id}}"
                        @checked(in_array('Monitor I and O accurately cc/cc', $record->monitor))>
                    <label class="form-check-label" for="monitor-i-and-o-accurately-cc-cc-{{$record->id}}">Monitor I and O accurately cc/cc</label>
                </div>
                <div class="form-check ml-2">
                    <input class="form-check-input" type="checkbox" value="Neuro VS q shift and record" id="neuro-vs-q-shift-and-record-{{$record->id}}"
                        @checked(in_array('Neuro VS q shift and record', $record->monitor))>
                    <label class="form-check-label" for="neuro-vs-q-shift-and-record-{{$record->id}}">Neuro VS q shift and record</label>
                </div>
                <div class="form-check-inline ml-2">
                    <input class="form-check-input" type="checkbox" value="{{ array_key_exists('monitor-others', $record->monitor) ? $record->monitor['monitor-others'] : '' }}" id="monitor-others-{{$record->id}}" onchange="toggleUpdateOthersInput('monitor-others', {{$record->id}})"
                        @checked(array_key_exists('monitor-others', $record->monitor))>
                    <label class="form-check-label" for="monitor-others-{{$record->id}}">Others:</label>
                    <input id="monitor-others-input-{{$record->id}}" class="w-100 ml-2 border border-dark" {{ !array_key_exists('monitor-others', $record->monitor) ? 'disabled' : '' }} 
                        value="{{ array_key_exists('monitor-others', $record->monitor) ? $record->monitor['monitor-others'] : '' }}" oninput="setUpdateOthersCheckboxValue(this)">
                </div>
            </fieldset>
            <fieldset id="iv-fluid-{{$record->id}}" class="mb-2">
                <span class="font-weight-bold text-uppercase">IV FLUID</span>
                <div class="row g-2">
                    <div class="col">
                        <fieldset id="iv-fluid-start-{{$record->id}}">
                            <div class="form-check ml-2">
                                <input class="form-check-input" type="checkbox" value="PNSS 1L" id="pnss-1l-{{$record->id}}" 
                                    @checked(array_key_exists('start', $record->iv_fluid) && in_array('PNSS 1L', $record->iv_fluid['start']))>
                                <label class="form-check-label" for="pnss-1l-{{$record->id}}">PNSS 1L</label>
                            </div>
                            <div class="form-check ml-2">
                                <input class="form-check-input" type="checkbox" value="D5LRS" id="d5lrs-{{$record->id}}" 
                                    @checked(array_key_exists('start', $record->iv_fluid) && in_array('D5LRS', $record->iv_fluid['start']))>
                                <label class="form-check-label" for="d5lrs-{{$record->id}}">D5LRS</label>
                            </div>
                            <div class="form-check ml-2">
                                <input class="form-check-input" type="checkbox" value="D5 0.3 NaCl" id="d5-03-nacl-{{$record->id}}" 
                                    @checked(array_key_exists('start', $record->iv_fluid) && in_array('D5 0.3 NaCl', $record->iv_fluid['start']))>
                                <label class="form-check-label" for="d5-03-nacl-{{$record->id}}">D5 0.3 NaCl</label>
                            </div>
                            <div class="form-check ml-2">
                                <input class="form-check-input" type="checkbox" value="Heplock" id="heplock-{{$record->id}}" 
                                    @checked(array_key_exists('start', $record->iv_fluid) && in_array('Heplock', $record->iv_fluid['start']))>
                                <label class="form-check-label" for="heplock-{{$record->id}}">Heplock</label>
                            </div>
                            <div class="form-check ml-2">
                                <input class="form-check-input" type="checkbox" value="{{ array_key_exists('start', $record->iv_fluid) ? (array_key_exists('iv-fluid-others', $record->iv_fluid['start']) ? $record->iv_fluid['start']['iv-fluid-others'] : '') : '' }}" id="iv-fluid-others-{{$record->id}}" onchange="toggleUpdateOthersInput('iv-fluid-others', {{$record->id}})" 
                                    @checked(array_key_exists('start', $record->iv_fluid) && array_key_exists('iv-fluid-others', $record->iv_fluid['start']))>
                                <label class="form-check-label" for="iv-fluid-others-{{$record->id}}">Others:</label>
                                <input id="iv-fluid-others-input-{{$record->id}}" class="w-100 d-block border border-dark" {{ (array_key_exists('start', $record->iv_fluid) ? (!array_key_exists('iv-fluid-others', $record->iv_fluid['start'])) : false) ? 'disabled' : '' }} 
                                    value="{{ array_key_exists('start', $record->iv_fluid) && array_key_exists('iv-fluid-others', $record->iv_fluid['start']) ? $record->iv_fluid['start']['iv-fluid-others'] : '' }}" 
                                    oninput="setUpdateOthersCheckboxValue(this)">
                            </div>
                        </fieldset>
                    </div>
                    <div class="col">
                        <fieldset id="iv-fluid-infuse-at-{{$record->id}}">
                            <div class="form-check ml-2">
                                <input class="form-check-input" type="checkbox" value="10 cc/hr" id="10-cc-hr-{{$record->id}}" 
                                    @checked(array_key_exists('at', $record->iv_fluid) && in_array('10 cc/hr', $record->iv_fluid['at']))>
                                <label class="form-check-label" for="10-cc-hr-{{$record->id}}">10 cc/hr</label>
                            </div>
                            <div class="form-check ml-2">
                                <input class="form-check-input" type="checkbox" value="20 cc/hr" id="20-cc-hr-{{$record->id}}" 
                                    @checked(array_key_exists('at', $record->iv_fluid) && in_array('20 cc/hr', $record->iv_fluid['at']))>
                                <label class="form-check-label" for="20-cc-hr-{{$record->id}}">20 cc/hr</label>
                            </div>
                            <div class="form-check ml-2">
                                <input class="form-check-input" type="checkbox" value="40 cc/hr" id="40-cc-hr-{{$record->id}}" 
                                    @checked(array_key_exists('at', $record->iv_fluid) && in_array('40 cc/hr', $record->iv_fluid['at']))>
                                <label class="form-check-label" for="40-cc-hr-{{$record->id}}">40 cc/hr</label>
                            </div>
                            <div class="form-check ml-2">
                                <input class="form-check-input" type="checkbox" value="80 cc/hr" id="80-cc-hr-{{$record->id}}" 
                                    @checked(array_key_exists('at', $record->iv_fluid) && in_array('80 cc/hr', $record->iv_fluid['at']))>
                                <label class="form-check-label" for="80-cc-hr-{{$record->id}}">80 cc/hr</label>
                            </div>
                            <div class="form-check ml-2">
                                <input class="form-check-input" type="checkbox" value="120 cc/hr" id="120-cc-hr-{{$record->id}}" 
                                    @checked(array_key_exists('at', $record->iv_fluid) && in_array('120 cc/hr', $record->iv_fluid['at']))>
                                <label class="form-check-label" for="120-cc-hr-{{$record->id}}">120 cc/hr</label>
                            </div>
                            <div class="form-check ml-2">
                                <input class="form-check-input" type="checkbox" value="160 cc/hr" id="160-cc-hr-{{$record->id}}" 
                                    @checked(array_key_exists('at', $record->iv_fluid) && in_array('160 cc/hr', $record->iv_fluid['at']))>
                                <label class="form-check-label" for="160-cc-hr-{{$record->id}}">160 cc/hr</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>
        </div>
        <div class="col-7">
            <fieldset id="hematology-fieldset-{{$record->id}}" class="mb-2">
                <span class="font-weight-bold text-uppercase">HEMATOLOGY</span>
                <div class="container-fluid">
                    <div class="row">
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="CBC and platelet count" id="cbc-and-platelet-count-{{$record->id}}" 
                                @checked(in_array('CBC and platelet count', $record->hematology))>
                            <label class="form-check-label" for="cbc-and-platelet-count-{{$record->id}}">CBC and platelet count</label>
                        </div>
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="PT / aPTT" id="pt-aptt-{{$record->id}}" 
                                @checked(in_array('PT / aPTT', $record->hematology))>
                            <label class="form-check-label" for="pt-aptt-{{$record->id}}">PT / aPTT</label>
                        </div>
                        <div class="w-100"></div>
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="Prothrombin time" id="prothrombin-time-{{$record->id}}" 
                                @checked(in_array('Prothrombin time', $record->hematology))>
                            <label class="form-check-label" for="prothrombin-time-{{$record->id}}">Prothrombin time</label>
                        </div>
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="Peripheral smear" id="peripheral-smear-{{$record->id}}" 
                                @checked(in_array('Peripheral smear', $record->hematology))>
                            <label class="form-check-label" for="peripheral-smear-{{$record->id}}">Peripheral smear</label>
                        </div>
                        <div class="w-100"></div>
                        <div class="form-check-inline ml-2 col">
                            <input class="form-check-input" type="checkbox" value="{{array_key_exists('hematology-others', $record->hematology) ? $record->hematology['hematology-others'] : ''}}" id="hematology-others-{{$record->id}}" onchange="toggleUpdateOthersInput('hematology-others', {{$record->id}})" 
                                @checked(array_key_exists('hematology-others', $record->hematology))>
                            <label class="form-check-label" for="hematology-others-{{$record->id}}">Others:</label>
                            <input id="hematology-others-input-{{$record->id}}" class="ml-2 w-100 border border-dark" {{ !array_key_exists('hematology-others', $record->hematology) ? 'disabled' : '' }} 
                                value="{{array_key_exists('hematology-others', $record->hematology) ? $record->hematology['hematology-others'] : ''}}" oninput="setUpdateOthersCheckboxValue(this)">
                        </div>
                    </div>
                </div>
            </fieldset>
            <fieldset id="chemistry-fieldset-{{$record->id}}" class="mb-2">
                <span class="font-weight-bold text-uppercase">CHEMISTRY</span>
                <div class="container-fluid">
                    <div class="row">
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="Na / K" id="na-k-{{$record->id}}" 
                                @checked(in_array('Na / K', $record->chemistry))>
                            <label class="form-check-label" for="na-k-{{$record->id}}">Na / K</label>
                        </div>
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="FBS" id="fbs-{{$record->id}}" 
                                @checked(in_array('FBS', $record->chemistry))>
                            <label class="form-check-label" for="fbs-{{$record->id}}">FBS</label>
                        </div>
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="BUN" id="bun-{{$record->id}}" 
                                @checked(in_array('BUN', $record->chemistry))>
                            <label class="form-check-label" for="bun-{{$record->id}}">BUN</label>
                        </div>
                        <div class="w-100"></div>
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="Creatinine" id="creatinine-{{$record->id}}" 
                                @checked(in_array('Creatinine', $record->chemistry))>
                            <label class="form-check-label" for="creatinine-{{$record->id}}">Creatinine</label>
                        </div>
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="Lipid Profile" id="lipid-profile-{{$record->id}}" 
                                @checked(in_array('Lipid Profile', $record->chemistry))>
                            <label class="form-check-label" for="lipid-profile-{{$record->id}}">Lipid Profile</label>
                        </div>
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="HS-trop I" id="hs-trop-l-{{$record->id}}" 
                                @checked(in_array('HS-trop I', $record->chemistry))>
                            <label class="form-check-label" for="hs-trop-l-{{$record->id}}">HS-trop I</label>
                        </div>
                        <div class="w-100"></div>
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="ALT" id="alt-{{$record->id}}" 
                                @checked(in_array('ALT', $record->chemistry))>
                            <label class="form-check-label" for="alt-{{$record->id}}">ALT</label>
                        </div>
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="Uric Acid" id="uric-acid-{{$record->id}}" 
                                @checked(in_array('Uric Acid', $record->chemistry))>
                            <label class="form-check-label" for="uric-acid-{{$record->id}}">Uric Acid</label>
                        </div>
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="CKMB" id="ckmb-{{$record->id}}" 
                                @checked(in_array('CKMB', $record->chemistry))>
                            <label class="form-check-label" for="ckmb-{{$record->id}}">CKMB</label>
                        </div>
                        <div class="w-100"></div>
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="AST" id="ast-{{$record->id}}" 
                                @checked(in_array('AST', $record->chemistry))>
                            <label class="form-check-label" for="ast-{{$record->id}}">AST</label>
                        </div>
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="TPAG" id="tpag-{{$record->id}}" 
                                @checked(in_array('TPAG', $record->chemistry))>
                            <label class="form-check-label" for="tpag-{{$record->id}}">TPAG</label>
                        </div>
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="NT-pro BNP" id="nt-pro-bnp-{{$record->id}}" 
                                @checked(in_array('NT-pro BNP', $record->chemistry))>
                            <label class="form-check-label" for="nt-pro-bnp-{{$record->id}}">NT-pro BNP</label>
                        </div>
                        <div class="w-100"></div>
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="Ionized Ca" id="ionized-ca-{{$record->id}}" 
                                @checked(in_array('Ionized Ca', $record->chemistry))>
                            <label class="form-check-label" for="ionized-ca-{{$record->id}}">Ionized Ca</label>
                        </div>
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="Amylase/Lipase" id="amylase-lipase-{{$record->id}}" 
                                @checked(in_array('Amylase/Lipase', $record->chemistry))>
                            <label class="form-check-label" for="amylase-lipase-{{$record->id}}">Amylase/Lipase</label>
                        </div>
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="Procalcitonin" id="procalcitonin-{{$record->id}}" 
                                @checked(in_array('Procalcitonin', $record->chemistry))>
                            <label class="form-check-label" for="procalcitonin-{{$record->id}}">Procalcitonin</label>
                        </div>
                        <div class="w-100"></div>
                        <div class="form-check-inline ml-2 col">
                            <input class="form-check-input" type="checkbox" value="{{array_key_exists('chemistry-others', $record->chemistry) ? $record->chemistry['chemistry-others'] : ''}}" id="chemistry-others-{{$record->id}}" onchange="toggleUpdateOthersInput('chemistry-others', {{$record->id}})" 
                                @checked(array_key_exists('chemistry-others', $record->chemistry))>
                            <label class="form-check-label" for="chemistry-others-{{$record->id}}">Others:</label>
                            <input id="chemistry-others-input-{{$record->id}}" class="ml-2 w-100 border border-dark" {{ !array_key_exists('chemistry-others', $record->chemistry) ? 'disabled' : '' }} 
                                value="{{array_key_exists('chemistry-others', $record->chemistry) ? $record->chemistry['chemistry-others'] : ''}}" oninput="setUpdateOthersCheckboxValue(this)">
                        </div>
                    </div>
                </div>
            </fieldset>
            <fieldset id="imaging-studies-fieldset-{{$record->id}}" class="mb-2">
                <span class="font-weight-bold text-uppercase">IMAGING STUDIES</span>
                <div class="container-fluid">
                    <div class="row">
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="Chest X-ray PA view" id="chest-x-ray-pa-view-{{$record->id}}" 
                                @checked(in_array('Chest X-ray PA view', $record->imaging_studies))>
                            <label class="form-check-label" for="chest-x-ray-pa-view-{{$record->id}}">Chest X-ray PA view</label>
                        </div>
                        <div class="form-check ml-2 col-5">
                            <input class="form-check-input" type="checkbox" value="Chest X-ray portable" id="chest-x-ray-portable-{{$record->id}}" 
                                @checked(in_array('Chest X-ray portable', $record->imaging_studies))>
                            <label class="form-check-label" for="chest-x-ray-portable-{{$record->id}}">Chest X-ray portable</label>
                        </div>
                        <div class="w-100"></div>
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="2D echo with doppler studies" id="2d-echo-with-doppler-studies-{{$record->id}}" 
                                @checked(in_array('2D echo with doppler studies', $record->imaging_studies))>
                            <label class="form-check-label" for="2d-echo-with-doppler-studies-{{$record->id}}">2D echo with doppler studies</label>
                        </div>
                        <div class="form-check ml-2 col-5">
                            <input class="form-check-input" type="checkbox" value="Utz of whole abdomen" id="utz-of-whole-abdomen-{{$record->id}}" 
                                @checked(in_array('Utz of whole abdomen', $record->imaging_studies))>
                            <label class="form-check-label" for="utz-of-whole-abdomen-{{$record->id}}">Utz of whole abdomen</label>
                        </div>
                        <div class="w-100"></div>
                        <div class="form-check-inline ml-2 col">
                            <input class="form-check-input" type="checkbox" value="{{array_key_exists('imaging-studies-others', $record->imaging_studies) ? $record->imaging_studies['imaging-studies-others'] : ''}}" id="imaging-studies-others-{{$record->id}}" onchange="toggleUpdateOthersInput('imaging-studies-others', {{$record->id}})" 
                                @checked(array_key_exists('imaging-studies-others', $record->imaging_studies))>
                            <label class="form-check-label" for="imaging-studies-others-{{$record->id}}">Others:</label>
                            <input id="imaging-studies-others-input-{{$record->id}}" class="ml-2 w-100 border border-dark" {{ !array_key_exists('imaging-studies-others', $record->imaging_studies) ? 'disabled' : '' }} 
                                value="{{array_key_exists('imaging-studies-others', $record->imaging_studies) ? $record->imaging_studies['imaging-studies-others'] : ''}}" oninput="setUpdateOthersCheckboxValue(this)">
                        </div>
                    </div>
                </div>
            </fieldset>
            <fieldset id="microscopy-fieldset-{{$record->id}}" class="mb-2">
                <span class="font-weight-bold text-uppercase">MICROSCOPY</span>
                <div class="container-fluid">
                    <div class="row">
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="Urinalysis" id="urinalysis-{{$record->id}}" 
                                @checked(in_array('Urinalysis', $record->microscopy))>
                            <label class="form-check-label" for="urinalysis-{{$record->id}}">Urinalysis</label>
                        </div>
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="Stool Exam" id="stool-exam-{{$record->id}}" 
                                @checked(in_array('Stool Exam', $record->microscopy))>
                            <label class="form-check-label" for="stool-exam-{{$record->id}}">Stool Exam</label>
                        </div>
                        <div class="w-100"></div>
                        <div class="form-check-inline ml-2 col">
                            <input class="form-check-input" type="checkbox" value="{{array_key_exists('microscopy-others', $record->microscopy) ? $record->microscopy['microscopy-others'] : ''}}" id="microscopy-others-{{$record->id}}" onchange="toggleUpdateOthersInput('microscopy-others', {{$record->id}})" 
                                @checked(array_key_exists('microscopy-others', $record->microscopy))>
                            <label class="form-check-label" for="microscopy-others-{{$record->id}}">Others:</label>
                            <input id="microscopy-others-input-{{$record->id}}" class="ml-2 w-100 border border-dark" {{ !array_key_exists('microscopy-others', $record->microscopy) ? 'disabled' : '' }} 
                                value="{{array_key_exists('microscopy-others', $record->microscopy) ? $record->microscopy['microscopy-others'] : ''}}" oninput="setUpdateOthersCheckboxValue(this)">
                        </div>
                    </div>
                </div>
            </fieldset>
            <fieldset id="others-fieldset-{{$record->id}}" class="mb-2">
                <span class="font-weight-bold text-uppercase d-block">OTHERS</span>
                <div class="form-check-inline ml-2 col">
                    <input class="form-check-input" type="checkbox" value="{{array_key_exists('others-checkbox', $record->others) ? $record->others['others-checkbox'] : ''}}" id="others-checkbox-{{$record->id}}" onchange="toggleUpdateOthersInput('others-checkbox', {{$record->id}})" 
                        @checked(array_key_exists('others-checkbox', $record->others))>
                    <label class="form-check-label" for="others-checkbox-{{$record->id}}">Others:</label>
                    <input id="others-checkbox-input-{{$record->id}}" class="ml-2 w-75 d-block border border-dark" {{ !array_key_exists('others-checkbox', $record->others) ? 'disabled' : '' }} 
                        value="{{array_key_exists('others-checkbox', $record->others) ? $record->others['others-checkbox'] : ''}}" oninput="setUpdateOthersCheckboxValue(this)">
                </div>
            </fieldset>
        </div>
    </div>
    
    <hr>
</div>