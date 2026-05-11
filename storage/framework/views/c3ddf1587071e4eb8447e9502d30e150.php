<?php
$List = $record->list = is_string($record->list) ? json_decode($record->list, true) : $record->list;
$dosage = $record->dosage = is_string($record->dosage) ? json_decode($record->dosage, true) : $record->dosage;
$result = $record->result_of_tabulated = is_string($record->result_of_tabulated) ? json_decode($record->result_of_tabulated, true) : $record->result_of_tabulated;
$dates = is_string($record->date_of_tabulated) ? json_decode($record->date_of_tabulated, true) : $record->date_of_tabulated;

// Get the count of dates
$count = is_array($dates) ? count($dates) : 0;  
$dosagecount = is_array($dosage) ? count($dosage) : 0;

$datesCount = count($dates);
?>
<script>
    var headerCellCount = <?php echo e($count); ?>;  // Initial header cell count
var rowCount = 0;  // Counter for new rows

function fDates(recordId) {
    rowCount++;  // Increment row count each time a new row is added

    // Get the selected date from the input field using the dynamic ID
    var dateInput = document.getElementById('search-' + recordId);  // Use dynamic ID

    if (!dateInput) {
        console.error("Date input element not found for record ID:", recordId);
        return;  // Exit if the date input element does not exist
    }

    // Get the value of the input field
    var dateValue = dateInput.value;
    if (!dateValue) {
        console.error("Date input is empty for record ID:", recordId);
        return;  // Exit if the date input is empty
    }

    // Parse the date string (ensure it's in YYYY-MM-DD format)
    var selectDate = new Date(dateValue);
    if (isNaN(selectDate)) {
        console.error("Invalid date format for record ID:", recordId);
        return;  // Exit if the date is invalid
    }

    // Array of month names
    var monthNames = [
        'January', 'February', 'March', 'April', 'May', 'June',
        'July', 'August', 'September', 'October', 'November', 'December'
    ];

    // Extract day, month, and year
    var day = selectDate.getDate();
    var month = monthNames[selectDate.getMonth()];
    var year = selectDate.getFullYear();

    // Format the date as "Month dd, yyyy"
    var formattedDate = month + ' ' + day.toString().padStart(2, '0') + ', ' + year;

    // Get the table header and body elements using dynamic recordId
    var header = document.getElementById('edit_thead-' + recordId);
    var body = document.getElementById('edit_tbody-' + recordId);

    // Check if the header and body elements exist before proceeding
    if (!header || !body) {
        console.error("Table header or body not found for record ID:", recordId);
        return;  // Exit if either header or body is missing
    }

    // Add new column to the header for the date
    var newHeaderCell = document.createElement('th');
    newHeaderCell.setAttribute('id', 'dates-' + recordId);
    newHeaderCell.innerHTML = formattedDate;
    newHeaderCell.style.background = 'none';
    newHeaderCell.style.border = 'none';
    newHeaderCell.style.width = '20%';

    // Create and append the hidden input to store the date in the header cell
    var dateInputField = document.createElement('input');
    dateInputField.type = 'hidden'; 
    dateInputField.required = true;
    dateInputField.className = 'form-control';
    dateInputField.value = formattedDate;
    dateInputField.id = 'date_of_tabulated-' + recordId;  // Concatenate recordId to the ID
    dateInputField.name = 'date_of_tabulated[]';  // Ensure it's an array if needed

    // Append the input field to the new header cell
    newHeaderCell.appendChild(dateInputField);

    // Append the new header cell to the table header
    header.rows[0].appendChild(newHeaderCell);  

    // Increment the header cell counter for unique IDs
    headerCellCount++;

    // Now you can select the element with the dynamic ID
    var existingResultCells = document.querySelectorAll(`input[id="date_of_tabulated-${recordId}"]`);

    // Add new cells to each row in the body for the tabulated data
    var rows = body.getElementsByTagName('tr');
    if (rows.length === 0) {
        console.error("No rows found in the table body for record ID:", recordId);
        return;  // Exit if there are no rows in the body
    }

    // Loop through each row and add a new input field to each
    for (var i = 0; i < rows.length; i++) {
        const result = <?php echo json_encode($result, 15, 512) ?>;  // Ensure this is correctly embedded as a JavaScript object

        // Insert a new cell into the row for the result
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
}

</script>


  <div class="modal fade" id="edit-tabulated-record-modal-<?php echo e($record->id); ?>" data-backdrop="static" data-keyboard="false" tabindex="-1">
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
                          <span class="border-bottom border-dark text-wrap px-2"> <?php echo e($patient->full_name); ?> </span>
                      </div>
                      <div class="col-auto">
                          <span class="font-weight-bold">Age:</span>
                          <span class="border-bottom border-dark text-wrap px-2"><?php echo e($patient->age); ?></span>
                      </div>
                      <div class="col">
                          <span class="font-weight-bold">Address:</span>
                          <span class="border-bottom border-dark px-2"> <?php echo e($patient->address); ?> </span>
                      </div>
                  </div>
  
                  <div class="row mt-3 mb-2 justify-content-center" >
                      <h5 class="font-weight-bold"><u>TABULATION OF LABORATORY RECORD</u></h5>
                  </div>
                  <form id="edit-tabulated-record-form-<?php echo e($record->id); ?>" method="POST" action="<?php echo e(route('tabulated_record.update', $record)); ?>">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>   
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
                                      <input type="date" id="search-<?php echo e($record->id); ?>" id="entry_date" class="form-control <?php $__errorArgs = ['entry_dates'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="entry_dates" autocomplete="off" onchange="fDates(<?php echo e($record->id); ?>)">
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
   <input type="input"  class="form-control <?php $__errorArgs = ['entry_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
       name="searchlist" 
       id="marks-<?php echo e($record->id); ?>" 
       oninput="this.value = this.value.toUpperCase()" 
       autocomplete="off">

                                </div>
                                <div class="suggestions" id="suggestions-<?php echo e($record->id); ?>" style="margin-left:-300px; z-index: 1;"></div>
                            </div>
                          </div>
                        
                          <br>
                  
                          <div class="row g-3">
                            
        
                            <table class="excel-table" id="dataTable">
                                <thead class="thead-blue" id="edit_thead-<?php echo e($record->id); ?>">
                                    <tr>
                                        <th style="border: none;">Tests</th>
                                        <th style="border: none;">Normal Values</th>

                                        <?php $__currentLoopData = $dates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <th style="border: none;" id="dates-<?php echo e($record->id); ?>"><?php echo e($date); ?></th>
                                        <input type="hidden"  class="form-control" value="<?php echo e($date); ?>" id="date_of_tabulated-<?php echo e($record->id); ?>" name="date_of_tabulated[]">
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                               
                                    </tr>
                                </thead>
                               <tbody class="tbody-white" id="edit_tbody-<?php echo e($record->id); ?>">
    <?php
        $itemCount = is_array($List) ? count($List) : 0;
    ?>

    <!-- Dynamic List Items -->
    <?php $__currentLoopData = range(1, $itemCount); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $indexs): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr id="edited_row-<?php echo e($record->id); ?>">
            <?php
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

        ?>
            <td>
             
                <input type="text" 
                       style="width:100%; text-align: center; border:none;" 
                       name="list[]"  
                       id="list_<?php echo e($indexs); ?>" 
                       value="<?php echo e($record->list[$indexs-1] ?? ''); ?>" 
                       >
                      
            </td>


            <!-- Date Column -->
      <td>
             
                <input type="text" 
                       style="width:100%; text-align: center; border:none;" 
                       name="dosage[]"  
                       id="dosage_<?php echo e($indexs); ?>" 
                       value="<?php echo e($record->dosage[$indexs-1] ?? ''); ?>" 
                       >
                      
            </td>


            <!-- Loop through each 'key' (i.e., each row in the $result array) -->
            <?php $__currentLoopData = $result; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $values): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <td>
                <!-- Use the null coalescing operator to fetch the value or return 0 if it doesn't exist -->
                <input type="text" 
                    style="width:100%; text-align: center; border:none;" 
                    name="result_of_tabulated[<?php echo e($key); ?>][]" 
                    id="result_of_tabulated[<?php echo e($key); ?>][]"  
                    value="<?php echo e($values[$indexs-1] ?? '0'); ?>" >  <!-- Default to '0' if the value doesn't exist -->
            </td>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</tbody>
                            </table>
                          <input type="hidden" name="patient" id="patient" value="<?php echo e($patient->id); ?>">
                      </div>
                  </div>
              </div>
          

              <div class="modal-footer py-1">
                  <button onclick="sendUpdateTabulatedRecord(<?php echo e($record->id); ?>)"  class="btn btn-success btn-sm  ">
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
          <script>
            // Ensure no redeclaration happens by using let/const correctly in the appropriate scope
        
            // Convert the entire collection of diagnosis and dosage to JavaScript variables
            var previouslistInputs = <?php echo json_encode($items->pluck('list'), 15, 512) ?>; // Get your list of diagnoses
            var previouslistInput = <?php echo json_encode($items->pluck('dosage'), 15, 512) ?>; // Get your list of corresponding dosages
        
            var recordId = <?php echo e($record->id); ?>; // This is the global recordId from the server-side
            var rowIndexs = <?php echo json_encode($dosagecount, 15, 512) ?>; // Start from 0, you can change this if you want to start from another number
            var rowCounts = 0;  // Add this variable to track the number of rows
        
            // Function to show the suggestions based on input
            function showSuggestions(inputField, suggestionsDiv, uniqueInputs, recordId) {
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

            // Store the recordId and corresponding index for dosage lookup in data attributes
            suggestionItem.dataset.recordId = recordId;
            suggestionItem.dataset.selectedDiagnosis = input; // Store the selected diagnosis

            // When a suggestion is clicked, set the value and add a new row
            suggestionItem.addEventListener('click', () => {
                inputField.value = input; // Set the input value to the clicked suggestion

                // Retrieve the recordId and selected diagnosis from the data attributes
                const selectedRecordId = suggestionItem.dataset.recordId;
                const selectedDiagnosis = suggestionItem.dataset.selectedDiagnosis;

                // Pass the selected diagnosis and recordId to addNewRow function
                addNewRow(selectedDiagnosis, selectedRecordId);

                // Clear suggestions and hide the suggestion dropdown
                suggestionsDiv.innerHTML = '';
                suggestionsDiv.style.display = 'none';
            });

            suggestionsDiv.appendChild(suggestionItem);
        });
    } else {
        suggestionsDiv.style.display = 'none'; // Hide suggestions if no match
    }
}

