<div class="modal fade" id="view-billing-modal-<?php echo e($record->id); ?>" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title"><i class="fas fa-print mr-2"></i> <?php echo e($record->billing_number); ?></h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-auto align-items-center">
                      
                        <?php if($owner->left_logo==null): ?>
             <img src="<?php echo e(asset('images/white.jpg')); ?>" width="100" height="100" style="border-radius: 70%;">
                    <?php else: ?>
              <img src="<?php echo e(asset('storage/' . $owner->left_logo)); ?>" width="100" height="100" style="border-radius: 50%;">
                    <?php endif; ?>
                        
                      
                    </div>
                    <div class="col-auto mt-auto mb-0">
                        <h2 style="letter-spacing: 3px;">BILLING<br>STATEMENT</h2>
                    </div>
                </div>

                <div class="row">
                    <div class="col-9 text-right">
                        <span class="font-weight-bold mr-2">Date of Transaction:</span>
                    </div>
                    <div class="col-3">
                        <span><?php echo e($record->date_of_transaction?->format('F d, Y')); ?></span>
                    </div>

                    <div class="col-9 text-right">
                        <span class="font-weight-bold mr-2">Reference:</span>
                    </div>
                    <div class="col-3">
                        <span><?php echo e($record->billing_number); ?></span>
                    </div>
                </div>

                <div class="row">
                    <div class="col-3">
                        <span class="font-weight-bold mr-2">Patient Name:</span>
                    </div>
                    <div class="col-9">
                        <span><?php echo e($patient->full_name); ?></span>
                    </div>

                    <div class="col-3">
                        <span class="font-weight-bold mr-2">Name of Physician:</span>
                    </div>
                    <div class="col-9">
                        <span><?php echo e($record->attending_physician); ?></span>
                    </div>

                    <div class="col-3">
                        <span class="font-weight-bold mr-2">Place of Clinic:</span>
                    </div>
                    <div class="col-9">
                        <span><?php echo e($record->clinic); ?></span>
                    </div>
                    <div class="col-3">
                        <span class="font-weight-bold mr-2">Type of Transaction:</span>
                    </div>
                    <div class="col-9">
                        <?php if(in_array($patient->type_of_transaction, ['Cash', 'GCash', 'NC'])): ?>
                            <span><?php echo e($patient->type_of_transaction); ?></span>
                        <?php else: ?>
                            <span>HMO</span><br>
                            <span><?php echo e($patient->type_of_transaction); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <table class="table table-bordered table-striped mt-3">
                    <thead>
                        <tr>
                            <th>Items</th>
                            <th>Description</th>
                            <th>Quantity</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $record->particulars['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="text-nowrap"><?php echo e($item); ?></td>
                                <td class="text-nowrap"><?php echo e($record->particulars['descriptions'][$index]); ?></td>
                                <td class="text-nowrap text-right"><?php echo e($record->particulars['quantity'][$index]); ?></td>
                                <td class="text-nowrap text-right view-amount"><?php echo e($record->particulars['amount'][$index]); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td class="text-nowrap font-weight-bold">Total</td>
                            <td colspan="3" class="text-right font-weight-bold view-amount"><?php echo e(array_sum($record->particulars['amount'])); ?></td>
                        </tr>
                    </tfoot>
                </table>
                <div class="row mt-3">
                    <div class="col-lg-6 col-md-6 col-sm-12">
                        <span class="font-weight-bold mr-2">Diagnosis:</span><br>
                        <?php if($record->diagnosis): ?>
                            <?php $__currentLoopData = preg_split("/\\r\\n|\\r|\\n/", $record->diagnosis); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <span><?php echo e($item); ?></span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php else: ?>
                            <span>No Diagnosis Record.</span>
                        <?php endif; ?>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-12">
                        <span class="font-weight-bold mr-2">Remarks:</span><br>
                        <?php if($record->remarks): ?>
                            <?php $__currentLoopData = preg_split("/\\r\\n|\\r|\\n/", $record->remarks); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <span><?php echo e($item); ?></span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php else: ?>
                            <span>No Remarks Record.</span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="row mt-5">
                    <div class="col-3">
                        <span class="font-weight-bold mr-2">Submitted By:</span>
                    </div>
                    <div class="col-9">
                        <span><?php echo e(in_array(auth()->user()->username, ['admin', 'superadmin']) ? 'Admin' : auth()->user()->userDetail?->full_name); ?></span>
                    </div>
                    <div class="col-3">
                        <span class="font-weight-bold mr-2">Date Prepared:</span>
                    </div>
                    <div class="col-9">
                        <span><?php echo e($record->date_of_transaction?->format('m/d/Y')); ?></span>
                    </div>
                </div>
            </div>
            <div class="modal-footer py-1">
                <button onclick="$('#billing-document-<?php echo e($record->id); ?>').print('billing')" class="btn btn-success btn-sm">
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

<?php echo $__env->make('patients.billings.document-template', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\PC\Desktop\project\alphamed-emr\resources\views/patients/billings/view.blade.php ENDPATH**/ ?>