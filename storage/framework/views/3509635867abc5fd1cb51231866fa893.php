<div id="billing-template" style="display: none;">
    <?php if(session('status') === 'billing-information'): ?>
        <table id="records-table" class="table table-sm table-striped table-bordered text-nowrap">
            <thead class="table-dark">
                <tr>
                    <th>Patient Information</th>
                    <th>Transaction</th>
                    <th>Date of Transaction</th>
                    <th>Total Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = session('patientRecords'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="align-middle"><?php echo e($item->patient?->full_name); ?></td>
                        <td class="align-middle"><?php echo e($item->patient?->type_of_transaction); ?></td>
                        <td class="align-middle"><?php echo e($item->date_of_transaction?->format('m/d/Y')); ?></td>
                        <td class="align-middle amounts"><?php echo e(array_sum($item->particulars['amount'])); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    <?php else: ?>
        <table id="records-table" class="table table-sm table-striped table-bordered text-nowrap">
            <thead class="table-dark">
                <tr>
                    <th>Patient Information</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th class="text-center">No data available in table.</th>
                </tr>
            </tbody>
        </table>
    <?php endif; ?>
</div><?php /**PATH C:\Users\PC\Desktop\project\alphamed-emr\resources\views/records-manager/partials/billing-template.blade.php ENDPATH**/ ?>