// Function to add a new row with the selected diagnosis and recordId
function addNewRow(selectedValue, recordId) {
    let rowIndex = 0; // Use an appropriate row index for the new row
    let rowCounts = 0;  // Track the number of rows added

    // Create a new table row
    const newRow = document.createElement('tr');

    // Create Dynamic List Items Cell (Diagnosis)
    const listCell = document.createElement('td');
    const listInput = document.createElement('input');
    listInput.type = 'text';
    listInput.style.border = 'none';
    listInput.id = 'lists_' + rowIndex; // Unique ID for the input field
    listInput.name = 'list[]'; // Unique name for the input field
    listInput.value = selectedValue;  // Set the selected diagnosis
    listInput.oninput = function () { this.value = this.value.toUpperCase() };
    listCell.appendChild(listInput);

    // Get corresponding dosage for the selected diagnosis
    const correspondingDosage = getCorrespondingDosage(selectedValue);

    // Create Dynamic Dosage Items Cell
    const dosageCell = document.createElement('td');
    const dosageInput = document.createElement('input');
    dosageInput.type = 'text';
    dosageInput.style.border = 'none';
    dosageInput.id = 'dosages_' + rowIndex; // Unique ID for the dosage field
    dosageInput.name = 'dosage[]'; // Unique name for the dosage field
    dosageInput.value = correspondingDosage; // Set the corresponding dosage
    dosageInput.oninput = function () { this.value = this.value.toUpperCase() };
    dosageCell.appendChild(dosageInput);

    // Append list and dosage cells to the new row
    newRow.appendChild(listCell);
    newRow.appendChild(dosageCell);

    // Add the result of tabulated inputs (based on the existing result array)
    const result = <?php echo json_encode($result, 15, 512) ?>;  // Assuming $result is passed from the server to JavaScript

    const existingResultCells = document.querySelectorAll(`input[id="date_of_tabulated-${recordId}"]`);

    let valueToUse = existingResultCells.length;

    // Loop through existing results
    for (let i = 0; i < valueToUse; i++) {
        const resultCell = document.createElement('td');
        const resultInput = document.createElement('input');
        resultInput.type = 'text';
        resultInput.className = 'form-control';
        resultInput.style.border = 'none';
        resultInput.id = 'result_of_tabulateds[' + (i + 1) + '][]'; // Unique ID
        resultInput.name = 'result_of_tabulated[' + (i + 1) + '][]'; // Unique name

        // Add any default values or behavior for the input
        resultInput.value = '0'; // Default value for the input

        // Uppercase input
        resultInput.oninput = function () { this.value = this.value.toUpperCase() };

        // Append the input to the result cell and then append it to the row
        resultCell.appendChild(resultInput);
        newRow.appendChild(resultCell);
    }

    // Append the new row to the table body
    const tableBody = document.querySelector(`#edit_tbody-${recordId}`);  // Using recordId in table body selector
    if (tableBody) {
        tableBody.appendChild(newRow);  // Append the new row to the table body
    } else {
        console.error("Table body not found for record ID:", recordId);  // Error if table body isn't found
    }
}

