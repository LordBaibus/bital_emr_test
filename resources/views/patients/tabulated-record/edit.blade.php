@php
$List = $record->list = is_string($record->list) ? json_decode($record->list, true) : $record->list;
$dosage = $record->dosage = is_string($record->dosage) ? json_decode($record->dosage, true) : $record->dosage;
$result = $record->result_of_tabulated = is_string($record->result_of_tabulated) ? json_decode($record->result_of_tabulated, true) : $record->result_of_tabulated;
$dates = is_string($record->date_of_tabulated) ? json_decode($record->date_of_tabulated, true) : $record->date_of_tabulated;

// Get the count of dates
$count = is_array($dates) ? count($dates) : 0;  
$dosagecount = is_array($dosage) ? count($dosage) : 0;

$datesCount = count($dates);
@endphp
<script>
       
    var headerCellCount = $count;  // Counter for new header cells
    var rowCount = 0;  // Counter for new rows

    // Function to format and add the new column based on the selected date
    function formatDates() {
        rowCount++;  // Increment row count each time a new row is added

        // Get the selected date from the input field
        var dateInput = document.getElementById('entry_dates');
        var selectedDate = new Date(dateInput.value);

        // Array of month names
        var monthNames = [
            'January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December'
        ];

        // Extract day, month, and year
        var day = selectedDate.getDate();
        var month = monthNames[selectedDate.getMonth()];
        var year = selectedDate.getFullYear();

        // Format the date as "Month dd, yyyy"
        var formattedDate = month + ' ' + day.toString().padStart(2, '0') + ', ' + year;

        // Get the table header and body elements
        var header = document.getElementById('edit_thead');
        var body = document.getElementById('edit_tbody');

        // Add new column to the header for the date
        var newHeaderCell = document.createElement('th');
        newHeaderCell.innerHTML = formattedDate;
        newHeaderCell.style.background = 'none';
        newHeaderCell.style.border = 'none';
        newHeaderCell.id = 'dates['+ (headerCellCount ) +']';
        newHeaderCell.style.width = '20%';

        // Create and append the hidden input to store the date in the header cell
        var dateInputField = document.createElement('input');
        dateInputField.type = 'hidden'; 
        dateInputField.required = true;
        dateInputField.className = 'form-control';
        dateInputField.value = formattedDate;
        dateInputField.id = 'date_of_tabulated[]';
        dateInputField.name = 'date_of_tabulated[]';

        newHeaderCell.appendChild(dateInputField);

        header.rows[0].appendChild(newHeaderCell);  // Append the new header cell

        // Increment the header cell counter for unique IDs
   
        headerCellCount++;

        var existingResultCells = document.querySelectorAll('input[id="date_of_tabulated[]"]');
        

        // Add new cells to each row in the body for the tabulated data
        var rows = body.getElementsByTagName('tr');
        for (var i = 0; i < rows.length; i++) {  // Use rows.length for iteration
            // Insert a new cell at the end of each row for the "result_of_tabulated" data
            const result = @json($result);
  
            var newTabulatedCell = rows[i].insertCell(-1);

            // Create the input field for the "result_of_tabulated" column
            const tabulatedInput = document.createElement('input');
            tabulatedInput.type = 'text';
            tabulatedInput.className = 'form-control';
            tabulatedInput.style.border = 'none';
            tabulatedInput.id = 'result_of_tabulated[' + existingResultCells.length + '][]'; // Use headerCellCount for unique ID
            tabulatedInput.name = 'result_of_tabulated[' + existingResultCells.length + '][]'; // Use headerCellCount for unique name
            tabulatedInput.value = '0'; // Set the initial value as empty
            tabulatedInput.oninput = function () { this.value = this.value.toUpperCase() }; // Convert to uppercase on input
            newTabulatedCell.appendChild(tabulatedInput); // Append the input to the new cell
        }

        // Optionally, log the number of result_of_tabulated input fields
 
    }

    // Event listener for the date input field (e.g., a date picker)
    var dateInputElement = document.getElementById('entry_dates');
    if (dateInputElement) {
        dateInputElement.addEventListener('change', formatDates);  // Call formatDates when the date changes
    }
      
                                            // Count the number of 'dates[]' elements in the form
                                         
                                    
