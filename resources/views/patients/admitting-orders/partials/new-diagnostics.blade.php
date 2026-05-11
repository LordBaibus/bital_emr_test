<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-5">
            <fieldset id="diet-fieldset" class="mb-2">
                <span class="font-weight-bold text-uppercase">DIET</span>
                <div class="form-check ml-2">
                    <input class="form-check-input" type="checkbox" value="Diet as tolerated" id="diet-as-tolerated">
                    <label class="form-check-label" for="diet-as-tolerated">Diet as tolerated</label>
                </div>
                <div class="form-check ml-2">
                    <input class="form-check-input" type="checkbox" value="Low salt and low fat diet" id="low-salt-and-low-fat-diet">
                    <label class="form-check-label" for="low-salt-and-low-fat-diet">Low salt and low fat diet</label>
                </div>
                <div class="form-check ml-2">
                    <input class="form-check-input" type="checkbox" value="Diabetic diet" id="diabetic-diet">
                    <label class="form-check-label" for="diabetic-diet">Diabetic diet</label>
                </div>
                <div class="form-check ml-2">
                    <input class="form-check-input" type="checkbox" value="Renal diet" id="renal-diet">
                    <label class="form-check-label" for="renal-diet">Renal diet</label>
                </div>
                <div class="form-check-inline ml-2">
                    <input class="form-check-input" type="checkbox" value="" id="diet-others" onchange="toggleOthersInput('diet-others')">
                    <label class="form-check-label" for="diet-others">Others:</label>
                    <input id="diet-others-input" class="w-100 ml-2 border border-dark" disabled oninput="setOthersCheckboxValue(this)">
                </div>
            </fieldset>
            <fieldset id="monitor-fieldset" class="mb-2">
                <span class="font-weight-bold text-uppercase">MONITOR</span>
                <div class="form-check ml-2">
                    <input class="form-check-input" type="checkbox" value="Monitor VS q shift and record" id="monitor-vs-q-shift-and-record">
                    <label class="form-check-label" for="monitor-vs-q-shift-and-record">Monitor VS q shift and record</label>
                </div>
                <div class="form-check ml-2">
                    <input class="form-check-input" type="checkbox" value="Monitor I and O q shift and record" id="monitor-i-and-o-q-shift-and-record">
                    <label class="form-check-label" for="monitor-i-and-o-q-shift-and-record">Monitor I and O q shift and record</label>
                </div>
                <div class="form-check ml-2">
                    <input class="form-check-input" type="checkbox" value="Monitor I and O accurately cc/cc" id="monitor-i-and-o-accurately-cc-cc">
                    <label class="form-check-label" for="monitor-i-and-o-accurately-cc-cc">Monitor I and O accurately cc/cc</label>
                </div>
                <div class="form-check ml-2">
                    <input class="form-check-input" type="checkbox" value="Neuro VS q shift and record" id="neuro-vs-q-shift-and-record">
                    <label class="form-check-label" for="neuro-vs-q-shift-and-record">Neuro VS q shift and record</label>
                </div>
                <div class="form-check-inline ml-2">
                    <input class="form-check-input" type="checkbox" value="" id="monitor-others" onchange="toggleOthersInput('monitor-others')">
                    <label class="form-check-label" for="monitor-others">Others:</label>
                    <input id="monitor-others-input" class="w-100 ml-2 border border-dark" disabled oninput="setOthersCheckboxValue(this)">
                </div>
            </fieldset>
            <fieldset id="iv-fluid" class="mb-2">
                <span class="font-weight-bold text-uppercase">IV FLUID</span>
                <div class="row g-2">
                    <div class="col">
                        <fieldset id="iv-fluid-start">
                            <div class="form-check ml-2">
                                <input class="form-check-input" type="checkbox" value="PNSS 1L" id="pnss-1l">
                                <label class="form-check-label" for="pnss-1l">PNSS 1L</label>
                            </div>
                            <div class="form-check ml-2">
                                <input class="form-check-input" type="checkbox" value="D5LRS" id="d5lrs">
                                <label class="form-check-label" for="d5lrs">D5LRS</label>
                            </div>
                            <div class="form-check ml-2">
                                <input class="form-check-input" type="checkbox" value="D5 0.3 NaCl" id="d5-03-nacl">
                                <label class="form-check-label" for="d5-03-nacl">D5 0.3 NaCl</label>
                            </div>
                            <div class="form-check ml-2">
                                <input class="form-check-input" type="checkbox" value="Heplock" id="heplock">
                                <label class="form-check-label" for="heplock">Heplock</label>
                            </div>
                            <div class="form-check ml-2">
                                <input class="form-check-input" type="checkbox" value="" id="iv-fluid-others" onchange="toggleOthersInput('iv-fluid-others')">
                                <label class="form-check-label" for="iv-fluid-others">Others:</label>
                                <input id="iv-fluid-others-input" class="w-100 border border-dark" disabled oninput="setOthersCheckboxValue(this)">
                            </div>
                        </fieldset>
                    </div>
                    <div class="col">
                        <fieldset id="iv-fluid-infuse-at">
                            <div class="form-check ml-2">
                                <input class="form-check-input" type="checkbox" value="10 cc/hr" id="10-cc-hr">
                                <label class="form-check-label" for="10-cc-hr">10 cc/hr</label>
                            </div>
                            <div class="form-check ml-2">
                                <input class="form-check-input" type="checkbox" value="20 cc/hr" id="20-cc-hr">
                                <label class="form-check-label" for="20-cc-hr">20 cc/hr</label>
                            </div>
                            <div class="form-check ml-2">
                                <input class="form-check-input" type="checkbox" value="40 cc/hr" id="40-cc-hr">
                                <label class="form-check-label" for="40-cc-hr">40 cc/hr</label>
                            </div>
                            <div class="form-check ml-2">
                                <input class="form-check-input" type="checkbox" value="80 cc/hr" id="80-cc-hr">
                                <label class="form-check-label" for="80-cc-hr">80 cc/hr</label>
                            </div>
                            <div class="form-check ml-2">
                                <input class="form-check-input" type="checkbox" value="120 cc/hr" id="120-cc-hr">
                                <label class="form-check-label" for="120-cc-hr">120 cc/hr</label>
                            </div>
                            <div class="form-check ml-2">
                                <input class="form-check-input" type="checkbox" value="160 cc/hr" id="160-cc-hr">
                                <label class="form-check-label" for="160-cc-hr">160 cc/hr</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>
        </div>
        <div class="col-7">
            <fieldset id="hematology-fieldset" class="mb-2">
                <span class="font-weight-bold text-uppercase">HEMATOLOGY</span>
                <div class="container-fluid">
                    <div class="row">
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="CBC and platelet count" id="cbc-and-platelet-count">
                            <label class="form-check-label" for="cbc-and-platelet-count">CBC and platelet count</label>
                        </div>
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="PT / aPTT" id="pt-aptt">
                            <label class="form-check-label" for="pt-aptt">PT / aPTT</label>
                        </div>
                        <div class="w-100"></div>
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="Prothrombin time" id="prothrombin-time">
                            <label class="form-check-label" for="prothrombin-time">Prothrombin time</label>
                        </div>
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="Peripheral smear" id="peripheral-smear">
                            <label class="form-check-label" for="peripheral-smear">Peripheral smear</label>
                        </div>
                        <div class="w-100"></div>
                        <div class="form-check-inline ml-2 col">
                            <input class="form-check-input" type="checkbox" value="" id="hematology-others" onchange="toggleOthersInput('hematology-others')">
                            <label class="form-check-label" for="hematology-others">Others:</label>
                            <input id="hematology-others-input" class="ml-2 w-100 border border-dark" disabled oninput="setOthersCheckboxValue(this)">
                        </div>
                    </div>
                </div>
            </fieldset>
            <fieldset id="chemistry-fieldset" class="mb-2">
                <span class="font-weight-bold text-uppercase">CHEMISTRY</span>
                <div class="container-fluid">
                    <div class="row">
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="Na / K" id="na-k">
                            <label class="form-check-label" for="na-k">Na / K</label>
                        </div>
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="FBS" id="fbs">
                            <label class="form-check-label" for="fbs">FBS</label>
                        </div>
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="BUN" id="bun">
                            <label class="form-check-label" for="bun">BUN</label>
                        </div>
                        <div class="w-100"></div>
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="Creatinine" id="creatinine">
                            <label class="form-check-label" for="creatinine">Creatinine</label>
                        </div>
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="Lipid Profile" id="lipid-profile">
                            <label class="form-check-label" for="lipid-profile">Lipid Profile</label>
                        </div>
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="HS-trop I" id="hs-trop-l">
                            <label class="form-check-label" for="hs-trop-l">HS-trop I</label>
                        </div>
                        <div class="w-100"></div>
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="ALT" id="alt">
                            <label class="form-check-label" for="alt">ALT</label>
                        </div>
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="Uric Acid" id="uric-acid">
                            <label class="form-check-label" for="uric-acid">Uric Acid</label>
                        </div>
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="CKMB" id="ckmb">
                            <label class="form-check-label" for="ckmb">CKMB</label>
                        </div>
                        <div class="w-100"></div>
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="AST" id="ast">
                            <label class="form-check-label" for="ast">AST</label>
                        </div>
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="TPAG" id="tpag">
                            <label class="form-check-label" for="tpag">TPAG</label>
                        </div>
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="NT-pro BNP" id="nt-pro-bnp">
                            <label class="form-check-label" for="nt-pro-bnp">NT-pro BNP</label>
                        </div>
                        <div class="w-100"></div>
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="Ionized Ca" id="ionized-ca">
                            <label class="form-check-label" for="ionized-ca">Ionized Ca</label>
                        </div>
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="Amylase/Lipase" id="amylase-lipase">
                            <label class="form-check-label" for="amylase-lipase">Amylase/Lipase</label>
                        </div>
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="Procalcitonin" id="procalcitonin">
                            <label class="form-check-label" for="procalcitonin">Procalcitonin</label>
                        </div>
                        <div class="w-100"></div>
                        <div class="form-check-inline ml-2 col">
                            <input class="form-check-input" type="checkbox" value="" id="chemistry-others" onchange="toggleOthersInput('chemistry-others')">
                            <label class="form-check-label" for="chemistry-others">Others:</label>
                            <input id="chemistry-others-input" class="ml-2 w-100 border border-dark" disabled oninput="setOthersCheckboxValue(this)">
                        </div>
                    </div>
                </div>
            </fieldset>
            <fieldset id="imaging-studies-fieldset" class="mb-2">
                <span class="font-weight-bold text-uppercase">IMAGING STUDIES</span>
                <div class="container-fluid">
                    <div class="row">
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="Chest X-ray PA view" id="chest-x-ray-pa-view">
                            <label class="form-check-label" for="chest-x-ray-pa-view">Chest X-ray PA view</label>
                        </div>
                        <div class="form-check ml-2 col-5">
                            <input class="form-check-input" type="checkbox" value="Chest X-ray portable" id="chest-x-ray-portable">
                            <label class="form-check-label" for="chest-x-ray-portable">Chest X-ray portable</label>
                        </div>
                        <div class="w-100"></div>
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="2D echo with doppler studies" id="2d-echo-with-doppler-studies">
                            <label class="form-check-label" for="2d-echo-with-doppler-studies">2D echo with doppler studies</label>
                        </div>
                        <div class="form-check ml-2 col-5">
                            <input class="form-check-input" type="checkbox" value="Utz of whole abdomen" id="utz-of-whole-abdomen">
                            <label class="form-check-label" for="utz-of-whole-abdomen">Utz of whole abdomen</label>
                        </div>
                        <div class="w-100"></div>
                        <div class="form-check-inline ml-2 col">
                            <input class="form-check-input" type="checkbox" value="" id="imaging-studies-others" onchange="toggleOthersInput('imaging-studies-others')">
                            <label class="form-check-label" for="imaging-studies-others">Others:</label>
                            <input id="imaging-studies-others-input" class="ml-2 w-100 border border-dark" disabled oninput="setOthersCheckboxValue(this)">
                        </div>
                    </div>
                </div>
            </fieldset>
            <fieldset id="microscopy-fieldset" class="mb-2">
                <span class="font-weight-bold text-uppercase">MICROSCOPY</span>
                <div class="container-fluid">
                    <div class="row">
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="Urinalysis" id="urinalysis">
                            <label class="form-check-label" for="urinalysis">Urinalysis</label>
                        </div>
                        <div class="form-check ml-2 col">
                            <input class="form-check-input" type="checkbox" value="Stool Exam" id="stool-exam">
                            <label class="form-check-label" for="stool-exam">Stool Exam</label>
                        </div>
                        <div class="w-100"></div>
                        <div class="form-check-inline ml-2 col">
                            <input class="form-check-input" type="checkbox" value="" id="microscopy-others" onchange="toggleOthersInput('microscopy-others')">
                            <label class="form-check-label" for="microscopy-others">Others:</label>
                            <input id="microscopy-others-input" class="ml-2 w-100 border border-dark" disabled oninput="setOthersCheckboxValue(this)">
                        </div>
                    </div>
                </div>
            </fieldset>
            <fieldset id="others-fieldset" class="mb-2">
                <span class="font-weight-bold text-uppercase">OTHERS</span>
                <div class="form-check-inline ml-2 col">
                    <input class="form-check-input" type="checkbox" value="" id="others-checkbox" onchange="toggleOthersInput('others-checkbox')">
                    <label class="form-check-label" for="others-checkbox">Others:</label>
                    <input id="others-checkbox-input" class="ml-2 w-75 border border-dark" disabled oninput="setOthersCheckboxValue(this)">
                </div>
            </fieldset>
        </div>
    </div>
    
    <hr>
</div>