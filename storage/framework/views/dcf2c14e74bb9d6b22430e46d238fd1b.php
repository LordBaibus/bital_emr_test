<div class="modal fade" id="new-billing-modal" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">New Billing</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body py-0">
                <div class="row g-2">
                    <div class="col-4 border-dark border-right p-2">
                        <div class="row justify-content-center">
                            <h4 class="font-weight-bold">BILLING CATALOG</h4>
                        </div>
                        <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link billing-catalog active" id="pills-service-tab" data-toggle="pill" data-target="#pills-service" type="button" role="tab" aria-controls="pills-service" aria-selected="true">
                                    Services
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link billing-catalog" id="pills-goods-tab" data-toggle="pill" data-target="#pills-goods" type="button" role="tab" aria-controls="pills-goods" aria-selected="false">
                                    Goods
                                </button>
                            </li>
                        </ul>
                        <div class="tab-content" id="pills-tabContent">
                            <div class="tab-pane show active" id="pills-service" role="tabpanel" aria-labelledby="pills-service-tab">
                                
                                <div class="row justify-content-end mr-2 mb-2">
                                    <button class="btn btn-sm btn-dark" type="button" data-toggle="modal" data-target="#add-services">
                                        <i class="fas fa-plus mr-1"></i>
                                        Add Services
                                    </button>
                                </div>
                                <div class="row" style="max-height: 300px; overflow-y: auto;">
                                    <table class="table table-sm table-borderless table-striped mr-2" id="service-table">
                                        <thead class="bg-secondary">
                                            <tr>
                                                <th>Service Name</th>
                                                <th class="text-right">Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="tab-pane" id="pills-goods" role="tabpanel" aria-labelledby="pills-goods-tab">
                                
                                <div class="row justify-content-end mr-2 mb-2">
                                    <button class="btn btn-sm btn-dark" type="button" data-toggle="modal" data-target="#add-goods">
                                        <i class="fas fa-plus mr-1"></i>
                                        Add Goods
                                    </button>
                                </div>
                                <div class="row" style="max-height: 300px; overflow-y: auto;">
                                    <table class="table table-sm table-borderless table-striped mr-2" id="goods-table">
                                        <thead class="bg-secondary">
                                            <tr>
                                                <th>Goods Name</th>
                                                <th class="text-right">Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-8 p-2">
                        <div class="row px-2">
                            <h4><span class="font-weight-bold">BILLING DETAILS</span> of <?php echo e($patient->full_name); ?></h4>
                        </div>
                        <form id="new-billing-form" action="<?php echo e(route('billings.save')); ?>" method="POST">
                            <?php echo csrf_field(); ?>

                            <div class="form-group row g-3 mb-0">
                                <div class="col px-0">
                                    <label for="clinic" class="col-sm-12 col-form-label col-form-label-sm py-0"><span class="text-danger">*</span> Clinic:</label>
                                    <div class="col-sm-12 input-group input-group-sm">
                                        
                                        <select name="clinic" id="clinic" class="form-control <?php if($errors->has('store')): ?> <?php $__errorArgs = ['clinic'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>" required>
                                            <option disabled selected>Select clinic</option>
                                            <?php if($owner): ?>
                                                <?php $__currentLoopData = $owner?->clinic; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($item); ?>" <?php if($errors->has('store') ? (old('clinic') === $item) : false): echo 'selected'; endif; ?>><?php echo e($item); ?></option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            <?php else: ?>
                                                <option disabled>No owner details yet, please add</option>
                                            <?php endif; ?>
                                        </select>
                                        <div class="input-group-append">
                                            <span class="input-group-text"><i class="fas fa-clinic-medical"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col px-0">
                                    <label for="date-billing" class="col-sm-12 col-form-label col-form-label-sm py-0"><span class="text-danger">*</span> Date of Transaction:</label>
                                    <div class="col-sm-12 input-group input-group-sm">
                                        <input type="text" id="date-billing" name="date_of_transaction" required autocomplete="off" 
                                        class="form-control <?php if($errors->has('store')): ?> <?php $__errorArgs = ['date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>" 
                                        placeholder="mm/dd/yy" value="<?php echo e($errors->has('store') ? old('date') : Carbon\Carbon::now()->format('m/d/Y')); ?>">
                                        <div class="input-group-append">
                                            <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col px-0">
                                    <label for="attending_physician" class="col-sm-12 col-form-label col-form-label-sm py-0"><span class="text-danger">*</span> Attending Physician:</label>
                                    <div class="col-sm-12 input-group input-group-sm">
                                        <input type="text" id="" name="" required 
                                        class="form-control"
                                        placeholder="Attening Physician" value=" <?php echo e($owner->first_name); ?> <?php echo e($owner->middle_name); ?> <?php echo e($owner->last_name); ?>" disabled>
                                        <input type="hidden" id="attending_physician" name="attending_physician" required 
                                        class="form-control <?php if($errors->has('store')): ?> <?php $__errorArgs = ['attending_physician'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>" 
                                        placeholder="Attening Physician" value=" <?php echo e($owner->first_name); ?> <?php echo e($owner->middle_name); ?> <?php echo e($owner->last_name); ?>">
                                        <div class="input-group-append">
                                            <span class="input-group-text"><i class="fas fa-user-md"></i></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-4 mb-2 align-items-center">
                                <h6 class="m-0 font-weight-bold ml-2">PARTICULARS</h6>
                                <button class="btn btn-sm btn-dark ml-auto" type="button" onclick="openParticularsModal()">
                                    <i class="fas fa-plus mr-1"></i>
                                    Add Particulars
                                </button>
                            </div>
                            
                            <div class="row" style="max-height: 300px; overflow-y: auto;">
                                <table class="table table-sm table-borderless table-striped" id="particulars-table">
                                    <thead class="bg-secondary" style="position: sticky; top: 0; z-index: 100;">
                                        <tr>
                                            <th>ITEMS</th>
                                            <th>DESCRIPTION</th>
                                            <th class="text-center">QTY</th>
                                            <th class="text-center">AMOUNT</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
    
                                    </tbody>
                                    <tfoot class="bg-light">
                                        <tr>
                                            <td class="font-weight-bold">TOTAL</td>
                                            <td></td>
                                            <td></td>
                                            <td id="total" class="text-right font-weight-bold"></td>
                                            <td></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            <div class="row my-2">
                                <button class="btn btn-sm btn-dark mx-2" type="button" onclick="openDiagnosisModal()">
                                    <i class="fas fa-plus mr-1"></i>
                                    Add Diagnosis
                                </button>
                                <button class="btn btn-sm btn-dark mx-1" type="button" onclick="openRemarksModal()">
                                    <i class="fas fa-plus mr-1"></i>
                                    Add Remarks
                                </button>
                            </div>

                            <div class="row g-2 mt-3">
                                <div class="col px-2">
                                    <h6 class="m-0 font-weight-bold">DIAGNOSIS</h6>
                                    <p id="diagnosis-text" class="my-1"></p>
                                </div>
                                <div class="col px-2">
                                    <h6 class="m-0 font-weight-bold">REMARKS</h6>
                                    <p id="remarks-text" class="my-1"></p>
                                </div>
                            </div>

                            <input type="hidden" id="particulars-input" name="particulars" value="">
                            <textarea class="d-none" id="diagnosis-input" name="diagnosis" value=""></textarea>
                            <textarea class="d-none" id="remarks-input" name="remarks" value=""></textarea>
                            <input type="hidden" name="patient" value="<?php echo e($patient->id); ?>">


                        </form>
                    </div>
                </div>
            </div>
            <div class="modal-footer py-1">
                <button onclick="sendNewBilling()" class="btn btn-success btn-sm">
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

