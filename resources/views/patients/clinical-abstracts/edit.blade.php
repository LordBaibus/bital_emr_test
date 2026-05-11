<div class="modal fade" id="edit-clinical-abstract-modal-{{$record->id}}" data-backdrop="static" data-keyboard="false" tab-index="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">Edit Clinical Abstract</h5>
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

                <form id="edit-clinical-abstract-form-{{$record->id}}" method="POST" action="{{ route('clinical_abstracts.update', $record) }}">
                    @csrf
                    @method('PUT')

                    <div class="row g-3 mb-0">
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="edit_date_of_admission_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Date of Admission:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                    </div>
                                    <input type="text" id="edit_date_of_admission_{{$record->id}}" name="date_of_admission" required class="form-control @if($errors->has('update')) @error('date_of_admission') is-invalid @enderror @endif" placeholder="mm/dd/yyyy" value="{{ $errors->has('update') ? old('date_of_admission') : $record->date_of_admission }}" autocomplete="off">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="edit_date_of_discharge_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Date of Discharge:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                    </div>
                                    <input type="text" id="edit_date_of_discharge_{{$record->id}}" name="date_of_discharge" required class="form-control @if($errors->has('update')) @error('date_of_discharge') is-invalid @enderror @endif" placeholder="mm/dd/yyyy" value="{{ $errors->has('update') ? old('date_of_discharge') : $record->date_of_discharge }}" autocomplete="off">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="edit_attending_physician_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Attending Physician:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user-md"></i></span>
                                    </div>
                                    <input type="text" id="edit_attending_physician_{{$record->id}}" name="attending_physician" required class="form-control @if($errors->has('update')) @error('attending_physician') is-invalid @enderror @endif" placeholder="Attending Physician" value="{{ $errors->has('update') ? old('attending_physician') : $record->attending_physician }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-0">
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="edit_chief_complaint_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Chief Complaint/s:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="edit_chief_complaint_{{$record->id}}" name="chief_complaint" required class="form-control @if($errors->has('update')) @error('chief_complaint') is-invalid @enderror @endif" placeholder="Chief Complaint/s" value="{{ $errors->has('update') ? old('chief_complaint') : $record->chief_complaint }}">{{ $errors->has('update') ? old('chief_complaint') : $record->chief_complaint }}</textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="edit_admitting_diagnosis_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Admitting Diagnosis / Impression:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="edit_admitting_diagnosis_{{$record->id}}" name="admitting_diagnosis" required class="form-control @if($errors->has('update')) @error('admitting_diagnosis') is-invalid @enderror @endif" placeholder="Admitting Diagnosis / Impression" value="{{ $errors->has('update') ? old('admitting_diagnosis') : $record->admitting_diagnosis }}">{{ $errors->has('update') ? old('admitting_diagnosis') : $record->admitting_diagnosis }}</textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="edit_medical_history_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Medical History:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="edit_medical_history_{{$record->id}}" name="medical_history" required class="form-control @if($errors->has('update')) @error('medical_history') is-invalid @enderror @endif" placeholder="Medical History" value="{{ $errors->has('update') ? old('medical_history') : $record->medical_history }}">{{ $errors->has('update') ? old('medical_history') : $record->medical_history }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row g-2 mb-0">
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="edit_physical_findings_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Physical Findings:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="edit_physical_findings_{{$record->id}}" name="physical_findings" required class="form-control @if($errors->has('update')) @error('physical_findings') is-invalid @enderror @endif" placeholder="Physical Findings" value="{{ $errors->has('update') ? old('physical_findings') : $record->physical_findings }}">{{ $errors->has('update') ? old('physical_findings') : $record->physical_findings }}</textarea>
                                </div>
                            </div>
                           
                            <div class="form-group row mb-0">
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
                    
                            <div class="form-group row mb-0">
                                <label for="diagnosis" class="col-sm-3 col-form-label col-form-label-sm"> Final Diagnosis:</label>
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
                                    <textarea id="diagnosis-{{$record->id}}" name="final_diagnosis" placeholder="Final diagnosis"
                                        class="form-control @if($errors->has('update')) @error('final_diagnosis') is-invalid @enderror @endif"
                                        value="{{ $errors->has('update') ? old('final_diagnosis') : $record->final_diagnosis }}">{{ $errors->has('update') ? old('final_diagnosis') : $record->final_diagnosis }}</textarea>
                                </div>
                      
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="edit_laboratory_and_diagnostic_findings_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Laboratory and Diagnostic Findings:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="edit_laboratory_and_diagnostic_findings_{{$record->id}}" name="laboratory_and_diagnostic_findings" required class="form-control @if($errors->has('update')) @error('laboratory_and_diagnostic_findings') is-invalid @enderror @endif" placeholder="Laboratory and Diagnostic Findings" value="{{ $errors->has('update') ? old('laboratory_and_diagnostic_findings') : $record->laboratory_and_diagnostic_findings }}">{{ $errors->has('update') ? old('laboratory_and_diagnostic_findings') : $record->laboratory_and_diagnostic_findings }}</textarea>
                                </div>
                            </div>
                            <div class="form-group row mb-0">
                                <label for="edit_final_disposition_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm pb-0"><span class="text-danger">*</span> Final Disposition:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <input type="text" id="edit_final_disposition_{{$record->id}}" name="final_disposition" required class="form-control @if($errors->has('update')) @error('final_disposition') is-invalid @enderror @endif" placeholder="Final Disposition" value="{{ $errors->has('update') ? old('final_disposition') : $record->final_disposition }}">
                                </div>
                            </div>
                            <div class="form-group row mb-0">
                                <label for="edit_physician_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm py-0"><span class="text-danger">*</span> Physician:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user-md"></i></span>
                                    </div>
                                    <input type="text" id="edit_physician_{{$record->id}}" name="physician" required class="form-control @if($errors->has('update')) @error('physician') is-invalid @enderror @endif" placeholder="Physician" value="{{ $errors->has('update') ? old('physician') : $record->physician }}">
                                </div>
                            </div>
                            <div class="form-group row g-2 mb-0">
                                <div class="col px-0">
                                    <label for="edit_license_number_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm py-0"><span class="text-danger">*</span> License No.:</label>
                                    <div class="col-sm-12 input-group input-group-sm">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-credit-card"></i></span>
                                        </div>
                                        <input type="text" id="edit_license_number_{{$record->id}}" name="license_number" required class="form-control @if($errors->has('update')) @error('license_number') is-invalid @enderror @endif" placeholder="License Number" value="{{ $errors->has('update') ? old('license_number') : $record->license_number }}">
                                    </div>
                                </div>
                                <div class="col px-0">
                                    <label for="edit_ptr_{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm py-0"><span class="text-danger">*</span> PTR:</label>
                                    <div class="col-sm-12 input-group input-group-sm">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-credit-card"></i></span>
                                        </div>
                                        <input type="text" id="edit_ptr_{{$record->id}}" name="ptr" required class="form-control @if($errors->has('update')) @error('ptr') is-invalid @enderror @endif" placeholder="PTR" value="{{ $errors->has('update') ? old('ptr') : $record->ptr }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    
                    
                    
                    
                    
                    
                    <input type="hidden" name="patient" value="{{ $patient->id }}">
                </form>
            </div>
            <div class="modal-footer py-1">
                <button onclick="sendUpdateClinicalAbstract({{$record->id}})" class="btn btn-success btn-sm">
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