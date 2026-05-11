

<?php $__env->startSection('content'); ?>
<div class="content-header p-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="m-0 p-0 font-weight-bold"><i class="fas fa-file-medical px-2"></i><?php echo e(__('Medical Clearances')); ?></h3>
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
                    <li class="breadcrumb-item <?php echo e(str_contains(Request::path(), 'medical-clearances/view') ? 'active' : ''); ?>">
                        <?php echo e(__('Medical Clearances')); ?>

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
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', \App\Models\Patients\MedicalClearance::class)): ?> data-toggle="modal" data-target="#new-medical-clearance-modal" <?php else: ?> onclick="noAccess()" <?php endif; ?>>
                            <i class="fas fa-plus-circle mx-1"></i>
                            <?php echo e(__('Add New Record')); ?>

                        </button>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', \App\Models\Patients\MedicalClearance::class)): ?>
                            <?php echo $__env->make('patients.medical-clearances.create', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                        <?php endif; ?>
                        <a href="<?php echo e(session()->has('patient') ? route('patients.index') : route('medical_clearances.index')); ?>" class="btn btn-light rounded-circle py-1 float-right">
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
                                    <th>Clearance Number</th>
                                    <th>Date of Clearance</th>
                                    <th>Symptoms</th>
                                    <th>Diagnosis</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $medicalClearances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td>
                                            <i class="fas fa-print mx-2"></i>
                                            <?php echo e($record->clearance_number); ?>

                                        </td>
                                        <td><?php echo e($record->date_of_clearance->format('m/d/Y')); ?></td>
                                        <td><?php echo e($record->symptoms); ?></td>
                                        <td style="width: 50%; word-wrap: break-word; overflow-wrap: break-word; white-space: normal;">
                                            <?php echo e($record->diagnosis); ?>

                                        </td>
                                        <td class="text-center">
                                            <button data-toggle="tooltip" data-placement="bottom" data-title="View Record" type="button" class="btn btn-primary btn-sm" 
                                            onclick="<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view', $record)): ?> viewMedicalClearanceModal(<?php echo e($record->id); ?>) <?php else: ?> noAccess() <?php endif; ?>">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view', $record)): ?> <?php echo $__env->make('patients.medical-clearances.view', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?> <?php endif; ?>

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Edit Record" type="button" class="btn btn-success btn-sm" 
                                            onclick="<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $record)): ?> editMedicalClearanceModal(<?php echo e($record->id); ?>) <?php else: ?> noAccess() <?php endif; ?>">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view', $record)): ?> <?php echo $__env->make('patients.medical-clearances.edit', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?> <?php endif; ?>

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Delete Record" type="button" class="btn btn-danger btn-sm" 
                                            onclick="<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete', $record)): ?> deleteMedicalClearanceModal(<?php echo e($record->id); ?>) <?php else: ?> noAccess() <?php endif; ?>">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view', $record)): ?> <?php echo $__env->make('patients.medical-clearances.delete', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?> <?php endif; ?>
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

<?php $__env->startSection('scripts'); ?>


<?php if(session('status') === 'saved'): ?>
<script type="module">
    Swal.fire({
        title: 'Billing, Laboratory or Prescription',
        text: 'Shall we bill the patient now or go to Laboratory or Prescriptions?',
        icon: 'question',
        showConfirmButton: false, // Hide default confirm button
        allowOutsideClick: false,
        footer: `
            <div style="display: flex; justify-content: space-between; flex-wrap: wrap;">
                <a href="<?php echo e(session()->has('patient') ? route('billings.view', session('patient')) : route('billings.index')); ?>"
                   id="billing-button"
                   class="custom-button"
                   style="background-color: #28a745; color: white; margin: 1px; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-size: 14px; text-align: center;">
                   Billing
                </a>
                <a href="<?php echo e(session()->has('patient') ? route('prescriptions.view', session('patient')) : route('prescriptions.index')); ?>"
                   id="prescription-button"
                   class="custom-button"
                   style="background-color: #007bff; color: white; margin: 1px; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-size: 14px; text-align: center;">
                   Prescription
                </a>
                <button onclick="$('#medical-clearance-document-<?php echo e($clearance->id); ?>').print()" 
                        style="background-color: #295F98; color: white; margin: 1px; padding: 10px 8px; text-decoration: none; border-radius: 5px; font-size: 14px; text-align: center;">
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
        // Handle button clicks within the footer
        document.querySelector('#swal2-footer').addEventListener('click', (event) => {
            const target = event.target;
            if (target.id === 'close-button') {
                // Redirect to the previous page or a specific route
                window.history.back(); // This will take the user back to the previous page
                // Alternatively, you can use:
                // window.location.href = 'YOUR_DESIRED_ROUTE'; // Replace with the route you want to redirect to
            }
        });
    });
</script>
<?php elseif(session('status') === 'updated'): ?>
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Medical clearance has been updated!'
        })
    })
</script>
<?php elseif(session('status') === 'deleted'): ?>
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Medical clearance has been deleted!'
        })
    })
</script>
<?php endif; ?>


<?php if($errors->has('store')): ?>
<script type="module">
    $(function() {
        $('#new-medical-clearance-modal').modal('show')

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

        $(`#edit-medical-clearance-modal-${userId}`).modal('show')
        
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
            columnDefs: [{ orderable: false, targets: 4,}]
        })
    })

    $('#date_of_clearance').datepicker({
        changeYear: true,
        changeMonth: true,
    })

    $('#visit-record-diagnosis-container').select2({
        width: 'resolve',
        dropdownParent: $('#new-medical-clearance-modal'),
        placeholder: 'Select visiting record assessment record',
    })

