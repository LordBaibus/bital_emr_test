<div id="appointment-document-{{$record->id}}" style="display: none;">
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
                <h3 style="margin: 0; text-transform: uppercase;">Appointment</h3>
            </div>
            <div style="width: 70%; margin: 50px auto;">
                <div style="margin-top: 50px;">
                    <div style="font-weight: bold;">Clinic:</div>
                    <div style="margin-top: 10px;">{{ $record->clinic }}</div>
                </div>
                <div style="margin-top: 50px;">
                    <div style="font-weight: bold;">Appointment For:</div>
                    <div style="margin-top: 10px;">{{ $record->appointment_for }}</div>
                </div>
                <div style="margin-top: 50px;">
                    <div style="font-weight: bold;">Appointment Date:</div>
                    <div style="margin-top: 10px;">{{ $record->appointment_date }}</div>
                </div>
                @if($record->appointment_for === 'Out-Patient')
                    <div style="margin-top: 50px;">
                        <div style="font-weight: bold;">Appointment Time:</div>
                        <div style="margin-top: 10px;">{{ $record->appointment_time }}</div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>