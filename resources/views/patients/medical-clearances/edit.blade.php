<div class="modal fade" id="edit-medical-clearance-modal-{{$record->id}}" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">Edit Medical Clearance</h5>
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
                    <h5 class="font-weight-bold"><u>MEDICAL CLEARANCE</u></h5>
                </div>

                <form id="edit-medical-clearance-form-{{$record->id}}" method="POST" action="{{ route('medical_clearances.update', $record) }}">
                    @csrf
                    @method('PUT')

                    <div class="row g-2 mb-0">
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="date_of_clearance_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Date of Clearance:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                    </div>
                                    <input type="text" id="date_of_clearance_{{$record->id}}" name="date_of_clearance" required class="form-control @if($errors->has('update')) @error('date_of_clearance') is-invalid @enderror @endif" placeholder="mm/dd/yyyy" value="{{ $errors->has('update') ? old('date_of_clearance') : $record->date_of_clearance->format('m/d/Y') }}" autocomplete="off">
                                </div>
                            </div>
                            <div class="form-group row mb-0">
                                <label for="symptoms_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Symptoms:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="symptoms_{{$record->id}}" name="symptoms" required 
                                        class="form-control @if($errors->has('update')) @error('symptoms') is-invalid @enderror @endif" 
                                        placeholder="Symptoms" value="{{ $errors->has('update') ? old('symptoms') : $record->symptoms }}">{{ $record->symptoms }}</textarea>
                                </div>
                            </div>
                            <div class="form-group row mb-1">
                                <label for="salient_features_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Salient Features:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="salient_features_{{$record->id}}" name="salient_features" required 
                                        class="form-control @if($errors->has('update')) @error('salient_features') is-invalid @enderror @endif" 
                                        placeholder="Salient Features" value="{{ $errors->has('update') ? old('salient_features') : $record->salient_features }}">{{ $record->salient_features }}</textarea>
                                </div>
                            </div>
                            <div class="form-group row mb-0">
                                <label for="diagnosis_{{$record->id}}" class="col-sm-3 col-form-label col-form-label-sm">Diagnosis:</label>
                                <div class="col-auto">
                                    <input class="form-control form-control-sm" style="width: 100%;text-transform: uppercase;"   placeholder="Add Diagnosis" type="text" name="diagnosisInput" id="diagnosis1-{{$record->id}}" oninput="this.value = this.value.toUpperCase()" autocomplete="off">
                                    <div class="suggestions" id="diagnosis-suggestions-{{$record->id}}"></div>
                                    <div id="diagnosis-error" style="display: none; color: red;"></div>
                                </div>
                                <div class="col-auto px-0">
                                    <button type="button" onclick="addUpdateAssessment({{$record->id}})" class="btn btn-sm btn-success px-2">
                                        Add
                                    </button>
                                </div>
                                <div class="col-sm-12 input-group input-group-sm" style="margin-top:10px;">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="diagnosis_{{$record->id}}" name="diagnosis" 
                                        class="form-control @if($errors->has('update')) @error('diagnosis') is-invalid @enderror @endif" 
                                        placeholder="Diagnosis" value="{{ $errors->has('update') ? old('diagnosis') : $record->diagnosis }}">{{ $record->diagnosis }}</textarea>
                                </div>
                            </div>
                            <div class="form-group row mb-0">
                                <label for="physician" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Physician:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    </div>
                                    <input type="text" id="physician" name="physician" required 
                                    class="form-control @if($errors->has('update')) @error('physician') is-invalid @enderror @endif" 
                                    placeholder="Physician" value="{{ $errors->has('update') ? old('physician') : $record->physician }}">
                                </div>
                            </div>
                            <div class="form-group row g-2 mb-0">
                                <div class="col px-0">
                                    <label for="license_number" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> License No.:</label>
                                    <div class="col-sm-12 input-group input-group-sm">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-credit-card"></i></span>
                                        </div>
                                        <input type="text" id="license_number" name="license_number" required 
                                        class="form-control @if($errors->has('update')) @error('license_number') is-invalid @enderror @endif" 
                                        placeholder="License Number" value="{{ $errors->has('update') ? old('license_number') : $record->license_number }}">
                                    </div>
                                </div>
                                <div class="col px-0">
                                    <label for="ptr" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> PTR:</label>
                                    <div class="col-sm-12 input-group input-group-sm">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-credit-card"></i></span>
                                        </div>
                                        <input type="text" id="ptr" name="ptr" required 
                                        class="form-control @if($errors->has('update')) @error('ptr') is-invalid @enderror @endif" 
                                        placeholder="PTR" value="{{ $errors->has('update') ? old('ptr') : $record->ptr }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col">
                            <div class="form-group row mb-0">
                                <label class="col-sm-12 col-form-label col-form-label-sm">Recommendation:</label>
                            </div>
                            @foreach($clearance_items as $index => $records)
                           
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="{{ $records->name }}" id="first_{{$record->id}}" onchange="firstUpdateCheckbox({{ $index}})"
                                    @checked(in_array( $records->name, $record->recommendation))>
                                <label class="form-check-label" for="first_{{$record->id}}">{{ $records->name }}</label>
                            </div>
                        @endforeach

                        <div class="form-group row mb-0">
                            <label for="physician" class="col-sm-12 col-form-label col-form-label-sm">Others:</label>
                            <div class="col-sm-12 input-group input-group-sm" >
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-file"></i></span>
                                </div>
                                <textarea type="text" id="others" name="others" class="form-control @if($errors->has('update')) @error('others') is-invalid @enderror @endif" placeholder="Others" value="{{ $errors->has('update') ? old('others') : $record->others }}">{{ $record->others }}</textarea>
                            </div>
                        </div>
                     
                           
                        </div>
                    </div>


                    <input type="hidden" name="patient" value="{{ $patient->id }}">
                    <input type="hidden" name="recommendation" id="recommendation-input-{{$record->id}}" value="">
                </form>
            </div>
            <div class="modal-footer py-1">
                <button onclick="sendUpdateMedicalClearance({{$record->id}})" class="btn btn-success btn-sm">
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
    var remarksItems = @json($items1->pluck('name'));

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

    // Process diagnosis and remarks rows
    populateRows('diagnosis1', '.diagnosis-cell', diagnosisItems);
    populateRows('remarks1', '.remarks-cell', remarksItems);

    // Get unique inputs for autocomplete suggestions
    var uniqueDiagnosisItems = [...new Set(diagnosisItems.flatMap(diagnosis => {
        try {
            return JSON.parse(diagnosis);
        } catch {
            return [];
        }
    }))];

   var uniqueRemarksItems = [...new Set(remarksItems.flatMap(remark => {
        try {
            return JSON.parse(remark);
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

    document.getElementById('remarks1-{{$record->id}}').addEventListener('input', function() {
        displaySuggestions(this, document.getElementById('remarks-suggestions-{{$record->id}}'), uniqueRemarksItems);
    });
</script>