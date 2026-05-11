<div class="modal fade" id="new-visiting-record-modal" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">New Visit Record</h5>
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
                    <h5 class="font-weight-bold"><u>VISITING RECORD</u></h5>
                </div>
                
                <form id="new-visiting-record-form" method="POST" action="<?php echo e(route('visiting_records.save')); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="form-group row mb-0">
                        <label for="visit-date" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Visit Date</label>
                        <div class="col-sm-6 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                            </div>
                            <input type="text" id="visit-date" name="visit_date" required class="form-control <?php if($errors->has('store')): ?> <?php $__errorArgs = ['visit_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>" placeholder="mm/dd/yyyy" value="<?php echo e($errors->has('store') ? old('visit_date') : Carbon\Carbon::now()->format('m/d/Y')); ?>" autocomplete="off">
                        </div>
                    </div>
    
                    <div class="row g-2 mb-0">
                        <div class="col-6">
                            <div class="form-group row mb-1">
                                <label for="subjective" class="col-sm-12 col-form-label col-form-label-sm"> Subjective</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="subjective" name="subjective" 
                                        class="form-control <?php if($errors->has('store')): ?> <?php $__errorArgs = ['subjective'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>" 
                                        placeholder="Subjective" value="<?php echo e($errors->has('store') ? old('subjective') : ''); ?>" ></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group row mb-1">
                                <label for="objective" class="col-sm-12 col-form-label col-form-label-sm">Objective</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="objective" name="objective" 
                                        class="form-control <?php if($errors->has('store')): ?> <?php $__errorArgs = ['objective'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>" 
                                        placeholder="Objective" value="<?php echo e($errors->has('store') ? old('objective') : ''); ?>"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
    
                    <div class="row g-2 mb-0">
                        <div class="col-6">
                            <div class="form-group row mb-1">
                                <div class="col-sm-12 input-group input-group-sm">
                                    <label for="assessment" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span>Assessment</label>
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="assessment" name="assessment" 
                                        class="form-control <?php if($errors->has('store')): ?> <?php $__errorArgs = ['assessment'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>" 
                                        placeholder="Assessment" value="<?php echo e($errors->has('store') ? old('assessment') : ''); ?>"required></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="row mt-3 mb-1 pl-2">
                                <div class="col-auto">
                                    
                                    <input class="form-control form-control-sm col-12 <?php if($errors->has('store')): ?> <?php $__errorArgs = ['diagnosis'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>" placeholder="Add Diagnosis"  type="text" name="diagnosisinput" id="diagnosis" oninput="this.value = this.value.toUpperCase()" autocomplete="off">
                                    <div class="suggestions" id="suggestions"></div>
                                    <div id="diagnosis-error-select" style="display: none; color: red;"></div>

                                </div>
                                <div class="col-auto px-0">
                                    <button type="button" class="btn btn-success btn-sm" onclick="addDiagnosis()">
                                        Add
                                    </button>
                                </div>
                            </div>
                            <div class="row mb-1 pl-2">
                                <div class="col-auto">
                                    <select id="icd-10-select" class="form-control form-control-sm">
        
                                    </select>
                                  
                                </div>
                                <div class="col-auto px-0">
                                    <button type="button" class="btn btn-success btn-sm" onclick="addIcd10()">
                                        Add
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-2 mb-0">
                        <div class="col-6">
                            <div class="form-group row mb-1">
                                <label for="plan" class="col-sm-12 col-form-label col-form-label-sm">Plan</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="plan" name="plan" 
                                        class="form-control <?php if($errors->has('store')): ?> <?php $__errorArgs = ['plan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>" 
                                        placeholder="Plan" value="<?php echo e($errors->has('store') ? old('plan') : ''); ?>"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group row mb-1">
                                <label for="remarks" class="col-sm-12 col-form-label col-form-label-sm">Remarks</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                   
                             <input class="form-control <?php if($errors->has('store')): ?> <?php $__errorArgs = ['remarks'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>" placeholder="Remarks"  type="text" name="remarks" id="remarks" oninput="this.value = this.value.toUpperCase()" autocomplete="off">
                             
                                       
                                         
                                </div>
                                <div class="remarks_data" id="remarks_data"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group row mb-0">
                        <label for="next-visit" class="col-sm-12 col-form-label col-form-label-sm">Next Visit Date</label>
                        <div class="col-sm-6 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                            </div>
                            <input type="text" id="next-visit" name="next_visit" class="form-control <?php if($errors->has('store')): ?> <?php $__errorArgs = ['next_visit'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>" placeholder="mm/dd/yyyy" value="<?php echo e($errors->has('store') ? old('next_visit') : ''); ?>" autocomplete="off">
                        </div>
                    </div>

                    <input type="hidden" name="patient" value="<?php echo e($patient->id); ?>">
                </form>

            </div>
            <div class="modal-footer py-1">
                <button onclick="sendNewVisitingRecord()" class="btn btn-success btn-sm">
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
    const previousDiagnosisInputs = <?php echo json_encode($items->pluck('name'), 15, 512) ?>;
    const previousRemarksInputs = <?php echo json_encode($items1->pluck('name'), 15, 512) ?>;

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
    processRows('diagnosis', '.diagnosis-cell', previousDiagnosisInputs);
    processRows('remarks', '.remarks-cell', previousRemarksInputs);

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
        // Show filtered suggestions
        filteredInputs.forEach(input => {
            const suggestionItem = document.createElement('div');
            suggestionItem.className = 'suggestion-item';
            suggestionItem.textContent = input;

            suggestionItem.addEventListener('click', () => {
                inputField.value = input; // Set input value to selected suggestion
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
    document.getElementById('diagnosis').addEventListener('input', function() {
        showSuggestions(this, document.getElementById('suggestions'), uniqueDiagnosisInputs);
    });

    document.getElementById('remarks').addEventListener('input', function() {
        showSuggestions(this, document.getElementById('remarks_data'), uniqueRemarksInputs);
    });
</script><?php /**PATH C:\Users\PC\Desktop\project\bital_emr\resources\views/patients/visiting-records/create.blade.php ENDPATH**/ ?>