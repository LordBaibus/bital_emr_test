<script>
   var hCellCount = 0; // Counter for the number of new header cells added
var rowCount = 0;

function formatDate() {
    rowCount++; // Increment the row count for each new row added

    // Get the date input and selected date
    var dateInput = document.getElementById('entry_date');
    var selectedDate = new Date(dateInput.value);

    // Array of month names
    var monthNames = [
        'January', 'February', 'March', 'April', 'May', 'June',
        'July', 'August', 'September', 'October', 'November', 'December'
    ];

    // Get day, month, and year from the Date object
    var day = selectedDate.getDate();
    var month = monthNames[selectedDate.getMonth()];
    var year = selectedDate.getFullYear();

    // Format the date
    var formattedDate = month + ' ' + day.toString().padStart(2, '0') + ', ' + year;

    // Get the table header and body elements
    var header = document.getElementById('thead-blue');
    var body = document.getElementById('tbody-create');

    // Add a new column to the header for the date
    var newHeaderCell = document.createElement('th');
    newHeaderCell.innerHTML = formattedDate; // Set the header title for the new column
    newHeaderCell.style.background = 'none';
    newHeaderCell.style.border = 'none';
    newHeaderCell.id = 'date-' + hCellCount; // Use a unique ID for the <th> element
    newHeaderCell.name = 'date-' + hCellCount;
    newHeaderCell.setAttribute('date_of_tabulated', formattedDate); // Store the formatted date in a data-* attribute
    newHeaderCell.style.width = '20%'; // Optional: Set width of the header cell

    // Append the hidden input field to the header cell
    var dateInputField = document.createElement('input');
    dateInputField.type = 'hidden';  // Make the input hidden
    dateInputField.required = true;  // Set 'required' attribute
    dateInputField.className = 'form-control'; // Optional: You can omit if unnecessary for a hidden input
    dateInputField.value = formattedDate; // Set the initial value
    dateInputField.id = 'header-date-input-' + hCellCount; // Unique ID for the input field
    dateInputField.name = 'date_of_tabulated[]'; // Name for the input field (array format for multiple entries)

    newHeaderCell.appendChild(dateInputField);

    // Append the new header cell to the header row
    header.rows[0].appendChild(newHeaderCell);

    // Increment the header cell counter
    hCellCount++;  // Increase the counter each time a new header is added

    // Add new cells for the tabulated data in each row of the body
    var rows = body.getElementsByTagName('tr');
    for (var i = 0; i < rows.length; i++) {
        // Insert a new cell at the end of each row for the "result_of_tabulated" data
        var newTabulatedCell = rows[i].insertCell(-1);

        // Create the input field for the "result_of_tabulated" column
        const tabulatedInput = document.createElement('input');
        tabulatedInput.type = 'text';
        tabulatedInput.className = 'form-control';
        tabulatedInput.id = 'result_of_tabulated[' + rowCount + ']'; // Unique ID for the tabulated field
        tabulatedInput.name = 'result_of_tabulated['+ hCellCount +'][]'; // Unique name for the tabulated field
        tabulatedInput.value = '0'; // Set the initial value as empty
        tabulatedInput.oninput = function () { this.value = this.value.toUpperCase() }; // Convert to uppercase on input
        newTabulatedCell.appendChild(tabulatedInput); // Append the input to the new cell
    }

    // Enable the diagnosis input if a date is selected
    var entryDate = document.getElementById('entry_date');
    var diagnosis1 = document.getElementById('diagnosis1');

    if (entryDate.value) {
        diagnosis1.disabled = false;  // Enable the input
    } else {
        diagnosis1.disabled = true;   // Optionally disable if no date is selected
    }

    // Count and log the existing result_of_tabulated columns
    var existingResultCells = document.querySelectorAll('input[name^="result_of_tabulated"]');

}

