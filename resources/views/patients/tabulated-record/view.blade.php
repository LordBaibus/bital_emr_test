<div class="modal fade" id="view-tabulated-record-modal-{{$record->id}}" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title"><i class="fas fa-print mx-2"></i>{{ $record->record_number }}</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
               <div class="d-flex justify-content-around">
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
                <br>
         <div style="text-align: center;">
            <h3><u>TABULATION OF LABORATORY RECORD</u></h3>
        </div>
                     <div class="col-8">
  <div class="row font-weight-bold" style="margin-left: 150px; font-size: 15px;">
        <u>{{ $patient->first_name }} {{ $patient->middle_name }} {{ $patient->last_name }}</u>
        <u style="margin-left: 125px; font-size: 15px; text-align: right;">{{ \Carbon\Carbon::parse($record->entry_date)->format('F j, Y') }}</u>
    </div>

    </div>

        <div class="letter-body" style="margin-top: 10px;">
           
 

                <div class="row g-3 ">
                     <div class="row g-3 justify-content-center" style=" margin-left:30px;  width: 96%;text-align: center; ">
                     
                       <table style="width: 100%; font-size: 1rem; margin: 10px 0; border-collapse: collapse;">
                            <thead>
                                
                                @php
                                    $List = $record->list = is_string($record->list) ? json_decode($record->list, true) : $record->list;
                                    $dosage = $record->dosage = is_string($record->dosage) ? json_decode($record->dosage, true) : $record->dosage;
                                    $result = $record->result_of_tabulated = is_string($record->result_of_tabulated) ? json_decode($record->result_of_tabulated, true) : $record->result_of_tabulated;
                                @endphp
                                  <tr>
                                    <th style="border: none;">Tests</th>
                                    <th style="border: none;">Normal Values</th>
                                    @php
                                        // Decode the JSON string to an array for the dates
                                        $dates = json_decode($record->date_of_tabulated, true); // true returns an associative array
                                    @endphp
                        
                                    @foreach($dates as $date)
                                        <th style="border: none;" id="dates">{{ $date }}</th>
                                        <input type="hidden" required="" class="form-control" value="{{ $date }}" id="header-date-input-0" name="date_of_tabulated[]">
                                    @endforeach



                                </tr>
                            </thead>
                            <tbody class="tbody-white" id="tbody-white">
                       
                            
                        
                            <tr id="edited_row">
                                @php
                                // Check if $record->list is a string
                                if (is_string($record->list)) {
                                    // If it's a JSON string, try to decode it
                                    $record->list = json_decode($record->list, true);
                                    // If JSON decoding fails, treat it as a comma-separated string
                                    if (json_last_error() !== JSON_ERROR_NONE) {
                                        $record->list = explode(', ', $record->list);
                                    }
                                }
                            
                                // Ensure $record->list is an array
                                $itemCount = is_array($record->list) ? count($record->list) : 0;

                            @endphp
                                <td>
                                    @foreach (range(1, $itemCount) as $index)
                                    <input type="text" 
                                           style="width:100%; text-align: center;" 
                                           name="list[{{ $index }}]"  
                                           id="list_{{ $index }}" 
                                           value="{{ $record->list[$index-1] ?? '' }}" 
                                           disabled>
                                           <br>
                                           @endforeach
                                </td>

                                @php
                                if (is_string($record->dosage)) {
                                    // If it's a JSON string, try to decode it
                                    $record->dosage = json_decode($record->dosage, true);
                                    // If JSON decoding fails, treat it as a comma-separated string
                                    if (json_last_error() !== JSON_ERROR_NONE) {
                                        $record->dosage = explode(', ', $record->dosage);
                                    }
                                }

                            
                                // Ensure $record->list is an array
                                $itemCount1 = is_array($record->list) ? count($record->list) : 0;
                                
                               @endphp
                                <td>
                                    @foreach (range(1, $itemCount1) as $index)
                                    <input type="text" 
                                           style="width:100%; text-align: center;" 
                                           name="dosage[{{ $index }}]"  
                                           id="dosage_{{ $index }}" 
                                           value="{{ $record->dosage[$index-1] ?? '' }}" 
                                           disabled>
                                           <br>
                                           @endforeach
                                </td>

                                @foreach ( $result as $key => $values)
                                <td >
                                 
                                        @foreach ($values as $value)
                                        <input type="text" 
            style="width:100%; text-align: center;" 
            name="result_of_tabulated[{{ $key }}][]"  
            id="result_of_tabulated[{{ $value }}]" 
            value=" {{ $value }}">
                                            
                                            <br>
                                            @endforeach
                                
                                </td>
                                    @endforeach

                            </tr>
               
                            </tbody>
                        </table>
            
            
                    </div>
            
                   

         
               </div>
            <div class="modal-footer py-1">
                <button onclick="$('#tabulated-record-document-{{$record->id}}').print()" class="btn btn-success btn-sm">
                    <i class="fas fa-print px-1"></i>
                    Print
                </button>
                <button class="btn btn-danger btn-sm" data-dismiss="modal">
                    <i class="fas fa-times px-1"></i>
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>

@include('patients.tabulated-record.document-template')