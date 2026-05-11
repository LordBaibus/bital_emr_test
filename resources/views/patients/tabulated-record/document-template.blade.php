<div id="tabulated-record-document-{{$record->id}}" style="display: none;">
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
        <div style="text-align: center;">
            <h3><u>TABULATION OF LABORATORY RECORD</u></h3>
        </div>
                     <div class="col-8">
    <div class="row font-weight-bold" style="margin-left: 100px; font-size: 15px;">
        <u>{{ $patient->first_name }} {{ $patient->middle_name }} {{ $patient->last_name }}</u>
        <u style="margin-left: 350px; font-size: 15px; text-align: right;">{{ \Carbon\Carbon::parse($record->entry_date)->format('F j, Y') }}</u>
    </div>

    </div>
    
    <br>
    <br>
        <div class="letter-body" style="margin-top: 50px;">
           
         
            <br>
          

            
            <form id="edit-tabulated-record-form-{{$record->id}}" method="POST" action="{{ route('tabulated_record.update', $record) }}">
                @csrf
                @method('PUT')
                <div class="row g-3 justify-content-center" style="margin-top:-90px;">
                   
                    <div class="col">
                        <div class="col-sm-6 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                            </div>
                            
                           

            
                        </div>
                    </div>
                </div>
            
                <br>

                <div class="row g-3 ">
   
                   
                    <div class="row g-3 justify-content-center" style="text-align: center; margin-left:30px;">
                     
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
                            
                        
                            <tr id="edited_row">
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
                                           value="{{ $record->dosage[$index-1]  ?? '' }}" 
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
            
                  
                  
                    <div style="margin-right: 0px; margin-top: 5px; text-align: right;"><span style="border-bottom: 1px solid black; padding: 0 10px;">{{$owner->fullname }}.{{$owner->title }}</span> </div>
                    <div style="margin-right: 50px; margin-top: 5px; text-align:  right;">License #:<span style="border-bottom: 1px solid black; padding: 0 10px;">{{$owner->prc_license }}</span></div>
                    <div style="margin-right: 55px; margin-top: 5px; text-align:  right;">PTR #:<span style="border-bottom: 1px solid black; padding: 0 10px;">{{$owner->ptr_license }}</span></div>
                  
            
                        {{-- <script>
                            document.getElementById('addRowButton').addEventListener('click', function() {
                                var tbody = document.getElementById('microscopyBody');
                                var newRow = document.createElement('tr');
                        
                                newRow.innerHTML = `
                                    <td><input type="text" name="microscopy[new][]" id="microscopy_general_new" value=""></td>
                                    <td><input type="text" name="descriptionodosage[new][]" id="descriptionodosage_new" value=""></td>
                                    @foreach ($descriptionolist as $key => $values)
                                        <td>
                                            <input type="text" name="microscopy[${key}][]" id="microscopy_${key}_new" value="">
                                        </td>
                                    @endforeach
                                `;
                        
                                tbody.appendChild(newRow);
                            });
                        </script> --}}
                 
            
                    </div>
            
                   
                </div>
                
                
            
                
                <input type="hidden" name="patient"  id="patient" value="{{$patient->id}}">
            </form>

        </div>
        </div>
    </div>
</div>
<style>
    .hidden {
          display: none;
      }
      .buttongreen {
          background-color: #28a745;
          color: white;
          border: none;
          padding: 0.5rem 1rem;
          font-size: 0.875rem;
          cursor: pointer;
          border-radius: 3%
          
      }
      .buttongreen:hover {
          background-color: #218838;
      }
  .rotate {
  display: inline-block; /* Ensures the element is treated as a block for transformation */
  transform: rotate(-60deg); /* Rotates the element by 100 degrees */
  /* Optional: adjust positioning and alignment */
  margin: 20px; /* Adds space around the label */
}
input[type="text"] {
  border: none; /* Removes the border */
  background: none; /* Removes the background */
  outline: none; /* Removes the default focus outline, optional */
  padding: 0; /* Optional: removes any padding if present */
  margin: 0; /* Optional: removes any margin if present */
 
}

</style>