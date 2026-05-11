<div class="modal fade" id="new-prescription-modal" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">New Prescription Record</h5>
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

                <form id="new-prescription-form" method="POST" action="<?php echo e(route('prescriptions.save')); ?>" autocomplete="on">
                    <?php echo csrf_field(); ?>

                    <input type="hidden" name="medication" id="input-meds" value="">
                    <input type="hidden" name="quantity" id="input-qty" value="">
                    <input type="hidden" name="am" id="input-morning" value="">
                    <input type="hidden" name="nn" id="input-noon" value="">
                    <input type="hidden" name="pm" id="input-eve" value="">
                    <input type="hidden" name="bedtime" id="input-sleep" value="">
                    <input type="hidden" name="remarks" id="input-rems" value="">
                    <input type="hidden" name="patient" value="<?php echo e($patient->id); ?>">

                    <div class="form-group row g-2 mb-2 justify-content-end">
                        <div class="col-lg-4 col-sm-6">
                            <label for="date_prescribed" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Date Prescribed:</label>
                            <div class="col-sm-12 input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                </div>
                                <input type="text" id="date_prescribed" name="date_prescribed" required 
                                class="form-control <?php if($errors->has('store')): ?> <?php $__errorArgs = ['date_prescribed'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>" 
                                placeholder="mm/dd/yyyy" autocomplete="off" 
                                value="<?php echo e($errors->has('store') ? old('date_prescribed') : Carbon\Carbon::now()->format('m/d/Y')); ?>">
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-6">
                            <label for="appointment_date" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span>Appointment Date:</label>
                            <div class="col-sm-12 input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                </div>
                                <input type="text" id="appointment_date" name="appointment_date" 
                                class="form-control <?php if($errors->has('store')): ?> <?php $__errorArgs = ['appointment_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>" 
                                placeholder="mm/dd/yyyy" autocomplete="off" 
                                value="<?php echo e($errors->has('store') ? old('appointment_date') : ''); ?>" required >
                            </div>
                        </div>
                    </div>
                    <div class="row mt-2" style="max-height: 290px; overflow-y: auto;">
                        <table class="table table-sm table-bordered table-striped text-start" id="prescription-table" style="font-size: 0.9rem;">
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
                                $data = range(1, 30); // Creates an array [1, 2, 3]
                                $itemCount = count($data);
                            ?>
                        <?php $__currentLoopData = range(0, $itemCount - 1); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr id="row<?php echo e($index + 1); ?>">
                                    <td>
                                        <input class="form-control form-control-sm" type="text" name="medinput" id="medication<?php echo e($index + 1); ?>" oninput="this.value = this.value.toUpperCase()" autocomplete="off">
                                        <div class="suggestions"    name="suggestinput"  id="suggestions<?php echo e($index + 1); ?>" ></div>
                                    </td>
                                    <td>
                                        <input class="form-control form-control-sm" type="text" name="qtyinput" id="quantity<?php echo e($index + 1); ?>" oninput="this.value = this.value.toUpperCase()">
                                    </td>
                                    <td>
                                        <input class="form-control form-control-sm" type="text" name="aminput" id="am<?php echo e($index + 1); ?>" oninput="this.value = this.value.toUpperCase()">
                                    </td>
                                    <td>
                                        <input class="form-control form-control-sm" type="text" name="nninput" id="nn<?php echo e($index + 1); ?>" oninput="this.value = this.value.toUpperCase()">
                                    </td>
                                    <td>
                                        <input class="form-control form-control-sm" type="text" name="pminput" id="pm<?php echo e($index + 1); ?>" oninput="this.value = this.value.toUpperCase()">
                                    </td>
                                    <td>
                                        <input class="form-control form-control-sm" type="text" name="bedinput" id="bedtime<?php echo e($index + 1); ?>" oninput="this.value = this.value.toUpperCase()">
                                    </td>
                                    <td>
                                        <input class="form-control form-control-sm" type="text" name="remarksinput" id="remarks<?php echo e($index + 1); ?>" oninput="showSuggestions(this)" autocomplete="off">
                                        
                                       
                                        <div class="suggestion"    name="suggestinput"  id="suggestion<?php echo e($index + 1); ?>" ></div>
                                       
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-danger w-auto" onclick="deleteRow('row<?php echo e($index + 1); ?>')">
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
             
                <button onclick="sendNewPrescription()" class="btn btn-success btn-sm">
                    <i class="fas fa-check px-1"></i>
                    Save
                </button>
                <!--<button onclick="addNewRow(3)" class="btn btn-primary btn-sm">-->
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

        if (inputField.id.startsWith('remarks')) {
            showSuggestions(inputField, suggestionsDiv, uniqueRemarks);
        } else if (inputField.id.startsWith('medication')) {
            showSuggestions(inputField, suggestionsDiv, uniqueMedications);
        }
    }

    // Add event listeners to all remarks and medication inputs
    document.querySelectorAll('input[id^="remarks"]').forEach(input => {
        input.addEventListener('input', handleInput);
    });

    document.querySelectorAll('input[id^="medication"]').forEach(input => {
        input.addEventListener('input', handleInput);
    });
});
</script>








<script>

function sendNewPrescription() {
        const newPrescriptionForm = $('#new-prescription-form')

        newPrescriptionForm.validate({
            errorPlacement: $.noop
        })
        
        if(newPrescriptionForm.valid()) {
            setValue()
            newPrescriptionForm.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }
    </script><?php /**PATH C:\Users\PC\Desktop\project\bital_emr\resources\views/patients/prescriptions/create.blade.php ENDPATH**/ ?>