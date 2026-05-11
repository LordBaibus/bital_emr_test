<div id="operative-technique-document-{{$record->id}}" style="display: none;">
    <div id="container" style="font-family: sans-serif; border: 1px solid black; height: 100%;">
        <div class="letter-heading" style="padding: 15px 0;">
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
        <div class="letter-body">
            <div style="border: 1px solid black; padding: 5px 0; text-align: center;">
                <h3 style="margin: 0; text-transform: uppercase;">Operative Record</h3>
            </div>
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); border-bottom: 1px solid black;">
                <div style="border-right: 1px solid black; padding: 2px;">
                    <span style="display: block;">Surgeon</span>
                    <p style="margin: 5px; text-wrap: wrap;"><span style="opacity: 0;">-</span>{{ $record->surgeon }}</p>
                </div>
                <div style="border-right: 1px solid black; padding: 2px;">
                    <span style="display: block;">First Assistant Surgeon</span>
                    <p style="margin: 5px; text-wrap: wrap;"><span style="opacity: 0;">-</span>{{ $record->first_assistant_surgeon }}</p>
                </div>
                <div style="padding: 2px;">
                    <span style="display: block;">Second Assistant Surgeon</span>
                    <p style="margin: 5px; text-wrap: wrap;"><span style="opacity: 0;">-</span>{{ $record->second_assistant_surgeon }}</p>
                </div>
            </div>
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); border-bottom: 1px solid black;">
                <div style="border-right: 1px solid black; padding: 2px;">
                    <span style="display: block;">Anesthesiologist</span>
                    <p style="margin: 5px; text-wrap: wrap;"><span style="opacity: 0;">-</span>{{ $record->anesthesiologist }}</p>
                </div>
                <div style="border-right: 1px solid black; padding: 2px;">
                    <span style="display: block;">Anesthesia</span>
                    <p style="margin: 5px; text-wrap: wrap;"><span style="opacity: 0;">-</span>{{ $record->anesthesia }}</p>
                </div>
                <div style="display: grid; grid-template-rows: repeat(2, 1fr)">
                    <div style="padding: 2px; border-bottom: 1px solid black;">
                        <span style="margin-right: 5px;">Anesthesia Started</span>
                        <span style="float: right; margin-right: 10px;">{{ Carbon\Carbon::parse($record->anesthesia_started)->format('h:i A') }}</span>
                    </div>
                    <div style="padding: 2px;">
                        <span style="margin-right: 5px;">Anesthesia Ended</span>
                        <span style="float: right; margin-right: 10px;">{{ Carbon\Carbon::parse($record->anesthesia_ended)->format('h:i A') }}</span>
                    </div>
                </div>
            </div>
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); border-bottom: 1px solid black;">
                <div style="border-right: 1px solid black; padding: 2px;">
                    <span style="display: block;">Scrub Nurse</span>
                    <p style="margin: 5px; text-wrap: wrap;"><span style="opacity: 0;">-</span>{{ $record->scrub_nurse }}</p>
                </div>
                <div style="border-right: 1px solid black; padding: 2px;">
                    <span style="display: block;">Circulating Nurse</span>
                    <p style="margin: 5px; text-wrap: wrap;"><span style="opacity: 0;">-</span>{{ $record->circulating_nurse }}</p>
                </div>
                <div style="display: grid; grid-template-rows: repeat(2, 1fr)">
                    <div style="padding: 2px; border-bottom: 1px solid black;">
                        <span style="margin-right: 5px;">Operation Started</span>
                        <span style="float: right; margin-right: 10px;">{{ Carbon\Carbon::parse($record->operation_started)->format('h:i A') }}</span>
                    </div>
                    <div style="padding: 2px;">
                        <span style="margin-right: 5px;">Operation Ended</span>
                        <span style="float: right; margin-right: 10px;">{{ Carbon\Carbon::parse($record->operation_ended)->format('h:i A') }}</span>
                    </div>
                </div>
            </div>
            <div style="border-bottom: 1px solid black;">
                <span style="display: block;">Initial Operative Diagnosis</span>
                <span style="margin: 5px; text-wrap: wrap;"><span style="opacity: 0;">-</span>{{ $record->initial_operative_diagnosis }}</span>
            
            </div>
    
            <div style="border-bottom: 1px solid black;">
                <span style="display: block;">Final Operative Diagnosis</span>
                <p style="margin: 5px; text-wrap: wrap;"><span style="opacity: 0;">-</span>{{ $record->final_operative_diagnosis }}</p>
            </div>
            <div style="border-bottom: 1px solid black;">
                <span style="display: block;">Operation Performed</span>
                <p style="margin: 5px; text-wrap: wrap;"><span style="opacity: 0;">-</span>{{ $record->operation_performed }}</p>
            </div>
            <div style="display: grid; grid-template-columns: 2.5fr 1fr; border-bottom: 1px solid black;">
                <div style="border-right: 1px solid black; padding: 2px;">
                    <span style="display: block;">Specimen</span>
                    <p style="margin: 5px; text-wrap: wrap;">{{ $record->specimen }}</p>
                </div>
                <div style="padding: 2px;">
                    <span style="display: block;">For Histopath</span>
                    <input type="checkbox" {{ $record->histopath === 'Yes' ? 'checked' : '' }} style="margin-left: 10px;"> Yes
                    <input type="checkbox" {{ $record->histopath === 'No' ? 'checked' : '' }} style="margin-left: 5px;"> No
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1.5fr 1fr;">
                <div style="margin-bottom: 5px;">
                    <span style="display: block;">Operative Technique and Findings</span>
                </div>
                <div style="padding: 10px;">
                    <span style="margin-right: 5px;">Date Performed</span>
                    <span style="border-bottom: 1px solid black;  padding: 0 60px;">             {{ $record->date_performed?->format('m/d/Y') }}                                                              </span> <br>
          
                    <input type="checkbox" {{ $record->option === 'Major' ? 'checked' : '' }} style="margin-left: 10px;"> Major
                    <input type="checkbox" {{ $record->option === 'Medium' ? 'checked' : '' }} style="margin-left: 5px;"> Medium
                    <input type="checkbox" {{ $record->option === 'Minor' ? 'checked' : '' }} style="margin-left: 5px;"> Minor
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1.5fr 1fr;">
                <p><span style="opacity: 0;">-</span></p>
            </div>
        </div>
        <div class="letter-footer" style="position: relative; bottom: 0;  margin-top: 160px;">
            <div style="display: grid; grid-template-rows: 1.5fr 2fr 1.5fr;">
                {{-- <div style="border-top: 1px solid black; text-align: center;">
                    <span style="font-weight: bold;">PATIENT'S IDENTIFICATION</span>
                </div> --}}
                <div style="border: 1px solid black; padding: 5px 0; text-align: center;">
                    <h3 style="margin: 0; text-transform: uppercase;">PATIENT'S IDENTIFICATION</h3>
                </div>
                <div style="border-top: 1px solid black; display: grid; grid-template-columns: 2.5fr 1fr;">
                    <div style="border-right: 1px solid black; padding: 2px;">
                        <span style="display: block; font-weight: bold;">Name:</span>
                       
                    </div>
                    <div style="padding: 2px;">
                        <span style="display: block; font-weight: bold;">Hospital No.</span>
                       
                    </div>
                </div>
                <div style="display: grid; grid-template-columns: 22% 24% 25.2% 29%; border-bottom: 1px solid black;">
                    <!-- Age Section -->
                    <div style="border-right: 1px solid black; padding: 2px; border-top: 1px solid;">
                        <span style="display: block; font-weight: bold; ">Age:</span>
                        <p style="margin: 5px; white-space: normal;"></p>
                    </div>
                
                    <!-- Sex Section -->
                    <div style="border-right: 1px solid black; padding: 2px; border-top: 1px solid black;">
                        <span style="display: block; font-weight: bold; ">Sex:</span>
                        <p style="margin: 5px; white-space: normal;"></p>
                    </div>
                
                    <!-- Birthdate Section -->
                    <div style="border-right: 1px solid black; padding: 2px; border-top: 1px solid black;">
                        <span style="display: block;  font-weight: bold;">Birthdate:</span>
                        <p style="margin: 5px; white-space: normal;"></p>
                    </div>
                
                    <!-- Room No.: OPD Section -->
                    <div style="padding: 2px; border-top: 1px solid black;">
                        <span style="display: block;font-weight: bold; ">Room No.: OPD</span>
                        <p style="margin: 5px; white-space: normal;">{{ $record->room_no }}</p>
                    </div>
                </div>
                <div style="display: grid; grid-template-columns: 50% 50%;  ">
                    <div style=" padding: 2px;  ">
                        <div style="margin-right: 0px; margin-top: 5px; text-align: center;"><span style="border-bottom: 1px solid black;  padding: 0 120px;">                                                                                                    </span> </div>
                        <div style="margin-right: 0px; margin-top: 5px; text-align:   center;">Signature of Anesthesiologist</div>
                        <div style="margin-right: 0px; margin-top: 5px; text-align:   center;">License #:<span style="border-bottom: 1px solid black; padding: 0 10px;">             </span></div>
                        <div style="margin-right: 0px; margin-top: 5px; text-align:   center;">PTR #:<span style="border-bottom: 1px solid black; padding: 0 10px;">                 </span></div>
                    </div>
                    <div style=" padding: 2px;; margin-top:3%;">
                        <div style="margin-right: 0px; margin-top: 5px; text-align:  center;"><span style="border-bottom: 1px solid black; padding: 0 10px;">{{$owner->fullname }}.{{$owner->title }}</span> </div>
                        <div style="margin-right: 0px; margin-top: 5px; text-align:   center;">Signature of Surgeon</div>
                        <div style="margin-right: 0px; margin-top: 5px; text-align:   center;">License #:<span style="border-bottom: 1px solid black; padding: 0 10px;">{{$owner->prc_license }}</span></div>
                        <div style="margin-right: 05px; margin-top: 5px; text-align:   center;">PTR #:<span style="border-bottom: 1px solid black; padding: 0 10px;">{{$owner->ptr_license }}</span></div>
                    </div>
               
            </div>
            
            </div>
        </div>
    </div>
</div>