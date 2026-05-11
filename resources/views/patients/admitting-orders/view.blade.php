<div class="modal fade" id="view-admitting-order-modal-{{$record->id}}" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title"><i class="fas fa-print mx-2"></i>{{ $record->order_number }}</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="d-flex justify-content-around">
                    @foreach ($owner->logo as $logo)
                        <div style="text-align: center;">
                            <img src="{{ asset($logo) }}" width="100" height="100" style="border-radius: 50%;">
                        </div>
                    @endforeach
                    <div style="text-align: center; display: flex; flex-direction: column; justify-content: center;">
                        <h2 style="font-weight: bold; margin: 0;">{{ $owner->first_name }} {{ $owner->middle_name }} {{ $owner->last_name }}</h2>
                        <p style="font-size: 1.3rem; margin: 0;">{{ $owner->specialty }}</p>
                        <div style="margin-top: 15px; font-size: 1rem; text-align: center;">
                            @foreach ($owner->clinic as $index => $clinic)
                                <div>
                                    <span>{{ $clinic }} Room( {{ $owner->room_number[$index] ?? 'N/A' }} ) {{ $owner->schedule[$index] ?? 'N/A' }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="row my-4 justify-content-center">
                    <h4 class="font-weight-bold"><u>ADMITTING ORDER</u></h4>
                </div>
                <div class="row justify-content-center">
                    <div class="col-12 ml-3">
                        @foreach (['hematology', 'chemistry', 'imaging_studies', 'renal_function_test', 'urine_exam'] as $test)
                            @if($record->$test)
                                <div class="row font-weight-bold">{{ strtoupper(str_replace('_', ' ', $test)) }}</div>
                                <ul class="d-flex flex-wrap w-auto">
                                    @foreach ($record->$test as $value)
                                        <li class="w-50 text-wrap">{{ $value }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        @endforeach
                        @if($record->therapeutic)
                            <div class="row font-weight-bold">THERAPEUTIC</div>
                            <div class="row ml-3">
                                @if(in_array('Oxygen', $record->therapeutic))
                                    <span class="pr-1">{{ $record->therapeutic['0'] }}</span>
                                @endif
                                @if (array_key_exists('inhalation', $record->therapeutic))
                                    <span class="pr-1">{{ 'Inhalation via ' . $record->therapeutic['inhalation'] }}</span>
                                @endif
                                @php
                                    $result = array_diff_key($record->therapeutic, array_flip(['0', 'inhalation']));
                                @endphp
                                @foreach ($result as $key => $item)
                                    <span class="pr-1">{{ $key === 'lpm' ? $item . ' Lpm' : $item }}</span>
                                @endforeach
                            </div>
                        @endif
                        @if($record->iv_fluid)
                            <div class="row font-weight-bold mt-3">{{ in_array('IV Fluid', $record->iv_fluid) ? 'IV FLUID' : '' }}</div>
                            <div class="row g-2 justify-content-center">
                                @php
                                    $ivfluidcchr = [];
                                    $ivfluidinputs = [];
                                    foreach ($record->iv_fluid as $key => $value) {
                                        if(str_contains($key, 'cc-hr')) {
                                            array_push($ivfluidcchr, $value);
                                        } else {
                                            if(str_contains($key, 'for-')) {
                                                $ivfluidinputs[ltrim($key, 'for-')] = trim(($ivfluidinputs[ltrim($key, 'for-')] ?? '') . ' ' . $value);
                                            } else {
                                                if($key !== 'insert-heplock' && $key !== 'iv-fluid') {
                                                    $ivfluidinputs[$key] = $value;
                                                }
                                            }
                                        }
                                    }
                                @endphp
                                <div class="col-6">
                                    @foreach ($ivfluidinputs as $item)
                                        <span class="d-block ml-3">{{ $item }}</span>
                                    @endforeach
                                </div>
                                <div class="col-6">
                                    @foreach ($ivfluidcchr as $item)
                                        <span class="d-block">{{ $item }}</span>
                                    @endforeach
                                </div>
                            </div>
                            <div class="row ml-3">{{ in_array('Insert Heplock', $record->iv_fluid) ? $record->iv_fluid['insert-heplock'] : '' }}</div>
                        @endif
                        @if($record->oral_medications)
                            <div class="row font-weight-bold mt-3">ORAL MEDICATIONS</div>
                            <ul class="d-flex flex-wrap w-auto">
                                @foreach ($record->oral_medications as $value)
                                    <li class="w-50 text-wrap">{{ $value }}</li>
                                @endforeach
                            </ul>
                        @endif
                        @if($record->doctor_referral)
                            <div class="row mt-3">For Emergency Hemodialysis once with consent</div>
                            <div class="row ml-3">Refer to {{ $record->doctor_referral[0] ?? 'N/A' }}</div>
                        @endif
                        @if($record->emergency_dialysis)
                            <div class="row mt-3">{{ in_array('Bicarbonate Bath', $record->emergency_dialysis) ? 'Emergency Dialysis Prescription' : '' }}</div>
                            <div class="row ml-3">{{ $record->emergency_dialysis['0'] ?? 'N/A' }}</div>
                            <div class="row ml-3">{{ array_key_exists('duration', $record->emergency_dialysis) ? "Duration {$record->emergency_dialysis['duration']} Hours" : '' }}</div>
                        @endif
                        @if ($record->anticoagulant)
                            <div class="row mt-3">Anticoagulant</div>
                            @foreach ($record->anticoagulant as $key => $item)
                                <span class="d-block ml-3">{{ $key === 'lmwh' ? $item . ' cc' : ($key === 'standard-dose' || $key === 'tight-heparization' ? $item . ' \'U\'/hr' : $item) }}</span>
                            @endforeach
                        @endif
                        @if ($record->lowflux_dialyzer)
                            <div class="row mt-3">LowFlux Dialyzer</div>
                            @foreach ($record->lowflux_dialyzer as $item)
                                <span class="d-block ml-3">{{ $item }}</span>
                            @endforeach
                        @endif
                        @if ($record->hiflux_dialyzer)
                            <div class="row mt-3">HiFlux Dialyzer</div>
                            @foreach ($record->hiflux_dialyzer as $item)
                                <span class="d-block ml-3">{{ $item }}</span>
                            @endforeach
                        @endif
                        @if ($record->comanagement)
                            <div class="row mt-3 ml-3">
                                @if(array_key_exists('refer-to', $record->comanagement))
                                    Refer to {{ $record->comanagement['refer-to'] }} for evaluation & co-management
                                @endif
                            </div>
                            @foreach (['Inform me once admitted', 'MROD to do database'] as $searchTerm)
                                @php
                                    $key = array_search($searchTerm, $record->comanagement);
                                @endphp
                                <div class="row ml-3">
                                    @if($key !== false)
                                        {{ $record->comanagement[$key] }}
                                    @endif
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
            <div class="modal-footer py-1">
                <button onclick="$('#admitting-order-document-{{$record->id}}').print()" class="btn btn-success btn-sm">
                    <i class="fas fa-print px-1"></i> Print
                </button>
                <button class="btn btn-danger btn-sm" data-dismiss="modal">
                    <i class="fas fa-times px-1"></i> Cancel
                </button>
            </div>
        </div>
    </div>
</div>

@include('patients.admitting-orders.document-template')