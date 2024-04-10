<div id="admitting-order-document-{{$record->id}}" style="display: none;">
    <div id="container" style="font-family: sans-serif; height: auto;">
        <div class="letter-heading">
            <div style="display: flex; justify-content: space-around; align-items: center;">
                <div style="text-align: center;">
                    <img src="{{ $settings->logo1_image }}" width="100" height="100" style="border-radius: 50%; padding: 10px;">
                </div>
                <div style="text-align: center; display: flex; flex-direction: column; padding: 10px; justify-content: center;">
                    <h3 style="font-weight: bold; margin: 0;">ALVIN G. PENAFIEL MD, MHA, FPCP, FPCCP</h3>
                    <p style="font-size: 1.1rem; margin: 0;">Pulmonary Medicine and Critical Care</p>
                    <div style="margin-top: 10px; font-size: 0.9rem; text-align: center;">
                        <div>
                            <span>Greencity Medical Center (room 29) Mon-Wed-Fri 2-5pm</span>
                        </div>
                        <div>
                            <span>St. John Paul II Medical Center (OPD) every Tues 3-5pm</span>
                        </div>
                        <div>
                            <span>Alphamed Building - every Thurs 3-5pm</span>
                        </div>
                    </div>
                </div>
                <div style="text-align: center;">
                    <img src="{{ $settings->logo1_image }}" width="100" height="100" style="border-radius: 50%; padding: 10px;">
                </div>
            </div>
        </div>
        <div class="letter-body" style="margin-top: 50px;">
            <div style="padding: 5px; text-align: center;">
                <h3 style="margin: 0; text-transform: uppercase;">Laboratory Request</h3>
            </div>
            <div style="width: 90%; margin: 20px auto;">
                @if($record->hematology)
                    <div style="font-weight: bold;">HEMATOLOGY</div>
                    <ul style="display: flex; flex-wrap: wrap; width: auto; margin-top: 5px;">
                        @foreach ($record->hematology as $value)
                            <li style="width: 50%; text-wrap: wrap;">{{ $value }}</li>
                        @endforeach
                    </ul>
                @endif
                @if($record->chemistry)
                    <div style="font-weight: bold;">CHEMISTRY</div>
                    <ul style="display: flex; flex-wrap: wrap; width: auto; margin-top: 5px;">
                        @foreach ($record->chemistry as $value)
                            <li style="width: 50%; text-wrap: wrap;">{{ $value }}</li>
                        @endforeach
                    </ul>
                @endif
                @if ($record->imaging_studies)
                    <div style="font-weight: bold;">IMAGING STUDIES</div>
                    <ul style="display: flex; flex-wrap: wrap; width: auto; margin-top: 5px;">
                        @foreach ($record->imaging_studies as $value)
                            <li style="width: 50%; text-wrap: wrap;">{{ $value }}</li>
                        @endforeach
                    </ul>
                @endif
                @if ($record->renal_function_test)
                    <div style="font-weight: bold;">RENAL FUNCTION TEST</div>
                    <ul style="display: flex; flex-wrap: wrap; width: auto; margin-top: 5px;">
                        @foreach ($record->renal_function_test as $value)
                            <li style="width: 50%; text-wrap: wrap;">{{ $value }}</li>
                        @endforeach
                    </ul>
                @endif
                @if ($record->urine_exam)
                    <div style="font-weight: bold;">URINE EXAM</div>
                    <ul style="display: flex; flex-wrap: wrap; width: auto; margin-top: 5px;">
                        @foreach ($record->urine_exam as $value)
                            <li style="width: 50%; text-wrap: wrap;">{{ $value }}</li>
                        @endforeach
                    </ul>
                @endif
                @if($record->therapeutic)
                    <div style="font-weight: bold;">THERAPEUTIC</div>
                    <div style="margin-left: 1rem;">
                        @if(in_array('Oxygen', $record->therapeutic))
                            <span style="padding-right: 2px;">{{ $record->therapeutic['0'] }}</span>
                        @endif
                        @if (array_key_exists('inhalation', $record->therapeutic))
                            <span style="padding-right: 2px;">{{ 'Inhalation via ' . $record->therapeutic['inhalation'] }}</span>
                        @endif
                        @php
                            $result = array_diff_key($record->therapeutic, array_flip(['0', 'inhalation']))
                        @endphp
                        @foreach ($result as $key => $item)
                            @if($key === 'lpm')
                                <span style="padding-right: 2px;">{{ $item . ' Lpm' }}</span>
                            @else
                                <span style="padding-right: 2px;">{{ $item }}</span>
                            @endif
                        @endforeach
                    </div>
                @endif
                @if($record->iv_fluid)
                    <div style="margin-top: 1rem; font-weight: bold;">{{ in_array('IV Fluid', $record->iv_fluid) ? 'IV FLUID' : ''}}</div>
                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); justify-content: center;">
                        @php
                            $ivfluidcchr = [];
                            $ivfluidinputs = [];
                            foreach ($record->iv_fluid as $key => $value) {
                                if(str_contains($key, 'cc-hr')) {
                                    array_push($ivfluidcchr, $value);
                                } else{
                                    if(str_contains($key, 'for-')) {
                                        $ivfluidinputs[ltrim($key, 'for-')] = $ivfluidinputs[ltrim($key, 'for-')] . ' ' . $value;
                                    } else {
                                        if($key !== 'insert-heplock' && $key !== 'iv-fluid') {
                                            $ivfluidinputs[$key] = $value;
                                        }
                                    }
                                }
                            }
                        @endphp
                        <div>
                            @foreach ($ivfluidinputs as $item)
                                <span style="display: block; margin-left: 1rem;">{{ $item }}</span>
                            @endforeach
                        </div>
                        <div>
                            @foreach ($ivfluidcchr as $item)
                                <span style="display: block;">{{ $item }}</span>
                            @endforeach
                        </div>
                    </div>
                    <div class="row ml-3">{{ in_array('Insert Heplock', $record->iv_fluid) ? $record->iv_fluid['insert-heplock'] : '' }}</div>
                @endif
                @if($record->oral_medications)
                    <div style="font-weight: bold; margin-top: 1rem;">ORAL MEDICATIONS</div>
                    <ul style="display: flex; flex-wrap: wrap; width: auto; margin-top: 5px;">
                        @foreach ($record->oral_medications as $value)
                            <li style="width: 50%; text-wrap: wrap;">{{ $value }}</li>
                        @endforeach
                    </ul>
                @endif
                @if($record->doctor_referral)
                    <div style="margin-top: 1rem;">For Emergency Hemodialysis once with consent</div>
                    <div style="margin-left: 1rem;">Refer to {{ $record->doctor_referral[0] }}</div>
                @endif
                @if($record->emergency_dialysis)
                    <div style="margin-top: 1rem;">{{ in_array('Bicarbonate Bath', $record->emergency_dialysis) ? 'Emergency Dialysis Prescription' : '' }}</div>
                    <div style="margin-left: 1rem;">{{ $record->emergency_dialysis['0'] }}</div>
                    <div style="margin-left: 1rem;">{{ array_key_exists('duration', $record->emergency_dialysis) ? "Duration {$record->emergency_dialysis['duration']} Hours" : '' }}</div>
                @endif
                @if ($record->anticoagulant)
                    <div style="margin-top: 1rem;">Anticoagulant</div>
                    @foreach ($record->anticoagulant as $key => $item)
                        @if ($key === 'lmwh')
                            <div style="margin-left: 1rem;">{{ $item . ' cc' }}</div>
                        @elseif ($key === 'standard-dose')
                            <div style="margin-left: 1rem;">{{ $item . ' \'U\'/hr' }}</div>
                        @elseif ($key === 'tight-heparization')
                            <div style="margin-left: 1rem;">{{ $item . ' \'U\'/hr' }}</div>
                        @else
                            <div style="margin-left: 1rem;">{{ $item }}</div>
                        @endif
                    @endforeach
                @endif
                @if ($record->lowflux_dialyzer)
                    <div style="margin-top: 1rem;">LowFlux Dialyzer</div>
                    @foreach ($record->lowflux_dialyzer as $item)
                        <div style="margin-left: 1rem;">{{ $item }}</div>
                    @endforeach
                @endif
                @if ($record->hiflux_dialyzer)
                    <div style="margin-top: 1rem;">HiFlux Dialyzer</div>
                    @foreach ($record->hiflux_dialyzer as $item)
                        <div style="margin-left: 1rem;">{{ $item }}</div>
                    @endforeach
                @endif
                @if ($record->comanagement)
                    <div style="margin-top: 1rem; margin-left: 1rem;">
                        @if(array_key_exists('refer-to', $record->comanagement))
                            Refer to 
                            {{ $record->comanagement['refer-to'] }} 
                            for evaluation & co-management
                        @endif
                    </div>
                    <div style="margin-left: 1rem;">
                        @php
                            $key = array_search('Inform me once admitted', $record->comanagement)
                        @endphp
                        @if($key)
                            {{ $record->comanagement[$key] }}
                        @endif
                    </div>
                    <div style="margin-left: 1rem;">
                        @php
                            $key = array_search('MROD to do database', $record->comanagement)
                        @endphp
                        @if($key)
                            {{ $record->comanagement[$key] }}
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>