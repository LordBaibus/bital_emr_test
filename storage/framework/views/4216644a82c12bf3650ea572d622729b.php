

<?php $__env->startSection('content'); ?>

<div class="content-header p-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="m-0 p-0 font-weight-bold"><i class="fas fa-file px-2"></i><?php echo e(__('Billing Information')); ?></h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item">
                        <a href="<?php echo e(route('dashboard')); ?>">
                            <?php echo e(__('Dashboard')); ?>

                        </a>
                    </li>
                    <li class="breadcrumb-item <?php echo e(str_contains(Request::path(), 'records-manager') ? 'active' : ''); ?>">
                        <?php echo e(__('Records Manager')); ?>

                    </li>
                    <li class="breadcrumb-item <?php echo e(str_contains(Request::path(), 'billings-report') ? 'active' : ''); ?>">
                        <?php echo e(__('Billing Information')); ?>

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
                <div class="card">
                    <div class="card-header bg-alphamed text-white">
                        <h3 class="card-title font-weight-bold">Billings Filter</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool text-white" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>

                    <div class="card-body">
                        <form id="billings-filter" action="<?php echo e(route('records_manager.billing_filter')); ?>" method="GET" class="row">
                            <div class="col-lg-2 col-md-4 col-sm-12">
                                <label for="first_name" class="col-form-label">Patient First Name</label>
                                <input type="text" id="first_name" name="first_name" class="form-control" value="<?php echo e(old('first_name')); ?>" placeholder="Patient First Name">
                            </div>
                            <div class="col-lg-2 col-md-4 col-sm-12">
                                <label for="last_name" class="col-form-label">Patient Last Name</label>
                                <input type="text" id="last_name" name="last_name" class="form-control" value="<?php echo e(old('last_name')); ?>" placeholder="Patient Last Name">
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-12">
                                <label for="type_of_transaction" class="col-form-label">Type of Transaction:</label>
                                <select name="type_of_transaction" id="type_of_transaction" class="form-control">
                                    <option disabled selected>Select the type of transaction</option>
                                    <option <?php if(old('type_of_transaction') === 'NC'): echo 'selected'; endif; ?> value="NC">NC</option>
                                    <option <?php if(old('type_of_transaction') === 'Cash'): echo 'selected'; endif; ?> value="Cash">Cash</option>
                                    <option <?php if(old('type_of_transaction') === 'GCash'): echo 'selected'; endif; ?> value="GCash">GCash</option>
                                    <?php if(!$patientData['typeOfTransaction']->isEmpty()): ?>
                                        <option <?php if(old('type_of_transaction') === 'All HMO'): echo 'selected'; endif; ?> value="All HMO">All HMO</option>
                                        <?php $__currentLoopData = $patientData['typeOfTransaction']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option <?php if(old('type_of_transaction') === $item): echo 'selected'; endif; ?> value="<?php echo e($item); ?>"><?php echo e($item); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php else: ?>
                                        <option disabled >No Particular HMO record yet</option>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div class="col-lg-2 col-md-4 col-sm-12">
                                <label for="from" class="col-form-label">Date From</label>
                                <input type="text" id="from" name="from" class="form-control" value="<?php echo e(old('from')); ?>" placeholder="MM/DD/YYYY">
                            </div>
                            <div class="col-lg-2 col-md-4 col-sm-12">
                                <label for="to" class="col-form-label">Date To</label>
                                <input type="text" id="to" name="to" class="form-control" value="<?php echo e(old('to')); ?>" placeholder="MM/DD/YYYY">
                            </div>
                        </form>
                        <div class="row mt-3 justify-content-end">
                            <button type="button" class="btn btn-sm btn-danger mr-2" onclick="document.location = `<?php echo e(route('records_manager.billings')); ?>`">
                                Reset Filter
                            </button>
                            <button type="submit" class="btn btn-sm btn-primary" form="billings-filter">
                                Apply Filter
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header bg-alphamed text-white">
                        <h3 class="card-title font-weight-bold">Billings Filter Result</h3>
                    </div>
                        
                    <div class="card-body">
                        <div class="row mb-2 justify-content-end">
                            <button type="button" class="btn btn-sm btn-primary mr-2" onclick="toExcel('<?php echo e(\Carbon\Carbon::now()->format('m-d-Y')); ?>')">
                                <i class="fas fa-print mr-2"></i>
                                Excel
                            </button>
                            <button type="button" class="btn btn-sm btn-primary" onclick="$('#billing-template').print('reports')">
                                <i class="fas fa-print mr-2"></i>
                                Print
                            </button>
                        </div>

                        <?php echo $__env->make('records-manager.partials.billing', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?php echo $__env->make('records-manager.partials.billing-template', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        $('#records-table').DataTable({
            searching: false,
            lengthChange: false,
            ordering: false,
            dom: 'Bftip',
            buttons: [
                'excel',
            ]
        })
        
        $(['#from', '#to'].toString()).datepicker({
            changeYear: true,
            changeMonth: true,
        })

        $('.dt-buttons').addClass('d-none')

        document.querySelectorAll('.amounts').forEach(element => {
            element.innerText = formatter.format(element.innerText)
        })
    })

    function toExcel(date) {
        var wb = XLSX.utils.table_to_book(document.getElementById("records-table"));
        XLSX.writeFile(wb, `billing-reports-${date}.xlsx`);
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\PC\Desktop\project\alphamed-emr\resources\views/records-manager/billings-report.blade.php ENDPATH**/ ?>