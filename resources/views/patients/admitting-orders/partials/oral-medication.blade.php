<fieldset id="oral-medication">
    <span class="font-weight-bold text-uppercase">Oral Medications :</span>

    <div class="row g-2 justify-content-center px-3 mt-3">
        <div class="col-6">
            <fieldset id="calcium-carbonate-fieldset">
                <div class="row g-2 justify-content-between">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Calcium Carbonate 500mg" id="calcium-carbonate-500mg">
                            <label class="form-check-label" for="calcium-carbonate-500mg">Calcium Carbonate 500mg</label>
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-calcium-carbonate-fieldset">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="calcium-carbonate-500mg-od" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="calcium-carbonate-500mg-od">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="calcium-carbonate-500mg-bid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="calcium-carbonate-500mg-bid">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="calcium-carbonate-500mg-tid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="calcium-carbonate-500mg-tid">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="sevelamer-carbonate-fieldset">
                <div class="row g-2 justify-content-center">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Sevelamer Carbonate 600mg" id="sevelamer-carbonate-600mg">
                            <label class="form-check-label" for="sevelamer-carbonate-600mg">Sevelamer Carbonate 600mg</label>
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-sevelamer-carbonate-fieldset">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="sevelamer-carbonate-500mg-od" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="sevelamer-carbonate-500mg-od">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="sevelamer-carbonate-500mg-bid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="sevelamer-carbonate-500mg-bid">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="sevelamer-carbonate-500mg-tid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="sevelamer-carbonate-500mg-tid">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="calcitrol-fieldset">
                <div class="row g-2 justify-content-center">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Calcitrol" id="calcitrol" onchange="document.querySelector('#for-calcitrol').toggleAttribute('disabled'); document.querySelector('#for-calcitrol').focus();">
                            <label class="form-check-label" for="calcitrol">Calcitrol</label>
                            <input type="text" id="for-calcitrol" disabled style="border: none; border-bottom: 1px solid black; width: 50%;">
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-calcitrol-fieldset">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="calcitrol-od" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="calcitrol-od">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="calcitrol-bid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="calcitrol-bid">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="calcitrol-tid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="calcitrol-tid">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>
            
            <fieldset id="clopidogrel-fieldset">
                <div class="row g-2 justify-content-center">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Clopidogrel 75mg" id="clopidogrel-75mg">
                            <label class="form-check-label" for="clopidogrel-75mg">Clopidogrel 75mg</label>
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-clopidogrel-fieldset">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="clopidogrel-75mg-od" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="clopidogrel-75mg-od">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="clopidogrel-75mg-bid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="clopidogrel-75mg-bid">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="clopidogrel-75mg-tid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="clopidogrel-75mg-tid">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="ferrous-sulfate-fieldset">
                <div class="row g-2 justify-content-center">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Ferrous Sulfate 75mg" id="ferrous-sulfate-75mg">
                            <label class="form-check-label" for="ferrous-sulfate-75mg">Ferrous Sulfate 75mg</label>
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-ferrous-sulfate-fieldset">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="ferrous-sulfate-75mg-od" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="ferrous-sulfate-75mg-od">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="ferrous-sulfate-75mg-bid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="ferrous-sulfate-75mg-bid">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="ferrous-sulfate-75mg-tid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="ferrous-sulfate-75mg-tid">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="folic-acid-fieldset">
                <div class="row g-2 justify-content-center">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Folic Acid 5mg" id="folic-acid-5mg">
                            <label class="form-check-label" for="folic-acid-5mg">Folic Acid 5mg</label>
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-folic-acid-fieldset">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="folic-acid-5mg-od" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="folic-acid-5mg-od">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="folic-acid-5mg-bid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="folic-acid-5mg-bid">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="folic-acid-5mg-tid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="folic-acid-5mg-tid">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="vitamin-c-fieldset">
                <div class="row g-2 justify-content-center">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Vitamin C 500mg" id="vitamin-c-500mg">
                            <label class="form-check-label" for="vitamin-c-500mg">Vitamin C 500mg</label>
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-vitamin-c-fieldset">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="vitamin-c-500mg-od" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="vitamin-c-500mg-od">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="vitamin-c-500mg-bid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="vitamin-c-500mg-bid">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="vitamin-c-500mg-tid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="vitamin-c-500mg-tid">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="vitamin-b-complex-fieldset">
                <div class="row g-2 justify-content-center">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Vitamin B Complex 1 tablet" id="vitamin-b-complex-1-tablet">
                            <label class="form-check-label" for="vitamin-b-complex-1-tablet">Vitamin B Complex 1 tablet</label>
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-vitamin-b-complex-fieldset">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="vitamin-b-complex-1-tablet-od" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="vitamin-b-complex-1-tablet-od">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="vitamin-b-complex-1-tablet-bid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="vitamin-b-complex-1-tablet-bid">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="vitamin-b-complex-1-tablet-tid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="vitamin-b-complex-1-tablet-tid">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>
            
            <fieldset id="amlodipine-fieldset">
                <div class="row g-2 justify-content-center">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Amlodipine" id="amlodipine" onchange="document.querySelector('#for-amlodipine').toggleAttribute('disabled'); document.querySelector('#for-amlodipine').focus();">
                            <label class="form-check-label" for="amlodipine">Amlodipine</label>
                            <input type="text" id="for-amlodipine" style="border: none; border-bottom: 1px solid black; width: 40%;" disabled>
                            mg
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-amlodipine-fieldset">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="amlodipine-od" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="amlodipine-od">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="amlodipine-bid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="amlodipine-bid">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="amlodipine-tid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="amlodipine-tid">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="felodipine-fieldset">
                <div class="row g-2 justify-content-center">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Felodipine" id="felodipine" onchange="document.querySelector('#for-felodipine').toggleAttribute('disabled'); document.querySelector('#for-felodipine').focus();">
                            <label class="form-check-label" for="felodipine">Felodipine</label>
                            <input type="text" id="for-felodipine" style="border: none; border-bottom: 1px solid black; width: 40%;" disabled>
                            mg
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-felodipine-fieldset">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="felodipine-od" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="felodipine-od">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="felodipine-bid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="felodipine-bid">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="felodipine-tid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="felodipine-tid">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="nifedipine-fieldset">
                <div class="row g-2 justify-content-center">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Nifedipine" id="nifedipine" onchange="document.querySelector('#for-nifedipine').toggleAttribute('disabled'); document.querySelector('#for-nifedipine').focus();">
                            <label class="form-check-label" for="nifedipine">Nifedipine</label>
                            <input type="text" id="for-nifedipine" style="border: none; border-bottom: 1px solid black; width: 40%;" disabled>
                            mg
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-nifedipine-fieldset">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="nifedipine-od" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="nifedipine-od">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="nifedipine-bid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="nifedipine-bid">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="nifedipine-tid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="nifedipine-tid">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="diltiazem-fieldset">
                <div class="row g-2 justify-content-center">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Diltiazem" id="diltiazem" onchange="document.querySelector('#for-diltiazem').toggleAttribute('disabled'); document.querySelector('#for-diltiazem').focus();">
                            <label class="form-check-label" for="diltiazem">Diltiazem</label>
                            <input type="text" id="for-diltiazem" style="border: none; border-bottom: 1px solid black; width: 40%;" disabled>
                            mg
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-diltiazem-fieldset">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="diltiazem-od" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="diltiazem-od">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="diltiazem-bid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="diltiazem-bid">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="diltiazem-tid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="diltiazem-tid">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="irbesartan-fieldset">
                <div class="row g-2 justify-content-center">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Irbesartan" id="irbesartan" onchange="document.querySelector('#for-irbesartan').toggleAttribute('disabled'); document.querySelector('#for-irbesartan').focus();">
                            <label class="form-check-label" for="irbesartan">Irbesartan</label>
                            <input type="text" id="for-irbesartan" style="border: none; border-bottom: 1px solid black; width: 40%;" disabled>
                            mg
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-irbesartan-fieldset">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="irbesartan-od" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="irbesartan-od">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="irbesartan-bid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="irbesartan-bid">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="irbesartan-tid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="irbesartan-tid">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="losartan-fieldset">
                <div class="row g-2 justify-content-center">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Losartan" id="losartan" onchange="document.querySelector('#for-losartan').toggleAttribute('disabled'); document.querySelector('#for-losartan').focus();">
                            <label class="form-check-label" for="losartan">Losartan</label>
                            <input type="text" id="for-losartan" style="border: none; border-bottom: 1px solid black; width: 40%;" disabled>
                            mg
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-losartan-fieldset">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="losartan-od" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="losartan-od">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="losartan-bid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="losartan-bid">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="losartan-tid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="losartan-tid">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="telmisartan-fieldset">
                <div class="row g-2 justify-content-center">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Telmisartan" id="telmisartan" onchange="document.querySelector('#for-telmisartan').toggleAttribute('disabled'); document.querySelector('#for-telmisartan').focus();">
                            <label class="form-check-label" for="telmisartan">Telmisartan</label>
                            <input type="text" id="for-telmisartan" style="border: none; border-bottom: 1px solid black; width: 40%;" disabled>
                            mg
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-telmisartan-fieldset">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="telmisartan-od" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="telmisartan-od">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="telmisartan-bid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="telmisartan-bid">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="telmisartan-tid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="telmisartan-tid">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="valsartan-fieldset">
                <div class="row g-2 justify-content-center">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Valsartan" id="valsartan" onchange="document.querySelector('#for-valsartan').toggleAttribute('disabled'); document.querySelector('#for-valsartan').focus();">
                            <label class="form-check-label" for="valsartan">Valsartan</label>
                            <input type="text" id="for-valsartan" style="border: none; border-bottom: 1px solid black; width: 40%;" disabled>
                            mg
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-valsartan-fieldset">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="valsartan-od" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="valsartan-od">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="valsartan-bid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="valsartan-bid">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="valsartan-tid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="valsartan-tid">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="ketosteril-fieldset">
                <div class="row g-2 justify-content-center">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Ketosteril 600mg" id="ketosteril-600mg" onchange="document.querySelector('#for-ketosteril-600mg').toggleAttribute('disabled'); document.querySelector('#for-ketosteril-600mg').focus();">
                            <label class="form-check-label" for="ketosteril-600mg">Ketosteril 600mg</label>
                            <input type="text" id="for-ketosteril-600mg" style="border: none; border-bottom: 1px solid black; width: 25%;" disabled>
                            tab
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-ketosteril-fieldset">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="ketosteril-600mg-od" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="ketosteril-600mg-od">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="ketosteril-600mg-bid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="ketosteril-600mg-bid">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="ketosteril-600mg-tid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="ketosteril-600mg-tid">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="kremezine-fieldset">
                <div class="row g-2 justify-content-center">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Kremezine 2g sachet" id="kremezine-2g-sachet">
                            <label class="form-check-label" for="kremezine-2g-sachet">Kremezine 2g sachet</label>
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-kremezine-fieldset">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="kremezine-2g-sachet-od" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="kremezine-2g-sachet-od">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="kremezine-2g-sachet-bid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="kremezine-2g-sachet-bid">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="kremezine-2g-sachet-tid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="kremezine-2g-sachet-tid">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="perindopril-fieldset">
                <div class="row g-2 justify-content-center">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Perindopril" id="perindopril" onchange="document.querySelector('#for-perindopril').toggleAttribute('disabled'); document.querySelector('#for-perindopril').focus();">
                            <label class="form-check-label" for="perindopril">Perindopril</label>
                            <input type="text" id="for-perindopril" style="border: none; border-bottom: 1px solid black; width: 40%;" disabled>
                            mg
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-perindopril-fieldset">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="perindopril-od" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="perindopril-od">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="perindopril-bid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="perindopril-bid">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="perindopril-tid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="perindopril-tid">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>
        </div>

        <div class="col-6">
            <fieldset id="atenolol-fieldset">
                <div class="row g-2 justify-content-center ml-1">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Atenolol" id="atenolol" onchange="document.querySelector('#for-atenolol').toggleAttribute('disabled'); document.querySelector('#for-atenolol').focus();">
                            <label class="form-check-label" for="atenolol">Atenolol</label>
                            <input type="text" id="for-atenolol" style="border: none; border-bottom: 1px solid black; width: 40%;" disabled>
                            mg
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-atenolol-fieldset">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="atenolol-od" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="atenolol-od">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="atenolol-bid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="atenolol-bid">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="atenolol-tid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="atenolol-tid">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="carvedilol-fieldset">
                <div class="row g-2 justify-content-center ml-1">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Carvedilol" id="carvedilol" onchange="document.querySelector('#for-carvedilol').toggleAttribute('disabled'); document.querySelector('#for-carvedilol').focus();">
                            <label class="form-check-label" for="carvedilol">Carvedilol</label>
                            <input type="text" id="for-carvedilol" style="border: none; border-bottom: 1px solid black; width: 40%;" disabled>
                            mg
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-carvedilol-fieldset">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="carvedilol-od" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="carvedilol-od">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="carvedilol-bid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="carvedilol-bid">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="carvedilol-tid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="carvedilol-tid">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="metoprolol-fieldset">
                <div class="row g-2 justify-content-center ml-1">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Metoprolol" id="metoprolol" onchange="document.querySelector('#for-metoprolol').toggleAttribute('disabled'); document.querySelector('#for-metoprolol').focus();">
                            <label class="form-check-label" for="metoprolol">Metoprolol</label>
                            <input type="text" id="for-metoprolol" style="border: none; border-bottom: 1px solid black; width: 40%;" disabled>
                            mg
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-metoprolol-fieldset">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="metoprolol-od" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="metoprolol-od">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="metoprolol-bid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="metoprolol-bid">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="metoprolol-tid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="metoprolol-tid">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="clonidine-fieldset">
                <div class="row g-2 justify-content-center ml-1">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Clonidine" id="clonidine" onchange="document.querySelector('#for-clonidine').toggleAttribute('disabled'); document.querySelector('#for-clonidine').focus();">
                            <label class="form-check-label" for="clonidine">Clonidine</label>
                            <input type="text" id="for-clonidine" style="border: none; border-bottom: 1px solid black; width: 40%;" disabled>
                            mg
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-clonidine-fieldset">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="clonidine-od" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="clonidine-od">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="clonidine-bid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="clonidine-bid">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="clonidine-tid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="clonidine-tid">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="atorvastatine-fieldset">
                <div class="row g-2 justify-content-center ml-1">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Atorvastatin" id="atorvastatin" onchange="document.querySelector('#for-atorvastatin').toggleAttribute('disabled'); document.querySelector('#for-atorvastatin').focus();">
                            <label class="form-check-label" for="atorvastatin">Atorvastatin</label>
                            <input type="text" id="for-atorvastatin" style="border: none; border-bottom: 1px solid black; width: 40%;" disabled>
                            mg
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-atorvastatin-fieldset">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="atorvastatin-od" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="atorvastatin-od">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="atorvastatin-bid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="atorvastatin-bid">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="atorvastatin-tid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="atorvastatin-tid">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="fluvastatin-fieldset">
                <div class="row g-2 justify-content-center ml-1">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Fluvastatin" id="fluvastatin" onchange="document.querySelector('#for-fluvastatin').toggleAttribute('disabled'); document.querySelector('#for-fluvastatin').focus();">
                            <label class="form-check-label" for="fluvastatin">Fluvastatin</label>
                            <input type="text" id="for-fluvastatin" style="border: none; border-bottom: 1px solid black; width: 40%;" disabled>
                            mg
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-fluvastatin-fieldset">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="fluvastatin-od" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="fluvastatin-od">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="fluvastatin-bid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="fluvastatin-bid">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="fluvastatin-tid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="fluvastatin-tid">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="simvastatin-fieldset">
                <div class="row g-2 justify-content-center ml-1">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Simvastatin" id="simvastatin" onchange="document.querySelector('#for-simvastatin').toggleAttribute('disabled'); document.querySelector('#for-simvastatin').focus();">
                            <label class="form-check-label" for="simvastatin">Simvastatin</label>
                            <input type="text" id="for-simvastatin" style="border: none; border-bottom: 1px solid black; width: 40%;" disabled>
                            mg
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-simvastatin-fieldset">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="simvastatin-od" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="simvastatin-od">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="simvastatin-bid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="simvastatin-bid">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="simvastatin-tid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="simvastatin-tid">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="lanoxin-fieldset">
                <div class="row g-2 justify-content-center ml-1">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Lanoxin" id="lanoxin" onchange="document.querySelector('#for-lanoxin').toggleAttribute('disabled'); document.querySelector('#for-lanoxin').focus();">
                            <label class="form-check-label" for="lanoxin">Lanoxin</label>
                            <input type="text" id="for-lanoxin" style="border: none; border-bottom: 1px solid black; width: 40%;" disabled>
                            mg
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-lanoxin-fieldset">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="lanoxin-od" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="lanoxin-od">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="lanoxin-bid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="lanoxin-bid">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="lanoxin-tid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="lanoxin-tid">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="allopurinol-fieldset">
                <div class="row g-2 justify-content-center ml-1">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Allopurinol" id="allopurinol" onchange="document.querySelector('#for-allopurinol').toggleAttribute('disabled'); document.querySelector('#for-allopurinol').focus();">
                            <label class="form-check-label" for="allopurinol">Allopurinol</label>
                            <input type="text" id="for-allopurinol" style="border: none; border-bottom: 1px solid black; width: 40%;" disabled>
                            mg
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-allopurinol-fieldset">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="allopurinol-od" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="allopurinol-od">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="allopurinol-bid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="allopurinol-bid">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="allopurinol-tid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="allopurinol-tid">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="gliclazide-fieldset">
                <div class="row g-2 justify-content-center ml-1">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Gliclazide" id="gliclazide" onchange="document.querySelector('#for-gliclazide').toggleAttribute('disabled'); document.querySelector('#for-gliclazide').focus();">
                            <label class="form-check-label" for="gliclazide">Gliclazide</label>
                            <input type="text" id="for-gliclazide" style="border: none; border-bottom: 1px solid black; width: 40%;" disabled>
                            mg
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-gliclazide-fieldset">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="gliclazide-od" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="gliclazide-od">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="gliclazide-bid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="gliclazide-bid">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="gliclazide-tid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="gliclazide-tid">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="metformin-fieldset">
                <div class="row g-2 justify-content-center ml-1">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Metformin" id="metformin" onchange="document.querySelector('#for-metformin').toggleAttribute('disabled'); document.querySelector('#for-metformin').focus();">
                            <label class="form-check-label" for="metformin">Metformin</label>
                            <input type="text" id="for-metformin" style="border: none; border-bottom: 1px solid black; width: 40%;" disabled>
                            mg
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-metformin-fieldset">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="metformin-od" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="metformin-od">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="metformin-bid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="metformin-bid">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="metformin-tid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="metformin-tid">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="renvela-fieldset">
                <div class="row g-2 justify-content-center ml-1">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Renvela" id="renvela" onchange="document.querySelector('#for-renvela').toggleAttribute('disabled'); document.querySelector('#for-renvela').focus();">
                            <label class="form-check-label" for="renvela">Renvela</label>
                            <input type="text" id="for-renvela" style="border: none; border-bottom: 1px solid black; width: 40%;" disabled>
                            mg
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-renvela-fieldset">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="renvela-od" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="renvela-od">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="renvela-bid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="renvela-bid">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="renvela-tid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="renvela-tid">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="exforge-fieldset">
                <div class="row g-2 justify-content-center ml-1">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Exforge" id="exforge" onchange="document.querySelector('#for-exforge').toggleAttribute('disabled'); document.querySelector('#for-exforge').focus();">
                            <label class="form-check-label" for="exforge">Exforge</label>
                            <input type="text" id="for-exforge" style="border: none; border-bottom: 1px solid black; width: 40%;" disabled>
                            mg
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-exforge-fieldset">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="exforge-od" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="exforge-od">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="exforge-bid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="exforge-bid">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="exforge-tid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="exforge-tid">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="twynsta-fieldset">
                <div class="row g-2 justify-content-center ml-1">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Twynsta" id="twynsta" onchange="document.querySelector('#for-twynsta').toggleAttribute('disabled'); document.querySelector('#for-twynsta').focus();">
                            <label class="form-check-label" for="twynsta">Twynsta</label>
                            <input type="text" id="for-twynsta" style="border: none; border-bottom: 1px solid black; width: 40%;" disabled>
                            mg
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-twynsta-fieldset">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="twynsta-od" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="twynsta-od">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="twynsta-bid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="twynsta-bid">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="twynsta-tid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="twynsta-tid">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="lacipil-fieldset">
                <div class="row g-2 justify-content-center ml-1">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Lacipil" id="lacipil" onchange="document.querySelector('#for-lacipil').toggleAttribute('disabled'); document.querySelector('#for-lacipil').focus();">
                            <label class="form-check-label" for="lacipil">Lacipil</label>
                            <input type="text" id="for-lacipil" style="border: none; border-bottom: 1px solid black; width: 40%;" disabled>
                            mg
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-lacipil-fieldset">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="lacipil-od" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="lacipil-od">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="lacipil-bid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="lacipil-bid">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="lacipil-tid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="lacipil-tid">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="insulin-glargine-fieldset">
                <div class="row g-2 justify-content-center ml-1">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Insulin glargine" id="insulin-glargine" onchange="document.querySelector('#for-insulin-glargine').toggleAttribute('disabled'); document.querySelector('#for-insulin-glargine').focus();">
                            <label class="form-check-label" for="insulin-glargine">Insulin glargine</label>
                            <input type="text" id="for-insulin-glargine" style="border: none; border-bottom: 1px solid black; width: 20%;" disabled>
                            units
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-insulin-glargine-fieldset">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="insulin-glargine-od" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="insulin-glargine-od">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="insulin-glargine-bid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="insulin-glargine-bid">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="insulin-glargine-tid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="insulin-glargine-tid">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="linagliptin-fieldset">
                <div class="row g-2 justify-content-center ml-1">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Linagliptin 5mg" id="linagliptin-5mg">
                            <label class="form-check-label" for="linagliptin-5mg">Linagliptin 5mg</label>
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-linagliptin-fieldset">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="linagliptin-5mg-od" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="linagliptin-5mg-od">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="linagliptin-5mg-bid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="linagliptin-5mg-bid">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="linagliptin-5mg-tid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="linagliptin-5mg-tid">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="vildagliptin-fieldset">
                <div class="row g-2 justify-content-center ml-1">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Vildagliptin 50mg" id="vildagliptin-50mg">
                            <label class="form-check-label" for="vildagliptin-50mg">Vildagliptin 50mg</label>
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-vildagliptin-fieldset">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="vildagliptin-50mg-od" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="vildagliptin-50mg-od">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="vildagliptin-50mg-bid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="vildagliptin-50mg-bid">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="vildagliptin-50mg-tid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="vildagliptin-50mg-tid">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="glipizide-fieldset">
                <div class="row g-2 justify-content-center ml-1">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Glipizide 50mg" id="glipizide-50mg">
                            <label class="form-check-label" for="glipizide-50mg">Glipizide 50mg</label>
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-glipizide-fieldset">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="glipizide-50mg-od" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="glipizide-50mg-od">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="glipizide-50mg-bid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="glipizide-50mg-bid">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="glipizide-50mg-tid" onclick="selectOdBidTid(this)">
                                <label class="form-check-label" for="glipizide-50mg-tid">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

        </div>
    </div>
</fieldset>

<hr>