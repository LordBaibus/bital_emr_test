<div class="modal fade" id="view-visiting-record-modal-<?php echo e($record->id); ?>" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title"><i class="fas fa-print mx-2"></i><?php echo e($record->visit_number); ?></h5>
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

                <div class="row font-weight-bold" style="font-size: 15px; display: flex; justify-content: center; align-items: center; width: 70%; gap:20%;">
                    <u style="flex-grow: 1; text-align: right; "><?php echo e($patient->first_name); ?> <?php echo e($patient->middle_name); ?> <?php echo e($patient->last_name); ?></u>
                    <u style="font-size: 15px; text-align: right;"><?php echo e(\Carbon\Carbon::parse($record->entry_date)->format('F j, Y')); ?></u>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-sm-6 px-0">
                        <div class="col-sm-12">
                            <span class="font-weight-bold">Visit Date:</span>
                        </div>
                        <div class="col-sm-12">
                            <span class="border-bottom border-dark text-wrap px-2"><?php echo e($record->visit_date->format('m/d/Y')); ?></span>
                        </div>
                    </div>
                    <div class="col-sm-6 px-0">
                        <div class="col-sm-12">
                            <span class="font-weight-bold">Next Visit:</span>
                        </div>
                        <div class="col-sm-12">
                            <span class="border-bottom border-dark text-wrap px-2"><?php echo e($record->next_visit ? $record->next_visit->format('m/d/Y') : 'N/A'); ?></span>
                        </div>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-12">
                        <span class="font-weight-bold">Subjective:</span>
                    </div>
                    <div class="col-sm-12">
                        <span class="border-bottom border-dark text-wrap px-2"><?php echo e($record->subjective); ?></span>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-12">
                        <span class="font-weight-bold">Objective:</span>
                    </div>
                    <div class="col-sm-12">
                        <span class="border-bottom border-dark text-wrap px-2"><?php echo e($record->objective ? $record->objective : 'N/A'); ?></span>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-12">
                        <span class="font-weight-bold">Assessment:</span>
                    </div>
                    <div class="col-sm-12">
                        <span class="border-bottom border-dark text-wrap px-2"><?php echo e($record->assessment ? $record->assessment : 'N/A'); ?></span>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-12">
                        <span class="font-weight-bold">Plan:</span>
                    </div>
                    <div class="col-sm-12">
                        <span class="border-bottom border-dark text-wrap px-2"><?php echo e($record->plan ? $record->plan : 'N/A'); ?></span>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-12">
                        <span class="font-weight-bold">Remarks:</span>
                    </div>
                    <div class="col-sm-12">
                        <span class="border-bottom border-dark text-wrap px-2"><?php echo e($record->remarks ? $record->remarks : 'N/A'); ?></span>
                    </div>
                </div>
            </div>
            <div class="modal-footer py-1">
                <button onclick="$('#visiting-record-document-<?php echo e($record->id); ?>').print()" class="btn btn-success btn-sm">
                    <i class="fas fa-print px-1"></i>
                    Print
                </button>
                <button class="btn btn-danger btn-sm" data-dismiss="modal">
                    <i class="fas fa-times px-1"></i>
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>

<?php echo $__env->make('patients.visiting-records.document-template', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\PC\Desktop\project\bital_emr\resources\views/patients/visiting-records/view.blade.php ENDPATH**/ ?>