// Function to get the corresponding dosage for the selected diagnosis
function getCorrespondingDosage(diagnosis) {
    // Find the index of the selected diagnosis in the list of diagnoses
    const selectedIndex = previouslistInputs.findIndex(diagnosisItem => {
        try {
            const parsedDiagnosis = JSON.parse(diagnosisItem);  // Parse JSON if necessary
            return parsedDiagnosis.some(item => item.toLowerCase() === diagnosis.toLowerCase());
        } catch {
            return diagnosisItem.toLowerCase() === diagnosis.toLowerCase();
        }
    });

    // If we find the corresponding diagnosis, get its dosage
    if (selectedIndex !== -1) {
        return previouslistInput[selectedIndex];  // Return the corresponding dosage
    } else {
        return '';  // Return an empty string if no corresponding dosage is found
    }
}

// Get unique inputs for autocomplete suggestions (Remove duplicates)
var uniquediagnosisInputs = [...new Set(previouslistInputs.flatMap(diagnosis => {
    try {
        return JSON.parse(diagnosis); // Parse JSON if necessary
    } catch {
        return [diagnosis]; // If not valid JSON, return as a single string array
    }
}))];

// Add event listener for the diagnosis input field (marks input)
var diagnosisInputs = document.getElementById('marks-<?php echo e($record->id); ?>'); // Dynamic ID based on the record
if (diagnosisInputs) {
    diagnosisInputs.addEventListener('input', function () {
        const suggestionsDiv = document.getElementById('suggestions-<?php echo e($record->id); ?>'); // Suggestion container for the current record
        showSuggestions(this, suggestionsDiv, uniquediagnosisInputs, <?php echo e($record->id); ?>);
    });
}
        </script>
        
            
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
          
         
          
          <?php /**PATH C:\Users\PC\Desktop\project\bital_emr\resources\views/patients/laboratory-records/edittabulated.blade.php ENDPATH**/ ?>