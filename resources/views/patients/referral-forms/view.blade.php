<div class="modal fade" id="view-referral-form-modal-{{$record->id}}" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title"><i class="fas fa-print mx-2"></i> {{ $record->referral_number }}</h5>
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
                    <h4 class="font-weight-bold"><u>REFERRAL LETTER</u></h4>
                </div>
                
                <div class="row justify-content-center">
                    <div class="col-8">
                        <div class="row">
                            <div class="col-1">
                                <span>To:</span>
                            </div>
                            <div class="col-6">
                                <div class="border-bottom border-dark text-center">
                                    {{ $record->name_of_doctor }}
                                </div>
                                <div class="border-bottom border-dark text-center">
                                    {{ $record->specialty_of_doctor }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-center mt-5">
                    <div class="col-8">
                        <p class="text-justify text-wrap">
                            Respectfully referring my patient, <span class="px-2 border-bottom border-dark">{{ $patient->full_name }}</span>,
                            <span class="px-2 border-bottom border-dark">{{ $patient->age }}</span>, <span class="px-2 border-bottom border-dark">{{ $patient->gender }}</span>,
                            for evaluation and co-management due to:
                            <div class="px-2 border-bottom border-dark text-wrap">{{ $record->symptoms }}</div>
                        </p>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-8">
                        <div class="row">
                            <div class="col-2">
                                <span>Impression:</span>
                            </div>
                            <div class="col-10">
                                <div class="px-2 border-bottom border-dark text-wrap">{{ $record->impression }}</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-center my-3">
                    <div class="col-8">
                        <p>Others/Remarks:</p>
                        <div class="px-2 border-bottom border-dark text-wrap">
                            {{ $record->remarks }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer py-1">
                <button onclick="$('#referral-form-document-{{$record->id}}').print()" class="btn btn-success btn-sm">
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

@include('patients.referral-forms.document-template')