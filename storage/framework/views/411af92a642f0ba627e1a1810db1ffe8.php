

<?php $__env->startSection('content'); ?>
<!-- Page Header -->
<div class="content-header p-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="m-0 p-0 font-weight-bold"><i class="fas fa-users px-2"></i><?php echo e(__('Patient General Information')); ?></h3>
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
                    <li class="breadcrumb-item <?php echo e(str_contains(Request::path(), 'patients/index') ? 'active' : ''); ?>">
                        <?php echo e(__('View Patient')); ?>

                    </li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Page Content -->
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-outline card-alphamed">
                  
                    <div class="card-body">
                        <form id="edit-patient-form" action="<?php echo e(route('patients.update', $patient)); ?>" method="POST" onsubmit="appendOthers()">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('put'); ?>
                          
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="card">
                                        <div class="card-header py-1 bg-light">
                                            <span class="font-weight-bold"> <span class="text-success">General Information</span></span>
                                        </div>
                                        <div class="card-body py-2">
                                            <div class="container">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="form-label">
                                                                <strong>Name:</strong> <?php echo e($patient->fullname); ?>

                                                            </label>
                                                            <?php
                                                            $birthdate = new DateTime($patient->birthdate);
                                                            $now = new DateTime();
                                                            $age = $now->diff($birthdate)->y; // Gets the difference in years
                                                        ?>
                                                        <label class="form-label">
                                                            <strong>A/G/S:</strong> <?php echo e($age); ?>, <?php echo e($patient->gender); ?>, <?php echo e($patient->civil_status); ?>

                                                        </label>
                                                        <label class="form-label">
                                                            <strong>Born:</strong> <?php echo e($patient->birthdate); ?>

                                                        </label>
                                                        <br>
                                                        
                                                        <?php if(isset($patient->height)): ?>
                                                            <label class="form-label">
                                                                <strong>Height:</strong> <?php echo e($patient->height); ?>

                                                            </label>
                                                        <?php endif; ?>
                                                        <?php if(isset($patient->weight)): ?>
                                                        <label class="form-label">
                                                            <strong>Weight:</strong> <?php echo e($patient->weight); ?>

                                                        </label>
                                                    <?php endif; ?>
                                                    
                                                    <?php if(isset($patient->address)): ?>
                                                        <label class="form-label">
                                                            <strong>Address:</strong> <?php echo e($patient->address); ?>

                                                        </label>
                                                    <?php endif; ?>
                                                    <?php if(isset($patient->type_of_transaction)): ?>
    <label class="form-label">
        <strong>Type of Transaction:</strong> <?php echo e($patient->type_of_transaction); ?>

    </label>
<?php endif; ?>

<?php if(isset($patient->card_number)): ?>
    <label class="form-label">
        <strong>Card Number:</strong> <?php echo e($patient->card_number); ?>

    </label>
<?php endif; ?>

<?php if(isset($patient->mobile)): ?>
    <label class="form-label">
        <strong>Contact #:</strong> <?php echo e($patient->mobile); ?>

    </label>
<?php endif; ?>
<?php if(isset($patient->telephone)): ?>
<label class="form-label">
    <strong>Telephone:</strong> <?php echo e($patient->telephone); ?>

</label>
<?php endif; ?>
<?php if(isset($patient->guardian_name)): ?>
    <label class="form-label">
        <strong>Guardian Name:</strong> <?php echo e($patient->guardian_name); ?>

    </label>
<?php endif; ?>
                                                           
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                          
                                                        
                                                        <?php if(isset($patient->referring_physician)): ?>
                                                            <label class="form-label">
                                                                <strong>Referring Physician:</strong> <?php echo e($patient->referring_physician); ?>

                                                            </label>
                                                        <?php endif; ?>
                                                        
                                                        <?php if(isset($patient->primary_care_physician)): ?>
                                                            <label class="form-label">
                                                                <strong>Primary Care Physician:</strong> <?php echo e($patient->primary_care_physician); ?>

                                                            </label>
                                                        <?php endif; ?>
                                                        <?php if(isset($patient->referring_institution)): ?>
    <label class="form-label">
        <strong>Referring Institution:</strong> <?php echo e($patient->referring_institution); ?>

    </label>
