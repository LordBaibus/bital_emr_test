<div id="laboratory-request-document-{{$record->id}}" style="display: none;">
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
        </div>
        <div class="letter-body" style="margin-top: 50px;">
            <div style="padding: 5px; text-align: center;">
                <h3 style="margin: 0; text-transform: uppercase;">Laboratory Request</h3>
                
            </div>
  
                <div class="col-8">
                    <div class="row font-weight-bold" style="font-size: 15px; display: flex; justify-content: center; align-items: center; width: 75%; gap:30%;">
                        <u style="flex-grow: 1; text-align: right; ">{{ $patient->first_name }} {{ $patient->middle_name }} {{ $patient->last_name }}</u>
                        <u style="font-size: 15px; text-align: right;">{{ \Carbon\Carbon::parse($record->entry_date)->format('F j, Y') }}</u>
                    </div>
                
                </div>
          
            <div style="width: 70%; margin: 50px auto;">
                @if($record->packages)
                    <div style="font-weight: bold;">PACKAGES</div>
                    @foreach ($record->packages as $key => $value)
                        <div style="font-weight: bold; margin-left: 1rem;">{{ ucwords(str_replace('-', ' ', $key)) }}</div>
                        <ul style="display: flex; flex-wrap: wrap; width: auto; margin-top: 5px;">
                            @foreach ($value as $item)
                                <li style="width: 50%; text-wrap: wrap;">{{ $item }}</li>
                            @endforeach
                        </ul>
                    @endforeach
                @endif
                @if($record->hematology)
                    <div style="font-weight: bold;">HEMATOLOGY</div>
                    <ul style="display: flex; flex-wrap: wrap; width: auto; margin-top: 5px;">
                        @foreach ($record->hematology as $value)
                            <li style="width: 50%; text-wrap: wrap;">{{ $value }}</li>
                        @endforeach
                    </ul>
                @endif
                @if($record->chemistry)
                    <div style="font-weight: bold;">CHEMISTRY</div>
                    <ul style="display: flex; flex-wrap: wrap; width: auto; margin-top: 5px;">
                        @foreach ($record->chemistry as $value)
                            <li style="width: 50%; text-wrap: wrap;">{{ $value }}</li>
                        @endforeach
                    </ul>
                @endif
                @if ($record->imaging_studies)
                    <div style="font-weight: bold;">IMAGING STUDIES</div>
                    <ul style="display: flex; flex-wrap: wrap; width: auto; margin-top: 5px;">
                        @foreach ($record->imaging_studies as $value)
                            <li style="width: 50%; text-wrap: wrap;">{{ $value }}</li>
                        @endforeach
                    </ul>
                @endif
                @if ($record->renal_function_test)
                    <div style="font-weight: bold;">RENAL FUNCTION TEST</div>
                    <ul style="display: flex; flex-wrap: wrap; width: auto; margin-top: 5px;">
                        @foreach ($record->renal_function_test as $value)
                            <li style="width: 50%; text-wrap: wrap;">{{ $value }}</li>
                        @endforeach
                    </ul>
                @endif
                @if ($record->urine_exam)
                    <div style="font-weight: bold;">URINE EXAM</div>
                    <ul style="display: flex; flex-wrap: wrap; width: auto; margin-top: 5px;">
                        @foreach ($record->urine_exam as $value)
                            <li style="width: 50%; text-wrap: wrap;">{{ $value }}</li>
                        @endforeach
                    </ul>
                @endif
                <div>
                    <p style="margin: 0;">
                        Please have this test done on/or before 
                        <span style="border-bottom: 1px solid black; padding: 0 10px;">{{ $record->diagnostic_date }}</span> 
                        at 
                        <span style="border-bottom: 1px solid black; padding: 0 10px;">{{ $record->diagnostic_at }}</span>
                    </p>
                </div>
                <div style="font-weight: bold; margin-top: 20px;">INSTRUCTIONS</div>
                <div style="margin-left: 20px; margin-top: 5px;">{{ $record->instruction }}</div>
                
               
                <div style="margin-right: 0px; margin-top: 5px; text-align: right;"><span style="border-bottom: 1px solid black; padding: 0 10px;">{{$owner->fullname }}.{{$owner->title }}</span> </div>
                <div style="margin-right: 50px; margin-top: 5px; text-align:  right;">License #:<span style="border-bottom: 1px solid black; padding: 0 10px;">{{$owner->prc_license }}</span></div>
                <div style="margin-right: 55px; margin-top: 5px; text-align:  right;">PTR #:<span style="border-bottom: 1px solid black; padding: 0 10px;">{{$owner->ptr_license }}</span></div>

            </div>
        </div>
    </div>
</div>