</script>

   <div class="modal fade" id="new-tabulated-record-modal" data-backdrop="static" data-keyboard="false" tabindex="-1">
       <div class="modal-dialog modal-lg modal-dialog-scrollable">
           <div class="modal-content text-left">
               <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                   <h5 class="modal-title">New Tabulation of Laboratory Records</h5>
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
   
                   <div class="row mt-3 mb-2 justify-content-center">
                       <h5 class="font-weight-bold"><u>TABULATION OF LABORATORY RECORD</u></h5>
                   </div>
            
                   
                   <form id="new-tabulated-record-form" method="POST" action="<?php echo e(route('tabulated_record.save')); ?>" enctype="multipart/form-data">
                       <?php echo csrf_field(); ?> 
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
                                       <input type="date" id="entry_date" class="form-control <?php $__errorArgs = ['entry_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="entry_date"  autocomplete="off" onchange="formatDate()">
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
                                    
                                       <span >Search:</span>
                                       <input type="input"  class="form-control <?php $__errorArgs = ['entry_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="entry_date" required id="diagnosis1" oninput="this.value = this.value.toUpperCase()" autocomplete="off" disabled>
                                   </div>
                                   <div class="suggestions" id="suggestions" style="margin-left:-300px; z-index: 1;"></div>
                               </div>
                               
                           </div>
                 
                           <br>
                           <div class="row g-3 ">
                              
                                   <table class="excel-table" id="data">
                                       <thead class="thead-blue" id="thead-blue">
                                           <tr>
                                               <th style="border: none;">Tests</th>
                                               <th style="border: none;">Normal Values</th>
                                               <!-- The new "Date" column will be added here -->
                                           </tr>
                                       </thead>
                                       <tbody class="tbody-white" id="tbody-create">
                                       
                                        <!-- Table rows will be inserted here dynamically -->
                                    </tbody>
                                   </table>
                           </div>
                           <input type="hidden" name="patient" id="patient" value="<?php echo e($patient->id); ?>">
                       </div>
                   </form>
   </div>
   <div class="modal-footer py-1">
       <div class="save " id="buttons">
   <button onclick="sendNewTabulatedRecord()"  class="btn btn-success btn-sm  ">
       <i class="fas fa-check px-1"></i>
       Save
   </button>
   </div>
   <button class="btn btn-danger btn-sm" data-dismiss="modal">
       <i class="fas fa-times px-1"></i>
       Cancel
   </button>
   </div>
   </div>
   </div>
   </div>
   
   
   <script>
       // Format date for the given input field and display in a specific format
     
   
       // Convert the entire collection of diagnosis and dosage to JavaScript variables
       const previousDiagnosisInputs = <?php echo json_encode($items->pluck('list'), 15, 512) ?>; // Get your list of diagnoses
       const previousdosageIns = <?php echo json_encode($items->pluck('dosage'), 15, 512) ?>; // Get your list of corresponding dosages
   
       let rowIn= 0; // Start from 0, you can change this if you want to start from another number
   
       // Function to show the suggestions based on input
       function showSuggest(inputField, suggestDiv, uniqueInputs) {
    suggestDiv.innerHTML = ''; // Clear previous suggestions
    const value = inputField.value.trim(); // Get the input value
    if (!value) return;

    // Filter the inputs based on the search term (case insensitive)
    const filteredIns = uniqueInputs.filter(input => input.toLowerCase().includes(value.toLowerCase()));

    // If suggestions found, display them
    if (filteredIns.length > 0) {
        suggestDiv.style.display = 'block'; // Show the suggestions dropdown
        filteredIns.forEach(input => {
            const suggestionIt = document.createElement('div');
            suggestionIt.className = 'suggestion-item';
            suggestionIt.textContent = input;

            suggestionIt.addEventListener('click', () => {
                inputField.value = input; // Set the input value to the clicked suggestion
                addnewRows(input); // Add a new row and populate it with diagnosis and dosage
                suggestDiv.innerHTML = ''; // Clear suggestions after selection
                suggestDiv.style.display = 'none'; // Hide the suggestion dropdown
            });

            suggestDiv.appendChild(suggestionIt);
        });
    } else {
        // Display the "No found" message and hide suggestions
        suggestDiv.style.display = 'block'; // Ensure suggestions box is visible
        const noResultsMessage = document.createElement('div');
        noResultsMessage.className = 'suggestion-item no-results';
        noResultsMessage.textContent = "No results found. Could you please input in the references?";
        suggestDiv.appendChild(noResultsMessage);
    }
}

   
       // Function to add a new row with an incremented index and include the selected date
       function addnewRows(selectedValues) {
    rowIn++;  // Increment the row index
    rowCount++;  // Increment row count

    // Get the selected date value from the entry_date input field
    const dateInput = document.getElementById('entry_date');

    // Create a new table row
    const newRows = document.createElement('tr');

    // Create cells for the new row
    const listCell = document.createElement('td');
    const dosageCell = document.createElement('td');

    // Create the inputs for each cell with the incremented index
    const listIn = document.createElement('input');
    listIn.type = 'text';
    listIn.className = 'form-control';
    listIn.style.border = 'none'; 

    listIn.id = 'list' + rowIn; // Unique ID for the input field
    listIn.name = 'list[]'; // Unique name for the input field
    listIn.value = selectedValues;
    listIn.oninput = function () { this.value = this.value.toUpperCase() };

    listCell.appendChild(listIn);

    const dosageIn = document.createElement('input');
    dosageIn.type = 'text';
    dosageIn.className = 'form-control';
    dosageIn.style.border = 'none'; 

    dosageIn.id = 'dosage' + rowIn; // Unique ID for the dosage field
    dosageIn.name = 'dosage[]'; // Unique name for the dosage field
    dosageIn.oninput = function () { this.value = this.value.toUpperCase() };

    dosageCell.appendChild(dosageIn);


    // Add the list and dosage cells to the new row
    newRows.appendChild(listCell);
    newRows.appendChild(dosageCell);

    // Check if hCellCount is a valid number and greater than 0
    if (hCellCount && !isNaN(hCellCount)) {
    for (let i = 0; i < hCellCount; i++) {
        const newTabulatedCell = document.createElement('td'); // Create a new cell for each tabulated input

        // Create the tabulated input field for this cell
        const tabulatedInput = document.createElement('input');
        tabulatedInput.type = 'text';
        tabulatedInput.className = 'form-control';
        tabulatedInput.id = 'result_of_tabulated[' + (i+1) + ']'; // Use the loop index for unique IDs
        tabulatedInput.name = 'result_of_tabulated[' + (i+1) + '][]'; // Name for the field
        tabulatedInput.value = '0'; // Set the default value (empty for now)
        tabulatedInput.oninput = function () { this.value = this.value.toUpperCase() }; // Uppercase input

        newTabulatedCell.appendChild(tabulatedInput); // Append the input to the new tabulated cell
        newRows.appendChild(newTabulatedCell); // Append the tabulated cell to the new row
    }
}

    // Append the new row to the table body
    const tableBody = document.querySelector('#tbody-create');
    if (tableBody) {
        tableBody.appendChild(newRows);
    }
    

    // Find the index of the selected diagnosis in previousDiagnosisInputs
    const selectedIndex = previousDiagnosisInputs.findIndex(diagnosis => {
        try {
            const parsedDiagnosis = JSON.parse(diagnosis);
            return parsedDiagnosis.some(item => item.toLowerCase() === selectedValues.toLowerCase());
        } catch (error) {
            return false;
        }
    });

    if (selectedIndex !== -1) {
        // Get the corresponding dosage from previousdosageIns
        const correspondingDosage = previousdosageIns[selectedIndex];
        // Set the dosage input to the corresponding dosage
        dosageIn.value = correspondingDosage;
    }
}
   
       // Get unique inputs for autocomplete suggestions (Remove duplicates)
       const uniqueInputs = [...new Set(previousDiagnosisInputs.flatMap(diagnosis => {
    try {
        return JSON.parse(diagnosis); // Parse if necessary
    } catch {
        return [];
    }
}))];
       // Add event listener for input field (diagnosis search input)
       const diagnosisInput = document.getElementById('diagnosis1');
       if (diagnosisInput) {
           diagnosisInput.addEventListener('input', function() {
               const suggestDiv = document.getElementById('suggestions');
               showSuggest(this, suggestDiv, uniqueInputs);
           });
       }
   </script>
   
   
       
   
   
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
     
   input[type="text"] {
       border: none; /* Removes the border */
       background: none; /* Removes the background */
       outline: none; /* Removes the default focus outline, optional */
       padding: 0; /* Optional: removes any padding if present */
       margin: 0; /* Optional: removes any margin if present */
      
   }
   /* Basic Table Styling */
   .excel-table {
       width: 100%;
       border-collapse: collapse; /* Collapse table borders */
       font-size: 0.9rem;
   }
   
   /* Thead Blue background and White text */
   .thead-blue {
       background-color: #26619c !important; /* Blue background */
       color: white; /* White text color */
   }
   
   /* Styling for the input fields in tbody */
   .tbody-white td input {
       width: 100%;
       padding: 5px;
       border: 1px solid #ccc; /* Border color */
       border-radius: 4px; /* Rounded corners */
       text-align: center; /* Center the text inside the input */
       height: 25px; /* Set height of the input fields */
   }
   
   /* Table cell spacing and borders */
   .tbody-white td {
       padding: 8px;
       text-align: center;
       vertical-align: middle;
       border: 1px solid #ccc; /* Border for table cells */
   }
   
   /* Rotate the date text */

   
   </style>
   <?php /**PATH C:\Users\PC\Desktop\project\bital_emr\resources\views/patients/laboratory-records/createtabulated.blade.php ENDPATH**/ ?>