<div id="procedure-form-document-{{$record->id}}" style="display: none;">
    <div id="container" style="font-family: sans-serif; height: auto;">
        <div class="letter-heading" >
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
                <div style="border: 1px solid black; padding: 10px; text-align: center;">
                    <h3 style="margin: 0; text-transform: uppercase;">Procedure Report</h3>
                </div>
          
                </div>
                <div class="letter-body" style="border-bottom: 1px solid black; border-right: 1px solid black; border-left: 1px solid black;">
            
            <div style="border-bottom: 1px solid black; padding: 5px;">
                <span style="text-transform: uppercase; font-weight: bold;">Type of Procedure:</span>
                <p style="margin: 3px; text-wrap: wrap;">{{ $record->type_of_procedure }}</p>
            </div>
            <div style="display: grid; grid-template-columns: 2fr 1fr; border-bottom: 1px solid black;">
                <div style="padding: 5px; border-right: 1px solid black;">
                    <span style="text-transform: uppercase; font-weight: bold;">Name:</span>
                    <p style="margin: 5px; text-wrap: wrap; display: inline;">{{ $patient->full_name }}</p>
                </div>
                <div style="padding: 5px;">
                    <span style="text-transform: uppercase; font-weight: bold;">Date:</span>
                    <p style="margin: 5px; text-wrap: wrap; display: inline;">{{ $record->date->format('m/d/Y') }}</p>
                </div>
            </div>
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); border-bottom: 1px solid black;">
                <div style="padding: 5px; border-right: 1px solid black;">
                    <span style="text-transform: uppercase; font-weight: bold;">Gender:</span>
                    <p style="margin: 5px; text-wrap: wrap; display: inline;">{{ $patient->gender }}</p>
                </div>
                <div style="padding: 5px; border-right: 1px solid black;">
                    <span style="text-transform: uppercase; font-weight: bold;">Age:</span>
                    <p style="margin: 5px; text-wrap: wrap; display: inline;">{{ $patient->age }}</p>
                </div>
                <div style="padding: 5px;">
                    <span style="text-transform: uppercase; font-weight: bold;">Birthdate:</span>
                    <p style="margin: 5px; text-wrap: wrap; display: inline;">{{ $patient->birthdate }}</p>
                </div>
            </div>
            <div style="border-bottom: 1px solid black; padding: 5px;">
                <span style="text-transform: uppercase; font-weight: bold;">Address:</span>
                <p style="margin: 5px; text-wrap: wrap; display: inline;">{{ $patient->address }}</p>
            </div>
            <div style="border-bottom: 1px solid black; padding: 5px;">
                <span style="text-transform: uppercase; font-weight: bold;">Attending Physician:</span>
                <p style="margin: 3px; text-wrap: wrap;"><span style="opacity: 0;">-</span>{{ $record->attending_physician }}</p>
            </div>
            <div style="border-bottom: 1px solid black; padding: 5px;">
                <span style="text-transform: uppercase; font-weight: bold;">Indication:</span>
                <p style="margin: 3px; text-wrap: wrap;"><span style="opacity: 0;">-</span>{{ $record->indication }}</p>
            </div>
            <div style="border-bottom: 1px solid black; padding: 5px; height: 130px;">
                <span style="text-transform: uppercase; font-weight: bold;">Findings:</span>
                <p style="margin: 3px; text-wrap: wrap;">{{ $record->findings }}</p>
            </div>
            <div style="border-bottom: 1px solid black; padding: 5px;">
                <span style="text-transform: uppercase; font-weight: bold;">Diagnosis:</span>
                <p style="margin: 3px; text-wrap: wrap;"><span style="opacity: 0;">-</span>{{ $record->diagnosis }}</p>
            </div>
            <div style="border-bottom: 1px solid black; padding: 5px;">
                <span style="text-transform: uppercase; font-weight: bold;">Medications:</span>
                <p style="margin: 3px; text-wrap: wrap;"><span style="opacity: 0;">-</span>{{ $record->diagnosis }}</p>
            </div>
            <div style="padding: 5px;">
                <span style="text-transform: uppercase; font-weight: bold;">Images/Illustrations:</span>
                <div style="display: flex; justify-content: center; gap: 10px; flex-wrap: wrap; margin: 3px;">
                    @if ($record->images)
                        @foreach (explode('(ending)', rtrim($record->images, '(ending)')) as $image)
                            <img src="{{$image}}" style="height: auto; width: 225px;">
                            @break($loop->index > 1)
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
        <div class="letter-footer" style="margin-top: 50px;">
            <div style="display: grid; grid-template-columns: 2fr 1fr;">
                <div style="grid-column-start: 2; grid-column-end: 3; padding: 10px;">
                    <div style="margin-right: 0px; margin-top: 5px; text-align: right;"><span style="border-bottom: 1px solid black; padding: 0 10px;">{{$owner->fullname }}.{{$owner->title }}</span> </div>
                    <div style="margin-right: 50px; margin-top: 5px; text-align:  right;">License #:<span style="border-bottom: 1px solid black; padding: 0 10px;">{{$owner->prc_license }}</span></div>
                    <div style="margin-right: 55px; margin-top: 5px; text-align:  right;">PTR #:<span style="border-bottom: 1px solid black; padding: 0 10px;">{{$owner->ptr_license }}</span></div>
                </div>
            </div>
        </div>



            </div>
        </div>

        
     
   
    </div>
</div>