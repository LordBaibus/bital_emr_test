
<script>
    function formatDate() {
        var dateInput = document.getElementById('entry_date');
        var selectedDate = new Date(dateInput.value);
        var testElement = document.querySelector('.test');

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

        // Update the content of the <p> element with the formatted date
        document.getElementById('date').innerText =  formattedDate;

        // Show the button and the table when a date is selected
        document.getElementById('button').classList.remove('hidden');
        document.getElementById('buttons').classList.remove('hidden');
        document.querySelector('.excel-table').classList.remove('hidden');
        document.querySelector('.excel-table1').classList.remove('hidden');
        document.querySelector('.excel-table2').classList.remove('hidden');
        document.querySelector('.excel-table3').classList.remove('hidden');


        if (testElement) {
        testElement.classList.add('hidden'); // Add 'hidden' class to hide it
    }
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

                <div class="row mt-3 mb-2 justify-content-center">
                    <h5 class="font-weight-bold"><u>TABULATION OF LABORATORY RECORD</u></h5>
                </div>
                <div class="col-auto">
                    <button class="buttongreen  " id="button">Add Item (row)</button>
                </div>
                
                <form id="new-tabulated-record-form" method="POST" action="{{ route('tabulated_record.save') }}" enctype="multipart/form-data">
                    @csrf 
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
                                    <input type="date" id="entry_date" class="form-control @error('entry_date') is-invalid @enderror" name="entry_date" required autocomplete="off" onchange="formatDate()">
                                </div>
                            </div>
                        </div>
                
                        <br>
                        <h3 class="test hidden">Tests included are chemistry, hematology, and microscopy</h3>
                
                        <div class="row g-3 justify-content-center">
                            <table class="excel-table " id="dataTable">
                                <thead>
                                    <tr>
                                        <th style="border: none;">General Chemistry</th>
                                        <th style="border: none;"></th>
                                        <th style="background:none; border:none; width:10%;">
                                            <p for="fname" style="text-align:center;height:50px;" class="rotate" id="date"></p>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($general as $index => $list)
                                    <tr>
                                        <td>{{ $list->list }} <input type="hidden" style="width:100%; text-align: center;" name="general_list[]" id="general_list{{$index}}" value="{{ $list->list }}"></td>
                                        <td>{{ $list->dosage }}<input type="hidden" style="width:100%; text-align: center;" name="general_dosage[]" id="general_dosage_{{$index}}" value="{{ $list->dosage }}"></td>
                                        <td><input type="text" style="width:100%; text-align: center;" name="general_chemistry[1][]" id="general_chemistry_{{$index}}" value="0"></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                
                        <div class="row g-3 justify-content-center" >
                            <table class="excel-table1 " id="dataTable1">
                                <thead>
                                    <tr>
                                        <th style="border: none;">Advanced Chemistry</th>
                                        <th style="border: none;"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($advanced as $index => $list)
                                    <tr>
                                        <td>{{ $list->list }} <input type="hidden" style="width:100%; text-align: center;" name="advanced_list[]" id="advanced_list_{{$index}}" value="{{ $list->list }}"></td>
                                        <td>{{ $list->dosage }} <input type="hidden" style="width:100%; text-align: center;" name="advanced_dosage[]" id="advanced_dosage_{{$index}}" value="{{ $list->dosage }}"></td>
                                        <td><input type="text" style="width:100%; text-align: center;" name="advanced_chemistry[1][]" id="advanced_chemistry_{{$index}}" value="0"></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                
                        <div class="row g-3 justify-content-center" >
                            <table class="excel-table2 " id="dataTable2">
                                <thead>
                                    <tr>
                                        <th style="border: none;">Hematology</th>
                                        <th style="border: none;"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($hematology as $index => $list)
                                    <tr>
                                        <td>{{ $list->list }} <input type="hidden" style="width:100%; text-align: center;" name="hematology_list[]" id="hematology_list{{$index}}" value="{{ $list->list }}"></td>
                                        <td>{{ $list->dosage }} <input type="hidden" style="width:100%; text-align: center;" name="hematology_dosage[]" id="hematology_dosage_{{$index}}" value="{{ $list->dosage }}"></td>
                                        <td><input type="text" style="width:100%; text-align: center;" name="hematology[1][]" id="hematology_{{$index}}" value="0"></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                
                        <div class="row g-3 justify-content-center">
                            <table class="excel-table3 " id="dataTable3">
                                <thead>
                                    <tr>
                                        <th style="border: none;">Microscopy</th>
                                        <th style="border: none;"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($microscopy as $index => $list)
                                    <tr>
                                        <td>{{ $list->list }} <input type="hidden" style="width:100%; text-align: center;" name="microscopy_list[]" id="microscopy_list{{$index}}" value="{{ $list->list }}"></td>
                                        @if($list->dosage != null)
                                        <td>{{ $list->dosage }} <input type="hidden" style="width:100%; text-align: center;" name="microscopy_dosage[]" id="microscopy_dosage_{{$index}}" value="0"></td>
                                        @endif
                                        <td><input type="text" style="width:100%; text-align: center;" name="microscopy[1][]" id="microscopy_{{$index}}" value="0"></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                
                        <input type="hidden" name="patient" id="patient" value="{{$patient->id}}">
                    </div>
                </form>
</div>
<div class="modal-footer py-1">
    <div class="save" id="buttons">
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
<style>
            #dataTable3 {
    width: 100%;
    border-collapse: collapse; /* Ensures that borders are collapsed into a single border */
    margin: 20px 0; /* Adds space around the table */
}

