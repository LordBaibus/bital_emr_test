<div class="modal fade" id="edit-prescription-modal-<?php echo e($record->id); ?>" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">Edit Prescription Record</h5>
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
                    <h5 class="font-weight-bold"><u>PRESCRIPTIONS</u></h5>
                </div>

                <form id="edit-prescription-form-<?php echo e($record->id); ?>" method="POST" action="<?php echo e(route('prescriptions.update', $record)); ?>" autocomplete="on">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    <input type="hidden" name="medication" id="input-meds-<?php echo e($record->id); ?>" value="">
                    <input type="hidden" name="quantity" id="input-qty-<?php echo e($record->id); ?>" value="">
                    <input type="hidden" name="am" id="input-morning-<?php echo e($record->id); ?>" value="">
                    <input type="hidden" name="nn" id="input-noon-<?php echo e($record->id); ?>" value="">
                    <input type="hidden" name="pm" id="input-eve-<?php echo e($record->id); ?>" value="">
                    <input type="hidden" name="bedtime" id="input-sleep-<?php echo e($record->id); ?>" value="">
                    <input type="hidden" name="remarks" id="input-rems-<?php echo e($record->id); ?>" value="">
                    <input type="hidden" name="patient" value="<?php echo e($patient->id); ?>">
                    <input type="hidden" name="update_option" id="update-option-<?php echo e($record->id); ?>" value="">

                    <div class="form-group row g-2 mb-2 justify-content-end">
                        <div class="col-lg-4 col-sm-6">
                            <label for="date_prescribed_<?php echo e($record->id); ?>" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Date Prescribed:</label>
                            <div class="col-sm-12 input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                </div>
                                <input type="text" id="date_prescribed_<?php echo e($record->id); ?>" name="date_prescribed" required 
                                class="form-control <?php if($errors->has('store')): ?> <?php $__errorArgs = ['date_prescribed'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>" 
                                placeholder="mm/dd/yyyy" autocomplete="off" 
                                value="<?php echo e($errors->has('store') ? old('date_prescribed') : $record->date_prescribed->format('m/d/Y')); ?>">
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-6">
                            <label for="appointment_date_<?php echo e($record->id); ?>" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span>Appointment Date:</label>
                            <div class="col-sm-12 input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                </div>
                                <input type="text" id="appointment_date_<?php echo e($record->id); ?>" name="appointment_date" 
                                class="form-control <?php if($errors->has('store')): ?> <?php $__errorArgs = ['appointment_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>" 
                                placeholder="mm/dd/yyyy" autocomplete="off" 
                                value="<?php echo e($errors->has('store') ? old('appointment_date') : ($record->appointment_date ? $record->appointment_date->format('m/d/Y') : '')); ?>" required >
                            </div>
                        </div>
                    </div>
                    <div class="row mt-2" style="max-height: 290px; overflow-y: auto;">
                        <table class="table table-sm table-bordered table-striped text-start" id="prescription-table-<?php echo e($record->id); ?>" style="font-size: 0.9rem;">
                            <thead class="table-dark" style="position: sticky; top: 0; left: 0; right: 0; margin: 0;">
                                <tr>
                                    <th style="width: 20%;">Medication</th>
                                    <th style="width: 10%;">Qty</th>
                                    <th style="width: 10%;">AM</th>
                                    <th style="width: 10%;">NN</th>
                                    <th style="width: 10%;">PM</th>
                                    <th style="width: 10%;">Bedtime</th>
                                    <th style="width: 30%;">Remarks</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $data = $record->medication;
                                    $itemCount = count($data);
                                ?>
                                <?php $__currentLoopData = range(0, $itemCount - 1); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr id="edited_row<?php echo e($index + 1); ?>">
                                        <td>
                                            <input class="form-control form-control-sm" type="text" name="medinput" id="meds<?php echo e($index + 1); ?>" value="<?php echo e($record->medication ? $record->medication[$index] : ''); ?>" oninput="this.value = this.value.toUpperCase()">
                                            <div class="suggestions"    name="suggestinput"  id="suggestions<?php echo e($index + 1); ?>" ></div>
                                        </td>
                                        <td>
                                            <input class="form-control form-control-sm" type="text" name="qtyinput" id="qty<?php echo e($index + 1); ?>" value="<?php echo e($record->quantity ? $record->quantity[$index] : 0); ?>" oninput="this.value = this.value.toUpperCase()">
                                        </td>
                                        <td>
                                            <input class="form-control form-control-sm" type="text" name="aminput" id="editAM<?php echo e($index + 1); ?>" value="<?php echo e($record->am ? $record->am[$index] : 0); ?>" oninput="this.value = this.value.toUpperCase()">
                                        </td>
                                        <td>
                                            <input class="form-control form-control-sm" type="text" name="nninput" id="editNN<?php echo e($index + 1); ?>" value="<?php echo e($record->nn ? $record->nn[$index] : 0); ?>" oninput="this.value = this.value.toUpperCase()">
                                        </td>
                                        <td>
                                            <input class="form-control form-control-sm" type="text" name="pminput" id="editPM<?php echo e($index + 1); ?>" value="<?php echo e($record->pm ? $record->pm[$index] : 0); ?>" oninput="this.value = this.value.toUpperCase()">
                                        </td>
                                        <td>
                                            <input class="form-control form-control-sm" type="text" name="bedinput" id="editBed<?php echo e($index + 1); ?>" value="<?php echo e($record->bedtime ? $record->bedtime[$index] : 0); ?>" oninput="this.value = this.value.toUpperCase()">
                                        </td>
                             
                                        <td>
                                            <input class="form-control form-control-sm remarks-input" type="text" name="remarksinput" id="editRemarks<?php echo e($index + 1); ?>" oninput="showSuggestions(this)" value="<?php echo e($record->remarks ? $record->remarks[$index] : ''); ?>" autocomplete="off">
                                            <div class="suggestion" id="suggestion<?php echo e($index + 1); ?>"></div>
                                        </td>
                                     
                                        <td>
                                            <button type="button" class="btn btn-sm btn-danger w-auto" onclick="deleteUpdateRow('edited_row<?php echo e($index + 1); ?>', <?php echo e($record->id); ?>)">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </form>
            </div>
            <div class="modal-footer py-1">
                <!--<button onclick="$('#prescription-document-<?php echo e($record->id); ?>').print()" class="btn btn-secondary">-->
                <!--    <i class="fas fa-print px-1"></i>-->
                <!--    Print-->
                <!--</button>-->
                <button onclick="sendUpdatePrescription(<?php echo e($record->id); ?>)" class="btn btn-success btn-sm">
                    <i class="fas fa-check px-1"></i>
                    Save
                </button>
                <!--<button onclick="addUpdateRow(<?php echo e($record->id); ?>)" class="btn btn-primary btn-sm">-->
                <!--    <i class="fas fa-plus-circle px-1"></i>-->
                <!--    Add Row-->
                <!--</button>-->
                <button class="btn btn-danger btn-sm" data-dismiss="modal">
                    <i class="fas fa-times px-1"></i>
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
    // Convert the entire collection of medication and remarks to JavaScript variables
    const previousMedications = <?php echo json_encode($medications->pluck('name'), 15, 512) ?>;
    const previousRemarks = <?php echo json_encode($items->pluck('name'), 15, 512) ?>;

    // Helper function to parse JSON safely
    function safeJsonParse(jsonString) {
        try {
            return JSON.parse(jsonString);
        } catch (e) {
            console.error('Error parsing JSON:', e);
            return [];
        }
    }

    // Function to get unique inputs for autocomplete suggestions
    function getUniqueInputs(inputArray) {
        return [...new Set(inputArray.flatMap(item => safeJsonParse(item)))];
    }

    const uniqueMedications = getUniqueInputs(previousMedications);
    const uniqueRemarks = getUniqueInputs(previousRemarks);

    // Generic function to show suggestions based on input
    function showSuggestions(inputElement, suggestionsDiv, uniqueInputs) {
    // Clear previous suggestions
    suggestionsDiv.innerHTML = '';
    
    const value = inputElement.value.trim();
    if (!value) return;

    // Filter unique inputs to include any item containing the current input
    const filteredInputs = uniqueInputs.filter(input => input.toLowerCase().includes(value.toLowerCase()));

    if (filteredInputs.length > 0) {
        // If there are filtered suggestions, show them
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
        // If no suggestions, show the "No results" message
        const noResultsMessage = document.createElement('div');
        noResultsMessage.className = 'suggestion-item no-results';
        noResultsMessage.textContent = 'No results found. Could you please input in the references?';
        suggestionsDiv.appendChild(noResultsMessage);
    }
}

    // Event handler for input fields
    function handleInput(event) {
        const inputField = event.target;
        const suggestionsDiv = inputField.nextElementSibling;

        if (inputField.id.startsWith('editRemarks')) {
            showSuggestions(inputField, suggestionsDiv, uniqueRemarks);
        } else if (inputField.id.startsWith('meds')) {
            showSuggestions(inputField, suggestionsDiv, uniqueMedications);
        }
    }

    // Add event listeners to all remarks and medication inputs
    document.querySelectorAll('input[id^="editRemarks"]').forEach(input => {
        input.addEventListener('input', handleInput);
    });

    document.querySelectorAll('input[id^="meds"]').forEach(input => {
        input.addEventListener('input', handleInput);
    });
});
</script><?php /**PATH C:\Users\PC\Desktop\project\bital_emr\resources\views/patients/prescriptions/edit.blade.php ENDPATH**/ ?>