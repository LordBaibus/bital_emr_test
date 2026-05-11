<div class="modal fade" id="new-procedure-form-modal" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">New Procedure Form</h5>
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

                <form id="new-procedure-form" method="POST" action="{{ route('procedure_forms.save') }}" enctype="multipart/form-data" autocomplete="on">
                    @csrf
                    <input type="hidden" name="patient" value="{{$patient->id}}">

                    <div class="row g-3 mb-0">
                        <div class="col">
                            <div class="form-group row mb-1">
                                <label for="type_of_procedure" class="col-sm-12 col-form-label col-form-label-sm">Type of Procedure:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <input type="text" id="type_of_procedure" name="type_of_procedure"
                                        class="form-control @if($errors->has('store')) @error('type_of_procedure') is-invalid @enderror @endif"
                                        placeholder="Type of Procedure" value="{{ $errors->has('store') ? old('type_of_procedure') : '' }}">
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
                                    <input type="text" id="attending_physician" name="attending_physician"
                                        class="form-control @if($errors->has('store')) @error('attending_physician') is-invalid @enderror @endif"
                                        placeholder="Attending Physician" value="{{ $errors->has('store') ? old('attending_physician') : '' }}">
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
                                    <input type="text" id="date" name="date" required
                                    class="form-control @if($errors->has('store')) @error('date') is-invalid @enderror @endif" 
                                    placeholder="mm/dd/yyyy" autocomplete="off" 
                                    value="{{ $errors->has('store') ? old('date') : Carbon\Carbon::now()->format('m/d/Y') }}">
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
                                    <textarea type="text" id="indication" name="indication"
                                        class="form-control @if($errors->has('store')) @error('indication') is-invalid @enderror @endif"
                                        placeholder="Indication" value="{{ $errors->has('store') ? old('indication') : ''}}">{{ $errors->has('store') ? old('indication') : ''}}</textarea>
                                </div>
                            </div>
                            <div class="form-group row mb-1">
                                <label for="diagnosis" class="col-sm-3 col-form-label col-form-label-sm"> Diagnosis:</label>
                                <div class="col-auto">
                                    <input class="form-control form-control-sm col-12 @if($errors->has('store')) @error('diagnosis') is-invalid @enderror @endif" placeholder="Add Diagnosis"  type="text" name="diagnosis1" id="diagnosis1" oninput="this.value = this.value.toUpperCase()" autocomplete="off">
                                    <div class="suggestions" id="suggestions"></div>
                                    <div id="diagnosis-error-select" style="display: none; color: red;"></div>
                                </div>
                                <div class="col-auto px-0">
                                    <button type="button" onclick="addDiagnosis()" class="btn btn-sm btn-success px-3">
                                        Add
                                    </button>
                                </div>     
                                <div class="col-sm-12 input-group input-group-sm" style="margin-top:10px;">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="diagnosis" name="diagnosis" required class="form-control @if($errors->has('store')) @error('diagnosis') is-invalid @enderror @endif" placeholder="Diagnosis" value="{{ $errors->has('store') ? old('diagnosis') : '' }}"></textarea>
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
                                    <textarea id="findings" name="findings" rows="6" placeholder="Findings"
                                        class="form-control @if($errors->has('store')) @error('findings') is-invalid @enderror @endif"
                                        value="{{ $errors->has('store') ? old('findings') : '' }}">{{ $errors->has('store') ? old('findings') : '' }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row g-2">
                        <div class="col-6">
                        

                            <div class="form-group row mb-1">
                                <label for="diagnosis" class="col-sm-3 col-form-label col-form-label-sm">Medications:</label>
                                <div class="col-auto">
                                    <input class="form-control form-control-sm col-12 @if($errors->has('store')) @error('medications') is-invalid @enderror @endif" placeholder="Add Medications"  type="text" name="medications1" id="medications1" oninput="this.value = this.value.toUpperCase()" autocomplete="off">
                                    <div class="suggestions" id="medications_data"></div>
                                    <div id="diagnosis-error-select" style="display: none; color: red;"></div>
                                </div>
                                <div class="col-auto px-0">
                                    <button type="button" onclick="addMedications()" class="btn btn-sm btn-success px-3">
                                        Add
                                    </button>
                                </div>     
                                <div class="col-sm-12 input-group input-group-sm" style="margin-top:10px;">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="medications" name="medications" required class="form-control @if($errors->has('store')) @error('medications') is-invalid @enderror @endif" placeholder="Medications" value="{{ $errors->has('store') ? old('medications') : '' }}"></textarea>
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
                                    <input type="file" name="image[]" id="images" class="form-control form-control-file" multiple accept="image/*">
                                </div>
                            </div>
                        </div>
                    </div>

                </form>

            </div>
            <div class="modal-footer py-1">
                <button onclick="sendNewProcedureForm()" class="btn btn-success btn-sm">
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
    const previousDiagnosisInputs = @json($items->pluck('name'));
    const previousMedicationsInputs = @json($items1->pluck('name'));

    // Function to process rows and display data in the table
    function processRows(data, cellClass, previousInputs) {
        document.querySelectorAll('tr').forEach((row, index) => {
            if (index === 0) return; // Skip the header

            const jsonData = previousInputs[index - 1]; // Adjust index for header row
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

    // Process diagnosis and remarks rows
    processRows('diagnosis1', '.diagnosis-cell', previousDiagnosisInputs);
    processRows('medications1', '.medications-cell', previousMedicationsInputs);

    // Get unique inputs for autocomplete suggestions
    const uniqueDiagnosisInputs = [...new Set(previousDiagnosisInputs.flatMap(diagnosis => {
        try {
            return JSON.parse(diagnosis);
        } catch {
            return [];
        }
    }))];

    const uniqueRemarksInputs = [...new Set(previousMedicationsInputs.flatMap(remark => {
        try {
            return JSON.parse(remark);
        } catch {
            return [];
        }
    }))];

    // Function to show suggestions
    function showSuggestions(inputElement, suggestionsDiv, uniqueInputs) {
    // Clear previous suggestions
    suggestionsDiv.innerHTML = '';
    
    const value = inputElement.value.trim();
    if (!value) return;

    // Filter unique inputs to include any item containing the current input
    const filteredInputs = uniqueInputs.filter(input => input.toLowerCase().includes(value.toLowerCase()));

    if (filteredInputs.length > 0) {
        // If there are filtered results, display them
        filteredInputs.forEach(input => {
            const suggestionItem = document.createElement('div');
            suggestionItem.className = 'suggestion-item';
            suggestionItem.textContent = input;
            
            // Add click event to suggestion item
            suggestionItem.addEventListener('click', () => {
                inputElement.value = input;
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
    document.getElementById('diagnosis1').addEventListener('input', function() {
        showSuggestions(this, document.getElementById('suggestions'), uniqueDiagnosisInputs);
    });

    document.getElementById('medications1').addEventListener('input', function() {
        showSuggestions(this, document.getElementById('medications_data'), uniqueRemarksInputs);
    });
</script>