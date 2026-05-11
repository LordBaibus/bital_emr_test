

<?php $__env->startSection('content'); ?>
<div class="content-header p-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="m-0 p-0 font-weight-bold"><i class="fas fa-prescription px-2"></i><?php echo e(__('Prescriptions')); ?></h3>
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
                    <li class="breadcrumb-item <?php echo e(str_contains(Request::path(), 'prescriptions/view') ? 'active' : ''); ?>">
                        <?php echo e(__('Prescriptions')); ?>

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
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', \App\Models\Patients\Prescription::class)): ?> data-toggle="modal" data-target="#new-prescription-modal" <?php else: ?> onclick="noAccess()" <?php endif; ?>>
                            <i class="fas fa-plus-circle mx-1"></i>
                            <?php echo e(__('Add New Record')); ?>

                        </button>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', \App\Models\Patients\Prescription::class)): ?>
                            <?php echo $__env->make('patients.prescriptions.create', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                        <?php endif; ?>
                        <a href="<?php echo e(session()->has('patient') ? route('patients.index') : route('prescriptions.index')); ?>" class="btn btn-light rounded-circle py-1 float-right">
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
                                    <th>Prescription Number</th>
                                    <th>Date Prescribed</th>
                                    <th>Appointment Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $prescriptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td>
                                            <i class="fas fa-print mx-2"></i>
                                            <?php echo e($record->prescription_number); ?>

                                        </td>
                                        <td><?php echo e($record->date_prescribed->format('m/d/Y')); ?></td>
                                        <td><?php echo e($record->appointment_date ? $record->appointment_date->format('m/d/Y') : ''); ?></td>
                                        <td class="text-center">
                                            <button data-toggle="tooltip" data-placement="bottom" data-title="View Record" type="button" class="btn btn-primary btn-sm" 
                                            onclick="<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $record)): ?> viewPrescriptionModal(<?php echo e($record->id); ?>) <?php else: ?> noAccess() <?php endif; ?>">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view', $record)): ?> <?php echo $__env->make('patients.prescriptions.view', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>  <?php endif; ?>

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Edit Record" type="button" class="btn btn-success btn-sm" 
                                            onclick="<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $record)): ?> editPrescriptionModal(<?php echo e($record->id); ?>) <?php else: ?> noAccess() <?php endif; ?>">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $record)): ?> <?php echo $__env->make('patients.prescriptions.edit', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?> <?php endif; ?>

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Delete Record" type="button" class="btn btn-danger btn-sm" 
                                            onclick="<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete', $record)): ?> deletePrescriptionModal(<?php echo e($record->id); ?>) <?php else: ?> noAccess() <?php endif; ?>">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete', $record)): ?> <?php echo $__env->make('patients.prescriptions.delete', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?> <?php endif; ?>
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

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>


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

<?php if(session()->has('newly-saved')): ?>
<script type="module">
    Swal.fire({
       title: 'Billing ,Laboratory or Prescription',
       text: 'Shall we bill the patient now or Go to Laboratory or Prescriptions ?',
        icon: 'question',
        showConfirmButton: false, // Hide default confirm button
        allowOutsideClick: false,
        focusCancel: false,
        footer: `
            <div style="display: flex; justify-content: space-between; flex-wrap: wrap;">

  <a href="<?php echo e(session()->has('patient') ? route('billings.view', session('patient')) : route('billings.index')); ?>"
                   id="billing-button"
                   class="custom-button"
                   style="background-color: #28a745; color: white; margin: 5px;padding: 10px 20px; text-decoration: none; border-radius: 5px; font-size: 14px; text-align: center;">
                   Billing
                </a>
                    <a href="<?php echo e(session()->has('patient') ? route('laboratory_requests.view', session('patient')) : route('laboratory_requests.index')); ?>"
                   id="billing-button"
                   class="custom-button"
                   style="background-color: 295F98; color: white; margin: 5px;padding: 10px 8px; text-decoration: none; border-radius: 5px; font-size: 14px; text-align: center;">
               Lab Request
                </a>
                    <a href="<?php echo e(session()->has('patient') ? route('laboratory_records.view', session('patient')) : route('laboratory_records.index')); ?>"
                   id="billing-button"
                   class="custom-button"
                   style="background-color: 295F98; color: white; margin: 5px;padding: 10px 8px; text-decoration: none; border-radius: 5px; font-size: 14px; text-align: center;">
                Lab Record
                </a>
                          <button onclick="$('#prescription-document-<?php echo e($prescription->id); ?>').print()" 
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
            text: 'Prescription record has been updated!'
        })
    })
</script>
<?php elseif(session('status') === 'deleted'): ?>
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Prescription record has been deleted!'
        })
    })
</script>
<?php endif; ?>

<?php if($errors->has('store')): ?>
<script type="module">
    $(function() {
        $('#new-prescription-modal').modal('show')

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

        $(`#edit-prescription-modal-${userId}`).modal('show')
        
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
            autoWidth: true,
            responsive: true,
            order: [],
            columnDefs: [{ orderable: false, targets: 3,}]
        })
    })

    $('#date_prescribed').datepicker({
        changeYear: true,
        changeMonth: true,
    })
    $('#appointment_date').datepicker({
        changeYear: true,
        changeMonth: true,
    })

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

    function sendUpdatePrescription(recordId) {
        const updatePrescriptionForm = $(`#edit-prescription-form-${recordId}`)
        
        updatePrescriptionForm.validate({
            errorPlacement: $.noop
        })

        Swal.fire({
            title: "Save as New or Update ?",
            text: 'Do you want to save this record as new or update only ?',
            icon: 'question',
            showDenyButton: true,
            showConfirmButton: true,
            showCancelButton: true,
            confirmButtonText: 'Save as New',
            denyButtonText: 'Update',
            confirmButtonColor: '#28a745',
            denyButtonColor: '#007bff',
            cancelButtonColor: '#dc3545',
            allowOutsideClick: false,
            focusCancel: true,
        }).then((result) => {
            if (result.isConfirmed) {
                $(`#update-option-${recordId}`).val('new')
                setUpdateValue(recordId)

                if(updatePrescriptionForm.valid()) {
                    updatePrescriptionForm.submit()
                } else {
                    Toast.fire({
                        icon: "error",
                        title: "Please fill the necessary information!"
                    })
                }
            } else if (result.isDenied) {
                $(`#update-option-${recordId}`).val('update')
                setUpdateValue(recordId)
                
                if(updatePrescriptionForm.valid()) {
                    updatePrescriptionForm.submit()
                } else {
                    Toast.fire({
                        icon: "error",
                        title: "Please fill the necessary information!"
                    })
                }
            }
        })
    }

    function viewPrescriptionModal(recordId) {
        $(`#view-prescription-modal-${recordId}`).modal('show')
    }

    function editPrescriptionModal(recordId) {
        $(`#edit-prescription-modal-${recordId}`).modal('show')
        $(`#date_prescribed_${recordId}`).datepicker({
            changeYear: true,
            changeMonth: true,
        })
        $(`#appointment_date_${recordId}`).datepicker({
            changeYear: true,
            changeMonth: true,
        })
    }

    function deletePrescriptionModal(recordId) {
        Swal.fire({
            title: 'Delete Record?',
            icon: 'warning',
            text: 'Are you sure you want to delete this prescription record?',
            allowOutsideClick: false,
            showConfirmButton: true,
            confirmButtonText: 'Delete',
            confirmButtonColor: '#dc3545',
            showCancelButton: true,
            focusCancel: true,
        }).then(result => {
            if(result.isConfirmed) {
                $(`#delete-prescription-form-${recordId}`).submit()
            }
        })
    }

    function setValue() {
        let meds = []
        let qty = []
        let amArray = []
        let nnArray = []
        let pmArray = []
        let bedArray = []
        let remarkArray = []

        const medication = document.querySelectorAll('input[id*="medication"]');
        const quantity = document.querySelectorAll('input[id*="quantity"]');
        const am = document.querySelectorAll('input[id*="am"]');
        const nn = document.querySelectorAll('input[id*="nn"]');
        const pm = document.querySelectorAll('input[id*="pm"]');
        const bedtime = document.querySelectorAll('input[id*="bedtime"]');
        const remarks = document.querySelectorAll('input[id*="remarks"]');

        medication.forEach((element, index) => {
            if(element.value !== '') {
                meds.push(element.value)
            } else {
                meds.push('')
            }
            if(quantity[index].value !== '') {
                qty.push(quantity[index].value)
            } else {
                qty.push('')
            }
            if(am[index].value !== '') {
                amArray.push(am[index].value)
            } else {
                amArray.push('')
            }
            if(nn[index].value !== '') {
                nnArray.push(nn[index].value)
            } else {
                nnArray.push('')
            }
            if(pm[index].value !== '') {
                pmArray.push(pm[index].value)
            } else {
                pmArray.push('')
            }
            if(bedtime[index].value !== '') {
                bedArray.push(bedtime[index].value)
            } else {
                bedArray.push('')
            }
            if(remarks[index].value !== '') {
                remarkArray.push(remarks[index].value)
            } else {
                remarkArray.push('')
            }
        })

        document.querySelector('#input-meds').value = JSON.stringify(meds)
        document.querySelector('#input-qty').value = JSON.stringify(qty)
        document.querySelector('#input-morning').value = JSON.stringify(amArray)
        document.querySelector('#input-noon').value = JSON.stringify(nnArray)
        document.querySelector('#input-eve').value = JSON.stringify(pmArray)
        document.querySelector('#input-sleep').value = JSON.stringify(bedArray)
        document.querySelector('#input-rems').value = JSON.stringify(remarkArray)
    }

    function setUpdateValue(id) {
        let meds = []
        let qty = []
        let amArray = []
        let nnArray = []
        let pmArray = []
        let bedArray = []
        let remarkArray = []
        let suggestionArray = []
        let suggestionsArray = []

        const newMeds = document.querySelector('#prescription-table-' + id).querySelectorAll('input[id*="meds"]');
        const newQty = document.querySelector('#prescription-table-' + id).querySelectorAll('input[id*="qty"]');
        const newAM = document.querySelector('#prescription-table-' + id).querySelectorAll('input[id*="editAM"]');
        const newNN = document.querySelector('#prescription-table-' + id).querySelectorAll('input[id*="editNN"]');
        const newPM = document.querySelector('#prescription-table-' + id).querySelectorAll('input[id*="editPM"]');
        const newBedtime = document.querySelector('#prescription-table-' + id).querySelectorAll('input[id*="editBed"]');
        const newRemarks = document.querySelector('#prescription-table-' + id).querySelectorAll('input[id*="editRemarks"]');
        

        newMeds.forEach((element, index) => {
            if(element.value !== '') {
                meds.push(element.value)
            } else {
                meds.push('')
            }
            if(newQty[index].value !== '') {
                qty.push(newQty[index].value)
            } else {
                qty.push('')
            }
            if(newAM[index].value !== '') {
                amArray.push(newAM[index].value)
            } else {
                amArray.push('')
            }
            if(newNN[index].value !== '') {
                nnArray.push(newNN[index].value)
            } else {
                nnArray.push('')
            }
            if(newPM[index].value !== '') {
                pmArray.push(newPM[index].value)
            } else {
                pmArray.push('')
            }
            if(newBedtime[index].value !== '') {
                bedArray.push(newBedtime[index].value)
            } else {
                bedArray.push('')
            }
            if(newRemarks[index].value !== '') {
                remarkArray.push(newRemarks[index].value)
            } else {
                remarkArray.push('')
            }
          
        });

        document.querySelector('#input-meds-'+id).value = JSON.stringify(meds)
        document.querySelector('#input-qty-'+id).value = JSON.stringify(qty)
        document.querySelector('#input-morning-'+id).value = JSON.stringify(amArray)
        document.querySelector('#input-noon-'+id).value = JSON.stringify(nnArray)
        document.querySelector('#input-eve-'+id).value = JSON.stringify(pmArray)
        document.querySelector('#input-sleep-'+id).value = JSON.stringify(bedArray)
        document.querySelector('#input-rems-'+id).value = JSON.stringify(remarkArray)
    }

    let rowNumber = 5;  // Start with the next available row number

