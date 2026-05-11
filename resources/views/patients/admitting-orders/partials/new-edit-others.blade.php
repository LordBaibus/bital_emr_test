<div class="container-fluid">
    <div class="row">
        <div class="col-8">
            <fieldset id="oxygenation-{{$record->id}}" class="mb-2">
                <span class="font-weight-bold text-uppercase">OXYGENATION</span>
                <div class="container-fluid">
                    <div class="row g-2">
                        <div class="col-5">
                            <fieldset id="oxygenation-start-fieldset-{{$record->id}}">
                                <div class="form-check ml-2">
                                    <input class="form-check-input" type="checkbox" value="Nasal cannula" id="nasal-cannula-{{$record->id}}" 
                                        @checked(array_key_exists('start', $record->oxygenation) && array_key_exists('nasal-cannula', $record->oxygenation['start']))>
                                    <label class="form-check-label" for="nasal-cannula-{{$record->id}}">Nasal cannula</label>
                                </div>
                                <div class="form-check ml-2">
                                    <input class="form-check-input" type="checkbox" value="Face mask" id="face-mask-{{$record->id}}" 
                                        @checked(array_key_exists('start', $record->oxygenation) && array_key_exists('face-mask', $record->oxygenation['start']))>
                                    <label class="form-check-label" for="face-mask-{{$record->id}}">Face mask</label>
                                </div>
                                <div class="form-check ml-2">
                                    <input class="form-check-input" type="checkbox" value="Non-rebreathing mask" id="non-rebreathing-mask-{{$record->id}}" 
                                        @checked(array_key_exists('start', $record->oxygenation) && array_key_exists('non-rebreathing-mask', $record->oxygenation['start']))>
                                    <label class="form-check-label" for="non-rebreathing-mask-{{$record->id}}">Non-rebreathing mask</label>
                                </div>
                                <div class="form-check ml-2">
                                    <input class="form-check-input" type="checkbox" value="Venturi mask" id="venturi-mask-{{$record->id}}" 
                                        @checked(array_key_exists('start', $record->oxygenation) && array_key_exists('venturi-mask', $record->oxygenation['start']))>
                                    <label class="form-check-label" for="venturi-mask-{{$record->id}}">Venturi mask</label>
                                </div>
                                <div class="form-check ml-2">
                                    <input class="form-check-input" type="checkbox" value="HFNC" id="hfnc-{{$record->id}}" 
                                        @checked(array_key_exists('start', $record->oxygenation) && array_key_exists('hfnc', $record->oxygenation['start']))>
                                    <label class="form-check-label" for="hfnc-{{$record->id}}">HFNC</label>
                                </div>
                            </fieldset>
                        </div>
                        <div class="col-7">
                            <div class="container-fluid">
                                <div class="row g-2">
                                    <div class="col-8 pr-0">
                                        <div class="container-fluid">
                                            <fieldset id="oxygenation-at-fieldset-{{$record->id}}" class="row g-2">
                                                

                                                <div class="row ">
                                                    <!-- First Column -->
                                                    <div class="col-md-4 px-0">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" value="1 lpm" id="1-lpm-{{$record->id}}" 
                                                                @checked(array_key_exists('at', $record->oxygenation) && array_key_exists('1-lpm', $record->oxygenation['at']))>
                                                            <label class="form-check-label" for="1-lpm-{{$record->id}}">1 lpm</label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" value="2 lpm" id="2-lpm-{{$record->id}}" 
                                                                @checked(array_key_exists('at', $record->oxygenation) && array_key_exists('2-lpm', $record->oxygenation['at']))>
                                                            <label class="form-check-label" for="2-lpm-{{$record->id}}">2 lpm</label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" value="3 lpm" id="3-lpm-{{$record->id}}" 
                                                                @checked(array_key_exists('at', $record->oxygenation) && array_key_exists('3-lpm', $record->oxygenation['at']))>
                                                            <label class="form-check-label" for="3-lpm-{{$record->id}}">3 lpm</label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" value="4 lpm" id="4-lpm-{{$record->id}}" 
                                                                @checked(array_key_exists('at', $record->oxygenation) && array_key_exists('4-lpm', $record->oxygenation['at']))>
                                                            <label class="form-check-label" for="4-lpm-{{$record->id}}">4 lpm</label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" value="5 lpm" id="5-lpm-{{$record->id}}" 
                                                                @checked(array_key_exists('at', $record->oxygenation) && array_key_exists('5-lpm', $record->oxygenation['at']))>
                                                            <label class="form-check-label" for="5-lpm-{{$record->id}}">5 lpm</label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" value="8 lpm" id="8-lpm-{{$record->id}}" 
                                                                @checked(array_key_exists('at', $record->oxygenation) && array_key_exists('8-lpm', $record->oxygenation['at']))>
                                                            <label class="form-check-label" for="8-lpm-{{$record->id}}">8 lpm</label>
                                                        </div>
                                                    </div>
                                                
                                                    <!-- Second Column -->
                                                    <div class="col-md-4 px-3">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" value="10 lpm" id="10-lpm-{{$record->id}}" 
                                                                @checked(array_key_exists('at', $record->oxygenation) && array_key_exists('10-lpm', $record->oxygenation['at']))>
                                                            <label class="form-check-label" for="10-lpm-{{$record->id}}">10 lpm</label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" value="15 lpm" id="15-lpm-{{$record->id}}" 
                                                                @checked(array_key_exists('at', $record->oxygenation) && array_key_exists('15-lpm', $record->oxygenation['at']))>
                                                            <label class="form-check-label" for="15-lpm-{{$record->id}}">15 lpm</label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" value="20 lpm" id="20-lpm-{{$record->id}}" 
                                                                @checked(array_key_exists('at', $record->oxygenation) && array_key_exists('20-lpm', $record->oxygenation['at']))>
                                                            <label class="form-check-label" for="20-lpm-{{$record->id}}">20 lpm</label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" value="30 lpm" id="30-lpm-{{$record->id}}" 
                                                                @checked(array_key_exists('at', $record->oxygenation) && array_key_exists('30-lpm', $record->oxygenation['at']))>
                                                            <label class="form-check-label" for="30-lpm-{{$record->id}}">30 lpm</label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" value="35 lpm" id="35-lpm-{{$record->id}}" 
                                                                @checked(array_key_exists('at', $record->oxygenation) && array_key_exists('35-lpm', $record->oxygenation['at']))>
                                                            <label class="form-check-label" for="35-lpm-{{$record->id}}">35 lpm</label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" value="40 lpm" id="40-lpm-{{$record->id}}" 
                                                                @checked(array_key_exists('at', $record->oxygenation) && array_key_exists('40-lpm', $record->oxygenation['at']))>
                                                            <label class="form-check-label" for="40-lpm-{{$record->id}}">40 lpm</label>
                                                        </div>
                                                    </div>
                                                
                                                    <!-- Third Column -->
                                                    <div class="col-md-4 px-4">
                                                        <fieldset id="oxygenation-flow-rate-fieldset-{{$record->id}}">
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" value="24% Fio2" id="24-fio2-{{$record->id}}" 
                                                                    @checked(array_key_exists('flow-rate', $record->oxygenation) && array_key_exists('24-fio2', $record->oxygenation['flow-rate']))>
                                                                <label class="form-check-label" for="24-fio2-{{$record->id}}">24% Fio2</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" value="28% Fio2" id="28-fio2-{{$record->id}}"
                                                                    @checked(array_key_exists('flow-rate', $record->oxygenation) && array_key_exists('28-fio2', $record->oxygenation['flow-rate']))>
                                                                <label class="form-check-label" for="28-fio2-{{$record->id}}">28% Fio2</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" value="32% Fio2" id="32-fio2-{{$record->id}}" 
                                                                    @checked(array_key_exists('flow-rate', $record->oxygenation) && array_key_exists('32-fio2', $record->oxygenation['flow-rate']))>
                                                                <label class="form-check-label" for="32-fio2-{{$record->id}}">32% Fio2</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" value="40% Fio2" id="40-fio2-{{$record->id}}" 
                                                                    @checked(array_key_exists('flow-rate', $record->oxygenation) && array_key_exists('40-fio2', $record->oxygenation['flow-rate']))>
                                                                <label class="form-check-label" for="40-fio2-{{$record->id}}">40% Fio2</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" value="50% Fio2" id="50-fio2-{{$record->id}}" 
                                                                    @checked(array_key_exists('flow-rate', $record->oxygenation) && array_key_exists('50-fio2', $record->oxygenation['flow-rate']))>
                                                                <label class="form-check-label" for="50-fio2-{{$record->id}}">50% Fio2</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" value="100% Fio2" id="100-fio2-{{$record->id}}" 
                                                                    @checked(array_key_exists('flow-rate', $record->oxygenation) && array_key_exists('100-fio2', $record->oxygenation['flow-rate']))>
                                                                <label class="form-check-label" for="100-fio2-{{$record->id}}">100% Fio2</label>
                                                            </div>
                                                        </fieldset>
                                                    </div>
                                                </div>
                                                
                                        </div>
                                        
                                    </div>
                                   
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </fieldset>
        </div>
        <div class="col-4">
            <fieldset id="procedures-fieldset-{{$record->id}}" class="mb-2">
                <span class="font-weight-bold text-uppercase">PROCEDURES</span>
                <div class="form-group mb-1">
                    <input type="text" class="border border-dark" value="{{array_key_exists(0, $record->procedures) ? $record->procedures[0] : ''}}">
                </div>
                <div class="form-group mb-1">
                    <input type="text" class="border border-dark" value="{{array_key_exists(1, $record->procedures) ? $record->procedures[1] : ''}}">
                </div>
            </fieldset>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row">
        <div class="col">
            <fieldset id="referral-for-consult-fieldset-{{$record->id}}" class="mb-2">
                <span class="font-weight-bold text-uppercase">REFERRAL FOR CONSULT</span>
                <div class="container-fluid">
                    <div class="row">
                        <input type="text" class="col" value="{{array_key_exists(0, $record->referral_for_consult) ? $record->referral_for_consult[0] : ''}}">
                        <span class="mx-1">;</span>
                        <input type="text" class="col" value="{{array_key_exists(1, $record->referral_for_consult) ? $record->referral_for_consult[1] : ''}}">
                        <div class="w-100 mb-1"></div>
                        <input type="text" class="col" value="{{array_key_exists(2, $record->referral_for_consult) ? $record->referral_for_consult[2] : ''}}">
                        <span class="mx-1">;</span>
                        <input type="text" class="col" value="{{array_key_exists(3, $record->referral_for_consult) ? $record->referral_for_consult[3] : ''}}">
                    </div>
                </div>
            </fieldset>
        </div>
        <div class="col">
            <fieldset id="referral-for-comanagement-fieldset-{{$record->id}}" class="mb-2">
                <span class="font-weight-bold text-uppercase">REFERRAL FOR CO-MANAGEMENT</span>
                <div class="container-fluid">
                    <div class="row">
                        <input type="text" class="col" value="{{array_key_exists(0, $record->referral_for_comanagement) ? $record->referral_for_comanagement[0] : ''}}">
                        <span class="mx-1">;</span>
                        <input type="text" class="col" value="{{array_key_exists(1, $record->referral_for_comanagement) ? $record->referral_for_comanagement[1] : ''}}">
                        <div class="w-100 mb-1"></div>
                        <input type="text" class="col" value="{{array_key_exists(2, $record->referral_for_comanagement) ? $record->referral_for_comanagement[2] : ''}}">
                        <span class="mx-1">;</span>
                        <input type="text" class="col" value="{{array_key_exists(3, $record->referral_for_comanagement) ? $record->referral_for_comanagement[3] : ''}}">
                    </div>
                </div>
            </fieldset>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row">
        <div class="col">
            <fieldset id="second-others-fieldset-{{$record->id}}" class="mb-2">
                <span class="font-weight-bold text-uppercase">Others</span>
                <div class="container-fluid">
                    <div class="row">
                                                @php
                                $data = range(1, 1); // Creates an array [1, 2, 3]
                                $itemCount = count($data);
                            @endphp
                            @foreach (range(0, $itemCount - 1) as $index)
                        <input type="text" name="medinput" id="second_others{{$index + 1}}" 
                      autocomplete="off" 
                        value="{{ isset($record->second_others[$index]) ? $record->second_others[$index] : '' }}" 
                        style="width: 100%; padding: 0.375rem 0.75rem; border: 1px solid #ccc; border-radius: 0.25rem;">
                        @endforeach
                    </div>

                </div>
            </fieldset>
        </div>
    </div>
</div>
