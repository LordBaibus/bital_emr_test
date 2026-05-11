<div id="clinical-abstract-document-{{$record->id}}" style="display: none;">
    <div id="container" style="font-family: sans-serif; height: 100%;">
        <div class="letter-heading" style="padding: 15px 0; border: 1px solid black;">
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
        <div class="letter-body" style="border-left: 1px solid black; border-right: 1px solid black;">
            <div style="border-bottom: 1px solid black; padding: 5px 0; text-align: center;">
                <h3 style="margin: 0; text-transform: uppercase;">Clinical Abstract</h3>
            </div>
            <div style="display: grid; grid-template-columns: 2fr 1.6fr; border-bottom: 1px solid black; height: 25px;">
                <div style="border-right: 1px solid black; padding-top: 5px;">
                    <span style="text-transform: uppercase; font-weight: bold; font-size: 13px; margin-left: 10px;">Name:</span>
                    <span style="margin-left: 10px;"> {{ $patient->full_name }} </span>
                </div>
                <div style="padding-top: 5px;">
                    <span style="text-transform: uppercase; font-weight: bold; font-size: 13px; margin-left: 10px;">Abstract #:</span>
                    <span style="margin-left: 10px;"> {{ $record->abstract_number }} </span>
                </div>
            </div>
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); border-bottom: 1px solid black; height: 25px;">
                <div style="border-right: 1px solid black; padding-top: 5px;">
                    <span style="text-transform: uppercase; font-weight: bold; font-size: 13px; margin-left: 10px;">Gender:</span>
                    <span style="margin-left: 10px;"> {{ $patient->gender }} </span>
                </div>
                <div style="border-right: 1px solid black; padding-top: 5px;">
                    <span style="text-transform: uppercase; font-weight: bold; font-size: 13px; margin-left: 10px;">Age:</span>
                    <span style="margin-left: 10px;"> {{ $patient->age }} </span>
                </div>
                <div style="padding-top: 5px;">
                    <span style="text-transform: uppercase; font-weight: bold; font-size: 13px; margin-left: 10px;">Birthdate:</span>
                    <span style="margin-left: 10px;"> {{ $patient->birthdate }} </span>
                </div>
            </div>
            <div style="border-bottom: 1px solid black; height: 25px; padding-top: 5px;">
                <span style="text-transform: uppercase; font-weight: bold; font-size: 13px; margin-left: 10px;">Address:</span>
                <span style="margin-left: 10px;"> {{ $patient->address }} </span>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; border-bottom: 1px solid black; height: 25px;">
                <div style="border-right: 1px solid black; padding-top: 5px;">
                    <span style="text-transform: uppercase; font-weight: bold; font-size: 13px; margin-left: 10px;">Date Admitted:</span>
                    <span style="margin-left: 10px;"> {{ $record->date_of_admission }} </span>
                </div>
                <div style="padding-top: 5px;">
                    <span style="text-transform: uppercase; font-weight: bold; font-size: 13px; margin-left: 10px;">Date Discharged:</span>
                    <span style="margin-left: 10px;"> {{ $record->date_of_discharge }} </span>
                </div>
            </div>
            <div style="border-bottom: 1px solid black; height: 25px; padding-top: 5px;">
                <span style="text-transform: uppercase; font-weight: bold; font-size: 13px; margin-left: 10px;">Attending Physician:</span>
                <span style="margin-left: 10px;"> {{ $record->attending_physician }} </span>
            </div>
            <div style="border-bottom: 1px solid black; height: 40px; padding-top: 5px;">
                <span style="text-transform: uppercase; font-weight: bold; font-size: 13px; margin-left: 10px;">Chief Complaint/s:</span>
                <span style="margin-left: 10px;"> {{ $record->chief_complaint }} </span>
            </div>
            <div style="border-bottom: 1px solid black; height: 40px; padding-top: 5px;">
                <span style="text-transform: uppercase; font-weight: bold; font-size: 13px; margin-left: 10px;">Admitting Diagnosis/Impression:</span>
                <span style="margin-left: 10px;"> {{ $record->admitting_diagnosis }} </span>
            </div>
            <div style="border-bottom: 1px solid black; height: 80px; padding-top: 5px;">
                <span style="text-transform: uppercase; font-weight: bold; font-size: 13px; margin-left: 10px;">Medical History:</span>
                <span style="margin-left: 10px;"> {{ $record->medical_history }} </span>
            </div>
            <div style="border-bottom: 1px solid black; height: 90px; padding-top: 5px;">
                <span style="text-transform: uppercase; font-weight: bold; font-size: 13px; margin-left: 10px;">Physical Findings:</span>
                <span style="margin-left: 10px;"> {{ $record->physical_findings }} </span>
            </div>
            <div style="border-bottom: 1px solid black; height: 80px; padding-top: 5px;">
                <span style="text-transform: uppercase; font-weight: bold; font-size: 13px; margin-left: 10px;">Laboratory and Diagnostic Findings:</span>
                <span style="margin-left: 10px;"> {{ $record->laboratory_and_diagnostic_findings }} </span>
            </div>
            <div style="border-bottom: 1px solid black; height: 70px; padding-top: 5px;">
                <span style="text-transform: uppercase; font-weight: bold; font-size: 13px; margin-left: 10px;">Medications:</span>
                <span style="margin-left: 10px;">{{ $record->medical_history }} </span>
            </div>
            <div style="border-bottom: 1px solid black; height: 50px; padding-top: 5px;">
                <span style="text-transform: uppercase; font-weight: bold; font-size: 13px; margin-left: 10px;">Final Diagnosis:</span>
                <span style="margin-left: 10px;"> {{ $record->final_diagnosis }}</span>
            </div>
            <div style="border-bottom: 1px solid black; height: 45px; padding-top: 5px;">
                <span style="text-transform: uppercase; font-weight: bold; font-size: 13px; margin-left: 10px;">Final Disposition:</span>
                <span style="margin-left: 10px;"> {{ $record->final_disposition }}</span>
            </div>
        </div>
        <div class="letter-footer">
            <div style="display: grid; grid-template-columns: 2fr 1fr;">
                <div style="grid-column-start: 2; grid-column-end: 3; padding: 10px;"  style="margin-top: 0px;">
                    <div style="border-bottom: 1px solid black; width: 100%; text-align: center;">{{ $record->attending_physician }}</div>
                    <div>License #: {{ $record->license_number }}</div>
                    <div>PTR #: {{ $record->ptr}}</div>
                    <div style="margin: 8px 0; text-align: center"><span style="font-weight: bold; text-transform: uppercase; font-size: 0.8rem;">Attending Physician</span></div>
                </div>
               
            </div>
            
            <div style="font-size: 0.75rem; text-align: center; margin-top:-10px;">
                <div>Greecity Medical Center clinic, Jose Abad Santos Avenue, CSFP; tel: 09429744142</div>
                <div>St. John Paul II Medical Center, Concepcion-Magalang Road, Magalang, Pampanga; tel: 09193168449</div>
                <div>Alphamed Building, MacArthur Highway, City of San Fernando; tel: 09429744142</div>
            </div>
        </div>
    </div>
</div>