<fieldset id="oral-medication-{{$record->id}}">
    <span class="font-weight-bold text-uppercase">Oral Medications :</span>

    <div class="row g-2 justify-content-center px-3 mt-3">
        <div class="col-6">
            <fieldset id="calcium-carbonate-fieldset-{{$record->id}}">
                <div class="row g-2 justify-content-between">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Calcium Carbonate 500mg" id="calcium-carbonate-{{$record->id}}"
                            @checked(array_key_exists('calcium-carbonate', $record->oral_medications))>
                            <label class="form-check-label" for="calcium-carbonate-{{$record->id}}">Calcium Carbonate 500mg</label>
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-calcium-carbonate-fieldset-{{$record->id}}">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="calcium-carbonate-od-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('calcium-carbonate', $record->oral_medications) ? (str_contains($record->oral_medications['calcium-carbonate'], 'OD')) : false)>
                                <label class="form-check-label" for="calcium-carbonate-od-{{$record->id}}">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="calcium-carbonate-bid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('calcium-carbonate', $record->oral_medications) ? (str_contains($record->oral_medications['calcium-carbonate'], 'BID')) : false)>
                                <label class="form-check-label" for="calcium-carbonate-bid-{{$record->id}}">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="calcium-carbonate-tid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('calcium-carbonate', $record->oral_medications) ? (str_contains($record->oral_medications['calcium-carbonate'], 'TID')) : false)>
                                <label class="form-check-label" for="calcium-carbonate-tid-{{$record->id}}">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="sevelamer-carbonate-fieldset-{{$record->id}}">
                <div class="row g-2 justify-content-center">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Sevelamer Carbonate 600mg" id="sevelamer-carbonate-{{$record->id}}"
                            @checked(array_key_exists('sevelamer-carbonate', $record->oral_medications))>
                            <label class="form-check-label" for="sevelamer-carbonate-{{$record->id}}">Sevelamer Carbonate 600mg</label>
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-sevelamer-carbonate-fieldset-{{$record->id}}">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="sevelamer-carbonate-od-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('sevelamer-carbonate', $record->oral_medications) ? (str_contains($record->oral_medications['sevelamer-carbonate'], 'OD')) : false)>
                                <label class="form-check-label" for="sevelamer-carbonate-od-{{$record->id}}">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="sevelamer-carbonate-bid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('sevelamer-carbonate', $record->oral_medications) ? (str_contains($record->oral_medications['sevelamer-carbonate'], 'BID')) : false)>
                                <label class="form-check-label" for="sevelamer-carbonate-bid-{{$record->id}}">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="sevelamer-carbonate-tid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('sevelamer-carbonate', $record->oral_medications) ? (str_contains($record->oral_medications['sevelamer-carbonate'], 'TID')) : false)>
                                <label class="form-check-label" for="sevelamer-carbonate-tid-{{$record->id}}">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="calcitrol-fieldset-{{$record->id}}">
                <div class="row g-2 justify-content-center">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Calcitrol" id="calcitrol-{{$record->id}}" onchange="document.querySelector('#for-calcitrol-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#for-calcitrol-{{$record->id}}').focus(); document.querySelector('#for-calcitrol-{{$record->id}}').value='' "
                            @checked(array_key_exists('calcitrol', $record->oral_medications))>
                            <label class="form-check-label" for="calcitrol-{{$record->id}}">Calcitrol</label>
                            <input type="text" id="for-calcitrol-{{$record->id}}" style="border: none; border-bottom: 1px solid black; width: 50%;"
                            @php
                                array_key_exists('calcitrol', $record->oral_medications) 
                                    ? $temp = explode(' ', $record->oral_medications['calcitrol'])
                                    : $temp = ''
                            @endphp
                            @checked(array_key_exists('calcitrol', $record->oral_medications) ? '' : 'disabled')
                            value="{{ array_key_exists('calcitrol', $record->oral_medications) ? ($temp !== '' ? $temp[1] : '' ) : '' }}">
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-calcitrol-fieldset-{{$record->id}}">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="calcitrol-od-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('calcitrol', $record->oral_medications) ? (str_contains($record->oral_medications['calcitrol'], 'OD')) : false)>
                                <label class="form-check-label" for="calcitrol-od-{{$record->id}}">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="calcitrol-bid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('calcitrol', $record->oral_medications) ? (str_contains($record->oral_medications['calcitrol'], 'BID')) : false)>
                                <label class="form-check-label" for="calcitrol-bid-{{$record->id}}">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="calcitrol-tid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('calcitrol', $record->oral_medications) ? (str_contains($record->oral_medications['calcitrol'], 'TID')) : false)>
                                <label class="form-check-label" for="calcitrol-tid-{{$record->id}}">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>
            
            <fieldset id="clopidogrel-fieldset-{{$record->id}}">
                <div class="row g-2 justify-content-center">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Clopidogrel 75mg" id="clopidogrel-{{$record->id}}"
                            @checked(array_key_exists('clopidogrel', $record->oral_medications))>
                            <label class="form-check-label" for="clopidogrel-{{$record->id}}">Clopidogrel 75mg</label>
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-clopidogrel-fieldset-{{$record->id}}">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="clopidogrel-od-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('clopidogrel', $record->oral_medications) ? (str_contains($record->oral_medications['clopidogrel'], 'OD')) : false)>
                                <label class="form-check-label" for="clopidogrel-od-{{$record->id}}">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="clopidogrel-bid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('clopidogrel', $record->oral_medications) ? (str_contains($record->oral_medications['clopidogrel'], 'BID')) : false)>
                                <label class="form-check-label" for="clopidogrel-bid-{{$record->id}}">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="clopidogrel-tid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('clopidogrel', $record->oral_medications) ? (str_contains($record->oral_medications['clopidogrel'], 'TID')) : false)>
                                <label class="form-check-label" for="clopidogrel-tid-{{$record->id}}">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="ferrous-sulfate-fieldset-{{$record->id}}">
                <div class="row g-2 justify-content-center">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Ferrous Sulfate 75mg" id="ferrous-sulfate-{{$record->id}}"
                            @checked(array_key_exists('ferrous-sulfate', $record->oral_medications))>
                            <label class="form-check-label" for="ferrous-sulfate-{{$record->id}}">Ferrous Sulfate 75mg</label>
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-ferrous-sulfate-fieldset-{{$record->id}}">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="ferrous-sulfate-od-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('ferrous-sulfate', $record->oral_medications) ? (str_contains($record->oral_medications['ferrous-sulfate'], 'OD')) : false)>
                                <label class="form-check-label" for="ferrous-sulfate-od-{{$record->id}}">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="ferrous-sulfate-bid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('ferrous-sulfate', $record->oral_medications) ? (str_contains($record->oral_medications['ferrous-sulfate'], 'BID')) : false)>
                                <label class="form-check-label" for="ferrous-sulfate-bid-{{$record->id}}">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="ferrous-sulfate-tid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('ferrous-sulfate', $record->oral_medications) ? (str_contains($record->oral_medications['ferrous-sulfate'], 'TID')) : false)>
                                <label class="form-check-label" for="ferrous-sulfate-tid-{{$record->id}}">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="folic-acid-fieldset-{{$record->id}}">
                <div class="row g-2 justify-content-center">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Folic Acid 5mg" id="folic-acid-{{$record->id}}"
                            @checked(array_key_exists('folic-acid', $record->oral_medications))>
                            <label class="form-check-label" for="folic-acid">Folic Acid 5mg</label>
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-folic-acid-fieldset-{{$record->id}}">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="folic-acid-od-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('folic-acid', $record->oral_medications) ? (str_contains($record->oral_medications['folic-acid'], 'OD')) : false)>
                                <label class="form-check-label" for="folic-acid-od-{{$record->id}}">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="folic-acid-bid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('folic-acid', $record->oral_medications) ? (str_contains($record->oral_medications['folic-acid'], 'BID')) : false)>
                                <label class="form-check-label" for="folic-acid-bid-{{$record->id}}">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="folic-acid-tid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('folic-acid', $record->oral_medications) ? (str_contains($record->oral_medications['folic-acid'], 'TID')) : false)>
                                <label class="form-check-label" for="folic-acid-tid-{{$record->id}}">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="vitamin-c-fieldset-{{$record->id}}">
                <div class="row g-2 justify-content-center">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Vitamin C 500mg" id="vitamin-c-{{$record->id}}"
                            @checked(array_key_exists('vitamin-c', $record->oral_medications))>
                            <label class="form-check-label" for="vitamin-c-{{$record->id}}">Vitamin C 500mg</label>
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-vitamin-c-fieldset-{{$record->id}}">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="vitamin-c-od-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('vitamin-c', $record->oral_medications) ? (str_contains($record->oral_medications['vitamin-c'], 'OD')) : false)>
                                <label class="form-check-label" for="vitamin-c-od-{{$record->id}}">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="vitamin-c-bid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('vitamin-c', $record->oral_medications) ? (str_contains($record->oral_medications['vitamin-c'], 'BID')) : false)>
                                <label class="form-check-label" for="vitamin-c-bid-{{$record->id}}">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="vitamin-c-tid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('vitamin-c', $record->oral_medications) ? (str_contains($record->oral_medications['vitamin-c'], 'TID')) : false)>
                                <label class="form-check-label" for="vitamin-c-tid-{{$record->id}}">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="vitamin-b-complex-fieldset-{{$record->id}}">
                <div class="row g-2 justify-content-center">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Vitamin B Complex 1 tablet" id="vitamin-b-complex-{{$record->id}}"
                            @checked(array_key_exists('vitamin-b-complex', $record->oral_medications))>
                            <label class="form-check-label" for="vitamin-b-complex-{{$record->id}}">Vitamin B Complex 1 tablet</label>
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-vitamin-b-complex-fieldset-{{$record->id}}">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="vitamin-b-complex-od-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('vitamin-b-complex', $record->oral_medications) ? (str_contains($record->oral_medications['vitamin-b-complex'], 'OD')) : false)>
                                <label class="form-check-label" for="vitamin-b-complex-od-{{$record->id}}">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="vitamin-b-complex-bid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('vitamin-b-complex', $record->oral_medications) ? (str_contains($record->oral_medications['vitamin-b-complex'], 'BID')) : false)>
                                <label class="form-check-label" for="vitamin-b-complex-bid-{{$record->id}}">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="vitamin-b-complex-tid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('vitamin-b-complex', $record->oral_medications) ? (str_contains($record->oral_medications['vitamin-b-complex'], 'TID')) : false)>
                                <label class="form-check-label" for="vitamin-b-complex-tid-{{$record->id}}">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>
            
            <fieldset id="amlodipine-fieldset-{{$record->id}}">
                <div class="row g-2 justify-content-center">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Amlodipine" id="amlodipine-{{$record->id}}" onchange="document.querySelector('#for-amlodipine-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#for-amlodipine-{{$record->id}}').focus(); document.querySelector('#for-amlodipine-{{$record->id}}').value='' "
                            @checked(array_key_exists('amlodipine', $record->oral_medications))>
                            <label class="form-check-label" for="amlodipine-{{$record->id}}">Amlodipine</label>
                            @php
                                array_key_exists('amlodipine', $record->oral_medications) 
                                    ? $temp = explode(' ', $record->oral_medications['amlodipine'])
                                    : $temp = ''
                            @endphp
                            <input type="text" id="for-amlodipine-{{$record->id}}" style="border: none; border-bottom: 1px solid black; width: 40%;"
                            {{ array_key_exists('amlodipine', $record->oral_medications) ? '' : 'disabled' }}
                            value="{{ array_key_exists('amlodipine', $record->oral_medications) ? ($temp !== '' ? $temp[1] : '') : '' }}">
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-amlodipine-fieldset-{{$record->id}}">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="amlodipine-od-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('amlodipine', $record->oral_medications) ? (str_contains($record->oral_medications['amlodipine'], 'OD')) : false)>
                                <label class="form-check-label" for="amlodipine-od-{{$record->id}}">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="amlodipine-bid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('amlodipine', $record->oral_medications) ? (str_contains($record->oral_medications['amlodipine'], 'BID')) : false)>
                                <label class="form-check-label" for="amlodipine-bid-{{$record->id}}">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="amlodipine-tid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('amlodipine', $record->oral_medications) ? (str_contains($record->oral_medications['amlodipine'], 'TID')) : false)>
                                <label class="form-check-label" for="amlodipine-tid-{{$record->id}}">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="felodipine-fieldset-{{$record->id}}">
                <div class="row g-2 justify-content-center">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Felodipine" id="felodipine-{{$record->id}}" onchange="document.querySelector('#for-felodipine-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#for-felodipine-{{$record->id}}').focus(); document.querySelector('#for-felodipine-{{$record->id}}').value='' "
                            @checked(array_key_exists('felodipine', $record->oral_medications))>
                            <label class="form-check-label" for="felodipine-{{$record->id}}">Felodipine</label>
                            @php
                                array_key_exists('felodipine', $record->oral_medications) 
                                ? $temp = explode(' ', $record->oral_medications['felodipine'])
                                : $temp = ''
                            @endphp
                            <input type="text" id="for-felodipine-{{$record->id}}" style="border: none; border-bottom: 1px solid black; width: 40%;"
                            {{ array_key_exists('felodipine', $record->oral_medications) ? '' : 'disabled' }}
                            value="{{ array_key_exists('felodipine', $record->oral_medications) ? ($temp !== '' ? $temp[1] : '') : '' }}">
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-felodipine-fieldset-{{$record->id}}">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="felodipine-od-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('felodipine', $record->oral_medications) ? (str_contains($record->oral_medications['felodipine'], 'OD')) : false)>
                                <label class="form-check-label" for="felodipine-od-{{$record->id}}">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="felodipine-bid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('felodipine', $record->oral_medications) ? (str_contains($record->oral_medications['felodipine'], 'BID')) : false)>
                                <label class="form-check-label" for="felodipine-bid-{{$record->id}}">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="felodipine-tid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('felodipine', $record->oral_medications) ? (str_contains($record->oral_medications['felodipine'], 'TID')) : false)>
                                <label class="form-check-label" for="felodipine-tid-{{$record->id}}">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="nifedipine-fieldset-{{$record->id}}">
                <div class="row g-2 justify-content-center">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Nifedipine" id="nifedipine-{{$record->id}}" onchange="document.querySelector('#for-nifedipine-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#for-nifedipine-{{$record->id}}').focus(); document.querySelector('#for-nifedipine-{{$record->id}}').value='' "
                            @checked(array_key_exists('nifedipine', $record->oral_medications))>
                            <label class="form-check-label" for="nifedipine-{{$record->id}}">Nifedipine</label>
                            @php
                                array_key_exists('nifedipine', $record->oral_medications) 
                                ? $temp = explode(' ', $record->oral_medications['nifedipine'])
                                : $temp = ''
                            @endphp
                            <input type="text" id="for-nifedipine-{{$record->id}}" style="border: none; border-bottom: 1px solid black; width: 40%;"
                            {{ array_key_exists('nifedipine', $record->oral_medications) ? '' : 'disabled' }}
                            value="{{ array_key_exists('nifedipine', $record->oral_medications) ? ($temp !== '' ? $temp[1] : '') : '' }}">
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-nifedipine-fieldset-{{$record->id}}">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="nifedipine-od-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('nifedipine', $record->oral_medications) ? (str_contains($record->oral_medications['nifedipine'], 'OD')) : false)>
                                <label class="form-check-label" for="nifedipine-od-{{$record->id}}">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="nifedipine-bid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('nifedipine', $record->oral_medications) ? (str_contains($record->oral_medications['nifedipine'], 'BID')) : false)>
                                <label class="form-check-label" for="nifedipine-bid-{{$record->id}}">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="nifedipine-tid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('nifedipine', $record->oral_medications) ? (str_contains($record->oral_medications['nifedipine'], 'TID')) : false)>
                                <label class="form-check-label" for="nifedipine-tid-{{$record->id}}">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="diltiazem-fieldset-{{$record->id}}">
                <div class="row g-2 justify-content-center">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Diltiazem" id="diltiazem-{{$record->id}}" onchange="document.querySelector('#for-diltiazem-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#for-diltiazem-{{$record->id}}').focus(); document.querySelector('#for-diltiazem-{{$record->id}}').value='' "
                            @checked(array_key_exists('diltiazem', $record->oral_medications))>
                            <label class="form-check-label" for="diltiazem-{{$record->id}}">Diltiazem</label>
                            @php
                                array_key_exists('diltiazem', $record->oral_medications) 
                                ? $temp = explode(' ', $record->oral_medications['diltiazem'])
                                : $temp = ''
                            @endphp
                            <input type="text" id="for-diltiazem-{{$record->id}}" style="border: none; border-bottom: 1px solid black; width: 40%;"
                            {{ array_key_exists('diltiazem', $record->oral_medications) ? '' : 'disabled' }}
                            value="{{ array_key_exists('diltiazem', $record->oral_medications) ? ($temp !== '' ? $temp[1] : '') : '' }}">
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-diltiazem-fieldset-{{$record->id}}">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="diltiazem-od-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('diltiazem', $record->oral_medications) ? (str_contains($record->oral_medications['diltiazem'], 'OD')) : false)>
                                <label class="form-check-label" for="diltiazem-od-{{$record->id}}">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="diltiazem-bid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('diltiazem', $record->oral_medications) ? (str_contains($record->oral_medications['diltiazem'], 'BID')) : false)>
                                <label class="form-check-label" for="diltiazem-bid-{{$record->id}}">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="diltiazem-tid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('diltiazem', $record->oral_medications) ? (str_contains($record->oral_medications['diltiazem'], 'TID')) : false)>
                                <label class="form-check-label" for="diltiazem-tid-{{$record->id}}">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="irbesartan-fieldset-{{$record->id}}">
                <div class="row g-2 justify-content-center">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Irbesartan" id="irbesartan-{{$record->id}}" onchange="document.querySelector('#for-irbesartan-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#for-irbesartan-{{$record->id}}').focus(); document.querySelector('#for-irbesartan-{{$record->id}}').value='' "
                            @checked(array_key_exists('irbesartan', $record->oral_medications))>
                            <label class="form-check-label" for="irbesartan-{{$record->id}}">Irbesartan</label>
                            @php
                                array_key_exists('irbesartan', $record->oral_medications) 
                                ? $temp = explode(' ', $record->oral_medications['irbesartan'])
                                : $temp = ''
                            @endphp
                            <input type="text" id="for-irbesartan-{{$record->id}}" style="border: none; border-bottom: 1px solid black; width: 40%;"
                            {{ array_key_exists('irbesartan', $record->oral_medications) ? '' : 'disabled' }}
                            value="{{ array_key_exists('irbesartan', $record->oral_medications) ? ($temp !== '' ? $temp[1] : '') : '' }}">
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-irbesartan-fieldset-{{$record->id}}">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="irbesartan-od-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('irbesartan', $record->oral_medications) ? (str_contains($record->oral_medications['irbesartan'], 'OD')) : false)>
                                <label class="form-check-label" for="irbesartan-od-{{$record->id}}">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="irbesartan-bid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('irbesartan', $record->oral_medications) ? (str_contains($record->oral_medications['irbesartan'], 'BID')) : false)>
                                <label class="form-check-label" for="irbesartan-bid-{{$record->id}}">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="irbesartan-tid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('irbesartan', $record->oral_medications) ? (str_contains($record->oral_medications['irbesartan'], 'TID')) : false)>
                                <label class="form-check-label" for="irbesartan-tid-{{$record->id}}">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="losartan-fieldset-{{$record->id}}">
                <div class="row g-2 justify-content-center">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Losartan" id="losartan-{{$record->id}}" onchange="document.querySelector('#for-losartan-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#for-losartan-{{$record->id}}').focus(); document.querySelector('#for-losartan-{{$record->id}}').value='' "
                            @checked(array_key_exists('losartan', $record->oral_medications))>
                            <label class="form-check-label" for="losartan-{{$record->id}}">Losartan</label>
                            @php
                                array_key_exists('losartan', $record->oral_medications) 
                                ? $temp = explode(' ', $record->oral_medications['losartan'])
                                : $temp = ''
                            @endphp
                            <input type="text" id="for-losartan-{{$record->id}}" style="border: none; border-bottom: 1px solid black; width: 40%;"
                            {{ array_key_exists('losartan', $record->oral_medications) ? '' : 'disabled' }}
                            value="{{ array_key_exists('losartan', $record->oral_medications) ? ($temp !== '' ? $temp[1] : '') : '' }}">
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-losartan-fieldset-{{$record->id}}">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="losartan-od-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('losartan', $record->oral_medications) ? (str_contains($record->oral_medications['losartan'], 'OD')) : false)>
                                <label class="form-check-label" for="losartan-od-{{$record->id}}">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="losartan-bid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('losartan', $record->oral_medications) ? (str_contains($record->oral_medications['losartan'], 'BID')) : false)>
                                <label class="form-check-label" for="losartan-bid-{{$record->id}}">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="losartan-tid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('losartan', $record->oral_medications) ? (str_contains($record->oral_medications['losartan'], 'TID')) : false)>
                                <label class="form-check-label" for="losartan-tid-{{$record->id}}">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="telmisartan-fieldset-{{$record->id}}">
                <div class="row g-2 justify-content-center">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Telmisartan" id="telmisartan-{{$record->id}}" onchange="document.querySelector('#for-telmisartan-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#for-telmisartan-{{$record->id}}').focus(); document.querySelector('#for-telmisartan-{{$record->id}}').value='' "
                            @checked(array_key_exists('telmisartan', $record->oral_medications))>
                            <label class="form-check-label" for="telmisartan-{{$record->id}}">Telmisartan</label>
                            @php
                                array_key_exists('telmisartan', $record->oral_medications) 
                                ? $temp = explode(' ', $record->oral_medications['telmisartan'])
                                : $temp = ''
                            @endphp
                            <input type="text" id="for-telmisartan-{{$record->id}}" style="border: none; border-bottom: 1px solid black; width: 40%;"
                            {{ array_key_exists('telmisartan', $record->oral_medications) ? '' : 'disabled' }}
                            value="{{ array_key_exists('telmisartan', $record->oral_medications) ? ($temp !== '' ? $temp[1] : '') : '' }}">
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-telmisartan-fieldset-{{$record->id}}">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="telmisartan-od-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('telmisartan', $record->oral_medications) ? (str_contains($record->oral_medications['telmisartan'], 'OD')) : false)>
                                <label class="form-check-label" for="telmisartan-od-{{$record->id}}">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="telmisartan-bid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('telmisartan', $record->oral_medications) ? (str_contains($record->oral_medications['telmisartan'], 'BID')) : false)>
                                <label class="form-check-label" for="telmisartan-bid-{{$record->id}}">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="telmisartan-tid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('telmisartan', $record->oral_medications) ? (str_contains($record->oral_medications['telmisartan'], 'TID')) : false)>
                                <label class="form-check-label" for="telmisartan-tid-{{$record->id}}">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="valsartan-fieldset-{{$record->id}}">
                <div class="row g-2 justify-content-center">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Valsartan" id="valsartan-{{$record->id}}" onchange="document.querySelector('#for-valsartan-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#for-valsartan-{{$record->id}}').focus(); document.querySelector('#for-valsartan-{{$record->id}}').value='' "
                            @checked(array_key_exists('valsartan', $record->oral_medications))>
                            <label class="form-check-label" for="valsartan-{{$record->id}}">Valsartan</label>
                            @php
                                array_key_exists('valsartan', $record->oral_medications) 
                                ? $temp = explode(' ', $record->oral_medications['valsartan'])
                                : $temp = ''
                            @endphp
                            <input type="text" id="for-valsartan-{{$record->id}}" style="border: none; border-bottom: 1px solid black; width: 40%;"
                            {{ array_key_exists('valsartan', $record->oral_medications) ? '' : 'disabled' }}
                            value="{{ array_key_exists('valsartan', $record->oral_medications) ? ($temp !== '' ? $temp[1] : '') : '' }}">
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-valsartan-fieldset-{{$record->id}}">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="valsartan-od-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('valsartan', $record->oral_medications) ? (str_contains($record->oral_medications['valsartan'], 'OD')) : false)>
                                <label class="form-check-label" for="valsartan-od-{{$record->id}}">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="valsartan-bid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('valsartan', $record->oral_medications) ? (str_contains($record->oral_medications['valsartan'], 'BID')) : false)>
                                <label class="form-check-label" for="valsartan-bid-{{$record->id}}">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="valsartan-tid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('valsartan', $record->oral_medications) ? (str_contains($record->oral_medications['valsartan'], 'TID')) : false)>
                                <label class="form-check-label" for="valsartan-tid-{{$record->id}}">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="ketosteril-fieldset-{{$record->id}}">
                <div class="row g-2 justify-content-center">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Ketosteril 600mg" id="ketosteril-{{$record->id}}"
                            @checked(array_key_exists('ketosteril', $record->oral_medications))>
                            <label class="form-check-label" for="ketosteril-{{$record->id}}">Ketosteril 600mg</label>
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-ketosteril-fieldset-{{$record->id}}">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="ketosteril-od-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('ketosteril', $record->oral_medications) ? (str_contains($record->oral_medications['ketosteril'], 'OD')) : false)>
                                <label class="form-check-label" for="ketosteril-od-{{$record->id}}">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="ketosteril-bid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('ketosteril', $record->oral_medications) ? (str_contains($record->oral_medications['ketosteril'], 'BID')) : false)>
                                <label class="form-check-label" for="ketosteril-bid-{{$record->id}}">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="ketosteril-tid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('ketosteril', $record->oral_medications) ? (str_contains($record->oral_medications['ketosteril'], 'TID')) : false)>
                                <label class="form-check-label" for="ketosteril-tid-{{$record->id}}">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="kremezine-fieldset-{{$record->id}}">
                <div class="row g-2 justify-content-center">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Kremezine 2g sachet" id="kremezine-{{$record->id}}"
                            @checked(array_key_exists('kremezine', $record->oral_medications))>
                            <label class="form-check-label" for="kremezine-{{$record->id}}">Kremezine 2g sachet</label>
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-kremezine-fieldset-{{$record->id}}">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="kremezine-od-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('kremezine', $record->oral_medications) ? (str_contains($record->oral_medications['kremezine'], 'OD')) : false)>
                                <label class="form-check-label" for="kremezine-od-{{$record->id}}">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="kremezine-bid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('kremezine', $record->oral_medications) ? (str_contains($record->oral_medications['kremezine'], 'BID')) : false)>
                                <label class="form-check-label" for="kremezine-bid-{{$record->id}}">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="kremezine-tid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('kremezine', $record->oral_medications) ? (str_contains($record->oral_medications['kremezine'], 'TID')) : false)>
                                <label class="form-check-label" for="kremezine-tid-{{$record->id}}">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="perindopril-fieldset-{{$record->id}}">
                <div class="row g-2 justify-content-center">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Perindopril" id="perindopril-{{$record->id}}" onchange="document.querySelector('#for-perindopril-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#for-perindopril-{{$record->id}}').focus(); document.querySelector('#for-perindopril-{{$record->id}}').value='' "
                            @checked(array_key_exists('perindopril', $record->oral_medications))>
                            <label class="form-check-label" for="perindopril-{{$record->id}}">Perindopril</label>
                            @php
                                array_key_exists('perindopril', $record->oral_medications) 
                                ? $temp = explode(' ', $record->oral_medications['perindopril'])
                                : $temp = ''
                            @endphp
                            <input type="text" id="for-perindopril-{{$record->id}}" style="border: none; border-bottom: 1px solid black; width: 40%;"
                            {{ array_key_exists('perindopril', $record->oral_medications) ? '' : 'disabled' }}
                            value="{{ array_key_exists('perindopril', $record->oral_medications) ? ($temp !== '' ? $temp[1] : '') : '' }}">
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-perindopril-fieldset-{{$record->id}}">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="perindopril-od-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('perindopril', $record->oral_medications) ? (str_contains($record->oral_medications['perindopril'], 'OD')) : false)>
                                <label class="form-check-label" for="perindopril-od-{{$record->id}}">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="perindopril-bid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('perindopril', $record->oral_medications) ? (str_contains($record->oral_medications['perindopril'], 'BID')) : false)>
                                <label class="form-check-label" for="perindopril-bid-{{$record->id}}">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="perindopril-tid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('perindopril', $record->oral_medications) ? (str_contains($record->oral_medications['perindopril'], 'TID')) : false)>
                                <label class="form-check-label" for="perindopril-tid-{{$record->id}}">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>
        </div>

        <div class="col-6">
            <fieldset id="atenolol-fieldset-{{$record->id}}">
                <div class="row g-2 justify-content-center ml-1">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Atenolol" id="atenolol-{{$record->id}}" onchange="document.querySelector('#for-atenolol-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#for-atenolol-{{$record->id}}').focus(); document.querySelector('#for-atenolol-{{$record->id}}').value='' "
                            @checked(array_key_exists('atenolol', $record->oral_medications))>
                            <label class="form-check-label" for="atenolol-{{$record->id}}">Atenolol</label>
                            @php
                                array_key_exists('atenolol', $record->oral_medications) 
                                ? $temp = explode(' ', $record->oral_medications['atenolol'])
                                : $temp = ''
                            @endphp
                            <input type="text" id="for-atenolol-{{$record->id}}" style="border: none; border-bottom: 1px solid black; width: 40%;"
                            {{ array_key_exists('atenolol', $record->oral_medications) ? '' : 'disabled' }}
                            value="{{ array_key_exists('atenolol', $record->oral_medications) ? ($temp !== '' ? $temp[1] : '') : '' }}">
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-atenolol-fieldset-{{$record->id}}">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="atenolol-od-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('atenolol', $record->oral_medications) ? (str_contains($record->oral_medications['atenolol'], 'OD')) : false)>
                                <label class="form-check-label" for="atenolol-od-{{$record->id}}">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="atenolol-bid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('atenolol', $record->oral_medications) ? (str_contains($record->oral_medications['atenolol'], 'BID')) : false)>
                                <label class="form-check-label" for="atenolol-bid-{{$record->id}}">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="atenolol-tid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('atenolol', $record->oral_medications) ? (str_contains($record->oral_medications['atenolol'], 'TID')) : false)>
                                <label class="form-check-label" for="atenolol-tid-{{$record->id}}">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="carvedilol-fieldset-{{$record->id}}">
                <div class="row g-2 justify-content-center ml-1">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Carvedilol" id="carvedilol-{{$record->id}}" onchange="document.querySelector('#for-carvedilol-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#for-carvedilol-{{$record->id}}').focus(); document.querySelector('#for-carvedilol-{{$record->id}}').value='' "
                            @checked(array_key_exists('carvedilol', $record->oral_medications))>
                            <label class="form-check-label" for="carvedilol-{{$record->id}}">Carvedilol</label>
                            @php
                                array_key_exists('carvedilol', $record->oral_medications) 
                                ? $temp = explode(' ', $record->oral_medications['carvedilol'])
                                : $temp = ''
                            @endphp
                            <input type="text" id="for-carvedilol-{{$record->id}}" style="border: none; border-bottom: 1px solid black; width: 40%;"
                            {{ array_key_exists('carvedilol', $record->oral_medications) ? '' : 'disabled' }}
                            value="{{ array_key_exists('carvedilol', $record->oral_medications) ? ($temp !== '' ? $temp[1] : '') : '' }}">
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-carvedilol-fieldset-{{$record->id}}">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="carvedilol-od-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('carvedilol', $record->oral_medications) ? (str_contains($record->oral_medications['carvedilol'], 'OD')) : false)>
                                <label class="form-check-label" for="carvedilol-od-{{$record->id}}">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="carvedilol-bid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('carvedilol', $record->oral_medications) ? (str_contains($record->oral_medications['carvedilol'], 'BID')) : false)>
                                <label class="form-check-label" for="carvedilol-bid-{{$record->id}}">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="carvedilol-tid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('carvedilol', $record->oral_medications) ? (str_contains($record->oral_medications['carvedilol'], 'TID')) : false)>
                                <label class="form-check-label" for="carvedilol-tid-{{$record->id}}">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="metoprolol-fieldset-{{$record->id}}">
                <div class="row g-2 justify-content-center ml-1">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Metoprolol" id="metoprolol-{{$record->id}}" onchange="document.querySelector('#for-metoprolol-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#for-metoprolol-{{$record->id}}').focus(); document.querySelector('#for-metoprolol-{{$record->id}}').value='' "
                            @checked(array_key_exists('metoprolol', $record->oral_medications))>
                            <label class="form-check-label" for="metoprolol-{{$record->id}}">Metoprolol</label>
                            @php
                                array_key_exists('metoprolol', $record->oral_medications) 
                                ? $temp = explode(' ', $record->oral_medications['metoprolol'])
                                : $temp = ''
                            @endphp
                            <input type="text" id="for-metoprolol-{{$record->id}}" style="border: none; border-bottom: 1px solid black; width: 40%;"
                            {{ array_key_exists('metoprolol', $record->oral_medications) ? '' : 'disabled' }}
                            value="{{ array_key_exists('metoprolol', $record->oral_medications) ? ($temp !== '' ? $temp[1] : '') : '' }}">
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-metoprolol-fieldset-{{$record->id}}">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="metoprolol-od-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('metoprolol', $record->oral_medications) ? (str_contains($record->oral_medications['metoprolol'], 'OD')) : false)>
                                <label class="form-check-label" for="metoprolol-od-{{$record->id}}">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="metoprolol-bid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('metoprolol', $record->oral_medications) ? (str_contains($record->oral_medications['metoprolol'], 'BID')) : false)>
                                <label class="form-check-label" for="metoprolol-bid-{{$record->id}}">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="metoprolol-tid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('metoprolol', $record->oral_medications) ? (str_contains($record->oral_medications['metoprolol'], 'TID')) : false)>
                                <label class="form-check-label" for="metoprolol-tid-{{$record->id}}">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="clonidine-fieldset-{{$record->id}}">
                <div class="row g-2 justify-content-center ml-1">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Clonidine" id="clonidine-{{$record->id}}" onchange="document.querySelector('#for-clonidine-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#for-clonidine-{{$record->id}}').focus(); document.querySelector('#for-clonidine-{{$record->id}}').value='' "
                            @checked(array_key_exists('clonidine', $record->oral_medications))>
                            <label class="form-check-label" for="clonidine-{{$record->id}}">Clonidine</label>
                            @php
                                array_key_exists('clonidine', $record->oral_medications) 
                                ? $temp = explode(' ', $record->oral_medications['clonidine'])
                                : $temp = ''
                            @endphp
                            <input type="text" id="for-clonidine-{{$record->id}}" style="border: none; border-bottom: 1px solid black; width: 40%;"
                            {{ array_key_exists('clonidine', $record->oral_medications) ? '' : 'disabled' }}
                            value="{{ array_key_exists('clonidine', $record->oral_medications) ? ($temp !== '' ? $temp[1] : '') : '' }}">
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-clonidine-fieldset-{{$record->id}}">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="clonidine-od-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('clonidine', $record->oral_medications) ? (str_contains($record->oral_medications['clonidine'], 'OD')) : false)>
                                <label class="form-check-label" for="clonidine-od-{{$record->id}}">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="clonidine-bid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('clonidine', $record->oral_medications) ? (str_contains($record->oral_medications['clonidine'], 'BID')) : false)>
                                <label class="form-check-label" for="clonidine-bid-{{$record->id}}">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="clonidine-tid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('clonidine', $record->oral_medications) ? (str_contains($record->oral_medications['clonidine'], 'TID')) : false)>
                                <label class="form-check-label" for="clonidine-tid-{{$record->id}}">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="atorvastatin-fieldset-{{$record->id}}">
                <div class="row g-2 justify-content-center ml-1">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Atorvastatin" id="atorvastatin-{{$record->id}}" onchange="document.querySelector('#for-atorvastatin-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#for-atorvastatin-{{$record->id}}').focus(); document.querySelector('#for-atorvastatin-{{$record->id}}').value='' "
                            @checked(array_key_exists('atorvastatin', $record->oral_medications))>
                            <label class="form-check-label" for="atorvastatin-{{$record->id}}">Atorvastatin</label>
                            @php
                                array_key_exists('atorvastatin', $record->oral_medications) 
                                ? $temp = explode(' ', $record->oral_medications['atorvastatin'])
                                : $temp = ''
                            @endphp
                            <input type="text" id="for-atorvastatin-{{$record->id}}" style="border: none; border-bottom: 1px solid black; width: 40%;"
                            {{ array_key_exists('atorvastatin', $record->oral_medications) ? '' : 'disabled' }}
                            value="{{ array_key_exists('atorvastatin', $record->oral_medications) ? ($temp !== '' ? $temp[1] : '') : '' }}">
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-atorvastatin-fieldset-{{$record->id}}">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="atorvastatin-od-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('atorvastatin', $record->oral_medications) ? (str_contains($record->oral_medications['atorvastatin'], 'OD')) : false)>
                                <label class="form-check-label" for="atorvastatin-od-{{$record->id}}">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="atorvastatin-bid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('atorvastatin', $record->oral_medications) ? (str_contains($record->oral_medications['atorvastatin'], 'BID')) : false)>
                                <label class="form-check-label" for="atorvastatin-bid-{{$record->id}}">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="atorvastatin-tid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('atorvastatin', $record->oral_medications) ? (str_contains($record->oral_medications['atorvastatin'], 'TID')) : false)>
                                <label class="form-check-label" for="atorvastatin-tid-{{$record->id}}">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="fluvastatin-fieldset-{{$record->id}}">
                <div class="row g-2 justify-content-center ml-1">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Fluvastatin" id="fluvastatin-{{$record->id}}" onchange="document.querySelector('#for-fluvastatin-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#for-fluvastatin-{{$record->id}}').focus(); document.querySelector('#for-fluvastatin-{{$record->id}}').value='' "
                            @checked(array_key_exists('fluvastatin', $record->oral_medications))>
                            <label class="form-check-label" for="fluvastatin-{{$record->id}}">Fluvastatin</label>
                            @php
                                array_key_exists('fluvastatin', $record->oral_medications) 
                                ? $temp = explode(' ', $record->oral_medications['fluvastatin'])
                                : $temp = ''
                            @endphp
                            <input type="text" id="for-fluvastatin-{{$record->id}}" style="border: none; border-bottom: 1px solid black; width: 40%;"
                            {{ array_key_exists('fluvastatin', $record->oral_medications) ? '' : 'disabled' }}
                            value="{{ array_key_exists('fluvastatin', $record->oral_medications) ? ($temp !== '' ? $temp[1] : '') : '' }}">
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-fluvastatin-fieldset-{{$record->id}}">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="fluvastatin-od-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('fluvastatin', $record->oral_medications) ? (str_contains($record->oral_medications['fluvastatin'], 'OD')) : false)>
                                <label class="form-check-label" for="fluvastatin-od-{{$record->id}}">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="fluvastatin-bid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('fluvastatin', $record->oral_medications) ? (str_contains($record->oral_medications['fluvastatin'], 'BID')) : false)>
                                <label class="form-check-label" for="fluvastatin-bid-{{$record->id}}">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="fluvastatin-tid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('fluvastatin', $record->oral_medications) ? (str_contains($record->oral_medications['fluvastatin'], 'TID')) : false)>
                                <label class="form-check-label" for="fluvastatin-tid-{{$record->id}}">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="simvastatin-fieldset-{{$record->id}}">
                <div class="row g-2 justify-content-center ml-1">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Simvastatin" id="simvastatin-{{$record->id}}" onchange="document.querySelector('#for-simvastatin-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#for-simvastatin-{{$record->id}}').focus(); document.querySelector('#for-simvastatin-{{$record->id}}').value='' "
                            @checked(array_key_exists('simvastatin', $record->oral_medications))>
                            <label class="form-check-label" for="simvastatin-{{$record->id}}">Simvastatin</label>
                            @php
                                array_key_exists('simvastatin', $record->oral_medications) 
                                ? $temp = explode(' ', $record->oral_medications['simvastatin'])
                                : $temp = ''
                            @endphp
                            <input type="text" id="for-simvastatin-{{$record->id}}" style="border: none; border-bottom: 1px solid black; width: 40%;"
                            {{ array_key_exists('simvastatin', $record->oral_medications) ? '' : 'disabled' }}
                            value="{{ array_key_exists('simvastatin', $record->oral_medications) ? ($temp !== '' ? $temp[1] : '') : '' }}">
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-simvastatin-fieldset-{{$record->id}}">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="simvastatin-od-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('simvastatin', $record->oral_medications) ? (str_contains($record->oral_medications['simvastatin'], 'OD')) : false)>
                                <label class="form-check-label" for="simvastatin-od-{{$record->id}}">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="simvastatin-bid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('simvastatin', $record->oral_medications) ? (str_contains($record->oral_medications['simvastatin'], 'BID')) : false)>
                                <label class="form-check-label" for="simvastatin-bid-{{$record->id}}">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="simvastatin-tid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('simvastatin', $record->oral_medications) ? (str_contains($record->oral_medications['simvastatin'], 'TID')) : false)>
                                <label class="form-check-label" for="simvastatin-tid-{{$record->id}}">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="lanoxin-fieldset-{{$record->id}}">
                <div class="row g-2 justify-content-center ml-1">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Lanoxin" id="lanoxin-{{$record->id}}" onchange="document.querySelector('#for-lanoxin-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#for-lanoxin-{{$record->id}}').focus(); document.querySelector('#for-lanoxin-{{$record->id}}').value='' "
                            @checked(array_key_exists('lanoxin', $record->oral_medications))>
                            <label class="form-check-label" for="lanoxin-{{$record->id}}">Lanoxin</label>
                            @php
                                array_key_exists('lanoxin', $record->oral_medications) 
                                ? $temp = explode(' ', $record->oral_medications['lanoxin'])
                                : $temp = ''
                            @endphp
                            <input type="text" id="for-lanoxin-{{$record->id}}" style="border: none; border-bottom: 1px solid black; width: 40%;"
                            {{ array_key_exists('lanoxin', $record->oral_medications) ? '' : 'disabled' }}
                            value="{{ array_key_exists('lanoxin', $record->oral_medications) ? ($temp !== '' ? $temp[1] : '') : '' }}">
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-lanoxin-fieldset-{{$record->id}}">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="lanoxin-od-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('lanoxin', $record->oral_medications) ? (str_contains($record->oral_medications['lanoxin'], 'OD')) : false)>
                                <label class="form-check-label" for="lanoxin-od-{{$record->id}}">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="lanoxin-bid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('lanoxin', $record->oral_medications) ? (str_contains($record->oral_medications['lanoxin'], 'BID')) : false)>
                                <label class="form-check-label" for="lanoxin-bid-{{$record->id}}">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="lanoxin-tid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('lanoxin', $record->oral_medications) ? (str_contains($record->oral_medications['lanoxin'], 'TID')) : false)>
                                <label class="form-check-label" for="lanoxin-tid-{{$record->id}}">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="allopurinol-fieldset-{{$record->id}}">
                <div class="row g-2 justify-content-center ml-1">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Allopurinol" id="allopurinol-{{$record->id}}" onchange="document.querySelector('#for-allopurinol-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#for-allopurinol-{{$record->id}}').focus(); document.querySelector('#for-allopurinol-{{$record->id}}').value='' "
                            @checked(array_key_exists('allopurinol', $record->oral_medications))>
                            <label class="form-check-label" for="allopurinol-{{$record->id}}">Allopurinol</label>
                            @php
                                array_key_exists('allopurinol', $record->oral_medications) 
                                ? $temp = explode(' ', $record->oral_medications['allopurinol'])
                                : $temp = ''
                            @endphp
                            <input type="text" id="for-allopurinol-{{$record->id}}" style="border: none; border-bottom: 1px solid black; width: 40%;"
                            {{ array_key_exists('allopurinol', $record->oral_medications) ? '' : 'disabled' }}
                            value="{{ array_key_exists('allopurinol', $record->oral_medications) ? ($temp !== '' ? $temp[1] : '') : '' }}">
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-allopurinol-fieldset-{{$record->id}}">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="allopurinol-od-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('allopurinol', $record->oral_medications) ? (str_contains($record->oral_medications['allopurinol'], 'OD')) : false)>
                                <label class="form-check-label" for="allopurinol-od-{{$record->id}}">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="allopurinol-bid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('allopurinol', $record->oral_medications) ? (str_contains($record->oral_medications['allopurinol'], 'BID')) : false)>
                                <label class="form-check-label" for="allopurinol-bid-{{$record->id}}">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="allopurinol-tid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('allopurinol', $record->oral_medications) ? (str_contains($record->oral_medications['allopurinol'], 'TID')) : false)>
                                <label class="form-check-label" for="allopurinol-tid-{{$record->id}}">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="gliclazide-fieldset-{{$record->id}}">
                <div class="row g-2 justify-content-center ml-1">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Gliclazide" id="gliclazide-{{$record->id}}" onchange="document.querySelector('#for-gliclazide-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#for-gliclazide-{{$record->id}}').focus(); document.querySelector('#for-gliclazide-{{$record->id}}').value='' "
                            @checked(array_key_exists('gliclazide', $record->oral_medications))>
                            <label class="form-check-label" for="gliclazide-{{$record->id}}">Gliclazide</label>
                            @php
                                array_key_exists('gliclazide', $record->oral_medications) 
                                ? $temp = explode(' ', $record->oral_medications['gliclazide'])
                                : $temp = ''
                            @endphp
                            <input type="text" id="for-gliclazide-{{$record->id}}" style="border: none; border-bottom: 1px solid black; width: 40%;"
                            {{ array_key_exists('gliclazide', $record->oral_medications) ? '' : 'disabled' }}
                            value="{{ array_key_exists('gliclazide', $record->oral_medications) ? ($temp !== '' ? $temp[1] : '') : '' }}">
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-gliclazide-fieldset-{{$record->id}}">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="gliclazide-od-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('gliclazide', $record->oral_medications) ? (str_contains($record->oral_medications['gliclazide'], 'OD')) : false)>
                                <label class="form-check-label" for="gliclazide-od-{{$record->id}}">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="gliclazide-bid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('gliclazide', $record->oral_medications) ? (str_contains($record->oral_medications['gliclazide'], 'BID')) : false)>
                                <label class="form-check-label" for="gliclazide-bid-{{$record->id}}">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="gliclazide-tid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('gliclazide', $record->oral_medications) ? (str_contains($record->oral_medications['gliclazide'], 'TID')) : false)>
                                <label class="form-check-label" for="gliclazide-tid-{{$record->id}}">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="metformin-fieldset-{{$record->id}}">
                <div class="row g-2 justify-content-center ml-1">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Metformin" id="metformin-{{$record->id}}" onchange="document.querySelector('#for-metformin-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#for-metformin-{{$record->id}}').focus(); document.querySelector('#for-metformin-{{$record->id}}').value='' "
                            @checked(array_key_exists('metformin', $record->oral_medications))>
                            <label class="form-check-label" for="metformin-{{$record->id}}">Metformin</label>
                            @php
                                array_key_exists('metformin', $record->oral_medications) 
                                ? $temp = explode(' ', $record->oral_medications['metformin'])
                                : $temp = ''
                            @endphp
                            <input type="text" id="for-metformin-{{$record->id}}" style="border: none; border-bottom: 1px solid black; width: 40%;"
                            {{ array_key_exists('metformin', $record->oral_medications) ? '' : 'disabled' }}
                            value="{{ array_key_exists('metformin', $record->oral_medications) ? ($temp !== '' ? $temp[1] : '') : '' }}">
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-metformin-fieldset-{{$record->id}}">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="metformin-od-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('metformin', $record->oral_medications) ? (str_contains($record->oral_medications['metformin'], 'OD')) : false)>
                                <label class="form-check-label" for="metformin-od-{{$record->id}}">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="metformin-bid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('metformin', $record->oral_medications) ? (str_contains($record->oral_medications['metformin'], 'BID')) : false)>
                                <label class="form-check-label" for="metformin-bid-{{$record->id}}">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="metformin-tid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('metformin', $record->oral_medications) ? (str_contains($record->oral_medications['metformin'], 'TID')) : false)>
                                <label class="form-check-label" for="metformin-tid-{{$record->id}}">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="renvela-fieldset-{{$record->id}}">
                <div class="row g-2 justify-content-center ml-1">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Renvela" id="renvela-{{$record->id}}" onchange="document.querySelector('#for-renvela-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#for-renvela-{{$record->id}}').focus(); document.querySelector('#for-renvela-{{$record->id}}').value='' "
                            @checked(array_key_exists('renvela', $record->oral_medications))>
                            <label class="form-check-label" for="renvela-{{$record->id}}">Renvela</label>
                            @php
                                array_key_exists('renvela', $record->oral_medications) 
                                ? $temp = explode(' ', $record->oral_medications['renvela'])
                                : $temp = ''
                            @endphp
                            <input type="text" id="for-renvela-{{$record->id}}" style="border: none; border-bottom: 1px solid black; width: 40%;"
                            {{ array_key_exists('renvela', $record->oral_medications) ? '' : 'disabled' }}
                            value="{{ array_key_exists('renvela', $record->oral_medications) ? ($temp !== '' ? $temp[1] : '') : '' }}">
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-renvela-fieldset-{{$record->id}}">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="renvela-od-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('renvela', $record->oral_medications) ? (str_contains($record->oral_medications['renvela'], 'OD')) : false)>
                                <label class="form-check-label" for="renvela-od-{{$record->id}}">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="renvela-bid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('renvela', $record->oral_medications) ? (str_contains($record->oral_medications['renvela'], 'BID')) : false)>
                                <label class="form-check-label" for="renvela-bid-{{$record->id}}">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="renvela-tid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('renvela', $record->oral_medications) ? (str_contains($record->oral_medications['renvela'], 'TID')) : false)>
                                <label class="form-check-label" for="renvela-tid-{{$record->id}}">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="exforge-fieldset-{{$record->id}}">
                <div class="row g-2 justify-content-center ml-1">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Exforge" id="exforge-{{$record->id}}" onchange="document.querySelector('#for-exforge-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#for-exforge-{{$record->id}}').focus(); document.querySelector('#for-exforge-{{$record->id}}').value='' "
                            @checked(array_key_exists('exforge', $record->oral_medications))>
                            <label class="form-check-label" for="exforge-{{$record->id}}">Exforge</label>
                            @php
                                array_key_exists('exforge', $record->oral_medications) 
                                ? $temp = explode(' ', $record->oral_medications['exforge'])
                                : $temp = ''
                            @endphp
                            <input type="text" id="for-exforge-{{$record->id}}" style="border: none; border-bottom: 1px solid black; width: 40%;"
                            {{ array_key_exists('exforge', $record->oral_medications) ? '' : 'disabled' }}
                            value="{{ array_key_exists('exforge', $record->oral_medications) ? ($temp !== '' ? $temp[1] : '') : '' }}">
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-exforge-fieldset-{{$record->id}}">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="exforge-od-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('exforge', $record->oral_medications) ? (str_contains($record->oral_medications['exforge'], 'OD')) : false)>
                                <label class="form-check-label" for="exforge-od-{{$record->id}}">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="exforge-bid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('exforge', $record->oral_medications) ? (str_contains($record->oral_medications['exforge'], 'BID')) : false)>
                                <label class="form-check-label" for="exforge-bid-{{$record->id}}">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="exforge-tid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('exforge', $record->oral_medications) ? (str_contains($record->oral_medications['exforge'], 'TID')) : false)>
                                <label class="form-check-label" for="exforge-tid-{{$record->id}}">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="twynsta-fieldset-{{$record->id}}">
                <div class="row g-2 justify-content-center ml-1">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Twynsta" id="twynsta-{{$record->id}}" onchange="document.querySelector('#for-twynsta-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#for-twynsta-{{$record->id}}').focus(); document.querySelector('#for-twynsta-{{$record->id}}').value='' "
                            @checked(array_key_exists('twynsta', $record->oral_medications))>
                            <label class="form-check-label" for="twynsta-{{$record->id}}">Twynsta</label>
                            @php
                                array_key_exists('twynsta', $record->oral_medications) 
                                ? $temp = explode(' ', $record->oral_medications['twynsta'])
                                : $temp = ''
                            @endphp
                            <input type="text" id="for-twynsta-{{$record->id}}" style="border: none; border-bottom: 1px solid black; width: 40%;"
                            {{ array_key_exists('twynsta', $record->oral_medications) ? '' : 'disabled' }}
                            value="{{ array_key_exists('twynsta', $record->oral_medications) ? ($temp !== '' ? $temp[1] : '') : '' }}">
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-twynsta-fieldset-{{$record->id}}">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="twynsta-od-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('twynsta', $record->oral_medications) ? (str_contains($record->oral_medications['twynsta'], 'OD')) : false)>
                                <label class="form-check-label" for="twynsta-od-{{$record->id}}">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="twynsta-bid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('twynsta', $record->oral_medications) ? (str_contains($record->oral_medications['twynsta'], 'BID')) : false)>
                                <label class="form-check-label" for="twynsta-bid-{{$record->id}}">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="twynsta-tid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('twynsta', $record->oral_medications) ? (str_contains($record->oral_medications['twynsta'], 'TID')) : false)>
                                <label class="form-check-label" for="twynsta-tid-{{$record->id}}">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="lacipil-fieldset-{{$record->id}}">
                <div class="row g-2 justify-content-center ml-1">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Lacipil" id="lacipil-{{$record->id}}" onchange="document.querySelector('#for-lacipil-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#for-lacipil-{{$record->id}}').focus(); document.querySelector('#for-lacipil-{{$record->id}}').value='' "
                            @checked(array_key_exists('lacipil', $record->oral_medications))>
                            <label class="form-check-label" for="lacipil-{{$record->id}}">Lacipil</label>
                            @php
                                array_key_exists('lacipil', $record->oral_medications) 
                                ? $temp = explode(' ', $record->oral_medications['lacipil'])
                                : $temp = ''
                            @endphp
                            <input type="text" id="for-lacipil-{{$record->id}}" style="border: none; border-bottom: 1px solid black; width: 40%;"
                            {{ array_key_exists('lacipil', $record->oral_medications) ? '' : 'disabled' }}
                            value="{{ array_key_exists('lacipil', $record->oral_medications) ? ($temp !== '' ? $temp[1] : '') : '' }}">
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-lacipil-fieldset-{{$record->id}}">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="lacipil-od-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('lacipil', $record->oral_medications) ? (str_contains($record->oral_medications['lacipil'], 'OD')) : false)>
                                <label class="form-check-label" for="lacipil-od-{{$record->id}}">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="lacipil-bid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('lacipil', $record->oral_medications) ? (str_contains($record->oral_medications['lacipil'], 'BID')) : false)>
                                <label class="form-check-label" for="lacipil-bid-{{$record->id}}">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="lacipil-tid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('lacipil', $record->oral_medications) ? (str_contains($record->oral_medications['lacipil'], 'TID')) : false)>
                                <label class="form-check-label" for="lacipil-tid-{{$record->id}}">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="insulin-glargine-fieldset-{{$record->id}}">
                <div class="row g-2 justify-content-center ml-1">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Insulin glargine" id="insulin-glargine-{{$record->id}}" onchange="document.querySelector('#for-insulin-glargine-{{$record->id}}').toggleAttribute('disabled'); document.querySelector('#for-insulin-glargine-{{$record->id}}').focus(); document.querySelector('#for-insulin-glargine-{{$record->id}}').value='' "
                            @checked(array_key_exists('insulin-glargine', $record->oral_medications))>
                            <label class="form-check-label" for="insulin-glargine-{{$record->id}}">Insulin glargine</label>
                            @php
                                array_key_exists('insulin-glargine', $record->oral_medications) 
                                ? $temp = explode(' ', $record->oral_medications['insulin-glargine'])
                                : $temp = ''
                            @endphp
                            <input type="text" id="for-insulin-glargine-{{$record->id}}" style="border: none; border-bottom: 1px solid black; width: 20%;"
                            {{ array_key_exists('insulin-glargine', $record->oral_medications) ? '' : 'disabled' }}
                            value="{{ array_key_exists('insulin-glargine', $record->oral_medications) ? ($temp !== '' ? $temp[2] : '') : '' }}">
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-insulin-glargine-fieldset-{{$record->id}}">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="insulin-glargine-od-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('insulin-glargine', $record->oral_medications) ? (str_contains($record->oral_medications['insulin-glargine'], 'OD')) : false)>
                                <label class="form-check-label" for="insulin-glargine-od-{{$record->id}}">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="insulin-glargine-bid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('insulin-glargine', $record->oral_medications) ? (str_contains($record->oral_medications['insulin-glargine'], 'BID')) : false)>
                                <label class="form-check-label" for="insulin-glargine-bid-{{$record->id}}">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="insulin-glargine-tid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('insulin-glargine', $record->oral_medications) ? (str_contains($record->oral_medications['insulin-glargine'], 'TID')) : false)>
                                <label class="form-check-label" for="insulin-glargine-tid-{{$record->id}}">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="linagliptin-fieldset-{{$record->id}}">
                <div class="row g-2 justify-content-center ml-1">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Linagliptin 5mg" id="linagliptin-{{$record->id}}"
                            @checked(array_key_exists('linagliptin', $record->oral_medications))>
                            <label class="form-check-label" for="linagliptin-{{$record->id}}">Linagliptin 5mg</label>
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-linagliptin-fieldset-{{$record->id}}">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="linagliptin-od-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('linagliptin', $record->oral_medications) ? (str_contains($record->oral_medications['linagliptin'], 'OD')) : false)>
                                <label class="form-check-label" for="linagliptin-od-{{$record->id}}">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="linagliptin-bid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('linagliptin', $record->oral_medications) ? (str_contains($record->oral_medications['linagliptin'], 'BID')) : false)>
                                <label class="form-check-label" for="linagliptin-bid-{{$record->id}}">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="linagliptin-tid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('linagliptin', $record->oral_medications) ? (str_contains($record->oral_medications['linagliptin'], 'TID')) : false)>
                                <label class="form-check-label" for="linagliptin-tid-{{$record->id}}">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="vildagliptin-fieldset-{{$record->id}}">
                <div class="row g-2 justify-content-center ml-1">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Vildagliptin 50mg" id="vildagliptin-{{$record->id}}"
                            @checked(array_key_exists('vildagliptin', $record->oral_medications))>
                            <label class="form-check-label" for="vildagliptin-{{$record->id}}">Vildagliptin 50mg</label>
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-vildagliptin-fieldset-{{$record->id}}">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="vildagliptin-od-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('vildagliptin', $record->oral_medications) ? (str_contains($record->oral_medications['vildagliptin'], 'OD')) : false)>
                                <label class="form-check-label" for="vildagliptin-od-{{$record->id}}">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="vildagliptin-bid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('vildagliptin', $record->oral_medications) ? (str_contains($record->oral_medications['vildagliptin'], 'BID')) : false)>
                                <label class="form-check-label" for="vildagliptin-bid-{{$record->id}}">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="vildagliptin-tid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('vildagliptin', $record->oral_medications) ? (str_contains($record->oral_medications['vildagliptin'], 'TID')) : false)>
                                <label class="form-check-label" for="vildagliptin-tid-{{$record->id}}">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

            <fieldset id="glipizide-fieldset-{{$record->id}}">
                <div class="row g-2 justify-content-center ml-1">
                    <div class="col px-0">
                        <div class="form-check form-check-inline mr-0">
                            <input class="form-check-input" type="checkbox" value="Glipizide 50mg" id="glipizide-{{$record->id}}"
                            @checked(array_key_exists('glipizide', $record->oral_medications))>
                            <label class="form-check-label" for="glipizide-{{$record->id}}">Glipizide 50mg</label>
                        </div>
                    </div>
                    <div class="col-auto">
                        <fieldset id="for-glipizide-fieldset-{{$record->id}}">
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="OD" id="glipizide-od-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('glipizide', $record->oral_medications) ? (str_contains($record->oral_medications['glipizide'], 'OD')) : false)>
                                <label class="form-check-label" for="glipizide-od-{{$record->id}}">OD</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="BID" id="glipizide-bid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('glipizide', $record->oral_medications) ? (str_contains($record->oral_medications['glipizide'], 'BID')) : false)>
                                <label class="form-check-label" for="glipizide-bid-{{$record->id}}">BID</label>
                            </div>
                            <div class="form-check form-check-inline mr-0">
                                <input class="form-check-input" type="checkbox" value="TID" id="glipizide-tid-{{$record->id}}" onclick="selectUpdateOdBidTid(this, {{$record->id}})"
                                @checked(array_key_exists('glipizide', $record->oral_medications) ? (str_contains($record->oral_medications['glipizide'], 'TID')) : false)>
                                <label class="form-check-label" for="glipizide-tid-{{$record->id}}">TID</label>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>

        </div>
    </div>
</fieldset>

<hr>