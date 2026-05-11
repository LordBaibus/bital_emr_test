<div class="modal fade" id="view-out-patient-modal-{{$record->id}}" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-2 text-white align-items-center">
                <h5 class="modal-title"><i class="fas fa-print mx-2"></i>{{ $record->certificate_number }}</h5>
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
                    <h4 class="font-weight-bold"><u>MEDICAL CERTIFICATE</u></h4>
                </div>
                <div class="row justify-content-center">
                    <div class="col-8 text-right">
                        <span class="mr-2">Certificate No.</span> 
                        <span class="px-2 border-bottom border-dark">{{ $record->certificate_number }}</span>
                    </div>
                </div>

                <div class="row justify-content-center">
                    <div class="col-8" style="font-weight: bold;">
                        {{ \Carbon\Carbon::parse($record->date_of_med)->format('j F Y') }}
                    </div>
                </div>
                <br>
                <div class="row justify-content-center">
                    <div class="col-8">To Whom It May Concern,</div>
                </div>

                <div class="row justify-content-center mt-4">
                    <div class="col-7">
                        <p class="text-justify text-wrap">
                            This is to certify that <span class="border-bottom border-dark px-3">{{ $patient->full_name }}</span>, 
                            <span class="border-bottom border-dark px-3">{{ $patient->age }}</span>,
                            resident of <span class="border-bottom border-dark px-3">{{ $patient->address }}</span> was seen and examined at the clinic
                            on <span class="border-bottom border-dark px-3">{{ $record->date_of_consult->format('m/d/Y') }}</span> and was diagnosed to have:
                        </p>
                        <p class="text-justify text-wrap mb-0">
                            <span class="border-bottom border-dark px-3">{{ $record->diagnosis }}</span>
                        </p>

                     
                        <p class="text-justify text-wrap mt-5 mb-0">
                            Operation:
                            <span class="border-bottom border-dark px-3">{{ $record->operation }}</span>
                        </p>
                        <p class="text-justify text-wrap mt-5 mb-0">
                            This certification is issued upon the request of the patient
                            for whatever purpose/s it may serve
                            <span class="border-bottom border-dark px-3">{{ $record->disclaimer }}</span>
                        </p>
                       
                            
                        <p class="text-justify text-wrap mt-5 mb-0">
                            Remarks:
                            <span class="border-bottom border-dark px-3">{{ $record->remarks }}</span>
                        </p>
                    </div>
                </div>

                <div class="row mt-5 mb-2 justify-content-center">
                    <div style="font-size: 0.8rem;">
                        Greecity Medical Center clinic, Jose Abad Santos Avenue, CSFP; tel: 09429744142
                    </div>
                    <div style="font-size: 0.8rem;">
                        St. John Paul II Medical Center, Concepcion-Magalang Road, Magalang, Pampanga; tel: 09193168449
                    </div>
                    <div style="font-size: 0.8rem;">
                        Alphamed Building, MacArthur Highway, City of San Fernando; tel: 09429744142
                    </div>
                </div>
            </div>
            <div class="modal-footer py-1">
            
                <button onclick="$('#in-patient-document-{{$record->id}}').print()" class="btn btn-success btn-sm">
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

@include('patients.medical-certificates.out-patients.document-template')