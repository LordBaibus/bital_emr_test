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
                    <div class="text-center">
                        <img src="{{ $settings->logo1_image }}" width="100" height="100" class="rounded-circle">
                    </div>
                    <div class="text-center d-flex flex-column justify-content-center">
                        <h4 class="font-weight-bold m-0">{{ strtoupper($settings->header_report['header_title']) }}</h4>
                        <h5 class="font-weight-bold m-0">{{ $settings->header_report['header_sub'] }}</h5>
                        <div class="mt-2 text-center">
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
                    <div class="text-center">
                        <img src="{{ $settings->logo2_image }}" width="100" height="100" class="rounded-circle">
                    </div>
                </div>
                <div class="row my-4 justify-content-center">
                    <h4 class="font-weight-bold"><u>ADMITTING ORDER</u></h4>
                </div>
                <div class="row justify-content-center">
                    <div class="col-12 ml-3">
                        @if($record->hematology)
                            <div class="row font-weight-bold">HEMATOLOGY</div>
                            <ul class="d-flex flex-wrap w-auto">
                                @foreach ($record->hematology as $value)
                                    <li class="w-50 text-wrap">{{ $value }}</li>
                                @endforeach
                            </ul>
                        @endif
                        @if($record->chemistry)
                            <div class="row font-weight-bold">CHEMISTRY</div>
                            <ul class="d-flex flex-wrap w-auto">
                                @foreach ($record->chemistry as $value)
                                    <li class="w-50 text-wrap">{{ $value }}</li>
                                @endforeach
                            </ul>
                        @endif
                        @if ($record->imaging_studies)
                            <div class="row font-weight-bold">IMAGING STUDIES</div>
                            <ul class="d-flex flex-wrap w-auto">
                                @foreach ($record->imaging_studies as $value)
                                    <li class="w-50 text-wrap">{{ $value }}</li>
                                @endforeach
                            </ul>
                        @endif
                        @if ($record->renal_function_test)
                            <div class="row font-weight-bold">RENAL FUNCTION TEST</div>
                            <ul class="d-flex flex-wrap w-auto">
                                @foreach ($record->renal_function_test as $value)
                                    <li class="w-50 text-wrap">{{ $value }}</li>
                                @endforeach
                            </ul>
                        @endif
                        @if ($record->urine_exam)
                            <div class="row font-weight-bold">URINE EXAM</div>
                            <ul class="d-flex flex-wrap w-auto">
                                @foreach ($record->urine_exam as $value)
                                    <li class="w-50 text-wrap">{{ $value }}</li>
                                @endforeach
                            </ul>
                        @endif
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
                                    $result = array_diff_key($record->therapeutic, array_flip(['0', 'inhalation']))
                                @endphp
                                @foreach ($result as $key => $item)
                                    @if($key === 'lpm')
                                        <span class="pr-1">{{ $item . ' Lpm' }}</span>
                                    @else
                                        <span class="pr-1">{{ $item }}</span>
                                    @endif
                                @endforeach
                            </div>
                        @endif
                        @if($record->iv_fluid)
                            <div class="row font-weight-bold mt-3">{{ in_array('IV Fluid', $record->iv_fluid) ? 'IV FLUID' : ''}}</div>
                            <div class="row g-2 justify-content-center">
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
                            <div class="row ml-3">Refer to {{ $record->doctor_referral[0] }}</div>
                        @endif
                        @if($record->emergency_dialysis)
                            <div class="row mt-3">{{ in_array('Bicarbonate Bath', $record->emergency_dialysis) ? 'Emergency Dialysis Prescription' : '' }}</div>
                            <div class="row ml-3">{{ $record->emergency_dialysis['0'] }}</div>
                            <div class="row ml-3">{{ array_key_exists('duration', $record->emergency_dialysis) ? "Duration {$record->emergency_dialysis['duration']} Hours" : '' }}</div>
                        @endif
                        @if ($record->anticoagulant)
                            <div class="row mt-3">Anticoagulant</div>
                            @foreach ($record->anticoagulant as $key => $item)
                                @if ($key === 'lmwh')
                                    <span class="d-block ml-3">{{ $item . ' cc' }}</span>
                                @elseif ($key === 'standard-dose')
                                    <span class="d-block ml-3">{{ $item . ' \'U\'/hr' }}</span>
                                @elseif ($key === 'tight-heparization')
                                    <span class="d-block ml-3">{{ $item . ' \'U\'/hr' }}</span>
                                @else
                                    <span class="d-block ml-3">{{ $item }}</span>
                                @endif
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
                                    Refer to 
                                    {{ $record->comanagement['refer-to'] }} 
                                    for evaluation & co-management
                                @endif
                            </div>
                            <div class="row ml-3">
                                @php
                                    $key = array_search('Inform me once admitted', $record->comanagement)
                                @endphp
                                @if($key)
                                    {{ $record->comanagement[$key] }}
                                @endif
                            </div>
                            <div class="row ml-3">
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
            <div class="modal-footer py-1">
                <button onclick="$('#admitting-order-document-{{$record->id}}').print()" class="btn btn-success btn-sm">
                    <i class="fas fa-print px-1"></i>
                    Print
                </button>
                <button class="btn btn-danger btn-sm" data-dismiss="modal">
                    <i class="fas fa-times px-1"></i>
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>

@include('patients.admitting-orders.document-template')