</script>
<script>
    function sendNewMedicalClearance() {
        const newMedicalClearanceForm = $('#new-medical-clearance-form')

        newMedicalClearanceForm.validate({
            errorPlacement: $.noop
        })
        
        if(newMedicalClearanceForm.valid()) {
            setValue()
            newMedicalClearanceForm.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }

    function sendUpdateMedicalClearance(recordId) {
        const updateMedicalClearanceForm = $(`#edit-medical-clearance-form-${recordId}`)

        updateMedicalClearanceForm.validate({
            errorPlacement: $.noop
        })
        
        if(updateMedicalClearanceForm.valid()) {
            setUpdateValue(recordId)
            updateMedicalClearanceForm.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }

    function viewMedicalClearanceModal(recordId) {
        $(`#view-medical-clearance-modal-${recordId}`).modal('show')
    }

    function editMedicalClearanceModal(recordId) {
        $(`#edit-medical-clearance-modal-${recordId}`).modal('show')

        $(`#date_of_clearance_${recordId}`).datepicker({
            changeYear: true,
            changeMonth: true,
        })

        $(`#visit-record-diagnosis-container-${recordId}`).select2({
            width: 'resolve',
            dropdownParent: $(`#edit-medical-clearance-modal-${recordId}`),
            placeholder: 'Select visiting record assessment record',
        })
    }

    function deleteMedicalClearanceModal(recordId) {
        Swal.fire({
            title: 'Delete Record?',
            icon: 'warning',
            text: 'Are you sure you want to delete this medical clearance record?',
            allowOutsideClick: false,
            showConfirmButton: true,
            confirmButtonText: 'Delete',
            confirmButtonColor: '#dc3545',
            showCancelButton: true,
            focusCancel: true,
        }).then(result => {
            if(result.isConfirmed) {
                $(`#delete-medical-clearance-form-${recordId}`).submit()
            }
        })
    }

    function addAssessment() {
        const assessmentSelect = document.querySelector('#diagnosis1')
        let assessmentInput = document.querySelector('#diagnosis')

        assessmentInput.value += `${assessmentSelect.value}; `

    }

    function addUpdateAssessment(recordId) {
        const assessmentSelect = document.querySelector(`#diagnosis1-${recordId}`)
        let assessmentInput = document.querySelector(`#diagnosis_${recordId}`)

        assessmentInput.value += `${assessmentSelect.value}; `
    }

    function setValue(index) {
    let selectedValues = [];

    // Select all checkboxes with ID starting with 'first_'
    const checkboxes = document.querySelectorAll('input[id^="first_"]'); 

    checkboxes.forEach((checkbox) => {
        if (checkbox.checked) {
            selectedValues.push(checkbox.value);  // Add the value to the array if checked
        }
    });

    // If no checkboxes are selected, set the input to null or empty string
    if (selectedValues.length === 0) {
        document.querySelector('#recommendation-input').value = 'null,';  // Empty the input field
    } else {
        // Otherwise, set the input field to the selected values as a comma-separated string
        document.querySelector('#recommendation-input').value = selectedValues.join(', ');
    }

    // Debugging: log the selected values
    console.log("Selected Values: ", selectedValues);
}

function setUpdateValue(recordId) {
    let recommendationString = [];  // Initialize an empty array to store selected values

    // Select all checkboxes with ID starting with 'first_' and matching the recordId
    const firstUpdateInputCheckboxes = document.querySelectorAll(`input[id^="first_${recordId}"]`);

    // Loop through all the checkboxes and check if they are checked
    firstUpdateInputCheckboxes.forEach(checkbox => {
        const checkboxValue = checkbox.value;  // Get the value of the checkbox (e.g., "Option A")
        const isChecked = checkbox.checked;    // Check if the checkbox is checked

        // If the checkbox is checked, add its value to the recommendationString array
        if (isChecked) {
            recommendationString.push(checkboxValue);  // Add the value to the array
        }

        // For debugging, log the checkbox value and whether it is checked
        console.log(`Checkbox Value: ${checkboxValue}`);
        console.log(`Is Checked: ${isChecked}`);
    });

    // If no checkboxes are selected, set the value to an empty string or null
    if (recommendationString.length === 0) {
        document.querySelector(`#recommendation-input-${recordId}`).value = 'null,';  // Empty string or null
    } else {
        // Join the selected values as a comma-separated string
        const recommendationStringJoined = recommendationString.join(', ');

        // Update the recommendation input field with the recommendationString
        document.querySelector(`#recommendation-input-${recordId}`).value = recommendationStringJoined;
    }

    // For debugging: log the final recommendation string
    console.log("Recommendation String: ", recommendationString.join(', '));
}

</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\PC\Desktop\project\bital_emr\resources\views/patients/medical-clearances/show.blade.php ENDPATH**/ ?>