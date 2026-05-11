<div class="modal fade" id="new-in-patient-modal" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">New Medical Certificate (In-Patient)</h5>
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

                <form id="new-in-patient-form" method="POST" action="{{ route('in_patients.save') }}" autocomplete="on">
                    @csrf

                    <div class="row g-2 mb-0">
                        <div class="col-6">
                            <div class="form-group row mb-2">
                                <label for="date_of_admission" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Date of Admission:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                    </div>
                                    <input type="text" id="date_of_admission" name="date_of_admission" required class="form-control @if($errors->has('store')) @error('date_of_admission') is-invalid @enderror @endif" placeholder="mm/dd/yyyy" value="{{ $errors->has('store') ? old('date_of_admission') : \Carbon\Carbon::now()->format('m/d/Y') }}" autocomplete="off">
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group row mb-2">
                                <label for="date_of_discharge" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Date of Discharge:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                    </div>
                                    <input type="text" id="date_of_discharge" name="date_of_discharge" required class="form-control @if($errors->has('store')) @error('date_of_discharge') is-invalid @enderror @endif" placeholder="mm/dd/yyyy" value="{{ $errors->has('store') ? old('date_of_discharge') : '' }}" autocomplete="off">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-2 mb-0">
                        <div class="col-6">
                            <div class="form-group row mb-2">
                                <label for="diagnosis" class="col-sm-3 col-form-label col-form-label-sm"><span class="text-danger">*</span> Diagnosis:</label>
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
                            <div class="form-group row mb-2">
                                <label for="remarks" class="col-sm-3 col-form-label col-form-label-sm">Remarks:</label>
                                <div class="col-auto">
                                 <input class="form-control @if($errors->has('store')) @error('remarks1') is-invalid @enderror @endif" placeholder="Add Remarks"  type="text" name="remarksinput" id="remarks1" oninput="this.value = this.value.toUpperCase()" autocomplete="off">
                                </div>
                                <div class="remarks_data" id="remarks_data"></div>
                                <div class="col-auto px-0">
                                    <button type="button" onclick="addRemarks()" class="btn btn-sm btn-success px-2">
                                        Add
                                    </button>
                                </div>
                                <div class="col-sm-12 input-group input-group-sm" style="margin-top:10px;">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="remarks" name="remarks" class="form-control @if($errors->has('store')) @error('remarks') is-invalid @enderror @endif" placeholder="Remarks" value="{{ $errors->has('store') ? old('remarks') : '' }}"></textarea>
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
                            <div class="form-group row mb-2" >
                                <label for="operation" class="col-sm-12 col-form-label col-form-label-sm">Operation:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="operation" name="operation" class="form-control @if($errors->has('store')) @error('operation') is-invalid @enderror @endif" placeholder="Operation" value="{{ $errors->has('store') ? old('operation') : '' }}"></textarea>
                                </div>
                            </div>
                            <div class="form-group row mb-1">
                                <label for="attending_physician" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Physician:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    </div>
                                    <input type="text" id="attending_physician" name="attending_physician" required class="form-control @if($errors->has('store')) @error('attending_physician') is-invalid @enderror @endif" placeholder="Physician" value="{{ $errors->has('store') ? old('attending_physician') : $owner?->full_name }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group row mb-2">
                                <label for="disclaimer" class="col-sm-12 col-form-label col-form-label-sm">Disclaimer:</label>
                                <span class="text-justify px-3 text-wrap w-100">This certification is issued upon the request of the patient for whatever purpose/s it may serve;</span>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="disclaimer" name="disclaimer" 
                                        class="form-control @if($errors->has('store')) @error('disclaimer') is-invalid @enderror @endif" 
                                        placeholder="Disclaimer" value="{{ $errors->has('store') ? old('disclaimer') : '' }}"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group row g-2 mb-2">
                        <div class="col px-0">
                            <label for="license" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> License No.:</label>
                            <div class="col-sm-12 input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-credit-card"></i></span>
                                </div>
                                <input type="text" id="license" name="license" required class="form-control @if($errors->has('store')) @error('license') is-invalid @enderror @endif" placeholder="License Number" value="{{ $errors->has('store') ? old('license') : $owner?->prc_license }}">
                            </div>
                        </div>
                        <div class="col px-0">
                            <label for="ptr" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> PTR:</label>
                            <div class="col-sm-12 input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-credit-card"></i></span>
                                </div>
                                <input type="text" id="ptr" name="ptr" required class="form-control @if($errors->has('store')) @error('ptr') is-invalid @enderror @endif" placeholder="PTR" value="{{ $errors->has('store') ? old('ptr') : $owner?->ptr_license }}">
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="patient" value="{{ $patient->id }}">
                </form>
            </div>
            <div class="modal-footer py-1">
                <button onclick="sendNewInPatient()" class="btn btn-success btn-sm">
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
    const previousRemarksInputs = @json($items1->pluck('name'));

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
    processRows('remarks1', '.remarks-cell', previousRemarksInputs);

    // Get unique inputs for autocomplete suggestions
    const uniqueDiagnosisInputs = [...new Set(previousDiagnosisInputs.flatMap(diagnosis => {
        try {
            return JSON.parse(diagnosis);
        } catch {
            return [];
        }
    }))];

    const uniqueRemarksInputs = [...new Set(previousRemarksInputs.flatMap(remark => {
        try {
            return JSON.parse(remark);
        } catch {
            return [];
        }
    }))];

    // Function to show suggestions
    function showSuggestions(inputField, suggestionsDiv, uniqueInputs) {
    suggestionsDiv.innerHTML = ''; // Clear previous suggestions
    const value = inputField.value.trim();
    if (!value) return;

    const filteredInputs = uniqueInputs.filter(input => input.toLowerCase().includes(value.toLowerCase()));

    if (filteredInputs.length > 0) {
        // Show suggestions if any results are found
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
        // If no suggestions, show the "No results" message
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

    document.getElementById('remarks1').addEventListener('input', function() {
        showSuggestions(this, document.getElementById('remarks_data'), uniqueRemarksInputs);
    });
</script>