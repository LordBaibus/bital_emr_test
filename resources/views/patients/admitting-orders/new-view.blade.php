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
                <div class="container-fluid">
                    <div class="d-flex justify-content-around">
                    <!-- Left Logo -->
                    <div class="text-center">
                        <img src="{{ $owner->left_logo ? asset('storage/' . $owner->left_logo) : asset('images/white.jpg') }}" width="100" height="100" style="border-radius: 50%;">
                    </div>
                    <!-- Owner Info -->
                    <div class="text-center d-flex flex-column justify-content-center">
                        <h2 style="font-weight: bold; margin: 0;">{{$owner->first_name }} {{$owner->middle_name}} {{$owner->last_name}}</h2>
                        <p style="font-size: 1.3rem; margin: 0;">{{$owner->specialty }}</p>
                        <div class="mt-2 text-center">
                            @foreach ($owner->clinic as $index => $clinic)
                                <div>
                                    <span>{{ $clinic }} Room( {{$owner->room_number[$index] ?? 'N/A'}} ) {{$owner->schedule[$index] ?? 'N/A'}} </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <!-- Right Logo -->
                    <div>
                        <img src="{{ $owner->right_logo ? asset('storage/' . $owner->right_logo) : asset('images/AlphamedLogo.png') }}" width="100" height="100" style="border-radius: 50%;">
                    </div>
                </div>

                <!-- Patient Information -->
                <div class="row mb-1">
                    <div class="col">
                        <span>Date: <span class="px-2 border-bottom border-dark">{{ $record->date_created?->format('m/d/Y') }}</span></span>
                    </div>
                </div>
                <div class="row mb-1">
                    <div class="col">
                        <span>Name: <span class="px-2 border-bottom border-dark">{{ $record->patient?->full_name }}</span></span>
                    </div>
                    <div class="col-3">
                        <span>Age: <span class="px-2 border-bottom border-dark">{{ $record->patient?->age }}</span></span>
                    </div>
                    <div class="col-2">
                        <span>Gender: <span class="px-2 border-bottom border-dark">{{ $record->patient?->gender }}</span></span>
                    </div>
                    <div class="col-2">
                        <span>Status: <span class="px-2 border-bottom border-dark">{{ $record->patient?->civil_status }}</span></span>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <span>Address: <span class="px-2 border-bottom border-dark">{{ $record->patient?->address }}</span></span>
                    </div>
                </div>

                <!-- Admitting Order -->
                <div class="row my-4 justify-content-center">
                    <h4 class="font-weight-bold"><u>ADMITTING ORDER</u></h4>
                </div>
                <div class="row">
                    <div class="col">
                        <span><span class="font-weight-bold">ADMISSION:</span> Please admit patient under the service of <span class="px-2 border-bottom border-dark">{{ $record->admission }}</span></span>
                    </div>
                    <div class="w-100"></div>

                    <div class="col-2"><span class="font-weight-bold">DIET:</span></div>
                    <div class="col text-wrap">
                        @foreach ($record->diet as $item)
                            <span class="px-2 border-bottom border-dark">{{ $item }}</span>@if (!$loop->last), @endif
                        @endforeach
                    </div>
                    <div class="w-100 mb-2"></div>

                    <div class="col-2"><span class="font-weight-bold">MONITOR:</span></div>
                    <div class="col text-wrap">
                        @foreach ($record->monitor as $item)
                            <span class="px-2 border-bottom border-dark">{{ $item }}</span>@if (!$loop->last), @endif
                        @endforeach
                    </div>
                    <div class="w-100 mb-2"></div>

                    <div class="col-2"><span class="font-weight-bold">IV FLUID:</span></div>
                    <div class="col text-wrap">
                        <span>Start</span>
                        @foreach ($record->iv_fluid['start'] as $item)
                            <span class="px-2 border-bottom border-dark">{{ $item }}</span>@if (!$loop->last), @endif
                        @endforeach
                        <span>to infuse at</span>
                        @foreach ($record->iv_fluid['at'] as $item)
                            <span class="px-2 border-bottom border-dark">{{ $item }}</span>@if (!$loop->last), @endif
                        @endforeach
                    </div>
                    <div class="w-100 mb-2"></div>

                    <!-- Repeat for tests and other categories -->
                    @foreach (['hematology', 'chemistry', 'imaging_studies', 'microscopy', 'others'] as $testType)
                        <div class="col-3"><span class="font-weight-bold">TESTS ({{ strtoupper($testType) }}):</span></div>
                        <div class="col text-wrap">
                            @foreach ($record->$testType as $item)
                                <span class="px-2 border-bottom border-dark">{{ $item }}</span>@if (!$loop->last), @endif
                            @endforeach
                        </div>
                        <div class="w-100 mb-2"></div>
                    @endforeach
                    
                    <div class="col-2"><span class="font-weight-bold">MEDICATIONS:</span></div>
                    <div class="form-group row mb-1" style="margin-top: -10px; margin-left: 10px;">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                            <!-- Medications Column -->
                            <div>
                         
                                @if(isset($record->medications) && !empty($record->medications) && $record->medications != [null])
                                    <ul class="list-unstyled" style="margin-top: 10px;">
                                        @foreach ($record->medications as $medical)
                                        @if (!empty($medical)) <!-- Check if the remark is not empty -->
                                        <li style="list-style-type: none;">
                                            <label class="form-label" style="font-weight: normal;">
                                                {{ $medical }} 
                                            </label>
                                        </li>
                                    @endif
                                        @endforeach
                                    </ul>
                                @else
                                    <span>No medications listed.</span>
                                @endif
                            </div>
                    
                            <!-- Medication Remarks Column -->
                            <div>
                             
                                @if(isset($record->medicationremark) && !empty($record->medicationremark) && $record->medicationremark != [null])
                                    <ul class="list-unstyled" style="margin-top: 10px;">
                                        @foreach ($record->medicationremark as $remark)
                                        @if (!empty($remark)) <!-- Check if the remark is not empty -->
                                            <li style="list-style-type: none;">
                                                <label class="form-label" style="font-weight: normal;">
                                                    {{ $remark }} 
                                                </label>
                                            </li>
                                        @endif
                                    @endforeach
                                    </ul>
                                @else
                                    <span>No remarks listed.</span>
                                @endif
                            </div>
                        </div>
                    </div>


                    <!-- Procedures and referrals -->
                    <div class="col-3"><span class="font-weight-bold">PROCEDURES:</span></div>
                    <div class="col text-wrap">
                        @foreach ($record->procedures as $item)
                            <span class="px-2 border-bottom border-dark">{{ $item }}</span>@if (!$loop->last), @endif
                        @endforeach
                    </div>
                    <div class="w-100 mb-2"></div>

                    <div class="col-5"><span class="font-weight-bold">REFERRAL FOR CONSULT:</span></div>
                    <div class="col text-wrap">
                        @foreach ($record->referral_for_consult as $item)
                            <span class="px-2 border-bottom border-dark">{{ $item }}</span>@if (!$loop->last), @endif
                        @endforeach
                    </div>
                    <div class="w-100 mb-2"></div>

                    <div class="col-5"><span class="font-weight-bold">REFERRAL FOR CO-MANAGEMENT:</span></div>
                    <div class="col text-wrap">
                        @foreach ($record->referral_for_comanagement as $item)
                            <span class="px-2 border-bottom border-dark">{{ $item }}</span>@if (!$loop->last), @endif
                        @endforeach
                    </div>
                    <div class="w-100 mb-2"></div>

                    <div class="col">
                        <span>Please inform me once admitted.</span>
                    </div>
                    <div class="w-100 mb-2"></div>

                    <div class="col">
                        <span>MROD to do database.</span>
                    </div>
                    <div class="w-100 mb-2"></div>

                    <div class="col">
                        <div class="d-flex justify-content-end flex-wrap">
                            <span class="px-4 border-bottom border-dark">{{ $owner?->full_name }}</span>
                            <div class="w-100"></div>
                            <span>Attending Physician</span>
                            <div class="w-100"></div>
                            <span>License no. {{ $owner?->prc_license }}</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        
        <div class="modal-footer py-1">
            <button onclick="$('#admitting-order-document-{{$record->id}}').print('admitting-orders')" class="btn btn-success btn-sm">
                <i class="fas fa-print px-1"></i> Print
            </button>
            <button class="btn btn-danger btn-sm" data-dismiss="modal">
                <i class="fas fa-times px-1"></i> Cancel
            </button>
        </div>
    </div>
    
</div>
</div>

@include('patients.admitting-orders.new-document-template')