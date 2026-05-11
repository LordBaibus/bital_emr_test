<div class="modal fade" id="view-medical-clearance-modal-{{$record->id}}" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title"><i class="fas fa-print mx-2"></i> {{ $record->clearance_number }}</h5>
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
                    <h4 class="font-weight-bold"><u>MEDICAL CLEARANCE</u></h4>
                </div>
                <div class="row justify-content-center">
                    <div class="col-10">
                        <div class="d-flex flex-wrap justify-content-between">
                            <div>Name: <span class="border-bottom border-dark px-2">{{ $patient->full_name }}</span></div>
                            <div>Age: <span class="border-bottom border-dark px-2">{{ $patient->age }}</span></div>
                            <div>Sex: <span class="border-bottom border-dark px-2">{{ $patient->gender }}</span></div>
                            <div>Date: <span class="border-bottom border-dark px-2">{{ $record->date_of_clearance->format('m/d/Y') }}</span></div>
                            <div>Address: <span class="border-bottom border-dark px-2">{{ $patient->address }}</span></div>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-10">
                        <div class="mt-5">
                            <p class="text-justify text-wrap">
                                Thank you for referring {{ $patient->gender === 'Male' ? 'Mr.' : 'Ms.' }} 
                                <span class="border-bottom border-dark px-3">{{ $patient->full_name }}</span>, 
                                <span class="border-bottom border-dark px-3">{{ $patient->age }}</span>,
                                <span class="border-bottom border-dark px-3">{{ $patient->gender }}</span>
                            </p>
                            <p class="text-justify text-wrap">
                                She is being referred due to: <span class="border-bottom border-dark px-3">{{ $record->symptoms }}</span>
                            </p>
                            <p class="text-justify text-wrap mb-2">
                                <span class="font-weight-bold">Salient Features:</span>
                                <div class="border-bottom border-dark px-3">
                                    {{ $record->salient_features }}
                                </div>
                            </p>
                            <div class="text-justify text-wrap row g-2 mb-3">
                                <div class="col-2">
                                    <span class="font-weight-bold">Diagnosis:</span>
                                </div>
                                <div class="col-10 text-wrap">
                                    <div class="border-bottom border-dark px-3">{{ $record->diagnosis }}</div>
                                </div>
                            </div>
                            <div class="text-justify text-wrap row g-2 mb-3">
                                <div class="col-2">
                                    <span style="font-weight: bold;">Others:</span>
                                </div>
                                <div class="col-10 text-wrap">
                                    <div class="border-bottom border-dark px-3">{{ $record->others }}</div>
                                </div>
                            </div>
                            <p class="text-justify text-wrap mb-1">
                                <span class="font-weight-bold">Recommendations:</span>
                                @foreach ($record->recommendation as $item)
                                    @if($item === 'May go ahead with contemplated surgery')
                                        <div class="ml-3">{{ $item }}</div>
                                    @elseif($item === 'May go ahead with contemplated CT Scan with contrast')
                                        <div class="ml-3">{{ $item }}</div>
                                    @else  
                                        <div class="ml-5">{{ $item }}</div>
                                    @endif
                                @endforeach
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer py-1">
                <button onclick="$('#medical-clearance-document-{{$record->id}}').print()" class="btn btn-success btn-sm">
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

@include('patients.medical-clearances.document-template')