<div class="modal fade" id="view-laboratory-request-modal-{{$record->id}}" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title"><i class="fas fa-print mx-2"></i>{{ $record->request_number }}</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="d-flex justify-content-around">
                    <div style="text-align: center;">
                    @if($owner->left_logo==null)
             <img src="{{ asset('images/white.jpg') }}" width="100" height="100" style="border-radius: 70%;">
                    @else
              <img src="{{ asset('storage/' . $owner->left_logo) }}" width="100" height="100" style="border-radius: 50%;">
                    @endif
                </div>
                <div style="text-align: center; display: flex; flex-direction: column; justify-content: center;">
                    <h2 style="font-weight: bold; margin: 0;">{{$owner->first_name }} {{$owner->middle_name}} {{$owner->last_name}}</h2>
                    <p style="font-size: 1.3rem; margin: 0;">{{$owner->specialty }}</p>
                    <div style="margin-top: 15px; font-size: 1rem; text-align: center;">
                        @php
                        $data = $owner->clinic;
                        $itemCount = count($data);
                    @endphp
                    @foreach (range(0, $itemCount - 1) as $index)
                        <div>
                                <span> {{ $owner->clinic ? $owner->clinic[$index] : ''}} Room( {{$owner->clinic ? $owner->room_number[$index] : ''}} ) {{$owner->clinic ? $owner->schedule[$index] : ''}}
                                </span>
                        </div>
                        @endforeach
                 
                </div>
             
                </div>
                <div style="text-align: center;">
                   
                
                    @if($owner->right_logo==null)
                    <img src="{{ asset('images/AlphamedLogo.png') }}" width="100" height="100" style="border-radius: 50%;">
                    @else
                  
                    <img src="{{ asset('storage/' . $owner->right_logo) }}" width="100" height="100" style="border-radius: 50%;">
                   
                    @endif
                </div>
                </div>
                <div class="row my-4 justify-content-center">
                    <h4 class="font-weight-bold"><u>LABORATORY REQUEST</u></h4>
                </div>
                <div class="col-8">
                    <div class="row font-weight-bold" style="font-size: 15px; display: flex; justify-content: center; align-items: center; width: 100%; gap:20%;">
                        <u style="flex-grow: 1; text-align: right; ">{{ $patient->first_name }} {{ $patient->middle_name }} {{ $patient->last_name }}</u>
                        <u style="font-size: 15px; text-align: right;">{{ \Carbon\Carbon::parse($record->entry_date)->format('F j, Y') }}</u>
                    </div>
                
                </div>
                <br>
                <div class="row justify-content-center">
                    <div class="col-8">
                        @if($record->packages)
                            <div class="row font-weight-bold">PACKAGES</div>
                            @foreach ($record->packages as $key => $value)
                                <div class="row font-weight-bold ml-3">{{ ucwords(str_replace('-', ' ', $key)) }}</div>
                                <ul class="d-flex flex-wrap w-auto">
                                    @foreach ($value as $item)
                                        <li class="w-50 text-wrap">{{ $item }}</li>
                                    @endforeach
                                </ul>
                            @endforeach
                        @endif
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

                        <p>
                            Please have this test done on/or before 
                            <span class="px-2 border-dark border-bottom">{{ $record->diagnostic_date }}</span> 
                            at 
                            <span class="px-2 border-dark border-bottom">{{ $record->diagnostic_at }}</span>
                        </p>

                        <div class="row font-weight-bold">INSTRUCTIONS</div>
                        <div>{{ $record->instruction }}</div>
                    </div>
                </div>
                
            </div>
            <div class="modal-footer py-1">
                <button onclick="$('#laboratory-request-document-{{$record->id}}').print()" class="btn btn-success btn-sm">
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

@include('patients.laboratory-requests.document-template')