<div id="referral-form-document-{{$record->id}}" style="display: none;">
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
        <div class="letter-body" style="margin-top: 50px;">
            <div style="padding: 5px; text-align: center;">
                <h3 style="margin: 0; text-transform: uppercase;">Referral Letter</h3>
            </div>
            <div class="row font-weight-bold" style="margin-left: 100px; font-size: 15px;">
                <u>{{ $patient->first_name }} {{ $patient->middle_name }} {{ $patient->last_name }}</u>
                <u style="margin-left: 350px; font-size: 15px; text-align: right;">{{ \Carbon\Carbon::parse($record->entry_date)->format('F j, Y') }}</u>
            </div>
            <div style="width: 70%; margin: 50px auto;">
                <div style="display: grid; grid-template-columns: 0.5fr 4fr 4fr;">
                    <div>
                        To:
                    </div>
                    <div style="text-align: center;">
                        <div style="border-bottom: 1px solid black;">{{ $record->name_of_doctor }}</div>
                        <div style="margin-top: 10px; border-bottom: 1px solid black; text-wrap">{{ $record->specialty_of_doctor }}</div>
                    </div>
                </div>
                <div style="margin-top: 50px;">
                    <p style="text-wrap: wrap; line-height: 1.5;">
                        Respectfully referring my patient, <span style="border-bottom: 1px solid black; padding: 0 10px;">{{ $patient->full_name }}</span>,
                        <span style="border-bottom: 1px solid black; padding: 0 10px;">{{ $patient->age }}</span>, 
                        <span style="border-bottom: 1px solid black; padding: 0 10px;">{{ $patient->gender }}</span>,
                        for evaluation and co-management due to:
                        <div style="border-bottom: 1px solid black; padding: 0 10px;">{{ $record->symptoms }}</div>
                    </p>
                </div>
                <div style="margin-top: 50px;">
                    <div style="display: grid; grid-template-columns: 1fr 4fr;">
                        <div>
                            Impression:
                        </div>
                        <div style="border-bottom: 1px solid black;">
                            <div style="text-wrap: wrap; padding: 0 5px;">{{ $record->impression }}</div>
                        </div>
                    </div>
                </div>
                <div style="margin-top: 50px;">
                    <div style="margin-bottom: 20px;">Others/Remarks:</div>
                    <div style="border-bottom: 1px solid black; padding: 0 5px; text-wrap: wrap;">{{ $record->remarks }}</div>
                </div>
            </div>
        </div>
        <div class="letter-footer" style="margin: 100px auto 0 auto;">
            <div style="display: grid; grid-template-columns: 2fr 1.5fr;">
                <div style="grid-column-start: 2; grid-column-end: 3; padding: 10px;">
                    <div style="border-bottom: 1px solid black; width: 80%; text-align: center;"></div>
                    <div style="margin-top: 10px; margin-left: 15px;">{{ $record->physician }} , MD</div>
                    <div style="margin-left: 15px;">License #: {{ $record->license }}</div>
                    <div style="margin-left: 15px;">PTR #: {{ $record->ptr }}</div>
                </div>
            </div>
        </div>
    </div>
</div>