<?php endif; ?>



<?php if(isset($patient->relationship)): ?>
    <label class="form-label">
        <strong>Relationship:</strong> <?php echo e($patient->relationship); ?>

    </label>
<?php endif; ?>
<?php if(isset($patient->guardian_address)): ?>
<label class="form-label">
    <strong>Guardian Address:</strong> <?php echo e($patient->guardian_address); ?>

</label>
<?php endif; ?>

<?php if(isset($patient->occupation)): ?>
<label class="form-label">
    <strong>Occupation:</strong> <?php echo e($patient->occupation); ?>

</label>
<?php endif; ?>

<?php if(isset($patient->company_name)): ?>
<label class="form-label">
    <strong>Company Name:</strong> <?php echo e($patient->company_name); ?>

</label>
<?php endif; ?>
                                                      
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                           
                                          <div class="card">
                                        <div class="card-header py-1 bg-light">
                                            <span class="font-weight-bold"> <span class="text-success">Medical Information</span></span>
                                        </div>
                                    
                                        
                                        <div class="card-body py-2">

                                            <div class="container">
                                                <div class="row">
                                                    <div class="col-md-6">
                                              
                                                    
                                                        <div class="form-group">
                                                     <?php if(isset($patient->pastmedical) && !empty($patient->pastmedical) && $patient->pastmedical != [null]): ?>
    <label class="form-label">
        <strong>Past Medical History:</strong>
    </label>

    <div class="form-group row mb-1" style="margin-top: -10px; margin-left: 10px;">
        <ul class="list-unstyled">
            <?php $__currentLoopData = $patient->pastmedical; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $medical): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li>
                    <label class="form-label">
                        <strong><?php echo e($medical); ?></strong>
                    </label>
                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
<?php else: ?>
   
<?php endif; ?>
                                                    
                                                          <?php if(isset($patient->vaccination) && !empty($patient->vaccination) && $patient->vaccination != [null]): ?>
                                                        <label class="form-label">
                                                            <strong>Vaccination History:</strong>
                                                        </label>
                                                        
                                                        <div class="form-group row mb-1" style="margin-top: -10px; margin-left: 10px;">
                                                            <ul class="list-unstyled">
                                                                <?php $__currentLoopData = $patient->vaccination; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vaccination): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                    <li>
                                                                        
    
                                                                            <label class="form-label">
                                                                                <strong><?php echo e($vaccination); ?></strong>
                                                                            </label>
                                                                        
                                                                    </li>
                                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                            </ul>
                                                        </div>
                                                <?php else: ?>
   
<?php endif; ?>
                                         
                                                     <?php if(isset($patient->drug) && !empty($patient->drug) && $patient->drug != [null]): ?>
                                                    <label class="form-label">
                                                        <strong>Medication History:</strong>
                                                    </label>
                                                    
                                                    <div class="form-group row mb-1" style="margin-top: -10px; margin-left: 10px;">
                                                        <ul class="list-unstyled">
                                                            <?php
                                                                $data = $patient->drug ?? [];
                                                                $dosages = $patient->dosage ?? [];
                                                            ?>
                                                            
                                                            <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $medication): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <li>
                                                                  
                                                                    <label class="form-label">
                                                                        <strong><?php echo e($medication); ?> <?php echo e($dosages[$index]); ?></strong>
                                                                    </label>
                                                                </li>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </ul>
                                                    </div>
                                                                                            <?php else: ?>
   
<?php endif; ?>
                                                    
                                                           
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                   
                                                               <?php if(isset($patient->medical) && !empty($patient->medical) && $patient->medical != [null]): ?>
                                                            <label class="form-label">
                                                                <strong>Medical Exposure:</strong>
                                                            </label>
                                                            
                                                            <div class="form-group row mb-1" style="margin-top: -10px; margin-left: 10px;">
                                                                <ul class="list-unstyled">
                                                                    <?php $__currentLoopData = $patient->medical; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $exposure): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                        <li>
                                                                        
                                                                               
                                                                    <label class="form-label">
                                                                        <strong><?php echo e($exposure); ?></strong>
                                                                    </label>
                                                                        </li>
                                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                </ul>
                                                            </div>
                                                                                                                                                  <?php else: ?>
   
