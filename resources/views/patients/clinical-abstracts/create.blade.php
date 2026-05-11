<div class="modal fade" id="new-clinical-abstract-modal" data-backdrop="static" data-keyboard="false" tab-index="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">New Clinical Abstract</h5>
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
                    <h5 class="font-weight-bold"><u>CLINICAL ABSTRACT</u></h5>
                </div>

                <form id="new-clinical-abstract-form" method="POST" action="{{ route('clinical_abstracts.save') }}">
                    @csrf

                    <div class="row g-3 mb-0">
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="date_of_admission" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Date of Admission:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                    </div>
                                    <input type="text" id="date_of_admission" name="date_of_admission" required class="form-control @if($errors->has('store')) @error('date_of_admission') is-invalid @enderror @endif" placeholder="mm/dd/yyyy" value="{{ $errors->has('store') ? old('date_of_admission') : '' }}" autocomplete="off">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="date_of_discharge" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Date of Discharge:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                    </div>
                                    <input type="text" id="date_of_discharge" name="date_of_discharge" required class="form-control @if($errors->has('store')) @error('date_of_discharge') is-invalid @enderror @endif" placeholder="mm/dd/yyyy" value="{{ $errors->has('store') ? old('date_of_discharge') : '' }}" autocomplete="off">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="attending_physician" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Attending Physician:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user-md"></i></span>
                                    </div>
                                    <input type="text" id="attending_physician" name="attending_physician" required class="form-control @if($errors->has('store')) @error('attending_physician') is-invalid @enderror @endif" placeholder="Attending Physician" value="{{ $errors->has('store') ? old('attending_physician') : '' }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-0">
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="chief_complaint" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Chief Complaint/s:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="chief_complaint" name="chief_complaint" required class="form-control @if($errors->has('store')) @error('chief_complaint') is-invalid @enderror @endif" placeholder="Chief Complaint/s" value="{{ $errors->has('store') ? old('chief_complaint') : '' }}"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="admitting_diagnosis" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Admitting Diagnosis / Impression:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="admitting_diagnosis" name="admitting_diagnosis" required class="form-control @if($errors->has('store')) @error('admitting_diagnosis') is-invalid @enderror @endif" placeholder="Admitting Diagnosis / Impression" value="{{ $errors->has('store') ? old('admitting_diagnosis') : '' }}"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="medical_history" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Medical History:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="medical_history" name="medical_history" required class="form-control @if($errors->has('store')) @error('medical_history') is-invalid @enderror @endif" placeholder="Medical History" value="{{ $errors->has('store') ? old('medical_history') : '' }}"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-2 mb-0">
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="physical_findings" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Physical Findings:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="physical_findings" name="physical_findings" required class="form-control @if($errors->has('store')) @error('physical_findings') is-invalid @enderror @endif" placeholder="Physical Findings" value="{{ $errors->has('store') ? old('physical_findings') : '' }}"></textarea>
                                </div>
                            </div>
                            <div class="form-group row mb-0">
                                <label for="medications" class="col-sm-3 col-form-label col-form-label-sm"> Medications:</label>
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
                            <div class="form-group row mb-0">
                                <label for="diagnosis" class="col-sm-3 col-form-label col-form-label-sm"> Final Diagnosis:</label>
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
                                    <textarea type="text" id="diagnosis" name="final_diagnosis" required class="form-control @if($errors->has('store')) @error('final_diagnosis') is-invalid @enderror @endif" placeholder="Final Diagnosis" value="{{ $errors->has('store') ? old('final_diagnosis') : '' }}"></textarea>
                                </div>
                      
                            </div>
                       
                        </div>
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="laboratory_and_diagnostic_findings" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Laboratory and Diagnostic Findings:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="laboratory_and_diagnostic_findings" name="laboratory_and_diagnostic_findings" required class="form-control @if($errors->has('store')) @error('laboratory_and_diagnostic_findings') is-invalid @enderror @endif" placeholder="Laboratory and Diagnostic Findings" value="{{ $errors->has('store') ? old('laboratory_and_diagnostic_findings') : '' }}"></textarea>
                                </div>
                            </div>
                            <div class="form-group row mb-0">
                                <label for="final_disposition" class="col-sm-12 col-form-label col-form-label-sm pb-0"><span class="text-danger">*</span> Final Disposition:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <input type="text" id="final_disposition" name="final_disposition" required class="form-control @if($errors->has('store')) @error('final_disposition') is-invalid @enderror @endif" placeholder="Final Disposition" value="{{ $errors->has('store') ? old('final_disposition') : '' }}">
                                </div>
                            </div>
                            <div class="form-group row mb-0">
                                <label for="physician" class="col-sm-12 col-form-label col-form-label-sm py-0"><span class="text-danger">*</span> Physician:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user-md"></i></span>
                                    </div>
                                    <input type="text" id="physician" name="physician" required class="form-control @if($errors->has('store')) @error('physician') is-invalid @enderror @endif" placeholder="Physician" value="{{ $errors->has('store') ? old('physician') : $owner?->full_name }}">
                                </div>
                            </div>
                            <div class="form-group row g-2 mb-0">
                                <div class="col px-0">
                                    <label for="license_number" class="col-sm-12 col-form-label col-form-label-sm py-0"><span class="text-danger">*</span> License No.:</label>
                                    <div class="col-sm-12 input-group input-group-sm">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-credit-card"></i></span>
                                        </div>
                                        <input type="text" id="license_number" name="license_number" required class="form-control @if($errors->has('store')) @error('license_number') is-invalid @enderror @endif" placeholder="License Number" value="{{ $errors->has('store') ? old('license_number') : $owner?->prc_license }}">
                                    </div>
                                </div>
                                <div class="col px-0">
                                    <label for="ptr" class="col-sm-12 col-form-label col-form-label-sm py-0"><span class="text-danger">*</span> PTR:</label>
                                    <div class="col-sm-12 input-group input-group-sm">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-credit-card"></i></span>
                                        </div>
                                        <input type="text" id="ptr" name="ptr" required class="form-control @if($errors->has('store')) @error('ptr') is-invalid @enderror @endif" placeholder="PTR" value="{{ $errors->has('store') ? old('ptr') : $owner?->ptr_license }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <input type="hidden" name="patient" value="{{ $patient->id }}">
                </form>
            </div>
            <div class="modal-footer py-1">
                <button onclick="sendNewClinicalAbstract()" class="btn btn-success btn-sm">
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