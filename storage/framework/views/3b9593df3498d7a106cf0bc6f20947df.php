<!-- Modal Code -->
<div class="modal fade" id="view-laboratory-record-modal-<?php echo e($record->id); ?>" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">
                    <i class="fas fa-print mx-2"></i><?php echo e($record->record_number); ?>

                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>

            <!-- Custom CSS for Print Styling -->
            <style>
                @media print {
                    body, html {
                        font-family: 'Times New Roman', Times, serif;
                        font-size: 12pt;
                        margin: 0;
                        padding: 0;
                    }

                    .modal-footer, .close {
                        display: none !important; /* Hide buttons and close icon when printing */
                    }

                    #view-laboratory-record-modal-<?php echo e($record->id); ?>, 
                    #view-laboratory-record-modal-<?php echo e($record->id); ?> * {
                        visibility: visible;
                        color: black;
                        text-align: left;
                    }

                    #view-laboratory-record-modal-<?php echo e($record->id); ?> {
                        position: absolute;
                        left: 0;
                        top: 0;
                        width: 100%;
                        max-width: 100%;
                    }

                    h5 {
                        text-align: center;
                        font-size: 18pt;
                        font-family: 'Times New Roman', Times, serif;
                    }

                    table {
                        width: 100%;
                        border-collapse: collapse;
                    }

                    table th, table td {
                        padding: 8px;
                        border: 1px solid black;
                        text-align: left;
                        font-size: 12pt;
                    }

                    table th {
                        background-color: #f2f2f2;
                    }

                    .modal-body img {
                        width: 100%;
                        max-width: 100%;
                        margin-bottom: 15px;
                        border: 1px solid black;
                    }
                }
            </style>

            <div class="modal-body pb-0 px-5">
                <h5 class="text-center font-weight-bold"><u>LABORATORY RECORD</u></h5>

                <table class="mt-3">
                    <tr>
                        <td class="font-weight-bold">Name:</td>
                        <td class="border-bottom px-3"><?php echo e($patient->full_name); ?></td>
                    </tr>
                    <tr>
                        <td class="font-weight-bold">Age:</td>
                        <td class="border-bottom px-3"><?php echo e($patient->age); ?></td>
                    </tr>
                    <tr>
                        <td class="font-weight-bold">Address:</td>
                        <td class="border-bottom px-3"><?php echo e($patient->address); ?></td>
                    </tr>
                    <tr>
                        <td class="font-weight-bold">Entry Date:</td>
                        <td class="border-bottom px-3"><?php echo e($record->entry_date->format('m/d/Y')); ?></td>
                    </tr>
                    <tr>
                        <td class="font-weight-bold">Objective:</td>
                        <td class="border-bottom px-3"><?php echo e($record->result ? $record->result : 'N/A'); ?></td>
                    </tr>
                </table>

                <div class="mt-4">
                    <h6 class="font-weight-bold">Image:</h6>
                    <div style="height: 420px; overflow-y: auto;">
                        <?php if($record->laboratory_image): ?>
                            <?php $__currentLoopData = explode('(ending)', rtrim($record->laboratory_image, '(ending)')); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <img src="<?php echo e($image); ?>" style="width: 100%; margin-bottom: 10px; border: 1px solid black; transform: rotate(<?php echo e($record->image_rotation); ?>deg);"><br>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="modal-footer py-1">
                <!-- Print Button -->
                <button onclick="$('#view-laboratory-record-modal-<?php echo e($record->id); ?>').print()" class="btn btn-success btn-sm">
                    <i class="fas fa-print px-1"></i> Print
                </button>
                <!-- Cancel Button -->
                <button class="btn btn-danger btn-sm" data-dismiss="modal">
                    <i class="fas fa-times px-1"></i> Cancel
                </button>
            </div>
        </div>
    </div>
</div>
<?php echo $__env->make('patients.laboratory-records.document-template', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php /**PATH C:\Users\PC\Desktop\project\bital_emr\resources\views/patients/laboratory-records/view.blade.php ENDPATH**/ ?>