<?php endif; ?>
                                                            </div>
                                                            <?php if( $patient->obgyn ==null): ?>

                                                            <?php else: ?>
                                                            <label class="form-label">
                                                                <strong>OB/GYN History:</strong>
                                                            </label>
                                                            
                                                            <div class="form-group row mb-1" style="margin-top: -10px; margin-left: 10px;">
                                                                <ul class="list-unstyled">
                                                                    <?php
                                                                        // Ensure $data is an array
                                                                        $data = $patient->obgyn ?? [];
                                                                    ?>
                                                                    
                                                                    <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $history): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                        <li>
                                                                          
                                                                            <label class="form-label">
                                                                                <strong><?php echo e($history); ?></strong>
                                                                            </label>
                                                                        </li>
                                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                </ul>
                                                            </div>
                                                            <?php endif; ?>
                                                         
                                                              <?php if(isset($patient->others) && !empty($patient->others) && $patient->others != [null]): ?>
                                                            <label class="form-label">
                                                                <strong>Others:</strong>
                                                            </label>
                                                            
                                                            <div class="form-group row mb-1" style="margin-top: -10px; margin-left: 10px;">
                                                                <ul class="list-unstyled">
                                                                    <?php $__currentLoopData = $patient->others; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                        <li>
                                                                            
                                                                            <label class="form-label">
                                                                                <strong><?php echo e($item); ?></strong>
                                                                            </label>
                                                                        </li>
                                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                </ul>
                                                            </div>
                                                                                                                                                              <?php else: ?>
   
