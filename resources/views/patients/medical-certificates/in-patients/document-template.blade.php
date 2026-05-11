<div id="in-patient-document-{{$record->id}}" style="display: none;">
    <div id="container" style="font-family: sans-serif; height: auto;">
        <div class="letter-heading">
            <div style="display: flex; justify-content: space-around; align-items: center;">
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
        </div>
        <div class="letter-body" style="margin-top: 30px;">
            <div style="padding: 5px; text-align: center;">
                <h3 style="margin: 0; text-transform: uppercase;">Medical Certificate</h3>
            </div>
            <div style="width: 70%; margin: 50px auto;">
                <div style="text-align: right;">
                    <span>Certificate No. : <span style="border-bottom: 1px solid black; padding: 0 10px;">{{ $record->certificate_number }}</span></span>
                </div>
                <div>
                    <span style="font-weight: bold;">  {{ \Carbon\Carbon::parse($record->date_of_med)->format('j F Y') }}</span>
                </div>
                <br>
                <div>
                    <span>To Whom It May Concern,</span>
                </div>
                <div style="margin-top: 50px;">
                    <p style="text-wrap: wrap; line-height: 1.5;">
                        This is to certify that, <span style="border-bottom: 1px solid black; padding: 0 10px;">{{ $patient->full_name }}</span>,
                        <span style="border-bottom: 1px solid black; padding: 0 10px;">{{ $patient->age }}</span>, a resident of 
                        <span style="border-bottom: 1px solid black; padding: 0 10px;">{{ $patient->address }}</span>,
                        was confined at  <span style="border-bottom: 1px solid black; padding: 0 10px;">{{ $record->confine}}</span> from
                        <span style="border-bottom: 1px solid black; padding: 0 10px;">
                            {{ $record->date_of_admission->format('d F Y') }}
                        </span>
                         to
                         <span style="border-bottom: 1px solid black; padding: 0 10px;">
                            {{ $record->date_of_discharge->format('d F Y') }}
                        </span>
                       due to
                    </p>
                </div>
                <div style="margin-top: 10px;">
                  
                    <div style="margin-top: 50px;">
                        <div style="font-weight: bold;">  Diagnosis:</div>
                        <span style="margin-top: 10px; overflow-wrap: break-word; border-bottom: 1px solid black; padding: 0 5px;">{{ $record->diagnosis }}</span>
                    </div>
                    <div style="margin-top: 50px;">
                        <div style="font-weight: bold;"> Operation:</div>
                        <span style="margin-top: 10px; overflow-wrap: break-word; border-bottom: 1px solid black; padding: 0 5px;">{{ $record->operation }}</span>
                    </div>
                    <div style="margin-top: 50px;">
                        <div style="font-weight: bold;"> Remarks:</div>
                        <span style="margin-top: 10px; overflow-wrap: break-word; border-bottom: 1px solid black; padding: 0 5px;">{{ $record->remarks }}</span>
                    </div>
                 
                </div>
            
                <div style="margin-top: 30px;">
                    <p>
                        This certification is issued upon the request of the patient for whatever purpose/s it may serve
       
                        <span style="margin-top: 10px; overflow-wrap: break-word; border-bottom: 1px solid black; padding: 0 5px;">{{ $record->disclaimer }}</span>
                    </p>
                </div>
            </div>
        </div>
        <div class="letter-footer" style="margin: 50px auto 0 auto;">
            <div style="display: grid; grid-template-columns: 2fr 1.5fr;">
                <div style="grid-column-start: 2; grid-column-end: 3; padding: 10px;">
                    <div style="border-bottom: 1px solid black; width: 80%; text-align: center;">{{ $record->attending_physician }} , MD</div>
                    <div style="margin-left: 15px; margin-top: 10px;">License #: <span style="border-bottom: 1px solid black; padding: 0 5px;">{{ $record->license }}</span></div>
                    <div style="margin-left: 15px; margin-top: 10px;">PTR #: <span style="border-bottom: 1px solid black; padding: 0 5px;">{{ $record->ptr }}</span></div>
                </div>
            </div>
            <div style="bottom: 0; left: 0; right: 0; margin-left: auto; margin-right: auto; width: 80%; text-align: center;">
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
    </div>
</div>