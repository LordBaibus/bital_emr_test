

<?php $__env->startSection('content'); ?>
<div class="content-header p-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="m-0 p-0 font-weight-bold"><i class="fas fa-flask px-2"></i><?php echo e(__('Laboratory Requests')); ?></h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item">
                        <a href="<?php echo e(route('dashboard')); ?>">
                            <?php echo e(__('Dashboard')); ?>

                        </a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="<?php echo e(route('patients.index')); ?>">
                            <?php echo e(__('Patients')); ?>

                        </a>
                    </li>
                    <li class="breadcrumb-item <?php echo e(str_contains(Request::path(), 'laboratory-requests/view') ? 'active' : ''); ?>">
                        <?php echo e(__('Laboratory Requests')); ?>

                    </li>
                </ol>
            </div>
        </div>
    </div>
</div>


<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-outline card-alphamed">
                    <div class="card-header py-2">
                        <button class="btn btn-sm btn-dark" 
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', \App\Models\Patients\LaboratoryRequest::class)): ?> data-toggle="modal" data-target="#new-laboratory-request-modal" <?php else: ?> onclick="noAccess()" <?php endif; ?>>
                            <i class="fas fa-plus-circle mx-1"></i>
                            <?php echo e(__('Add New Record')); ?>

                        </button>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', \App\Models\Patients\LaboratoryRequest::class)): ?>
                            <?php echo $__env->make('patients.laboratory-requests.create', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                        <?php endif; ?>
                        <a href="<?php echo e(session()->has('patient') ? route('patients.index') : route('laboratory_requests.index')); ?>" class="btn btn-light rounded-circle py-1 float-right">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                    <div class="card-body ">
                        <div class="row mb-4">
                            <div class="col-sm-6">
                                <span class="bg-alphamed text-white p-1 font-weight-bold" style="letter-spacing: 1px;">
                                    <span class="bg-dark p-1 text-uppercase">Patient:</span>
                                    <?php echo e($patient->full_name); ?>

                                    <span class="bg-dark p-1 text-uppercase">Age:</span>
                                    <?php echo e($patient->age); ?>

                                </span>
                            </div>
                        </div>
                        <table id="recordList" class="table table-sm table-responsive-md table-responsive-sm table-striped table-bordered nowrap">
                            <thead class="table-dark">
                                <tr>
                                    <th>Request Number</th>
                                    <th>Diagnostic Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $laboratoryRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td>
                                            <i class="fas fa-print mx-2"></i>
                                            <?php echo e($record->request_number); ?>

                                        </td>
                                        <td><?php echo e($record->diagnostic_date); ?></td>
                                        <td class="text-center">
                                            <button data-toggle="tooltip" data-placement="bottom" data-title="View Record" type="button" class="btn btn-primary btn-sm" 
                                            onclick="<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view', $record)): ?> viewRequestModal(<?php echo e($record->id); ?>) <?php else: ?> noAccess() <?php endif; ?>">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view', $record)): ?> <?php echo $__env->make('patients.laboratory-requests.view', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?> <?php endif; ?>

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Edit Record" type="button" class="btn btn-success btn-sm" 
                                            onclick="<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $record)): ?> editRequestModal(<?php echo e($record->id); ?>) <?php else: ?> noAccess() <?php endif; ?>">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $record)): ?> <?php echo $__env->make('patients.laboratory-requests.edit', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?> <?php endif; ?>

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Delete Record" type="button" class="btn btn-danger btn-sm" 
                                            onclick="<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete', $record)): ?> deleteRequestModal(<?php echo e($record->id); ?>) <?php else: ?> noAccess() <?php endif; ?>">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete', $record)): ?> <?php echo $__env->make('patients.laboratory-requests.delete', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?> <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<a id="billing-link" class="d-none" href="<?php echo e(route('billings.view', $patient)); ?>"></a>
<a id="prescription-link" class="d-none" href="<?php echo e(route('prescriptions.view', $patient)); ?>"></a>


<?php $__env->stopSection(); ?>

<style>
    .line-container {
         /* Center the text and line container */
        margin: 10px 0;    /* Vertical spacing around the line */
        position: relative; /* Position context for the line */
    }
    
    .custom-line {
        display: inline-block; /* Treat the line as an inline-block to allow text centering */
        position: relative;    /* Position context for the text overlay */
        background-color: #212529; /* Line color */
        color: white;     
        width: 100%;
        padding: 10px 10px 10px 0;
        font-weight: bold;      /* Text color */
        padding: 10px;        /* Padding to increase the area of the line */
        margin: 0;            /* Remove default margin */
    }
    
    .custom-line::before {
        content: '';           /* Create an empty pseudo-element */
        display: block;        /* Make the pseudo-element a block-level element */
        height: 2px;           /* Line thickness */
        background-color: #212529; /* Line color */
        width: 100%;           /* Full width of the container */
        position: absolute;    /* Position relative to the .custom-line */
        top: 50%;              /* Center the line vertically */
        left: 0;               /* Align with the left edge */
        z-index: -1;           /* Place the line behind the text */
    }
    .button-grid {
        display: grid;               /* Use grid layout */
        grid-template-columns: repeat(2, 1fr); /* Create a 2-column layout */
        gap: 10px;                   /* Spacing between buttons */
        justify-content: center;     /* Center the grid within its container */
        margin: 20px;                /* Margin around the grid container */
    }
    
    .custom-button {
        background-color: #295F98; /* Background color */
        color: white;              /* Text color */
        padding: 10px 20px;        /* Padding inside the button */
        text-decoration: none;     /* Remove underline from links */
        border-radius: 5px;        /* Rounded corners */
        font-size: 14px;           /* Font size */
        text-align: center;        /* Center text horizontally */
        display: block;            /* Make button a block-level element */
        border: 1px solid #295F98; /* Border matching the background color */
        transition: background-color 0.3s; /* Smooth transition for hover effect */
    }
    
    .custom-button:hover {
        background-color: #ffffff; /* Darker background color on hover */
    }
    </style>
<?php if(session('status') === 'saved'): ?>
<script type="module">
    Swal.fire({
       title: 'Billing ,Laboratory or Prescription',
       text: 'Shall we bill the patient now or Go to Laboratory or Prescriptions ?',
        icon: 'question',
        showConfirmButton: false, // Hide default confirm button
        allowOutsideClick: false,
        focusCancel: false,
        footer: `
            <div style="display: flex; justify-content: space-between; flex-wrap: wrap; text-align: center;">

  <a href="<?php echo e(session()->has('patient') ? route('billings.view', session('patient')) : route('billings.index')); ?>"
                   id="billing-button"
                   class="custom-button"
                   style="background-color: #28a745; color: white; margin: 5px;padding: 10px 20px; text-decoration: none; border-radius: 5px; font-size: 14px; text-align: center;">
                   Billing
                </a>
                  <a href="<?php echo e(session()->has('patient') ? route('prescriptions.view', session('patient')) : route('prescriptions.index')); ?>"
                   id="billing-button"
                   class="custom-button"
                   style="background-color: #007bff; color: white; margin: 5px;padding: 10px 20px; text-decoration: none; border-radius: 5px; font-size: 14px; text-align: center;">
                  Prescription
                </a>
                    <a href="<?php echo e(session()->has('patient') ? route('laboratory_records.view', session('patient')) : route('laboratory_records.index')); ?>"
                   id="billing-button"
                   class="custom-button"
                   style="background-color: 295F98; color: white; margin: 5px;padding: 10px 8px; text-decoration: none; border-radius: 5px; font-size: 14px; text-align: center;">
                Lab Record
                </a>

                <button onclick="$('#laboratory-request-document-<?php echo e($laboratoryRequest->id); ?>').print()" 
                       class="btn btn-secondary">
                    <i class="fas fa-print px-1"></i>
                    Print
                </button>
                 
                  <a href=""
                   id="close-button"
                   class="custom-button"
                   style="background-color: #EE4E4E; color: white; margin: 5px; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-size: 14px; text-align: center;">
                   Close
                </a>
            </div>
        `,
    }).then(() => {
        // Optionally handle any additional logic after the Swal dialog
        setTimeout(() => {
            const footer = document.querySelector('#swal2-footer');
            if (footer) {
                footer.addEventListener('click', (event) => {
                    const target = event.target;
                    if (target.id === 'close-button') {
                        // Redirect to the specified route
                    
                    }
                    // Optionally handle other button clicks if needed
                });
            }
        }, 100); // Ensure SweetAlert2 is fully rendered
    });
</script>
<?php elseif(session('status') === 'updated'): ?>
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Laboratory request has been updated!'
        })
    })