<?php endif; ?>
                                                         
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                           
                                         
                                        </div>
                                    </div>
                                        </div>
                                    </div>
                             
                                 
                                    <div class="col-lg-6">
                                    
                                        <div class="card" style="margin-left: 0;"> <!-- No left margin -->
                                            <div class="card-header py-2">
                                                <span class="font-weight-bold">
                                                    <span class="text-success">Assessment History</span>
                                                </span>
                                            </div>
                                            <div class="card-body py-2">
                                                <div class="table-responsive"> <!-- Optional: Add responsiveness -->
                                                    <table class="table" style="border-top: none; margin: 0;"> <!-- Added margin: 0 -->
                                                        <tbody>
                                                            <?php $__currentLoopData = $visitingRecords; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <tr style="border: none;">
                                                                    <td class="form-label" style="border: none; font-weight: bold;"><?php echo e($record->assessment); ?></td>
                                                                    <td class="form-label" style="border: none; font-weight: bold;"><?php echo e($record->visit_date->format('m/d/Y')); ?></td>
                                                                    <td class="text-center" style="border: none;">
                                                                    
                                            
                                                                        <button data-toggle="tooltip" data-placement="bottom" 
                                                                             
                                                                                type="button" 
                                                                                style="margin:2px;"
                                                                                class="btn btn-danger btn-sm" 
                                                                                onclick="<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete', $record)): ?> deleteRecordModal(<?php echo e($record->id); ?>) <?php else: ?> noAccess() <?php endif; ?>">
                                                                            <i class="fas fa-trash"></i>
                                                                        </button>
                                                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete', $record)): ?> 
                                                                            <?php echo $__env->make('patients.visiting-records.delete', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?> 
                                                                        <?php endif; ?>
                                                                    </td>
                                                                </tr>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="card-footer text-right" >
                                                <a href="#" style="margin:5px;" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#new-visiting-record-modal">
                                                    <i class="fas fa-plus-circle"></i>
                                                    Add Row
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            
                                
                                
                                </div>

                        </form>
                        <div class="card-footer py-2 d-flex justify-content-end align-items-center" >
                 
                            <a href="<?php echo e(route('patients.index')); ?>" style="margin:5px;" class="btn btn-danger btn-sm px-3 mx-2" form="new-patient-form">
                                <i class="fas fa-times pr-2"></i>
                                Cancel
                            </a>
                        </div>
                    </div>

                   
                </div>
            </div>
        </div>
    </div>
</div>

<style>

.container {
    padding: 1px;
}

.row {
    margin: 0;
}

.col-md-6 {
    padding: 0 15px;
}

.form-group {
    margin-bottom: 15px;
}

.form-control {
    display: block;
    width: 100%;
    box-sizing: border-box;
}

.text-danger {
    color: #dc3545;
    font-weight: bold;
}

@media (max-width: 768px) {
    .col-md-6 {
        width: 100%;
        padding: 0;
    }
}
    .fixed-button-container {
       
        margin-top: -5px; /* Adjust as needed for desktop */
        margin-left: 416px; /* Adjust as needed for desktop */
    }
    
    
    @media (max-width: 1200px) {
        .fixed-button-container {
            margin-top: -20px; /* Adjust for medium-sized screens */
            margin-left: 300px; /* Adjust for medium-sized screens */
        }
        .form-control{
        width: 90px;
    }
    }
    
    @media (max-width: 992px) {
        .fixed-button-container {
            margin-top: -20px; /* Adjust for medium-sized screens */
            margin-left: 597px;
        }
    
    }
    
    @media (max-width: 768px) {
        .fixed-button-container {
            margin-top: 100; 
            height: 20px;/* Remove negative margin on smaller screens */
            margin-left: 125px; /* Remove left margin on smaller screens */
            position: absolute; /* Use absolute positioning if needed */
            width: 100%; /* Make button container full width */
            text-align: center; /* Center the button */
        }
        .btn-group-sm>.btn, .btn-sm {
        padding: .25rem .5rem;
        font-size: .875rem;
        line-height: 1.5;
        border-radius: .2rem;
        margin-top: -43px; 
        margin-left: 10px;
    }
      
    }
    
    @media (max-width: 576px) {
        .fixed-button-container {
            font-size: 12px; /* Adjust font size for very small screens */
        }
    
    }
    </style>

<?php $__env->startSection('scripts'); ?>

<?php if($errors->has('update')): ?>
<script type="module">
    
    Toast.fire({
        icon: "error",
        title: "Please fill all invalid labels!"
    })

    $(document).ready(function() {
    // Initialize Bootstrap tooltips
    $('[data-toggle="tooltip"]').tooltip();

    // Define the editRecordModal function
    window.editRecordModal = function(recordId) {
        // Open the modal with the specific record ID
        $('#edit-visiting-record-modal-' + recordId).modal('show');
    };

    // Define the noAccess function
    window.noAccess = function() {
        // Handle access denial (e.g., show a message or redirect)
        alert('You do not have permission to edit this record.');
    };
});
</script>
<script>
    let oldlabel = `<?php echo e(old('type_of_transaction')); ?>`
    const select = document.querySelector('#type_of_transaction')
    let hmolabel = document.querySelector('#hmo_option')

    if(oldlabel.includes('-hmo')) {
        console.log(oldlabel)
        select.options[select.length - 1].setAttribute('selected', '')
        hmolabel.removeAttribute('disabled')
        hmolabel.value = oldlabel.replace('-hmo', '')
    }
</script>
<?php endif; ?>


<script>
    function typeOfTransaction() {
        if($('#type_of_transaction').val() === 'HMO') {
            $('#hmo_option').removeAttr('disabled')
            $('#card_number').removeAttr('disabled')
            $('#hmo_option').focus()
        } else {
            $('#hmo_option').attr('disabled', 'disabled')
            $('#card_number').attr('disabled', 'disabled')
            $('#hmo_option').val('')
        }
    }
    
    function appendOthers() {
        $('#hmo_option').val(function(){
            return this.value + '-hmo'
        })
    }

</script>

<script type="module">
    $(function() {
        $('#birthdate').datepicker({
            changeYear: true,
            changeMonth: true,
        })
        const labelField = document.getElementById("mobile")

        labelField.addEventListener("label", function (event) {
            // Remove any non-numeric characters
            const labelValue = event.target.value.replace(/\D/g, "")

            event.target.value = labelValue
        })
    })
</script>

<script>

    function sendNewVisitingRecord() {
        const newVisitRecordForm = $('#new-visiting-record-form')

        newVisitRecordForm.validate({
            errorPlacement: $.noop
        })
        
        if(newVisitRecordForm.valid()) {
            newVisitRecordForm.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }

    function sendUpdateVisitingRecord(recordId) {
        const updateVisitRecordForm = $(`#edit-visiting-record-form-${recordId}`)
        
        updateVisitRecordForm.validate({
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
                $(`#saving-option-${recordId}`).val('new')

                if(updateVisitRecordForm.valid()) {
                    updateVisitRecordForm.submit()
                } else {
                    Toast.fire({
                        icon: "error",
                        title: "Please fill the necessary information!"
                    })
                }
            } else if (result.isDenied) {
                $(`#saving-option-${recordId}`).val('update')

                if(updateVisitRecordForm.valid()) {
                    updateVisitRecordForm.submit()
                } else {
                    Toast.fire({
                        icon: "error",
                        title: "Please fill the necessary information!"
                    })
                }
            }
        })
    }

    function viewRecordModal(recordId) {
        $(`#view-visiting-record-modal-${recordId}`).modal('show')
    }

    function editRecordModal(recordId) {
        $(`#edit-visiting-record-modal-${recordId}`).modal('show')
        $(`#visit-date-${recordId}`).datepicker({
            changeYear: true,
            changeMonth: true,
        })
        $(`#next-visit-${recordId}`).datepicker({
            changeYear: true,
            changeMonth: true,
        })

        $(`#diagnosis-select-${recordId}`).select2({
            dropdownParent: $(`#edit-visiting-record-modal-${recordId}`),
            width: 250,
            placeholder: 'Add diagnosis',
            ajax: {
                url: "/get-icd-10-descriptions",
                dataType: 'json',
                delay: 250,
                processResults: function (data) {
                    return {
                        results: $.map(data, function (item) {
                            return {
                                text: item.description,
                                id: item.description
                            }
                        })
                    };
                },
                cache: true
            }
        })

        $(`#icd-10-select-${recordId}`).select2({
            dropdownParent: $(`#edit-visiting-record-modal-${recordId}`),
            width: 250,
            placeholder: 'Add ICD-10',
            ajax: {
                url: "/get-icd-10-codes",
                dataType: 'json',
                delay: 250,
                processResults: function (data) {
                    return {
                        results: $.map(data, function (item) {
                            return {
                                text: item.code,
                                id: item.code
                            }
                        })
                    };
                },
                cache: true
            }
        })
    }

    function deleteRecordModal(recordId) {
        Swal.fire({
            title: 'Delete Record?',
            icon: 'warning',
            text: 'Are you sure you want to delete this visiting record?',
            allowOutsideClick: false,
            showConfirmButton: true,
            confirmButtonText: 'Delete',
            confirmButtonColor: '#dc3545',
            showCancelButton: true,
            focusCancel: true,
        }).then(result => {
            if(result.isConfirmed) {
                $(`#delete-visiting-record-form-${recordId}`).submit()
            }
        })
    }

    function addDiagnosis() {
        const diagnosis = document.querySelector('#diagnosis')
        let assessment = document.querySelector('#assessment')

        assessment.value += `${diagnosis.value}; `
    }

    function addIcd10() {
        const icd10 = document.querySelector('#icd-10-select')
        let assessment = document.querySelector('#assessment')

        assessment.value += `${icd10.value}; `
    }

    function addUpdateDiagnosis(recordId) {
        const diagnosis = document.querySelector(`#diagnosis-select-${recordId}`)
        let assessment = document.querySelector(`#assessment-${recordId}`)

        assessment.value += `${diagnosis.value}; `
    }

    function addUpdateIcd10(recordId) {
        const icd10 = document.querySelector(`#icd-10-select-${recordId}`)
        let assessment = document.querySelector(`#assessment-${recordId}`)

        assessment.value += `${icd10.value}; `
    }
</script>
<?php $__env->stopSection(); ?>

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
unset($__errorArgs, $__bag); ?> <?php endif; ?>" placeholder="Remarks"  type="text" name="remarksinput" id="remarks" oninput="this.value = this.value.toUpperCase()" autocomplete="off">
                             
                                       
                                         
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
        suggestionsDiv.innerHTML = '';
        const value = inputField.value.trim();
        if (!value) return;

        const filteredInputs = uniqueInputs.filter(input => input.toLowerCase().includes(value.toLowerCase()));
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
    }

    // Add event listeners for input fields
    document.getElementById('diagnosis').addEventListener('input', function() {
        showSuggestions(this, document.getElementById('suggestions'), uniqueDiagnosisInputs);
    });

    document.getElementById('remarks').addEventListener('input', function() {
        showSuggestions(this, document.getElementById('remarks_data'), uniqueRemarksInputs);
    });