function addNewRow(numberOfRows) {
    const table = document.querySelector('#prescription-table').getElementsByTagName('tbody')[0];

    for (let i = 0; i < numberOfRows; i++) {
        let newRow = table.insertRow(); // Insert a new row at the end
        newRow.setAttribute('id', 'row' + rowNumber);

    let icon = document.createElement('i');
    icon.setAttribute('class', 'fas fa-trash');

    // Create input and div elements
    let createInput = (name, id) => {
        let input = document.createElement('input');
        input.setAttribute('class', 'form-control form-control-sm');
        input.setAttribute('type', 'text');
        input.setAttribute('name', name);
        input.setAttribute('id', id);
        input.setAttribute('oninput', 'this.value = this.value.toUpperCase()');
        input.setAttribute('autocomplete', 'off');
        return input;
    };

    let createDiv = (id) => {
        let div = document.createElement('div');
        div.setAttribute('class', 'suggestions');
        div.setAttribute('id', id);
        return div;
    };

    // Create cells and append elements
    let cell1 = newRow.insertCell(-1);
    cell1.appendChild(createInput('medinput', `medication${rowNumber}`));
    cell1.appendChild(createDiv(`suggestions${rowNumber}`));

    let cell2 = newRow.insertCell(-1);
    cell2.appendChild(createInput('qtyinput', `quantity${rowNumber}`));

    let cell3 = newRow.insertCell(-1);
    cell3.appendChild(createInput('aminput', `am${rowNumber}`));

    let cell4 = newRow.insertCell(-1);
    cell4.appendChild(createInput('nninput', `nn${rowNumber}`));

    let cell5 = newRow.insertCell(-1);
    cell5.appendChild(createInput('pminput', `pm${rowNumber}`));

    let cell6 = newRow.insertCell(-1);
    cell6.appendChild(createInput('bedinput', `bedtime${rowNumber}`));

    let cell7 = newRow.insertCell(-1);
    cell7.appendChild(createInput('remarksinput', `remarks${rowNumber}`));
    cell7.appendChild(createDiv(`suggestion${rowNumber}`));

    let cell8 = newRow.insertCell(-1);
    let actionButton = document.createElement('button');
    actionButton.setAttribute('type', 'button');
    actionButton.setAttribute('class', 'btn btn-sm btn-danger w-auto');
    actionButton.setAttribute('onclick', `deleteRow('row${rowNumber}')`);
    actionButton.appendChild(icon);
    cell8.appendChild(actionButton);

    rowNumber++;  // Increment the row number for the next new row
}
}

    function deleteRow(rowId) {
        const row = document.querySelector('#' + rowId);
        row.parentNode.removeChild(row);
    }

    function addUpdateRow(id) {
        const table = document.querySelector('#prescription-table-' + id).getElementsByTagName('tbody')[0];
        let rowNum = table.rows.length;
        let lastRow = Number(table.lastElementChild.id.replace('edited_row', ''))

        let newRow = table.insertRow(rowNum);
        newRow.setAttribute('id', 'edited_row' + (lastRow + 1));

        let icon = document.createElement('i');
        icon.setAttribute('class', 'fas fa-trash');

        let medication = document.createElement('input');
        medication.setAttribute('class', 'form-control form-control-sm');
        medication.setAttribute('type', 'text');
        medication.setAttribute('id', 'meds' + (lastRow + 1));
        medication.setAttribute('name', 'medinput');
        medication.setAttribute('oninput', 'this.value = this.value.toUpperCase()');

        let quantity = document.createElement('input');
        quantity.setAttribute('class', 'form-control form-control-sm');
        quantity.setAttribute('type', 'text');
        quantity.setAttribute('id', 'qty' + (lastRow + 1));
        quantity.setAttribute('name', 'qtyinput');
        quantity.setAttribute('oninput', 'this.value = this.value.toUpperCase()');
        
        let am = document.createElement('input');
        am.setAttribute('class', 'form-control form-control-sm');
        am.setAttribute('type', 'text');
        am.setAttribute('id', 'editAM' + (lastRow + 1));
        am.setAttribute('name', 'aminput');
        am.setAttribute('oninput', 'this.value = this.value.toUpperCase()');
        
        let nn = document.createElement('input');
        nn.setAttribute('class', 'form-control form-control-sm');
        nn.setAttribute('type', 'text');
        nn.setAttribute('id', 'editNN' + (lastRow + 1));
        nn.setAttribute('name', 'nninput');
        nn.setAttribute('oninput', 'this.value = this.value.toUpperCase()');
        
        let pm = document.createElement('input');
        pm.setAttribute('class', 'form-control form-control-sm');
        pm.setAttribute('type', 'text');
        pm.setAttribute('id', 'editPM' + (lastRow + 1));
        pm.setAttribute('name', 'pminput');
        pm.setAttribute('oninput', 'this.value = this.value.toUpperCase()');
        

        let bedtime = document.createElement('input');
        bedtime.setAttribute('class', 'form-control form-control-sm');
        bedtime.setAttribute('type', 'text');
        bedtime.setAttribute('id', 'editBed' + (lastRow + 1));
        bedtime.setAttribute('name', 'bedinput')
        bedtime.setAttribute('oninput', 'this.value = this.value.toUpperCase()');
        
        let remarks = document.createElement('input');
        remarks.setAttribute('class', 'form-control form-control-sm');
        remarks.setAttribute('type', 'text');
        remarks.setAttribute('id', 'editRemarks' + (lastRow + 1));
        remarks.setAttribute('name', 'remarksinput')
        remarks.setAttribute('oninput', 'this.value = this.value.toUpperCase()');

        let suggestions = document.createElement('div')
        suggestions.setAttribute('class', 'suggestions')
        suggestions.setAttribute('id', `suggestions${rowNumber}`);

        let action = document.createElement('button');
        action.setAttribute('class', 'btn btn-sm btn-danger');
        action.setAttribute('type', 'button');
        action.setAttribute('onclick', "deleteUpdateRow('edited_row" + (lastRow + 1) + "', " + id + ")");
        action.appendChild(icon);
        
        let currentCell = newRow.insertCell(-1);
        currentCell.appendChild(medication);

        currentCell = newRow.insertCell(-1);
        currentCell.appendChild(quantity);

        currentCell = newRow.insertCell(-1);
        currentCell.appendChild(am);

        currentCell = newRow.insertCell(-1);
        currentCell.appendChild(nn);

        currentCell = newRow.insertCell(-1);
        currentCell.appendChild(pm);

        currentCell = newRow.insertCell(-1);
        currentCell.appendChild(bedtime);

        currentCell = newRow.insertCell(-1);
        currentCell.appendChild(remarks);
      
        currentCell = newRow.insertCell(-1);
        currentCell.appendChild(suggestions);

        currentCell = newRow.insertCell(-1);
        currentCell.appendChild(action);

    }

    function deleteUpdateRow(rowId, tableId) {
        const tableRow = document.querySelector('#prescription-table-' + tableId + ' tr[id="'+rowId+'"]');
        tableRow.remove();
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\PC\Desktop\project\bital_emr\resources\views/patients/prescriptions/show.blade.php ENDPATH**/ ?>