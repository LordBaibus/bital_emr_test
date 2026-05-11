<div id="admitting-order-document-{{$record->id}}" style="display: none;">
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
        <div class="letter-body" style="margin-top: 20px;">
            <div style="width: 90%; margin: 20px auto;">
                <div style="padding: 5px; text-align: center;">
                    <h2 style="margin: 10px 0 0 0; text-transform: uppercase;">Admitting Orders</h2>
                </div>
                <div style="display: flex; justify-content: space-between; flex-wrap: wrap;">
                    <div style="margin: 0;">
                        <p style="margin: 0;">Date: <span style="border-bottom: 1px solid black; padding: 0 10px;">{{ $record->date_created?->format('m/d/Y') }}</span></p>
                    </div>
                    <div style="flex-basis: 100%; margin-bottom: 10px;"></div>
            
                </div>
                
              

                <div style="margin: 10px 0;">

                    Please admitted patient under the service of 
                    <span style="padding: 0 10px; border-bottom: 1px solid black;">Dr.{{ $owner?->full_name }}.</span>
                </div>
                <div style="margin: 10px 0; display: grid; grid-template-columns: 1fr 4fr;">
                    <span style="font-weight: bold;">DIET: </span>
                    <span>
                        @foreach ($record->diet as $item)
                            <span style="padding: 0 10px; border-bottom: 1px solid black;">{{ $item }}</span>,<br>
                        @endforeach
                    </span>
                </div>
                <div style="margin: 10px 0; display: grid; grid-template-columns: 1fr 4fr;">
                    <span style="font-weight: bold;">MONITOR: </span>
                    <span>
                        @foreach ($record->monitor as $item)
                            <span style="padding: 0 10px; border-bottom: 1px solid black;">{{ $item }}</span>,<br>
                        @endforeach
                    </span>
                </div>
                <div style="margin: 10px 0; display: grid; grid-template-columns: 1fr 4fr;">
                    <span style="font-weight: bold;">IV FlUID: </span>
                    <span>
                        <span>Start</span>
                        @if (array_key_exists('start', $record->iv_fluid))
                            @foreach ($record->iv_fluid['start'] as $item)
                                <span style="padding: 0 10px; border-bottom: 1px solid black;">{{ $item }}</span>,
                            @endforeach
                        @endif
                        <span>to infuse at</span>
                        @if (array_key_exists('at', $record->iv_fluid))
                            @foreach ($record->iv_fluid['at'] as $item)
                                <span style="padding: 0 10px; border-bottom: 1px solid black;">{{ $item }}</span>,
                            @endforeach
                        @endif
                    </span>
                </div>
                <div style="margin: 10px 0; display: grid; grid-template-columns: 1fr 2fr;">
                    <span style="font-weight: bold;">Hematology: </span>
                    <span>
                        @foreach ($record->hematology as $item)
                            <span style="padding: 0 10px; border-bottom: 1px solid black;">{{ $item }}</span>; 
                        @endforeach
                    </span>
                </div>
                <div style="margin: 10px 0; display: grid; grid-template-columns: 1fr 2fr;">
                    <span style="font-weight: bold;">Chemistry: </span>
                    <span>
                        @foreach ($record->chemistry as $item)
                            <span style="padding: 0 10px; border-bottom: 1px solid black;">{{ $item }}</span>; 
                        @endforeach
                    </span>
                </div>
                <div style="margin: 10px 0; display: grid; grid-template-columns: 1fr 2fr;">
                    <span style="font-weight: bold;">Microscopy: </span>
                    <span>
                        @foreach ($record->microscopy as $item)
                            <span style="padding: 0 10px; border-bottom: 1px solid black;">{{ $item }}</span>; 
                        @endforeach
                    </span>
                </div>
                <div style="margin: 10px 0; display: grid; grid-template-columns: 1fr 2fr;">
                    <span style="font-weight: bold;">Imaging Studies: </span>
                    <span>
                        @foreach ($record->imaging_studies as $item)
                            <span style="padding: 0 10px; border-bottom: 1px solid black;">{{ $item }}</span>; 
                        @endforeach
                    </span>
                </div>
              
                <div style="margin: 10px 0; display: grid; grid-template-columns: 1fr 2fr;">
                    <span style="font-weight: bold;">Others: </span>
                    <span>
                        @foreach ($record->others as $item)
                            <span style="padding: 0 10px; border-bottom: 1px solid black;">{{ $item }}</span>; 
                        @endforeach
                    </span>
                </div>
                <div style="margin: 10px 0;">
                    <div style="font-weight: bold; margin-bottom: 10px;">Medications:</div>
                    
                    <table style="width: 100%; border-collapse: collapse;">
                
                        <tbody>
                            @if(isset($record->medications) && !empty($record->medications) && $record->medications != [null])
                                @foreach ($record->medications as $index => $medical)
                                    @if (!empty($medical)) <!-- Check if the medication is not empty -->
                                        <tr>
                                            <td style="padding: 5px; border:none">{{ $medical }}</td>
                                            <td style="padding: 5px;  border:none">
                                                @if (isset($record->medicationremark[$index]) && !empty($record->medicationremark[$index]))
                                                    {{ $record->medicationremark[$index] }}
                                                @else
                                                    <span>No remarks listed.</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="2" style="padding: 5px; text-align: center; border: 1px solid #ddd;">No medications listed.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                
                <div style="margin: 10px 0; display: grid; grid-template-columns: 1fr 4fr;">
                    <span style="font-weight: bold;">Oxygenation: </span>
                    <span>
                        <span>Start</span>
                        @if (array_key_exists('start', $record->oxygenation))
                            @foreach ($record->oxygenation['start'] as $item)
                                <span style="padding: 0 10px; border-bottom: 1px solid black;">{{ $item }}</span>,
                            @endforeach
                        @endif
                        <span>at</span>
                        @if (array_key_exists('at', $record->oxygenation))
                            @foreach ($record->oxygenation['at'] as $item)
                                <span style="padding: 0 10px; border-bottom: 1px solid black;">{{ $item }}</span>,
                            @endforeach
                        @endif
                        <span>flow rate</span>
                        @if (array_key_exists('flow-rate', $record->oxygenation))
                            @foreach ($record->oxygenation['flow-rate'] as $item)
                                <span style="padding: 0 10px; border-bottom: 1px solid black;">{{ $item }}</span>,
                            @endforeach
                        @endif
                    </span>
                </div>
                <div style="margin: 10px 0; display: grid; grid-template-columns: 1fr 4fr;">
                    <span style="font-weight: bold;">Procedures: </span>
                    <span>
                        @foreach ($record->procedures as $item)
                            <span style="padding: 0 10px; border-bottom: 1px solid black;">{{ $item }}</span>,
                        @endforeach
                    </span>
                </div>
                <div style="margin: 10px 0; display: grid; grid-template-columns: 1fr 1fr;">
                    <span style="font-weight: bold;">Referral for Consult: </span>
                    <span>
                        @foreach ($record->referral_for_consult as $item)
                            <span style="padding: 0 10px; border-bottom: 1px solid black;">{{ $item }}</span>,
                            @if ($loop->even)
                                <br>
                            @endif
                        @endforeach
                    </span>
                </div>
                <div style="margin: 10px 0; display: grid; grid-template-columns: 1fr 1fr;">
                    <span style="font-weight: bold;">Referral for Co-Management: </span>
                    <span>
                        @foreach ($record->referral_for_comanagement as $item)
                            <span style="padding: 0 10px; border-bottom: 1px solid black;">{{ $item }}</span>,
                            @if ($loop->even)
                                <br>
                            @endif
                        @endforeach
                    </span>
                </div>
                <div style="margin: 10px 0; display: grid; grid-template-columns: 1fr 4fr; gap: 10px;">
                    <span style="font-weight: bold;">Others:</span>
                    @if(isset($record->second_others) && !empty($record->second_others) && $record->second_others != [null])
                    <ul class="list-unstyled" style="margin-top: 0px;">
                        @foreach ($record->second_others as $second)
                        <li style="list-style-type: none;">
                            <label class="form-label" style="font-weight: normal;">
                                {{ $second }}
                            </label>
                        </li>
                        @endforeach
                    </ul>
                @else
                <span >Please prepare materials for thoracentesis;</span>
                @endif
                   
                </div>
                <div style="margin-right: 0px; margin-top: 5px; text-align: right;"><span style="border-bottom: 1px solid black; padding: 0 10px;">{{$owner->fullname }}.{{$owner->title }}</span> </div>
                <div style="margin-right: 50px; margin-top: 5px; text-align:  right;">License #:<span style="border-bottom: 1px solid black; padding: 0 10px;">{{$owner->prc_license }}</span></div>
                <div style="margin-right: 55px; margin-top: 5px; text-align:  right;">PTR #:<span style="border-bottom: 1px solid black; padding: 0 10px;">{{$owner->ptr_license }}</span></div>
            </div>
        </div>
    </div>
</div>