</script>

<?php if($errors->has('store')): ?>
<script type="module">
    $(function() {
        $('#new-visiting-record-modal').modal('show')

        Toast.fire({
            icon: "error",
            title: "Update all invalid inputs!"
        })
    })
</script>

<?php elseif($errors->has('update')): ?>
<script type="module">
    $(function() {
        const recordId = <?php echo e($errors->first('update')); ?>

        $(`#edit-visiting-record-modal-${recordId}`).modal('show')
        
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
            columnDefs: [{ orderable: false, targets: 3,}]
        })
    })

    $('#visit-date').datepicker({
        changeYear: true,
        changeMonth: true,
    })
    $('#next-visit').datepicker({
        changeYear: true,
        changeMonth: true,
    })
    
    $('#diagnosis-select').select2({
        dropdownParent: $('#new-visiting-record-modal'),
        width: 250,
        placeholder: 'Add diagnosis',
        ajax: {
            url: "/get-icd-10-descriptions",
            dataType: 'json',
            delay: 250,
            processResults: function (data) {
                return {
                    results: $.map(data, function (item) {
                        return {
                            text: item.description,
                            id: item.description
                        }
                    })
                };
            },
            cache: true
        }
    })

    $('#icd-10-select').select2({
        dropdownParent: $('#new-visiting-record-modal'),
        width: 250,
        placeholder: 'Add ICD-10',
        ajax: {
            url: "/get-icd-10-codes",
            dataType: 'json',
            delay: 250,
            processResults: function (data) {
                return {
                    results: $.map(data, function (item) {
                        return {
                            text: item.code,
                            id: item.code
                        }
                    })
                };
            },
            cache: true
        }
    })

