<div class="modal fade" id="edit-procedure-form-modal-{{$record->id}}" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">Edit Procedure Form</h5>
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
                    <h5 class="font-weight-bold"><u>PROCEDURE FORM</u></h5>
                </div>

                <form id="edit-procedure-form-{{$record->id}}" method="POST" action="{{ route('procedure_forms.update', $record) }}" enctype="multipart/form-data" autocomplete="on">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="patient" value="{{$patient->id}}">

                    <div class="row g-3 mb-0">
                        <div class="col">
                            <div class="form-group row mb-1">
                                <label for="type_of_procedure" class="col-sm-12 col-form-label col-form-label-sm">Type of Procedure:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <input type="text" id="type_of_procedure-{{$record->id}}" name="type_of_procedure"
                                        class="form-control @if($errors->has('update')) @error('type_of_procedure') is-invalid @enderror @endif"
                                        placeholder="Type of Procedure" value="{{ $errors->has('update') ? old('type_of_procedure') : $record->type_of_procedure }}">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group row mb-1">
                                <label for="attending_physician" class="col-sm-12 col-form-label col-form-label-sm ">Attending Physician:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user-md"></i></span>
                                    </div>
                                    <input type="text" id="attending_physician-{{$record->id}}" name="attending_physician"
                                        class="form-control @if($errors->has('update')) @error('attending_physician') is-invalid @enderror @endif"
                                        placeholder="Attending Physician" value="{{ $errors->has('update') ? old('attending_physician') : $record->attending_physician }}">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group row mb-1">
                                <label for="date" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Date:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                    </div>
                                    <input type="text" id="date-{{$record->id}}" name="date" required
                                    class="form-control @if($errors->has('update')) @error('date') is-invalid @enderror @endif" 
                                    placeholder="mm/dd/yyyy" autocomplete="off" 
                                    value="{{ $errors->has('update') ? old('date') : $record->date->format('m/d/Y') }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-2 mb-0">
                        <div class="col-6">
                            <div class="form-group row mb-1">
                                <label for="indication" class="col-sm-12 col-form-label col-form-label-sm">Indication:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="indication-{{$record->id}}" name="indication"
                                        class="form-control @if($errors->has('update')) @error('indication') is-invalid @enderror @endif"
                                        placeholder="Indication" value="{{ $errors->has('update') ? old('indication') : $record->indication }}">{{ $errors->has('update') ? old('indication') : $record->indication }}</textarea>
                                </div>
                            </div>
                         

                            <div class="form-group row mb-1">
                                <label for="diagnosis" class="col-sm-3 col-form-label col-form-label-sm"> Diagnosis:</label>
                                <div class="col-auto">
                                    <input class="form-control form-control-sm col-12 @if($errors->has('store')) @error('diagnosis') is-invalid @enderror @endif" placeholder="Add Diagnosis"  type="text" name="diagnosis1" id="diagnosis1-{{$record->id}}" oninput="this.value = this.value.toUpperCase()" autocomplete="off">
                                    <div class="suggestions" id="diagnosis-suggestions-{{$record->id}}"></div>
                                    <div id="diagnosis-error-select" style="display: none; color: red;"></div>
                                </div>
                                <div class="col-auto px-0">
                                    <button type="button" onclick="addUpdateDiagnosis({{$record->id}})" class="btn btn-sm btn-success px-3">
                                        Add
                                    </button>
                                </div>     
                                <div class="col-sm-12 input-group input-group-sm" style="margin-top:10px;">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea id="diagnosis-{{$record->id}}" name="diagnosis" placeholder="Diagnosis"
                                        class="form-control @if($errors->has('update')) @error('diagnosis') is-invalid @enderror @endif"
                                        value="{{ $errors->has('update') ? old('diagnosis') : $record->diagnosis }}">{{ $errors->has('update') ? old('diagnosis') : $record->diagnosis }}</textarea>
                                </div>
                      
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group row mb-1">
                                <label for="findings" class="col-sm-12 col-form-label col-form-label-sm">Findings:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea id="findings-{{$record->id}}" name="findings" rows="6" placeholder="Findings"
                                        class="form-control @if($errors->has('update')) @error('findings') is-invalid @enderror @endif"
                                        value="{{ $errors->has('update') ? old('findings') : $record->findings }}">{{ $errors->has('update') ? old('findings') : $record->findings }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-2 mb-0">
                        <div class="col-6">
                  
                            <div class="form-group row mb-1">
                                <label for="diagnosis" class="col-sm-3 col-form-label col-form-label-sm">Medications:</label>
                                <div class="col-auto">
                                    <input class="form-control form-control-sm col-12 @if($errors->has('store')) @error('medications') is-invalid @enderror @endif" placeholder="Add Medications"  type="text" name="medications1" id="medications1-{{$record->id}}" oninput="this.value = this.value.toUpperCase()" autocomplete="off">
                                    <div class="suggestions" id="medications-suggestions-{{$record->id}}"></div>
                                    <div id="diagnosis-error-select" style="display: none; color: red;"></div>
                                </div>
                                <div class="col-auto px-0">
                                    <button type="button" onclick="addUpdateMedications({{$record->id}})" class="btn btn-sm btn-success px-3">
                                        Add
                                    </button>
                                </div>     
                                <div class="col-sm-12 input-group input-group-sm" style="margin-top:10px;">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea id="medications-{{$record->id}}" name="medications" placeholder="Medications"
                                        class="form-control @if($errors->has('update')) @error('medications') is-invalid @enderror @endif"
                                        value="{{ $errors->has('update') ? old('medications') : $record->medications }}">{{ $errors->has('update') ? old('medications') : $record->medications }}</textarea>
                                </div>
                      
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group row mb-1">
                                <label for="images" class="col-sm-12 col-form-label col-form-label-sm">Images:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-image"></i></span>
                                    </div>
                                    <input type="file" name="image[]" id="images-{{$record->id}}" class="form-control form-control-file" multiple accept="image/*">
                                </div>
                            </div>
                        </div>
                    </div>

                </form>

            </div>
            <div class="modal-footer py-1">
                <button onclick="sendUpdateProcedureForm({{$record->id}})" class="btn btn-success btn-sm">
                    <i class="fas fa-check px-1"></i>
                    Save
                </button>
                <button class="btn btn-danger btn-sm" data-dismiss="modal">
                    <i class="fas fa-times px-1"></i>
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>

<script>
  // Convert the entire collection of diagnosis and remarks to JavaScript variables
var diagnosisItems = @json($items->pluck('name'));
var medicationsItems = @json($items1->pluck('name'));

// Function to process rows and display data in the table
function populateRows(dataType, cellClass, previousItems) {
    document.querySelectorAll('tr').forEach((row, index) => {
        if (index === 0) return; // Skip the header

        const jsonData = previousItems[index - 1]; // Adjust index for header row
        if (jsonData) {
            try {
                const dataArray = JSON.parse(jsonData);
                const cell = row.querySelector(cellClass);
                if (cell) {
                    cell.innerHTML = Array.isArray(dataArray) ? dataArray.join('<br>') : jsonData;
                } else {
                    console.warn(`No element with class '${cellClass}' found in row ${index}`);
                }
            } catch (e) {
                console.error('Error parsing JSON:', e);
            }
        } else {
            console.warn(`No data found for row ${index}`);
        }
    });
}

// Ensure your HTML contains the correct classes in table cells
populateRows('diagnosis1', '.diagnosis-cell', diagnosisItems);
populateRows('medications1', '.medications-cell', medicationsItems);

// Get unique inputs for autocomplete suggestions
var uniqueDiagnosisItems = [...new Set(diagnosisItems.flatMap(diagnosis => {
    try {
        return JSON.parse(diagnosis);
    } catch {
        return [];
    }
}))];

var uniqueMedicationsItems = [...new Set(medicationsItems.flatMap(medications=> {
    try {
        return JSON.parse(medications);
    } catch {
        return [];
    }
}))];

// Function to show suggestions
function displaySuggestions(inputField, suggestionsDiv, uniqueInputs) {
    suggestionsDiv.innerHTML = ''; // Clear previous suggestions
    const value = inputField.value.trim();
    if (!value) return;

    const filteredInputs = uniqueInputs.filter(input => input.toLowerCase().includes(value.toLowerCase()));

    if (filteredInputs.length > 0) {
        // If there are filtered inputs, display them
        filteredInputs.forEach(input => {
            const suggestionItem = document.createElement('div');
            suggestionItem.className = 'suggestion-item';
            suggestionItem.textContent = input;

            suggestionItem.addEventListener('click', () => {
                inputField.value = input;
                suggestionsDiv.innerHTML = ''; // Clear suggestions
            });

            suggestionsDiv.appendChild(suggestionItem);
        });
    } else {
        // If no results found, show the "No results" message
        const noResultsMessage = document.createElement('div');
        noResultsMessage.className = 'suggestion-item no-results';
        noResultsMessage.textContent = 'No results found. Could you please input in the references?';
        suggestionsDiv.appendChild(noResultsMessage);
    }
}


// Add event listeners for input fields
document.getElementById('diagnosis1-{{$record->id}}').addEventListener('input', function() {
    displaySuggestions(this, document.getElementById('diagnosis-suggestions-{{$record->id}}'), uniqueDiagnosisItems);
});

document.getElementById('medications1-{{$record->id}}').addEventListener('input', function() {
    displaySuggestions(this, document.getElementById('medications-suggestions-{{$record->id}}'), uniqueMedicationsItems);
});

</script>