<div class="modal fade" id="edit-in-patient-modal-{{$record->id}}" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">Edit Medical Certificate (In-Patient)</h5>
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
                    <h5 class="font-weight-bold"><u>MEDICAL CERTIFICATE</u></h5>
                </div>

                <form id="edit-in-patient-form-{{$record->id}}" method="POST" action="{{ route('in_patients.update', $record) }}" autocomplete="on">
                    @csrf
                    @method('PUT')

                    <div class="row g-2 mb-0">
                        <div class="col-6">
                            <div class="form-group row mb-2">
                                <label for="date_of_admission_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Date of Admission:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                    </div>
                                    <input type="text" id="date_of_admission_{{$record->id}}" name="date_of_admission" required class="form-control @if($errors->has('update')) @error('date_of_admission') is-invalid @enderror @endif" placeholder="mm/dd/yyyy" value="{{ $errors->has('update') ? old('date_of_admission') : $record->date_of_admission->format('m/d/Y') }}" autocomplete="off">
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group row mb-2">
                                <label for="date_of_discharge_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Date of Discharge:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                    </div>
                                    <input type="text" id="date_of_discharge_{{$record->id}}" name="date_of_discharge" required class="form-control @if($errors->has('update')) @error('date_of_discharge') is-invalid @enderror @endif" placeholder="mm/dd/yyyy" value="{{ $errors->has('update') ? old('date_of_discharge') : $record->date_of_discharge->format('m/d/Y') }}" autocomplete="off">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-2 mb-0">
                        <div class="col-6">
                            <div class="form-group row mb-1">
                                <label for="diagnosis_{{$record->id}}" class="col-sm-3 col-form-label col-form-label-sm"><span class="text-danger">*</span> Diagnosis:</label>
                                <div class="col-auto">
                                    <input class="form-control form-control-sm" style="width: 100%;text-transform: uppercase;"   placeholder="Add Diagnosis" type="text" name="diagnosisInput" id="diagnosis1-{{$record->id}}" oninput="this.value = this.value.toUpperCase()" autocomplete="off">
                                    <div class="suggestions" id="diagnosis-suggestions-{{$record->id}}"></div>
                                    <div id="diagnosis-error" style="display: none; color: red;"></div>
                                </div>
                                <div class="col-auto px-0">
                                    <button type="button" onclick="addUpdateDiagnosis({{$record->id}})" class="btn btn-sm btn-success px-2">
                                        Add
                                    </button>
                                </div>
                                <div class="col-sm-12 input-group input-group-sm" style="margin-top:10px;">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="diagnosis_{{$record->id}}" name="diagnosis" required class="form-control @if($errors->has('update')) @error('diagnosis') is-invalid @enderror @endif" placeholder="Diagnosis" value="{{ $errors->has('update') ? old('diagnosis') : $record->diagnosis }}">{{ $record->diagnosis }}</textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group row mb-1">
                                <label for="remarks_{{$record->id}}" class="col-sm-3 col-form-label col-form-label-sm">Remarks:</label>
                                <div class="col-auto">
                                    <input class="form-control form-control-sm" placeholder="Remarks" type="text" name="remarksInput" id="remarks1-{{$record->id}}" oninput="this.value = this.value.toUpperCase()" autocomplete="off">
                                </div>
                                <div class="remarks_data" id="remarks-suggestions-{{$record->id}}"></div>
                                <div class="col-auto px-0">
                                    <button type="button" onclick="addUpdateRemarks({{$record->id}})" class="btn btn-sm btn-success px-2">
                                        Add
                                    </button>
                                </div>
                                <div class="col-sm-12 input-group input-group-sm" style="margin-top:10px;">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="remarks_{{$record->id}}" name="remarks" class="form-control @if($errors->has('update')) @error('remarks') is-invalid @enderror @endif" placeholder="Remarks" value="{{ $errors->has('update') ? old('remarks') : $record->remarks }}">{{ $record->remarks }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-2 mb-0">
                        <div class="col-6">
                            <div class="form-group row mb-2" >
                                <label for="confine" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span>Place of Confinement:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="confine" name="confine" class="form-control @if($errors->has('store')) @error('confine') is-invalid @enderror @endif" placeholder="Place Of Confinement" value="{{ $errors->has('store') ? old('confine') : '' }}"></textarea>
                                </div>
                            </div>
                            <div class="form-group row mb-2">
                                <label for="operation_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm">Operation:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="operation_{{$record->id}}" name="operation" class="form-control @if($errors->has('update')) @error('operation') is-invalid @enderror @endif" placeholder="Operation" value="{{ $errors->has('update') ? old('operation') : $record->operation }}">{{ $record->operation }}</textarea>
                                </div>
                            </div>
                            <div class="form-group row mb-1">
                                <label for="attending_physician_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Physician:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    </div>
                                    <input type="text" id="attending_physician_{{$record->id}}" name="attending_physician" required class="form-control @if($errors->has('update')) @error('attending_physician') is-invalid @enderror @endif" placeholder="Physician" value="{{ $errors->has('update') ? old('attending_physician') : $record->attending_physician }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group row mb-2">
                                <label for="disclaimer_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm">Disclaimer:</label>
                                <span class="text-justify px-3 w-100 text-wrap">This certification is issued upon the request of the patient for whatever purpose/s it may serve;</span>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="disclaimer_{{$record->id}}" name="disclaimer" 
                                        class="form-control @if($errors->has('update')) @error('disclaimer') is-invalid @enderror @endif" 
                                        placeholder="Disclaimer" value="{{ $errors->has('update') ? old('disclaimer') : $record->disclaimer }}">{{ $record->disclaimer }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row g-2 mb-2">
                        <div class="col px-0">
                            <label for="license_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> License No.:</label>
                            <div class="col-sm-12 input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-credit-card"></i></span>
                                </div>
                                <input type="text" id="license_{{$record->id}}" name="license" required class="form-control @if($errors->has('update')) @error('license') is-invalid @enderror @endif" placeholder="License Number" value="{{ $errors->has('update') ? old('license') : $record->license }}">
                            </div>
                        </div>
                        <div class="col px-0">
                            <label for="ptr_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> PTR:</label>
                            <div class="col-sm-12 input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-credit-card"></i></span>
                                </div>
                                <input type="text" id="ptr_{{$record->id}}" name="ptr" required class="form-control @if($errors->has('update')) @error('ptr') is-invalid @enderror @endif" placeholder="PTR" value="{{ $errors->has('update') ? old('ptr') : $record->ptr }}">
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="patient" value="{{ $patient->id }}">
                </form>
            </div>
            <div class="modal-footer py-1">
                <button onclick="sendUpdateInPatient({{$record->id}})" class="btn btn-success btn-sm">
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