</script>
<script>

    function sendNewVisitingRecord() {
        const newVisitRecordForm = $('#new-visiting-record-form')

        newVisitRecordForm.validate({
            errorPlacement: $.noop
        })
        
        if(newVisitRecordForm.valid()) {
            newVisitRecordForm.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }

    function sendUpdateVisitingRecord(recordId) {
        const updateVisitRecordForm = $(`#edit-visiting-record-form-${recordId}`)
        
        updateVisitRecordForm.validate({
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
                $(`#saving-option-${recordId}`).val('new')

                if(updateVisitRecordForm.valid()) {
                    updateVisitRecordForm.submit()
                } else {
                    Toast.fire({
                        icon: "error",
                        title: "Please fill the necessary information!"
                    })
                }
            } else if (result.isDenied) {
                $(`#saving-option-${recordId}`).val('update')

                if(updateVisitRecordForm.valid()) {
                    updateVisitRecordForm.submit()
                } else {
                    Toast.fire({
                        icon: "error",
                        title: "Please fill the necessary information!"
                    })
                }
            }
        })
    }

    function viewRecordModal(recordId) {
        $(`#view-visiting-record-modal-${recordId}`).modal('show')
    }

    function editRecordModal(recordId) {
        $(`#edit-visiting-record-modal-${recordId}`).modal('show')
        $(`#visit-date-${recordId}`).datepicker({
            changeYear: true,
            changeMonth: true,
        })
        $(`#next-visit-${recordId}`).datepicker({
            changeYear: true,
            changeMonth: true,
        })

        $(`#diagnosis-select-${recordId}`).select2({
            dropdownParent: $(`#edit-visiting-record-modal-${recordId}`),
            width: 250,
            placeholder: 'Add diagnosis',
            ajax: {
                url: "/get-icd-10-descriptions",
                dataType: 'json',
                delay: 250,
                processResults: function (data) {
                    return {
                        results: $.map(data, function (item) {
                            return {
                                text: item.description,
                                id: item.description
                            }
                        })
                    };
                },
                cache: true
            }
        })

        $(`#icd-10-select-${recordId}`).select2({
            dropdownParent: $(`#edit-visiting-record-modal-${recordId}`),
            width: 250,
            placeholder: 'Add ICD-10',
            ajax: {
                url: "/get-icd-10-codes",
                dataType: 'json',
                delay: 250,
                processResults: function (data) {
                    return {
                        results: $.map(data, function (item) {
                            return {
                                text: item.code,
                                id: item.code
                            }
                        })
                    };
                },
                cache: true
            }
        })
    }

    function deleteRecordModal(recordId) {
        Swal.fire({
            title: 'Delete Record?',
            icon: 'warning',
            text: 'Are you sure you want to delete this visiting record?',
            allowOutsideClick: false,
            showConfirmButton: true,
            confirmButtonText: 'Delete',
            confirmButtonColor: '#dc3545',
            showCancelButton: true,
            focusCancel: true,
        }).then(result => {
            if(result.isConfirmed) {
                $(`#delete-visiting-record-form-${recordId}`).submit()
            }
        })
    }

    function addDiagnosis() {
        const diagnosis = document.querySelector('#diagnosis')
        let assessment = document.querySelector('#assessment')

        assessment.value += `${diagnosis.value}; `
    }

    function addIcd10() {
        const icd10 = document.querySelector('#icd-10-select')
        let assessment = document.querySelector('#assessment')

        assessment.value += `${icd10.value}; `
    }

    function addUpdateDiagnosis(recordId) {
        const diagnosis = document.querySelector(`#diagnosis-select-${recordId}`)
        let assessment = document.querySelector(`#assessment-${recordId}`)

        assessment.value += `${diagnosis.value}; `
    }

    function addUpdateIcd10(recordId) {
        const icd10 = document.querySelector(`#icd-10-select-${recordId}`)
        let assessment = document.querySelector(`#assessment-${recordId}`)

        assessment.value += `${icd10.value}; `
    }