/* Header styles */
#dataTable3 thead {
    background-color: #f2f2f2; /* Light gray background for header */
}

#dataTable3 th {
    padding: 10px; /* Adds space around text in header */
    text-align: left; /* Aligns header text to the left */
    border-bottom: 2px solid #ddd; /* Adds a bottom border to the header */
}

/* Body styles */
#dataTable3 tbody tr {
    transition: background-color 0.3s; /* Smooth transition for hover effect */
}

#dataTable3 tbody tr:hover {
    background-color: #f9f9f9; /* Light gray background on hover */
}

#dataTable3 td {
    padding: 8px; /* Adds space around text in body */
    border-bottom: 1px solid #ddd; /* Adds a bottom border to the cells */
}

/* Input field styling */
#dataTable3 input[type="text"] {
    width: 100%; /* Full width */
    padding: 5px; /* Space inside the input */
    border: 1px solid #ccc; /* Light gray border */
    border-radius: 4px; /* Rounded corners */
    text-align: center; /* Center align text inside input */
}


/* Responsive design */
@media (max-width: 768px) {
    #dataTable3 th, #dataTable3 td {
        font-size: 14px; /* Adjust font size for smaller screens */
        padding: 6px; /* Less padding on smaller screens */
    }
}

#dataTable2 {
    width: 100%;
    border-collapse: collapse; /* Ensures that borders are collapsed into a single border */
    margin: 20px 0; /* Adds space around the table */
}

/* Header styles */
#dataTable2 thead {
    background-color: #f2f2f2; /* Light gray background for header */
}

#dataTable2 th {
    padding: 10px; /* Adds space around text in header */
    text-align: left; /* Aligns header text to the left */
    border-bottom: 2px solid #ddd; /* Adds a bottom border to the header */
}

/* Body styles */
#dataTable2 tbody tr {
    transition: background-color 0.3s; /* Smooth transition for hover effect */
}

#dataTable2 tbody tr:hover {
    background-color: #f9f9f9; /* Light gray background on hover */
}

#dataTable2 td {
    padding: 8px; /* Adds space around text in body */
    border-bottom: 1px solid #ddd; /* Adds a bottom border to the cells */
}

/* Input field styling */
#dataTable2 input[type="text"] {
    width: 100%; /* Full width */
    padding: 5px; /* Space inside the input */
    border: 1px solid #ccc; /* Light gray border */
    border-radius: 4px; /* Rounded corners */
    text-align: center; /* Center align text inside input */
}


/* Responsive design */
@media (max-width: 768px) {
    #dataTable2 th, #dataTable2 td {
        font-size: 14px; /* Adjust font size for smaller screens */
        padding: 6px; /* Less padding on smaller screens */
    }
}