</script>


  <div class="modal fade" id="edit-tabulated-record-modal-{{$record->id}}" data-backdrop="static" data-keyboard="false" tabindex="-1">
      <div class="modal-dialog modal-lg modal-dialog-scrollable">
          <div class="modal-content text-left">
              <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                  <h5 class="modal-title">Edit Tabulated Record</h5>
                  <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true" class="mr-1">&times;</span>
                  </button>
              </div>
              <div class="modal-body">
                  <div class="row g-3 justify-content-center">
                      <div class="col-auto">
                          <span class="font-weight-bold">Name:</span>
                          <span class="border-bottom border-dark text-wrap px-2"> {{ $patient->full_name }} </span>
                      </div>
                      <div class="col-auto">
                          <span class="font-weight-bold">Age:</span>
                          <span class="border-bottom border-dark text-wrap px-2">{{ $patient->age }}</span>
                      </div>
                      <div class="col">
                          <span class="font-weight-bold">Address:</span>
                          <span class="border-bottom border-dark px-2"> {{ $patient->address }} </span>
                      </div>
                  </div>
  
                  <div class="row mt-3 mb-2 justify-content-center" >
                      <h5 class="font-weight-bold"><u>TABULATION OF LABORATORY RECORD</u></h5>
                  </div>
                  <form id="edit-tabulated-record-form-{{$record->id}}" method="POST" action="{{ route('tabulated_record.update', $record) }}">
                    @csrf
                    @method('PUT')   
                      <div class="container text-center">
                          <div class="row g-3 justify-content-center">
                              <div class="col-auto">
                                  <span class="font-weight-bold"><span class="text-danger">*</span>Add date</span>
                              </div>
                              <div class="col">
                                  <div class="col-sm-6 input-group input-group-sm">
                                      <div class="input-group-prepend">
                                          <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                      </div>
                                      <input type="date" id="entry_dates" class="form-control @error('entry_dates') is-invalid @enderror" name="entry_dates" autocomplete="off" onchange="formatDates()">
                                  </div>
                              </div>
                          </div>
                          
                          <br>
                    
                            
                          <div class="row g-3 justify-content-center">
                              <div class="col-auto">
                                  <span class="font-weight-bold"><span class="text-danger">*</span>Add test:</span>
                              </div>
                              <div class="col">
                                <div class="col-sm-6 input-group input-group-sm">
                                    <span>Search:</span>
                                    <input type="input" class="form-control @error('entry_dates') is-invalid @enderror" name="entry_dates" id="marks-{{$record->id}}" oninput="this.value = this.value.toUpperCase()" autocomplete="off">
                                </div>
                                <div class="suggestions" id="suggestions-{{$record->id}}" style="margin-left:-300px; z-index: 1;"></div>
                            </div>
                          </div>
                        
                          <br>
                  
                          <div class="row g-3">
                            
          <script>
            // Convert the entire collection of diagnosis and dosage to JavaScript variables
            const previousdiagnosisInputs = @json($items1->pluck('list')); // Get your list of diagnoses
            const previousDosageInput = @json($items1->pluck('dosage')); // Get your list of corresponding dosages
            

         
            let rowIndexs = @json($dosagecount); // Start from 0, you can change this if you want to start from another number
            let rowCounts = 0;  // Add this variable to track the number of rows
            
            // Function to show the suggestions based on input
            function showSuggestions(inputField, suggestionsDiv, uniqueInputs) {
                suggestionsDiv.innerHTML = ''; // Clear previous suggestions
                const value = inputField.value.trim(); // Get the input value
                if (!value) return;
            
                // Filter the inputs based on the search term (case insensitive)
                const filteredInputs = uniqueInputs.filter(input => input.toLowerCase().includes(value.toLowerCase()));
            
                // If suggestions found, display them
                if (filteredInputs.length > 0) {
                    suggestionsDiv.style.display = 'block'; // Show the suggestions dropdown
                    filteredInputs.forEach(input => {
                        const suggestionItem = document.createElement('div');
                        suggestionItem.className = 'suggestion-item';
                        suggestionItem.textContent = input;
            
                        // When a suggestion is clicked, set the value and add a new row
                        suggestionItem.addEventListener('click', () => {
                            inputField.value = input; // Set the input value to the clicked suggestion
                            addNewRow(input); // Add a new row and populate it with diagnosis and dosage
                            suggestionsDiv.innerHTML = ''; // Clear suggestions after selection
                            suggestionsDiv.style.display = 'none'; // Hide the suggestion dropdown
                        });
            
                        suggestionsDiv.appendChild(suggestionItem);
                    });
                } else {
                    suggestionsDiv.style.display = 'none'; // Hide suggestions if no match
                }
            }
            
            // Function to add a new row with an incremented index and include the selected date
            function addNewRow(selectedValue) {
                rowIndexs++;  // Increment the row index
                rowCounts++;  // Increment row count (ensure rowCounts is incremented)
            
                // Create a new table row with a dynamic ID based on the record
                const newRow = document.createElement('tr');
                // Create Dynamic List Items Cell
                const listCell = document.createElement('td');
                const listInput = document.createElement('input');
                listInput.type = 'text';
                listInput.style.border = 'none'; 
      
    
                listInput.id = 'lists_' + rowIndexs; // Unique ID for the input field
                listInput.name = 'list[]'; // Unique name for the input field
                listInput.value = selectedValue;
                listInput.oninput = function () { this.value = this.value.toUpperCase() };
                listCell.appendChild(listInput);
            
                // Create Dynamic Dosage Items Cell
                const dosageCell = document.createElement('td');
                const dosageInput = document.createElement('input');
                dosageInput.type = 'text';
                dosageInput.style.border = 'none'; 

        
                dosageInput.id = 'dosages_' + rowIndexs ; // Unique ID for the dosage field
                dosageInput.name = 'dosage[]'; // Unique name for the dosage field
                dosageInput.oninput = function () { this.value = this.value.toUpperCase() };
                dosageCell.appendChild(dosageInput);
            
                // Append list and dosage cells to the new row
                newRow.appendChild(listCell);
                newRow.appendChild(dosageCell);
                
            
                // Add the result of tabulated inputs (based on the existing result array)
                const result = @json($result);  // Assuming $result is passed from the server to JavaScript
// const existingResultCells = document.querySelectorAll('input[id^="dates"]');
const existingResultCells = document.querySelectorAll('input[id="date_of_tabulated[]"]');
        

// Check if existingResultCells is empty (i.e., length is 0)
let valueToUse = existingResultCells.length;



for (let i = 0; i < valueToUse; i++) {
    const resultCell = document.createElement('td');

    // Create the input element
    const resultInput = document.createElement('input');
    resultInput.type = 'text';
    resultInput.className = 'form-control';
     resultInput.style.border = 'none';
    resultInput.id = 'result_of_tabulateds[' + (i+1) + '][]'; // Unique ID
    resultInput.name = 'result_of_tabulated[' + (i+1) + '][]'; // Unique name

    // Add any default values or behavior for the input
    resultInput.value = '0'; // You can modify this based on your needs

    // Uppercase input
    resultInput.oninput = function () { this.value = this.value.toUpperCase() };

    // Append the input to the result cell and then append it to the row
    resultCell.appendChild(resultInput);
    newRow.appendChild(resultCell);
};
                // Append the new row to the table body
                const tableBody = document.querySelector('#edit_tbody');
                if (tableBody) {
                    tableBody.appendChild(newRow);
                }
            
                // Find the index of the selected diagnosis in previousdiagnosisInputs
                const selectedIndex = previousdiagnosisInputs.findIndex(diagnosis => {
                    try {
                        const parsedDiagnosis = JSON.parse(diagnosis);
                        return parsedDiagnosis.some(item => item.toLowerCase() === selectedValue.toLowerCase());
                    } catch (error) {
                        return diagnosis.toLowerCase() === selectedValue.toLowerCase();
                    }
                });
            
                if (selectedIndex !== -1) {
                    // Get the corresponding dosage from previousDosageInput
                    const correspondingDosage = previousDosageInput[selectedIndex];
                    // Set the dosage input to the corresponding dosage
                    dosageInput.value = correspondingDosage;
                }
            }
            
            // Get unique inputs for autocomplete suggestions (Remove duplicates)
            const uniquediagnosisInputs = [...new Set(previousdiagnosisInputs.flatMap(diagnosis => {
                try {
                    return JSON.parse(diagnosis); // Parse JSON if necessary
                } catch {
                    return [diagnosis]; // If not valid JSON, return as a single string array
                }
            }))];
            
            // Add event listener for the diagnosis input field (marks input)
            const diagnosisInputs = document.getElementById('marks-{{$record->id}}'); // Correct dynamic ID
            if (diagnosisInputs) {
                diagnosisInputs.addEventListener('input', function() {
                    const suggestionsDiv = document.getElementById('suggestions-{{$record->id}}'); // Specific suggestion container
                    showSuggestions(this, suggestionsDiv, uniquediagnosisInputs);
                });
            }
            </script>
                            <table class="excel-table" id="dataTable">
                                <thead class="thead-blue" id="edit_thead">
                                    <tr>
                                        <th style="border: none;"></th>
                                        <th style="border: none;">Normal Values</th>

                                        @foreach ($dates as $index => $date)
                                        <th style="border: none;" id="dates[{{$index}}]">{{ $date }}</th>
                                        <input type="hidden" required="" class="form-control" value="{{ $date }}" id="date_of_tabulated[]" name="date_of_tabulated[]">
                                        @endforeach
                               
                                    </tr>
                                </thead>
                               <tbody class="tbody-white" id="edit_tbody">
    @php
        $itemCount = is_array($List) ? count($List) : 0;
    @endphp

    <!-- Dynamic List Items -->
    @foreach (range(1, $itemCount) as $indexs)
        <tr id="edited_row-{{$record->id}}">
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
             
                <input type="text" 
                       style="width:100%; text-align: center; border:none;" 
                       name="list[]"  
                       id="list_{{ $indexs }}" 
                       value="{{ $record->list[$indexs-1] ?? '' }}" 
                       >
                      
            </td>


            <!-- Date Column -->
      <td>
             
                <input type="text" 
                       style="width:100%; text-align: center; border:none;" 
                       name="dosage[]"  
                       id="dosage_{{ $indexs }}" 
                       value="{{ $record->dosage[$indexs-1] ?? '' }}" 
                       >
                      
            </td>


            <!-- Loop through each 'key' (i.e., each row in the $result array) -->
            @foreach ($result as $key => $values)
            <td>
                <!-- Use the null coalescing operator to fetch the value or return 0 if it doesn't exist -->
                <input type="text" 
                    style="width:100%; text-align: center; border:none;" 
                    name="result_of_tabulated[{{ $key }}][]" 
                    id="result_of_tabulated[{{ $key }}][]"  
                    value="{{ $values[$indexs-1] ?? '0' }}" >  <!-- Default to '0' if the value doesn't exist -->
            </td>
        @endforeach
        </tr>
    @endforeach
