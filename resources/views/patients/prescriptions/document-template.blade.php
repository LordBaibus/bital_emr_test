<div id="prescription-document-{{$record->id}}" style="display: none; margin: 0;">
    <div class="container" style="font-family: sans-serif; width: 100%;">
        <div style="display: flex; justify-content: space-around;">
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

        <div style="text-align: center;">
            <h3>Prescriptions</h3>
        </div>

        <div style="display: flex; justify-content: space-between;">
            <div style="margin: 0;">
                <p style="margin: 0;">Patient name: <span style="font-weight: bold">{{ strtoupper($patient->full_name) }}</span></p>
            </div>
            <div style="margin: 0;">
                <p style="margin: 0;">Age: {{ $patient->age }}</p>
            </div>
            <div style="margin: 0;">
                <p style="margin: 0;">Sex: {{ $patient->gender }}</p>
            </div>
            <div style="margin: 0;">
                <p style="margin: 0;">Date: {{ $record->date_prescribed->format('m/d/Y') }}</p>
            </div>
        </div>

        <table style="width: 100%; font-size: 1rem; margin: 10px 0; border-collapse: collapse;">
            <thead>
                <tr style="text-align: left; font-size: 1.2rem;">
                    <th style="width: 35%; padding: 5px; border: 1px solid lightgray">MEDICATION</th>
                    <th style="width: 5%; padding: 5px; border: 1px solid lightgray">QTY</th>
                    <th style="width: 5%; padding: 5px; border: 1px solid lightgray">AM</th>
                    <th style="width: 5%; padding: 5px; border: 1px solid lightgray">NN</th>
                    <th style="width: 5%; padding: 5px; border: 1px solid lightgray">PM</th>
                    <th style="width: 10%; padding: 5px; border: 1px solid lightgray">BEDTIME</th>
                    <th style="width: 35%; padding: 5px; border: 1px solid lightgray">REMARKS</th>
                </tr>
            </thead>
            <tbody>
@foreach ($record->medication as $index => $data)
    @if ($data || $record->quantity[$index] || $record->am[$index] || $record->nn[$index] || $record->pm[$index] || $record->bedtime[$index] || $record->remarks[$index])
        <tr>
            <td style="padding: 5px; border: 1px solid lightgray">{{ $data }}</td>
            <td style="padding: 5px; border: 1px solid lightgray">{{ $record->quantity[$index] ?? 0 }}</td>
            <td style="padding: 5px; border: 1px solid lightgray">{{ $record->am[$index] ?? 0 }}</td>
            <td style="padding: 5px; border: 1px solid lightgray">{{ $record->nn[$index] ?? 0 }}</td>
            <td style="padding: 5px; border: 1px solid lightgray">{{ $record->pm[$index] ?? 0 }}</td>
            <td style="padding: 5px; border: 1px solid lightgray">{{ $record->bedtime[$index] ?? 0 }}</td>
            <td style="padding: 5px; border: 1px solid lightgray">{{ $record->remarks[$index] }}</td>
        </tr>
    @endif
@endforeach
            </tbody>
        </table>
        <br>
        <div style="display: flex; justify-content: end;">
            <p style="margin: 0; justify-content: end;">Follow-up appointment: {{ $record->appointment_date->format('m/d/Y') }}</p>
        </div>
 

        <div style="display: flex; justify-content: end;">
            <div style="border: 1px solid lightgray; border-radius: 10px; padding: 15px 30px; bottom: 10; text-align: center;">
                <h3 style=" margin: 0;">{{$owner->first_name }} {{$owner->middle_name}} {{$owner->last_name}}</h3>
                <p style="margin: 0;">{{$owner->specialty }}</p>
                <p style="margin: 0;">PRC License # {{$owner->prc_license }}</p>
                <p style="margin: 0;">PHIC Accreditation # {{$owner->philhealth_accreditation_number }} </p>
                <p style="margin: 0;">PTR # {{$owner->ptr_license }}</p>
                <p style="margin: 0;">S2 # {{$owner->s2_license }}</p>
            </div>
        </div>
    </div>
</div>