#dataTable1 {
    width: 100%;
    border-collapse: collapse; /* Ensures that borders are collapsed into a single border */
    margin: 20px 0; /* Adds space around the table */
}

/* Header styles */
#dataTable1 thead {
    background-color: #f2f2f2; /* Light gray background for header */
}

#dataTable1 th {
    padding: 10px; /* Adds space around text in header */
    text-align: left; /* Aligns header text to the left */
    border-bottom: 2px solid #ddd; /* Adds a bottom border to the header */
}

/* Body styles */
#dataTable1 tbody tr {
    transition: background-color 0.3s; /* Smooth transition for hover effect */
}

#dataTable1 tbody tr:hover {
    background-color: #f9f9f9; /* Light gray background on hover */
}

#dataTable1 td {
    padding: 8px; /* Adds space around text in body */
    border-bottom: 1px solid #ddd; /* Adds a bottom border to the cells */
}

/* Input field styling */
#dataTable1 input[type="text"] {
    width: 100%; /* Full width */
    padding: 5px; /* Space inside the input */
    border: 1px solid #ccc; /* Light gray border */
    border-radius: 4px; /* Rounded corners */
    text-align: center; /* Center align text inside input */
}


/* Responsive design */
@media (max-width: 768px) {
    #dataTable1 th, #dataTable1 td {
        font-size: 14px; /* Adjust font size for smaller screens */
        padding: 6px; /* Less padding on smaller screens */
    }
}

#dataTable {
    width: 100%;
    border-collapse: collapse; /* Ensures that borders are collapsed into a single border */
    margin: 20px 0; /* Adds space around the table */
}

/* Header styles */
#dataTable thead {
    background-color: #f2f2f2; /* Light gray background for header */
}

#dataTable th {
    padding: 10px; /* Adds space around text in header */
    text-align: left; /* Aligns header text to the left */
    border-bottom: 2px solid #ddd; /* Adds a bottom border to the header */
}

/* Body styles */
#dataTable tbody tr {
    transition: background-color 0.3s; /* Smooth transition for hover effect */
}

#dataTable tbody tr:hover {
    background-color: #f9f9f9; /* Light gray background on hover */
}

#dataTable td {
    padding: 8px; /* Adds space around text in body */
    border-bottom: 1px solid #ddd; /* Adds a bottom border to the cells */
}

/* Input field styling */
#dataTable input[type="text"] {
    width: 100%; /* Full width */
    padding: 5px; /* Space inside the input */
    border: 1px solid #ccc; /* Light gray border */
    border-radius: 4px; /* Rounded corners */
    text-align: center; /* Center align text inside input */
}


/* Responsive design */
@media (max-width: 768px) {
    #dataTable th, #dataTable td {
        font-size: 14px; /* Adjust font size for smaller screens */
        padding: 6px; /* Less padding on smaller screens */
    }
}
    .hidden { display: none; }
    .buttongreen { background-color: green; color: white; }
    table { width: 100%; border-collapse: collapse; }
    th, td {  }