</tbody>
                            </table>
                          <input type="hidden" name="patient" id="patient" value="{{ $patient->id }}">
                      </div>
                  </div>
              </div>
          

              <div class="modal-footer py-1">
                  <button onclick="sendUpdateTabulatedRecord({{$record->id}})"  class="btn btn-success btn-sm  ">
                      <i class="fas fa-check px-1"></i>
                      Save
                  </button>
                  <button class="btn btn-danger btn-sm" data-dismiss="modal">
                      <i class="fas fa-times px-1"></i>
                      Cancel
                  </button>
              </div>
            </form>
 
  
  
          </div>
          </div>
          </div>
       
   
            
          <style>
              .excel-table
              {
      width: 100%;
      border-collapse: collapse;
      margin: 20px 0;
  }
              .plain-list {
      list-style-type: none; /* Removes bullet points */
      padding: 0; /* Removes padding */
      margin: 0; /* Removes margin */
  }
  
  .plain-list li {
      display: inline; /* Displays list items in a single line */
      margin-right: 5px; /* Optional: adds spacing between items */
  }
                 .excel-table, .excel-table1, .excel-table2, .excel-table3 {
              margin: auto;
              text-align: center;
          }
              .hidden { display: none; }
              .buttongreen { background-color: green; color: white; }
              table { width: 100%; border-collapse: collapse; }
              th, td {  }
          </style>
         
          <style>
              .hidden { display: none; }
              .buttongreen { background-color: green; color: white; }
              table { width: 100%; border-collapse: collapse; }
              th, td { }
          </style>
          {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"> --}}
         
          {{-- <script>
              document.getElementById('entry-date').value = '2024-09-15'; // Sets the date to September 15, 2024
          </script> --}}
          