</script>

<?php if(session('status') === 'updated'): ?>
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Visiting record has been updated!'
        })
    })
</script>
<?php elseif(session('status') === 'deleted'): ?>
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Visiting record has been deleted!'
        })
    })
</script>
<?php endif; ?>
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
                   style="background-color: #28a745; color: white; margin: 1px;padding: 10px 20px; text-decoration: none; border-radius: 5px; font-size: 14px; text-align: center;">
                   Billing
                </a>
                     <a href="<?php echo e(session()->has('patient') ? route('prescriptions.view', session('patient')) : route('prescriptions.index')); ?>"
                   id="billing-button"
                   class="custom-button"
                   style="background-color: #007bff; color: white; margin: 1px;padding: 10px 20px; text-decoration: none; border-radius: 5px; font-size: 14px; text-align: center;">
                  Prescription
                </a>
                    <a href="<?php echo e(session()->has('patient') ? route('laboratory_requests.view', session('patient')) : route('laboratory_requests.index')); ?>"
                   id="billing-button"
                   class="custom-button"
                   style="background-color: 295F98; color: white; margin: 1px;padding: 10px 8px; text-decoration: none; border-radius: 5px; font-size: 14px; text-align: center;">
               Lab Request
                </a>
                    <a href="<?php echo e(session()->has('patient') ? route('laboratory_records.view', session('patient')) : route('laboratory_records.index')); ?>"
                   id="billing-button"
                   class="custom-button"
                   style="background-color: 295F98; color: white; margin: 1px;padding: 10px 8px; text-decoration: none; border-radius: 5px; font-size: 14px; text-align: center;">
                Lab Record
                </a>
    
             
                  <a href=""
                   id="close-button"
                   class="custom-button"
                   style="background-color: #EE4E4E; color: white; margin: 1px; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-size: 14px; text-align: center;">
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
<?php endif; ?>


<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\PC\Desktop\project\alphamed-emr\resources\views/patients/patient-informations/view.blade.php ENDPATH**/ ?>