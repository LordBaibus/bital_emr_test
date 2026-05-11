<div id="medical-clearance-document-{{$record->id}}" style="display: none;">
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
                <h3 style="margin: 0; text-transform: uppercase;">Medical Clearance</h3>
            </div>
            <div style="width: 80%; margin: 20px auto;">
                <div style="display: flex; justify-content: space-between; flex-wrap: wrap; line-height: 1.5;">
                    <div>Name: <span style="border-bottom: 1px solid black; padding: 0 5px;">{{ $patient->full_name }}</span></div>
                    <div>Age: <span style="border-bottom: 1px solid black; padding: 0 5px;">{{ $patient->age }}</span></div>
                    <div>Sex: <span style="border-bottom: 1px solid black; padding: 0 5px;">{{ $patient->gender }}</span></div>
                    <div>Date: <span style="border-bottom: 1px solid black; padding: 0 5px;">{{ $record->date_of_clearance->format('m/d/Y') }}</span></div>
                    <div>Address: <span style="border-bottom: 1px solid black; padding: 0 5px;">{{ $patient->address }}</span></div>
                </div>
                <div style="margin-top: 50px;">
                    <p style="text-align: justify; text-wrap: wrap;">
                        Thank you for referring {{ $patient->gender === 'Male' ? 'Mr.' : 'Ms.' }} 
                        <span style="border-bottom: 1px solid black; padding: 0 10px;">{{ $patient->full_name }}</span>, 
                        <span style="border-bottom: 1px solid black; padding: 0 10px;">{{ $patient->age }}</span>,
                        <span style="border-bottom: 1px solid black; padding: 0 10px;">{{ $patient->gender }}</span>
                    </p>
                    <p style="text-align: justify; text-wrap: wrap;">
                        She is being referred due to: 
                        <span style="border-bottom: 1px solid black; padding: 0 10px;">{{ $record->symptoms }}</span>
                    </p>
                    <p style="text-align: justify; text-wrap: wrap;">
                        <span style="font-weight: bold;">Salient Features:</span>
                        <div style="border-bottom: 1px solid black; padding: 0 10px;">
                            {{ $record->salient_features }}
                        </div>
                    </p>
                    <div style="text-align: justify; text-wrap: wrap; display: grid; grid-template-columns: 1fr 5fr; margin-bottom: 10px;">
                        <div>
                            <span style="font-weight: bold;">Diagnosis:</span>
                        </div>
                        <div style="text-wrap: wrap;">
                            <div style="border-bottom: 1px solid black; padding: 0 10px;">{{ $record->diagnosis }}</div>
                        </div>
                    </div>
                    <p style="text-align: justify; text-wrap: wrap; margin-bottom: 10px;">
                        <span style="font-weight: bold;">Recommendations:</span>
                        @foreach ($record->recommendation as $item)
                            @if($item === 'May go ahead with contemplated surgery')
                                <div style="margin-left: 20px; margin-top: 5px;">{{ $item }}</div>
                            @elseif($item === 'May go ahead with contemplated CT Scan with contrast')
                                <div style="margin-left: 20px; margin-top: 5px;">{{ $item }}</div>
                            @else  
                                <div style="margin-left: 40px; margin-top: 5px;">{{ $item }}</div>
                            @endif
                        @endforeach
                    </p>
                    <div style="text-align: justify; text-wrap: wrap; display: grid; grid-template-columns: 1fr 5fr; margin-bottom: 10px;">
                        <div>
                            <span style="font-weight: bold;">Others:</span>
                        </div>
                        <div style="text-wrap: wrap;">
                            <div style="border-bottom: 1px solid black; padding: 0 10px;">{{ $record->others }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="letter-footer" style="margin: 50px auto 0 auto;">
            <div style="display: grid; grid-template-columns: 2fr 1.5fr;">
                <div style="grid-column-start: 2; grid-column-end: 3; padding: 10px;">
                    <div style="border-bottom: 1px solid black; width: 80%; text-align: center;"></div>
                    <div style="margin-left: 15px; margin-top: 10px;">{{ $record->physician }}, MD</div>
                    <div style="margin-left: 15px; margin-top: 5px;">License #: <span style="border-bottom: 1px solid black; padding: 0 5px;">{{ $record->license_number }}</span></div>
                    <div style="margin-left: 15px; margin-top: 5px;">PTR #: <span style="border-bottom: 1px solid black; padding: 0 5px;">{{ $record->ptr }}</span></div>
                </div>
            </div>
            {{-- <div style="position: absolute; bottom: 0; left: 0; right: 0; margin-left: auto; margin-right: auto; width: 80%; text-align: center;">
                <div style="font-size: 0.8rem;">
                    Greecity Medical Center clinic, Jose Abad Santos Avenue, CSFP; tel: 09429744142
                </div>
                <div style="font-size: 0.8rem;">
                    St. John Paul II Medical Center, Concepcion-Magalang Road, Magalang, Pampanga; tel: 09193168449
                </div>
                <div style="font-size: 0.8rem;">
                    Alphamed Building, MacArthur Highway, City of San Fernando; tel: 09429744142
                </div>
            </div> --}}
        </div>
    </div>
</div>