</script>
<?php elseif(session('status') === 'deleted'): ?>
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Laboratory request has been deleted!'
        })
    })
</script>
<?php endif; ?>

<?php if($errors->has('store')): ?>
<script type="module">
    $(function() {
        $('#new-laboratory-request-modal').modal('show')

        Toast.fire({
            icon: "error",
            title: "Update all invalid inputs!"
        })
    })
</script>

<?php elseif($errors->has('update')): ?>
<script type="module">
    $(function() {
        const userId = <?php echo e($errors->first('update')); ?>

        $(`#edit-laboratory-request-modal-${userId}`).modal('show')
        
        Toast.fire({
            icon: "error",
            title: "Update all invalid inputs!"
        })
    })
</script>
<?php endif; ?>

<script type="module">
    $(function() {
        $('#recordList').DataTable({
            autoWidth: false,
            responsive: true,
            order: [],
            columnDefs: [{ orderable: false, targets: 2,}]
        })

        $('#edit-packages-modal').on('hidden.bs.modal', () => {
            $('#new-laboratory-request-modal').css('z-index', '1050')
        })
    })

    $('#diagnostic-date').datepicker({
        changeYear: true,
        changeMonth: true,
    })

</script>
<script>

    function sendNewLaboratoryRequest() {
        const newLaboratoryRequestForm = $('#new-laboratory-request-form')

        newLaboratoryRequestForm.validate({
            errorPlacement: $.noop
        })
        
        if(newLaboratoryRequestForm.valid()) {
            setInputValue()
            newLaboratoryRequestForm.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }

    function sendUpdateLaboratoryRequest(recordId) {
        const updateLaboratoryRequestForm = $(`#edit-laboratory-request-form-${recordId}`)

        updateLaboratoryRequestForm.validate({
            errorPlacement: $.noop
        })
        
        if(updateLaboratoryRequestForm.valid()) {
            setUpdateInputValue(recordId)
            updateLaboratoryRequestForm.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }

    function viewRequestModal(recordId) {
        $(`#view-laboratory-request-modal-${recordId}`).modal('show')
    }

    function editRequestModal(recordId) {
        $(`#edit-laboratory-request-modal-${recordId}`).modal('show')
        $(`#diagnostic-date-${recordId}`).datepicker({
            changeYear: true,
            changeMonth: true,
        })
        
        $(`#edit-packages-modal-${recordId}`).on('hidden.bs.modal', () => {
            $(`#edit-laboratory-request-modal-${recordId}`).css('z-index', '1050')
        })
    }

    function deleteRequestModal(recordId) {
        Swal.fire({
            title: 'Delete Record?',
            icon: 'warning',
            text: 'Are you sure you want to delete this laboratory request record?',
            allowOutsideClick: false,
            showConfirmButton: true,
            confirmButtonText: 'Delete',
            confirmButtonColor: '#dc3545',
            showCancelButton: true,
            focusCancel: true,
        }).then(result => {
            if(result.isConfirmed) {
                $(`#delete-laboratory-request-form-${recordId}`).submit()
            }
        })
    }

    function editPackages() {
        $('#edit-packages-modal').modal('show')
        $('#new-laboratory-request-modal').css('z-index', '1040')
    }

    function editUpdatePackages(recordId) {
        $(`#edit-packages-modal-${recordId}`).modal('show')
        $(`#edit-laboratory-request-modal-${recordId}`).css('z-index', '1040')
    }

    function showAddButton(select) {
        const btn = $('#add-package-item-btn')
        let input = document.querySelector(`#${select.value}`)
        let items = []
        if(select.value !== '') {
            btn.css('display', 'inline-block')
            $('#item-count').text('0')
            $('#input-container .form-inline').remove()
            if(input.value !== '') {
                items = JSON.parse(input.value)
            }
            if(items) {
                items.forEach(item => {
                    addInputItem('existing', item)
                })
            }
        } else {
            btn.css('display', 'none')
        }
    }

    function showUpdateAddButton(select, recordId) {
        const btn = $(`#add-package-item-btn-${recordId}`)
        let input = document.querySelector(`#${select.value}-${recordId}`)
        let items = []
        if(select.value !== '') {
            btn.css('display', 'inline-block')
            $(`#item-count-${recordId}`).text('0')
            $(`#input-container-${recordId} .form-inline`).remove()
            if(input.value !== '') {
                items = JSON.parse(input.value)
            }
            if(items) {
                items.forEach(item => {
                    addUpdateInputItem(recordId, 'existing', item)
                })
            }
        } else {
            btn.css('display', 'none')
        }
    }

    function applyPackage() {
    const selectElem = document.querySelector('#package-selection');
    const selectedPackage = selectElem.value;  // e.g., 'package-a', 'package-b', etc.

    <?php $__currentLoopData = $status; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        if (selectedPackage === 'package-<?php echo e($record->status); ?>') {
            // Convert the names to JSON and set the value for the selected package
            const packageInput = document.querySelector(`#package-<?php echo e($record->status); ?>`);
            if (packageInput) {
                // Assuming $record->name is a string or array, make sure you handle it correctly
                packageInput.value = JSON.stringify([<?php echo json_encode($record->name, 15, 512) ?>]);
            }

            // Prepare the text for display
            let names = <?php echo json_encode($record->name, 15, 512) ?>; // Get the names as an array or string
            let itemsText = Array.isArray(names) ? names.join(', ') : names;

            // Set the inner text with the formatted names for the corresponding package
            const packageLabel = document.querySelector(`#for-package-<?php echo e($record->status); ?>`);
            if (packageLabel) {
                packageLabel.innerText = `(${itemsText})`;
            }
        }
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    // Hide the modal after applying the package
    $('#edit-packages-modal').modal('hide');
}

function applyUpdatePackage(recordId) {
    let items = [];
    const selectElem = document.querySelector(`#package-selection-${recordId}`);
    const itemsInput = document.querySelectorAll(`#input-container-${recordId} input`);
    let finalText = '';

    // Collect all item values into the `items` array
    itemsInput.forEach(item => {
        items.push(item.value);
    });

    // Loop through each status record
    <?php $__currentLoopData = $status; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        if(selectElem.value === 'package-<?php echo e($record->status); ?>') {
            // Update the value of the selected package input
            document.querySelector(`#package-<?php echo e($record->status); ?>-${recordId}`).value = JSON.stringify(items);

            // Update the label for the selected package
            const packageLabel = document.querySelector(`#for-package-<?php echo e($record->status); ?>-${recordId}`);

            if (packageLabel) {
                // Begin the text with a parenthesis
                packageLabel.innerText = '(';

                // Append each item to the label
                items.forEach(item => {
                    packageLabel.innerText += ` ${item},`;
                });

                // Remove the trailing comma and close the parenthesis
                finalText = packageLabel.innerText.slice(0, -1);
                packageLabel.innerText = `${finalText} )`;
            }
        }
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    // Close the modal after applying the update
    $(`#edit-packages-modal-${recordId}`).modal('hide');
}

    function addInputItem(condition, itemValue) {
        const container = document.querySelector('#input-container')
        //const spanCount = document.querySelector('#item-count')
        const count = container.childElementCount

        const row = document.createElement('div')
        row.setAttribute('class', 'form-inline align-items-center px-3')

        const label = document.createElement('label')
        label.setAttribute('class', 'col-form-label mr-2')

        const inputElem = document.createElement('input')
        inputElem.setAttribute('type', 'text')
        inputElem.setAttribute('class', 'form-control form-control-sm mr-2')
        if(condition) {
            inputElem.setAttribute('value', itemValue)
        }

        const deleteBtn = document.createElement('button')
        deleteBtn.setAttribute('type', 'button')
        deleteBtn.setAttribute('class', 'btn btn-sm btn-danger')
        deleteBtn.setAttribute('onclick', 'deleteItem(this)')

        const icon = document.createElement('i')
        icon.setAttribute('class', 'fas fa-trash')

        deleteBtn.appendChild(icon)
        row.appendChild(label)
        row.appendChild(inputElem)
        row.appendChild(deleteBtn)
        container.appendChild(row)

        const labels = document.querySelectorAll('#input-container label')
        const inputs = document.querySelectorAll('#input-container input')
        labels.forEach((element, index) => {
            element.innerText = `Item ${index+1}`
            element.setAttribute('for', `item${index + 1}`)
            inputs[index].id = `item${index + 1}`
        })
    }

    function addUpdateInputItem(recordId, condition, itemValue) {
        const container = document.querySelector(`#input-container-${recordId}`)
        const count = container.childElementCount

        const row = document.createElement('div')
        row.setAttribute('class', 'form-inline align-items-center px-3')

        const label = document.createElement('label')
        label.setAttribute('class', 'col-form-label mr-2')

        const inputElem = document.createElement('input')
        inputElem.setAttribute('type', 'text')
        inputElem.setAttribute('class', 'form-control form-control-sm mr-2')
        if(condition) {
            inputElem.setAttribute('value', itemValue)
        }

        const deleteBtn = document.createElement('button')
        deleteBtn.setAttribute('type', 'button')
        deleteBtn.setAttribute('class', 'btn btn-sm btn-danger')
        deleteBtn.setAttribute('onclick', `deleteUpdateItem(this, ${recordId})`)

        const icon = document.createElement('i')
        icon.setAttribute('class', 'fas fa-trash')

        deleteBtn.appendChild(icon)
        row.appendChild(label)
        row.appendChild(inputElem)
        row.appendChild(deleteBtn)
        container.appendChild(row)

        const labels = document.querySelectorAll(`#input-container-${recordId} label`)
        const inputs = document.querySelectorAll(`#input-container-${recordId} input`)
        labels.forEach((element, index) => {
            element.innerText = `Item ${index+1}`
            element.setAttribute('for', `item${index + 1}-${recordId}`)
            inputs[index].id = `item${index + 1}-${recordId}`
        })
    }

    function deleteItem(item) {
        item.parentElement.remove()
        const labels = document.querySelectorAll('#input-container label')
        const inputs = document.querySelectorAll('#input-container input')
        labels.forEach((element, index) => {
            element.innerText = `Item ${index+1}`
            element.setAttribute('for', `item${index + 1}`)
            inputs[index].id = `item${index + 1}`
        })
    }

    function deleteUpdateItem(item, recordId) {
        item.parentElement.remove()
        const labels = document.querySelectorAll(`#input-container-${recordId} label`)
        const inputs = document.querySelectorAll(`#input-container-${recordId} input`)
        labels.forEach((element, index) => {
            element.innerText = `Item ${index+1}`
            element.setAttribute('for', `item${index + 1}-${recordId}`)
            inputs[index].id = `item${index + 1}-${recordId}`
        })
    }

    function setInputValue() {
        let hematologyArray = []
        let chemistryArray = {}
        let imagingArray = {}
        let renalFunctionArray = []
        let urineExamArray = []
        let instructionString = ''
        let packages = {}
        
        const hematologyCheckbox =  document.querySelectorAll('#hematology input')
        const hematologyInput = document.querySelector('#hematology-input')
        const chemistryCheckbox = document.querySelectorAll('#chemistry input, textarea')
        const chemistryInput = document.querySelector('#chemistry-input')
        const imagingCheckbox = document.querySelectorAll('#imaging-studies input')
        const imagingInput = document.querySelector('#imaging-studies-input')
        const renalFunctionCheckbox = document.querySelectorAll('#renal-function-test input')
        const renalFunctionInput = document.querySelector('#renal-function-test-input')
        const urineExamCheckbox = document.querySelectorAll('#urine-exam input')
        const urineExamInput = document.querySelector('#urine-exam-input')
        const instructionCheckbox = document.querySelectorAll('#instruction input')
        const instructionInput = document.querySelector('#instruction-input')
        const packagesCheckbox = document.querySelectorAll('#packages-fieldset input')
        const packagesInput = document.querySelector('#packages-input')

        packagesCheckbox.forEach(element => {
            if(element.checked) {
                packages[element.id] = JSON.parse(element.value)
            }
        })

        hematologyCheckbox.forEach(element => {
            if(element.checked) {
                hematologyArray.push(element.value)
            }
        })

        chemistryCheckbox.forEach((element, index) => {
            if (element.id.includes('others')) {  
                if(element.checked) {
                    chemistryArray['others'] = element.value
                }
            } else {   
                if(element.checked) {
                    chemistryArray[index] = element.value
                }
            }
        })

        imagingCheckbox.forEach((element, index) => {
            if (element.id.includes('others')) {  
                if(element.checked) {
                    imagingArray['others'] = element.value
                }
            } else {   
                if(element.checked) {
                    imagingArray[index] = element.value
                }
            }
        })

        renalFunctionCheckbox.forEach(element => {
            if(element.checked) {
                renalFunctionArray.push(element.value)
            }
        })

        urineExamCheckbox.forEach(element => {
            if(element.checked) {
                urineExamArray.push(element.value)
            }
        })

        instructionCheckbox.forEach(element => {
            if(element.checked) {
                if(element.id === 'fasting-checkbox') {
                    instructionString += element.value + ' '
                } else {
                    instructionString += element.value
                }
            }
        })

        packagesInput.value = JSON.stringify(packages)
        hematologyInput.value = JSON.stringify(hematologyArray)
        chemistryInput.value = JSON.stringify(chemistryArray)
        imagingInput.value = JSON.stringify(imagingArray)
        renalFunctionInput.value = JSON.stringify(renalFunctionArray)
        urineExamInput.value = JSON.stringify(urineExamArray)
        instructionInput.value = instructionString
    }

    function setUpdateInputValue(recordId) {
        let hematologyArray = []
        let chemistryArray = {}
        let imagingArray = {}
        let renalFunctionArray = []
        let urineExamArray = []
        let instructionString = ''
        let packages = {}
        
        const hematologyCheckbox =  document.querySelectorAll(`#hematology-${recordId} input`)
        const hematologyInput = document.querySelector(`#hematology-input-${recordId}`)
        const chemistryCheckbox = document.querySelectorAll(`#chemistry-${recordId} input`)
        const chemistryInput = document.querySelector(`#chemistry-input-${recordId}`)
        const imagingCheckbox = document.querySelectorAll(`#imaging-studies-${recordId} input`)
        const imagingInput = document.querySelector(`#imaging-studies-input-${recordId}`)
        const renalFunctionCheckbox = document.querySelectorAll(`#renal-function-test-${recordId} input`)
        const renalFunctionInput = document.querySelector(`#renal-function-test-input-${recordId}`)
        const urineExamCheckbox = document.querySelectorAll(`#urine-exam-${recordId} input`)
        const urineExamInput = document.querySelector(`#urine-exam-input-${recordId}`)
        const instructionCheckbox = document.querySelectorAll(`#instruction-${recordId} input`)
        const instructionInput = document.querySelector(`#instruction-input-${recordId}`)
        const packagesCheckbox = document.querySelectorAll(`#packages-fieldset-${recordId} input`)
        const packagesInput = document.querySelector(`#packages-input-${recordId}`)

        packagesCheckbox.forEach(element => {
            if(element.checked) {
                packages[element.id.replace(`-${recordId}`, '')] = JSON.parse(element.value)
            }
        })

        hematologyCheckbox.forEach(element => {
            if(element.checked) {
                hematologyArray.push(element.value)
            }
        })

        chemistryCheckbox.forEach((element, index) => {
            if (element.id.includes('others')) {  
                if(element.checked) {
                    chemistryArray['others'] = element.value
                }
            } else {   
                if(element.checked) {
                    chemistryArray[index] = element.value
                }
            }
        })

        imagingCheckbox.forEach((element, index) => {
            if (element.id.includes('others')) {  
                if(element.checked) {
                    imagingArray['others'] = element.value
                }
            } else {   
                if(element.checked) {
                    imagingArray[index] = element.value
                }
            }
        })

        renalFunctionCheckbox.forEach(element => {
            if(element.checked) {
                renalFunctionArray.push(element.value)
            }
        })

        urineExamCheckbox.forEach(element => {
            if(element.checked) {
                urineExamArray.push(element.value)
            }
        })

        instructionCheckbox.forEach(element => {
            if(element.checked) {
                if(element.id === `fasting-checkbox-${recordId}`) {
                    instructionString += element.value + ' '
                } else {
                    instructionString += element.value
                }
            }
        })

        packagesInput.value = JSON.stringify(packages)
        hematologyInput.value = JSON.stringify(hematologyArray)
        chemistryInput.value = JSON.stringify(chemistryArray)
        imagingInput.value = JSON.stringify(imagingArray)
        renalFunctionInput.value = JSON.stringify(renalFunctionArray)
        urineExamInput.value = JSON.stringify(urineExamArray)
        instructionInput.value = instructionString
    }

    function newChemistryOther() {
        document.querySelector('#chemistry-others-textarea').toggleAttribute('disabled')
        document.querySelector('#chemistry-others-textarea').focus()
        document.querySelector('#chemistry-others-textarea').value = ''
    }

    function newImagingOther() {
        document.querySelector('#imaging-studies-others-input').toggleAttribute('disabled')
        document.querySelector('#imaging-studies-others-input').focus()
        document.querySelector('#imaging-studies-others-input').value = ''
    }

    function newForInstruction(checkbox) {
        document.querySelectorAll('#instruction input').forEach((element) => {
            if (element !== checkbox) {
                element.checked = false
            }
        })
    }

    function newInstructionChecks(checkbox) {
        if(checkbox.id.includes('others')) {
            if (checkbox.checked) {
                document.querySelector('#instructions-others-input').toggleAttribute('disabled')
                document.querySelector('#instructions-others-input').focus()
            } else {
                document.querySelector('#instructions-others-input').toggleAttribute('disabled')
                document.querySelector('#instructions-others-input').value = ''
            }
            
        } else if(checkbox.id === 'fasting-checkbox') {
            if (checkbox.checked) {
                document.querySelector('#fasting').toggleAttribute('disabled')
            } else {
                document.querySelector('#fasting').toggleAttribute('disabled')
                document.querySelectorAll('#fasting input').forEach((element) => {
                    element.checked = false
                })
            }
            
        }
    }

    function newForFasting(checkbox) {
        document.querySelectorAll('#fasting input').forEach((element) => {
            if (element !== checkbox) {
                element.checked = false
            }
        })
    }

    function setNewChemistryOtherValue(textarea) {
        document.querySelector('#chemistry-others').value = textarea.value 
    }

    function setNewImagingStudyOtherValue(input) {
        document.querySelector('#imaging-studies-others').value = input.value
    }

    function setNewInstructionOtherValue(input) {
        document.querySelector('#instructions-others').value = input.value
    }


    function updateChemistryOther(recordId) {
        document.querySelector(`#chemistry-others-textarea-${recordId}`).toggleAttribute('disabled')
        document.querySelector(`#chemistry-others-textarea-${recordId}`).focus()
        document.querySelector(`#chemistry-others-textarea-${recordId}`).value = ''
    }

    function updateImagingOther(recordId) {
        document.querySelector(`#imaging-studies-others-input-${recordId}`).toggleAttribute('disabled')
        document.querySelector(`#imaging-studies-others-input-${recordId}`).focus()
        document.querySelector(`#imaging-studies-others-input-${recordId}`).value = ''
    }

    function updateForInstruction(checkbox, recordId) {
        document.querySelectorAll(`#instruction-${recordId} input`).forEach((element) => {
            if (element !== checkbox) {
                element.checked = false
            }
        })
    }

    function updateInstructionChecks(checkbox, recordId) {
        if(checkbox.id.includes('others')) {
            if (checkbox.checked) {
                document.querySelector(`#instructions-others-input-${recordId}`).toggleAttribute('disabled')
                document.querySelector(`#instructions-others-input-${recordId}`).focus()
            } else {
                document.querySelector(`#instructions-others-input-${recordId}`).toggleAttribute('disabled')
                document.querySelector(`#instructions-others-input-${recordId}`).value = ''
            }
            
        } else if(checkbox.id === `fasting-checkbox-${recordId}`) {
            if (checkbox.checked) {
                document.querySelector(`#fasting-${recordId}`).toggleAttribute('disabled')
            } else {
                document.querySelector(`#fasting-${recordId}`).toggleAttribute('disabled')
                document.querySelectorAll(`#fasting-${recordId} input`).forEach((element) => {
                    element.checked = false
                })
            }
            
        }
    }

    function updateForFasting(checkbox, recordId) {
        document.querySelectorAll(`#fasting-${recordId} input`).forEach((element) => {
            if (element !== checkbox) {
                element.checked = false
            }
        })
    }

    function setUpdateChemistryOtherValue(textarea, recordId) {
        document.querySelector(`#chemistry-others-${recordId}`).value = textarea.value 
    }

    function setUpdateImagingStudyOtherValue(input, recordId) {
        document.querySelector(`#imaging-studies-others-${recordId}`).value = input.value
    }

    function setUpdateInstructionOtherValue(input, recordId) {
        document.querySelector(`#instructions-others-${recordId}`).value = input.value
    }

    
</script>


<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\PC\Desktop\project\bital_emr\resources\views/patients/laboratory-requests/show.blade.php ENDPATH**/ ?>