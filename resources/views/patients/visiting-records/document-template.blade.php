<div id="visiting-record-document-{{$record->id}}" style="display: none;">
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
                <h3 style="margin: 0; text-transform: uppercase;">Visiting Record</h3>
            </div>
            <div class="col-8">
                <div class="row font-weight-bold" style="font-size: 15px; display: flex; justify-content: center; align-items: center; width: 75%; gap:30%;">
                    <u style="flex-grow: 1; text-align: right; ">{{ $patient->first_name }} {{ $patient->middle_name }} {{ $patient->last_name }}</u>
                    <u style="font-size: 15px; text-align: right;">{{ \Carbon\Carbon::parse($record->entry_date)->format('F j, Y') }}</u>
                </div>
            
            </div>
            <div style="width: 70%; margin: 50px auto;">
                <div style="display: grid; grid-template-columns: repeat(2, 1fr);">
                    <div>
                        <div style="font-weight: bold;">Visit Date:</div>
                        <div style="margin-top: 10px;">{{ $record->visit_date->format('m/d/Y') }}</div>
                    </div>
                    <div>
                        <div style="font-weight: bold;">Next Visit Date:</div>
                        <div style="margin-top: 10px;">{{ $record->next_visit ? $record->next_visit->format('m/d/Y') : '' }}</div>
                    </div>
                </div>
                <div style="margin-top: 50px;">
                    <div style="font-weight: bold;">Subjective:</div>
                    <div style="margin-top: 10px; overflow-wrap: break-word;">{{ $record->subjective }}</div>
                </div>
                <div style="margin-top: 50px;">
                    <div style="font-weight: bold;">Objective:</div>
                    <div style="margin-top: 10px;">{{ $record->objective }}</div>
                </div>
                <div style="margin-top: 50px;">
                    <div style="font-weight: bold;">Assessment:</div>
                    <div style="margin-top: 10px; overflow-wrap: break-word;">
                        {{ $record->assessment }}
                    </div>
                </div>
                <div style="margin-top: 50px;">
                    <div style="font-weight: bold;">Plan:</div>
                    <div style="margin-top: 10px;">{{ $record->plan }}</div>
                </div>
                <div style="margin-top: 50px;">
                    <div style="font-weight: bold;">Remarks:</div>
                    <div style="margin-top: 10px;">{{ $record->remarks }}</div>
                </div>

                <div style="margin-right: 0px; margin-top: 5px; text-align: right;"><span style="border-bottom: 1px solid black; padding: 0 10px;">{{$owner->fullname }}.{{$owner->title }}</span> </div>
                <div style="margin-right: 50px; margin-top: 5px; text-align:  right;">License #:<span style="border-bottom: 1px solid black; padding: 0 10px;">{{$owner->prc_license }}</span></div>
                <div style="margin-right: 55px; margin-top: 5px; text-align:  right;">PTR #:<span style="border-bottom: 1px solid black; padding: 0 10px;">{{$owner->ptr_license }}</span></div>
            </div>
        </div>
    </div>
</div>