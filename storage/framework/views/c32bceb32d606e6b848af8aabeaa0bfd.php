<div class="modal fade" id="edit-medical-clearance-modal-<?php echo e($record->id); ?>" data-backdrop="static" data-keyboard="false" tabindex="-1">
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
                    <h5 class="font-weight-bold"><u>MEDICAL CLEARANCE</u></h5>
                </div>

                <form id="edit-medical-clearance-form-<?php echo e($record->id); ?>" method="POST" action="<?php echo e(route('medical_clearances.update', $record)); ?>">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    <div class="row g-2 mb-0">
                        <div class="col">
                            <div class="form-group row mb-0">
                                <label for="date_of_clearance_<?php echo e($record->id); ?>" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Date of Clearance:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                    </div>
                                    <input type="text" id="date_of_clearance_<?php echo e($record->id); ?>" name="date_of_clearance" required class="form-control <?php if($errors->has('update')): ?> <?php $__errorArgs = ['date_of_clearance'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>" placeholder="mm/dd/yyyy" value="<?php echo e($errors->has('update') ? old('date_of_clearance') : $record->date_of_clearance->format('m/d/Y')); ?>" autocomplete="off">
                                </div>
                            </div>
                            <div class="form-group row mb-0">
                                <label for="symptoms_<?php echo e($record->id); ?>" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Symptoms:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="symptoms_<?php echo e($record->id); ?>" name="symptoms" required 
                                        class="form-control <?php if($errors->has('update')): ?> <?php $__errorArgs = ['symptoms'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>" 
                                        placeholder="Symptoms" value="<?php echo e($errors->has('update') ? old('symptoms') : $record->symptoms); ?>"><?php echo e($record->symptoms); ?></textarea>
                                </div>
                            </div>
                            <div class="form-group row mb-1">
                                <label for="salient_features_<?php echo e($record->id); ?>" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Salient Features:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="salient_features_<?php echo e($record->id); ?>" name="salient_features" required 
                                        class="form-control <?php if($errors->has('update')): ?> <?php $__errorArgs = ['salient_features'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>" 
                                        placeholder="Salient Features" value="<?php echo e($errors->has('update') ? old('salient_features') : $record->salient_features); ?>"><?php echo e($record->salient_features); ?></textarea>
                                </div>
                            </div>
                            <div class="form-group row mb-0">
                                <label for="diagnosis_<?php echo e($record->id); ?>" class="col-sm-3 col-form-label col-form-label-sm">Diagnosis:</label>
                                <div class="col-auto">
                                    <input class="form-control form-control-sm" style="width: 100%;text-transform: uppercase;"   placeholder="Add Diagnosis" type="text" name="diagnosisInput" id="diagnosis1-<?php echo e($record->id); ?>" oninput="this.value = this.value.toUpperCase()" autocomplete="off">
                                    <div class="suggestions" id="diagnosis-suggestions-<?php echo e($record->id); ?>"></div>
                                    <div id="diagnosis-error" style="display: none; color: red;"></div>
                                </div>
                                <div class="col-auto px-0">
                                    <button type="button" onclick="addUpdateAssessment(<?php echo e($record->id); ?>)" class="btn btn-sm btn-success px-2">
                                        Add
                                    </button>
                                </div>
                                <div class="col-sm-12 input-group input-group-sm" style="margin-top:10px;">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="diagnosis_<?php echo e($record->id); ?>" name="diagnosis" 
                                        class="form-control <?php if($errors->has('update')): ?> <?php $__errorArgs = ['diagnosis'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>" 
                                        placeholder="Diagnosis" value="<?php echo e($errors->has('update') ? old('diagnosis') : $record->diagnosis); ?>"><?php echo e($record->diagnosis); ?></textarea>
                                </div>
                            </div>
                            <div class="form-group row mb-0">
                                <label for="physician" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Physician:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    </div>
                                    <input type="text" id="physician" name="physician" required 
                                    class="form-control <?php if($errors->has('update')): ?> <?php $__errorArgs = ['physician'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>" 
                                    placeholder="Physician" value="<?php echo e($errors->has('update') ? old('physician') : $record->physician); ?>">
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
                                        class="form-control <?php if($errors->has('update')): ?> <?php $__errorArgs = ['license_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>" 
                                        placeholder="License Number" value="<?php echo e($errors->has('update') ? old('license_number') : $record->license_number); ?>">
                                    </div>
                                </div>
                                <div class="col px-0">
                                    <label for="ptr" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> PTR:</label>
                                    <div class="col-sm-12 input-group input-group-sm">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-credit-card"></i></span>
                                        </div>
                                        <input type="text" id="ptr" name="ptr" required 
                                        class="form-control <?php if($errors->has('update')): ?> <?php $__errorArgs = ['ptr'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>" 
                                        placeholder="PTR" value="<?php echo e($errors->has('update') ? old('ptr') : $record->ptr); ?>">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col">
                            <div class="form-group row mb-0">
                                <label class="col-sm-12 col-form-label col-form-label-sm">Recommendation:</label>
                            </div>
                            <?php $__currentLoopData = $clearance_items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $records): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                           
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="<?php echo e($records->name); ?>" id="first_<?php echo e($record->id); ?>" onchange="firstUpdateCheckbox(<?php echo e($index); ?>)"
                                    <?php if(in_array( $records->name, $record->recommendation)): echo 'checked'; endif; ?>>
                                <label class="form-check-label" for="first_<?php echo e($record->id); ?>"><?php echo e($records->name); ?></label>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        <div class="form-group row mb-0">
                            <label for="physician" class="col-sm-12 col-form-label col-form-label-sm">Others:</label>
                            <div class="col-sm-12 input-group input-group-sm" >
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-file"></i></span>
                                </div>
                                <textarea type="text" id="others" name="others" class="form-control <?php if($errors->has('update')): ?> <?php $__errorArgs = ['others'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>" placeholder="Others" value="<?php echo e($errors->has('update') ? old('others') : $record->others); ?>"><?php echo e($record->others); ?></textarea>
                            </div>
                        </div>
                     
                           
                        </div>
                    </div>


                    <input type="hidden" name="patient" value="<?php echo e($patient->id); ?>">
                    <input type="hidden" name="recommendation" id="recommendation-input-<?php echo e($record->id); ?>" value="">
                </form>
            </div>
            <div class="modal-footer py-1">
                <button onclick="sendUpdateMedicalClearance(<?php echo e($record->id); ?>)" class="btn btn-success btn-sm">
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
    var diagnosisItems = <?php echo json_encode($items->pluck('name'), 15, 512) ?>;
    var remarksItems = <?php echo json_encode($items1->pluck('name'), 15, 512) ?>;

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
    document.getElementById('diagnosis1-<?php echo e($record->id); ?>').addEventListener('input', function() {
        displaySuggestions(this, document.getElementById('diagnosis-suggestions-<?php echo e($record->id); ?>'), uniqueDiagnosisItems);
    });

    document.getElementById('remarks1-<?php echo e($record->id); ?>').addEventListener('input', function() {
        displaySuggestions(this, document.getElementById('remarks-suggestions-<?php echo e($record->id); ?>'), uniqueRemarksItems);
    });
</script><?php /**PATH C:\Users\PC\Desktop\project\bital_emr\resources\views/patients/medical-clearances/edit.blade.php ENDPATH**/ ?>