<div class="modal fade" id="add-services" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">Add Service</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group row mb-1">
                    <div class="col-sm-12 input-group input-group-sm">
                        <label for="service-name" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">* </span>Service Name</label>
                        <input type="text" id="service-name" class="form-control" placeholder="Service Name">
                    </div>
                    <span class="error invalid-feedback text-center" id="service-name-error"></span>
                </div>
                <div class="form-group row mb-1">
                    <div class="col-sm-12 input-group input-group-sm">
                        <label for="service-description" class="col-sm-12 col-form-label col-form-label-sm">Description</label>
                        <input type="text" id="service-description" class="form-control" placeholder="Description">
                    </div>
                </div>
                <div class="form-group row mb-1">
                    <div class="col-sm-12 input-group input-group-sm">
                        <label for="service-amount" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">* </span>Price</label>
                        <input type="text" id="service-amount" class="form-control" placeholder="Price">
                    </div>
                    <span class="error invalid-feedback text-center" id="service-amount-error"></span>
                </div>
            </div>
            <div class="modal-footer py-1">
                <button onclick="addServices()" class="btn btn-success btn-sm">
                    <i class="fas fa-check px-1"></i>
                    Add
                </button>
                <button class="btn btn-danger btn-sm" data-dismiss="modal">
                    <i class="fas fa-times px-1"></i>
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="add-goods" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">Add Goods</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="add-goods-form">
                    <div class="form-group row mb-1">
                        <div class="col-sm-12 input-group input-group-sm">
                            <label for="goods-name" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">* </span>Goods Name</label>
                            <input type="text" id="goods-name" class="form-control" placeholder="Goods Name">
                        </div>
                        <span class="error invalid-feedback text-center" id="goods-name-error"></span>
                    </div>
                    <div class="form-group row mb-1">
                        <div class="col-sm-12 input-group input-group-sm">
                            <label for="goods-description" class="col-sm-12 col-form-label col-form-label-sm">Description</label>
                            <input type="text" id="goods-description" class="form-control" placeholder="Description">
                        </div>
                    </div>
                    <div class="form-group row mb-1">
                        <div class="col-sm-12 input-group input-group-sm">
                            <label for="goods-amount" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">* </span>Price</label>
                            <input type="text" id="goods-amount" class="form-control" placeholder="Price">
                        </div>
                        <span class="error invalid-feedback text-center" id="goods-amount-error"></span>
                    </div>
                </form>
            </div>
            <div class="modal-footer py-1">
                <button onclick="addGoods()" class="btn btn-success btn-sm">
                    <i class="fas fa-check px-1"></i>
                    Add
                </button>
                <button class="btn btn-danger btn-sm" data-dismiss="modal">
                    <i class="fas fa-times px-1"></i>
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="add-particulars" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">Add Particulars</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row justify-content-center">
                    <h4 class="font-weight-bold">BILLING CATALOG</h4>
                </div>
                <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link billing-catalog active" id="pills-services-choice-tab" data-toggle="pill" data-target="#pills-services-choice" type="button" role="tab" aria-controls="pills-services-choice" aria-selected="true">
                            Services
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link billing-catalog" id="pills-goods-choice-tab" data-toggle="pill" data-target="#pills-goods-choice" type="button" role="tab" aria-controls="pills-goods-choice" aria-selected="false">
                            Goods
                        </button>
                    </li>
                </ul>
                <div class="tab-content" id="pills-tabContent">
                    <span class="error invalid-feedback my-1" id="particulars-feedback">sample</span>
                    <div class="tab-pane show active" id="pills-services-choice" role="tabpanel" aria-labelledby="pills-services-choice-tab">
                        <div class="row">
                            <table class="table table-sm table-striped table-borderless" id="particulars-service-table">
                                <thead class="bg-secondary">
                                    <tr>
                                        <th></th>
                                        <th>Service Name</th>
                                        <th>Amount</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane" id="pills-goods-choice" role="tabpanel" aria-labelledby="pills-goods-choice-tab">
                        <div class="row">
                            <table class="table table-sm table-striped table-borderless" id="particulars-goods-table">
                                <thead class="bg-secondary">
                                    <tr>
                                        <th></th>
                                        <th>Goods Name</th>
                                        <th>Amount</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer py-1">
                <button onclick="addParticulars()" class="btn btn-success btn-sm">
                    <i class="fas fa-check px-1"></i>
                    Add
                </button>
                <button class="btn btn-danger btn-sm" data-dismiss="modal">
                    <i class="fas fa-times px-1"></i>
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="add-diagnosis" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">Add Diagnosis</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row px-2">
                    <label for="diagnosis-select-container" class="col-form-label">Select Diagnosis to Add</label>
                    <input class="form-control form-control-sm" style="width: 100%;"  style="text-transform: uppercase;" type="text" name="diagnosisinput" id="diagnosis" oninput="this.value = this.value.toUpperCase()" autocomplete="off">
                    <div class="suggestions" id="suggestions"></div>
                    <div id="diagnosis-error-select" style="display: none; color: red;"></div>
                                   


            

                                       
                
                    <span class="error invalid-feedback text-center" id="diagnosis-error-select"></span>
                </div>
            </div>
            <div class="modal-footer py-1">
                <button onclick="addDiagnosis()" class="btn btn-success btn-sm">
                    <i class="fas fa-check px-1"></i>
                    Add
                </button>
                <button class="btn btn-danger btn-sm" data-dismiss="modal">
                    <i class="fas fa-times px-1"></i>
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="add-remarks" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">Add Remarks</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row px-2">
                    
                    <label for="remarks-select-container" class="col-form-label">Select remarks to Add</label>
                    <input class="form-control form-control-sm" style="width: 100%;" type="text" name="remarksinput" id="remarks" oninput="this.value = this.value.toUpperCase()" autocomplete="off">
                    <div class="remarks_data" id="remarks_data"></div>
                    <div id="remarks-error-select" style="display: none; color: red;"></div>
                                   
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
                        document.getElementById('diagnosis').addEventListener('input', function() {
                            showSuggestions(this, document.getElementById('suggestions'), uniqueDiagnosisInputs);
                        });
                    
                        document.getElementById('remarks').addEventListener('input', function() {
                            showSuggestions(this, document.getElementById('remarks_data'), uniqueRemarksInputs);
                        });
                    </script>
                    
                    <span class="error invalid-feedback text-center" id="remarks-error-select"></span>
                </div>
            </div>
            <div class="modal-footer py-1">
                <button onclick="addRemarks()" class="btn btn-success btn-sm">
                    <i class="fas fa-check px-1"></i>
                    Add
                </button>
                <button class="btn btn-danger btn-sm" data-dismiss="modal">
                    <i class="fas fa-times px-1"></i>
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div><?php /**PATH C:\Users\PC\Desktop\project\bital_emr\resources\views/patients/billings/create.blade.php ENDPATH**/ ?>