</style>
<script>
    let columnCounter = 1; // To keep track of the number of columns added

    document.getElementById('button').addEventListener('click', function() {
        // Select the table and its tbody
        var table = document.getElementById('dataTable');
        var tbody = table.getElementsByTagName('tbody')[0];
        var thead = table.getElementsByTagName('thead')[0];
        var headerRow = thead.rows[0];

        // Create a new header cell
        // var newHeaderCell = document.createElement('th');
        // newHeaderCell.innerText = ``; // Label for the new column
        // headerRow.appendChild(newHeaderCell);

        // Iterate over each row in the tbody and add a new cell
        for (var i = 0; i < tbody.rows.length; i++) {
            var newCell = tbody.rows[i].insertCell(-1); // -1 appends to the end of the row
            newCell.style.width = '100px'; // Adjust width as needed
            
            // Use columnCounter to ensure unique names and ids for the new inputs
            var inputId = `general_chemistry_${columnCounter + 1}`;
            var inputName = `general_chemistry[${columnCounter + 1}][]`;
            // var inputId = `advanced_${i}_${columnCounter + 1}`;
            // var inputName = `advanced[${i}][${columnCounter + 1}]`;

            newCell.innerHTML = `<input type="text" style="width:100%;" value="0" name="${inputName}" id="${inputId}">`;

            
        }
        var table = document.getElementById('dataTable1');
        var tbody = table.getElementsByTagName('tbody')[0];
        var thead = table.getElementsByTagName('thead')[0];
        var headerRow = thead.rows[0];

        // Create a new header cell
        // var newHeaderCell = document.createElement('th');
        // newHeaderCell.innerText = ``; // Label for the new column
        // headerRow.appendChild(newHeaderCell);

        // Iterate over each row in the tbody and add a new cell
        for (var i = 0; i < tbody.rows.length; i++) {
            var newCell = tbody.rows[i].insertCell(-1); // -1 appends to the end of the row
            newCell.style.width = '100px'; // Adjust width as needed
            
            // Use columnCounter to ensure unique names and ids for the new inputs
            var inputId = `advanced_chemistry_${columnCounter + 1}`;
            var inputName = `advanced_chemistry[${columnCounter + 1}][]`;
            // var inputId = `advanced_${i}_${columnCounter + 1}`;
            // var inputName = `advanced[${i}][${columnCounter + 1}]`;

            newCell.innerHTML = `<input type="text" style="width:100%;" value="0" name="${inputName}" id="${inputId}">`;

            
        }

        var table = document.getElementById('dataTable2');
        var tbody = table.getElementsByTagName('tbody')[0];
        var thead = table.getElementsByTagName('thead')[0];
        var headerRow = thead.rows[0];

        // Create a new header cell
        // var newHeaderCell = document.createElement('th');
        // newHeaderCell.innerText = ``; // Label for the new column
        // headerRow.appendChild(newHeaderCell);

        // Iterate over each row in the tbody and add a new cell
        for (var i = 0; i < tbody.rows.length; i++) {
            var newCell = tbody.rows[i].insertCell(-1); // -1 appends to the end of the row
            newCell.style.width = '100px'; // Adjust width as needed
            
            // Use columnCounter to ensure unique names and ids for the new inputs
            var inputId = `hematology_${i}_${columnCounter + 1}`;
            var inputName = `hematology[${columnCounter + 1}][]`;
            // var inputId = `advanced_${i}_${columnCounter + 1}`;
            // var inputName = `advanced[${i}][${columnCounter + 1}]`;

            newCell.innerHTML = `<input type="text" style="width:100%;" value="0" name="${inputName}" id="${inputId}">`;

            
        }

        var table = document.getElementById('dataTable3');
        var tbody = table.getElementsByTagName('tbody')[0];
        var thead = table.getElementsByTagName('thead')[0];
        var headerRow = thead.rows[0];

        // Create a new header cell
        // var newHeaderCell = document.createElement('th');
        // newHeaderCell.innerText = ``; // Label for the new column
        // headerRow.appendChild(newHeaderCell);

        // Iterate over each row in the tbody and add a new cell
        for (var i = 0; i < tbody.rows.length; i++) {
            var newCell = tbody.rows[i].insertCell(-1); // -1 appends to the end of the row
            newCell.style.width = '100px'; // Adjust width as needed
            
            // Use columnCounter to ensure unique names and ids for the new inputs
            var inputId = `microscopy_${i}_${columnCounter + 1}`;
            var inputName = `microscopy[${columnCounter + 1}][]`;
            // var inputId = `advanced_${i}_${columnCounter + 1}`;
            // var inputName = `advanced[${i}][${columnCounter + 1}]`;

            newCell.innerHTML = `<input type="text" style="width:100%;" value="0" name="${inputName}" id="${inputId}">`;

            
        }

        columnCounter++; // Increment column counter for the next column
    });
</script>
<style>
    .hidden { display: none; }
    .buttongreen { background-color: green; color: white; }
    table { width: 100%; border-collapse: collapse; }
    th, td { }
</style>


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
{{-- <script>
    document.getElementById('entry-date').value = '2024-09-15'; // Sets the date to September 15, 2024
</script> --}}