<div class="modal fade" id="edit-billing-modal-<?php echo e($record->id); ?>" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">Edit Billing</h5>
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
                        <ul class="nav nav-pills mb-3" id="pills-tab-<?php echo e($record->id); ?>" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link billing-catalog active" id="pills-service-tab-<?php echo e($record->id); ?>" 
                                    data-toggle="pill" data-target="#pills-service-<?php echo e($record->id); ?>" type="button" 
                                    role="tab" aria-controls="pills-service-<?php echo e($record->id); ?>" aria-selected="true">
                                    Services
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link billing-catalog" id="pills-goods-tab-<?php echo e($record->id); ?>" data-toggle="pill" 
                                    data-target="#pills-goods-<?php echo e($record->id); ?>" type="button" role="tab" aria-controls="pills-goods-<?php echo e($record->id); ?>" 
                                    aria-selected="false">
                                    Goods
                                </button>
                            </li>
                        </ul>
                        <div class="tab-content" id="pills-tabContent-<?php echo e($record->id); ?>">
                            <div class="tab-pane show active" id="pills-service-<?php echo e($record->id); ?>" role="tabpanel" aria-labelledby="pills-service-tab-<?php echo e($record->id); ?>">

                                <div class="row justify-content-end mr-2 mb-2">
                                    <button class="btn btn-sm btn-dark" type="button" data-toggle="modal" data-target="#add-services-<?php echo e($record->id); ?>">
                                        <i class="fas fa-plus mr-1"></i>
                                        Add Services
                                    </button>
                                </div>
                                <div class="row" style="max-height: 280px; overflow-y: auto;">
                                    <table class="table table-sm table-borderless table-striped" id="service-table-<?php echo e($record->id); ?>">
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
                            <div class="tab-pane" id="pills-goods-<?php echo e($record->id); ?>" role="tabpanel" aria-labelledby="pills-goods-tab-<?php echo e($record->id); ?>">
                                
                                <div class="row justify-content-end mr-2 mb-2">
                                    <button class="btn btn-sm btn-dark" type="button" data-toggle="modal" data-target="#add-goods-<?php echo e($record->id); ?>">
                                        <i class="fas fa-plus mr-1"></i>
                                        Add Goods
                                    </button>
                                </div>
                                <div class="row" style="max-height: 280px; overflow-y: auto;">
                                    <table class="table table-sm table-borderless table-striped" id="goods-table-<?php echo e($record->id); ?>">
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
                        <form id="edit-billing-form-<?php echo e($record->id); ?>" action="<?php echo e(route('billings.update', $record)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PUT'); ?>

                            <div class="form-group row g-3 mb-0">
                                <div class="col px-0">
                                    <label for="clinic-<?php echo e($record->id); ?>" class="col-sm-12 col-form-label col-form-label-sm py-0"><span class="text-danger">*</span> Clinic:</label>
                                    <div class="col-sm-12 input-group input-group-sm">
                                        
                                        <select name="clinic" id="clinic-<?php echo e($record->id); ?>" class="form-control <?php if($errors->has('update')): ?> <?php $__errorArgs = ['clinic'];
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
                                                    <option value="<?php echo e($item); ?>" <?php if($errors->has('update') ? (old('clinic') === $item) : ($record->clinic === $item)): echo 'selected'; endif; ?>><?php echo e($item); ?></option>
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
                                    <label for="date-billing-<?php echo e($record->id); ?>" class="col-sm-12 col-form-label col-form-label-sm py-0"><span class="text-danger">*</span> Date of Transaction:</label>
                                    <div class="col-sm-12 input-group input-group-sm">
                                        <input type="text" id="date-billing-<?php echo e($record->id); ?>" name="date_of_transaction" required autocomplete="off" 
                                        class="form-control <?php if($errors->has('store')): ?> <?php $__errorArgs = ['date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>" 
                                        placeholder="mm/dd/yy" value="<?php echo e($errors->has('store') ? old('date') : $record->date_of_transaction); ?>">
                                        <div class="input-group-append">
                                            <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col px-0">
                                    <label for="attending_physician-<?php echo e($record->id); ?>" class="col-sm-12 col-form-label col-form-label-sm py-0"><span class="text-danger">*</span> Attending Physician:</label>
                                    <div class="col-sm-12 input-group input-group-sm">
                                        <input type="text" id="attending_physician-<?php echo e($record->id); ?>" name="attending_physician" required 
                                        class="form-control <?php if($errors->has('store')): ?> <?php $__errorArgs = ['attending_physician'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>" 
                                        placeholder="Attening Physician" value="<?php echo e($errors->has('store') ? old('attending_physician') : $record->attending_physician); ?>">
                                        <div class="input-group-append">
                                            <span class="input-group-text"><i class="fas fa-user-md"></i></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-4 mb-2 align-items-center">
                                <h6 class="m-0 font-weight-bold ml-2">PARTICULARS</h6>
                                <button class="btn btn-sm btn-dark ml-auto" type="button" onclick="editOpenParticularsModal(<?php echo e($record->id); ?>)">
                                    <i class="fas fa-plus mr-1"></i>
                                    Add Particulars
                                </button>
                            </div>
                            
                            <div class="row" style="max-height: 300px; overflow-y: auto;">

                                <table class="table table-sm table-borderless" id="particulars-table-<?php echo e($record->id); ?>">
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
                                            <td id="total-<?php echo e($record->id); ?>" class="text-right font-weight-bold"></td>
                                            <td></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            <div class="row my-2">
                                <button class="btn btn-sm btn-dark mx-2" type="button" onclick="openEditDiagnosisModal(<?php echo e($record->id); ?>)">
                                    <i class="fas fa-plus mr-1"></i>
                                    Add Diagnosis
                                </button>
                                <button class="btn btn-sm btn-dark mx-1" type="button" onclick="openEditRemarksModal(<?php echo e($record->id); ?>)">
                                    <i class="fas fa-plus mr-1"></i>
                                    Add Remarks
                                </button>
                            </div>

                            <div class="row g-2 mt-3">
                                <div class="col px-2">
                                    <h6 class="m-0 font-weight-bold">DIAGNOSIS</h6>
                                    <p id="diagnosis-text-<?php echo e($record->id); ?>" class="my-1"><?php echo e($record->diagnosis); ?></p>
                                </div>
                                <div class="col px-2">
                                    <h6 class="m-0 font-weight-bold">REMARKS</h6>
                                    <p id="remarks-text-<?php echo e($record->id); ?>" class="my-1"><?php echo e($record->remarks); ?></p>
                                </div>
                            </div>

                            <input type="hidden" id="particulars-input-<?php echo e($record->id); ?>" name="particulars" value="">
                            <textarea class="d-none" id="diagnosis-input-<?php echo e($record->id); ?>" name="diagnosis" value=""></textarea>
                            <textarea class="d-none" id="remarks-input-<?php echo e($record->id); ?>" name="remarks" value=""></textarea>
                            <input type="hidden" name="patient" value="<?php echo e($patient->id); ?>">


                        </form>
                    </div>
                </div>
            </div>
            <div class="modal-footer py-1">
                <button onclick="sendUpdateBilling(<?php echo e($record->id); ?>)" class="btn btn-success btn-sm">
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

<div class="modal fade" id="add-services-<?php echo e($record->id); ?>" data-backdrop="static" data-keyboard="false" tabindex="-1">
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
                        <label for="service-name-<?php echo e($record->id); ?>" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">* </span>Service Name</label>
                        <input type="text" id="service-name-<?php echo e($record->id); ?>" class="form-control" placeholder="Service Name">
                    </div>
                    <span class="error invalid-feedback text-center" id="service-name-error-<?php echo e($record->id); ?>"></span>
                </div>
                <div class="form-group row mb-1">
                    <div class="col-sm-12 input-group input-group-sm">
                        <label for="service-description-<?php echo e($record->id); ?>" class="col-sm-12 col-form-label col-form-label-sm">Description</label>
                        <input type="text" id="service-description-<?php echo e($record->id); ?>" class="form-control" placeholder="Description">
                    </div>
                </div>
                <div class="form-group row mb-1">
                    <div class="col-sm-12 input-group input-group-sm">
                        <label for="service-amount-<?php echo e($record->id); ?>" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">* </span>Price</label>
                        <input type="text" id="service-amount-<?php echo e($record->id); ?>" class="form-control" placeholder="Price">
                    </div>
                    <span class="error invalid-feedback text-center" id="service-amount-error-<?php echo e($record->id); ?>"></span>
                </div>
            </div>
            <div class="modal-footer py-1">
                <button onclick="editAddService(<?php echo e($record->id); ?>)" class="btn btn-success btn-sm">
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

<div class="modal fade" id="add-goods-<?php echo e($record->id); ?>" data-backdrop="static" data-keyboard="false">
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
                            <label for="goods-name-<?php echo e($record->id); ?>" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">* </span>Goods Name</label>
                            <input type="text" id="goods-name-<?php echo e($record->id); ?>" class="form-control" placeholder="Goods Name">
                        </div>
                        <span class="error invalid-feedback text-center" id="goods-name-error-<?php echo e($record->id); ?>"></span>
                    </div>
                    <div class="form-group row mb-1">
                        <div class="col-sm-12 input-group input-group-sm">
                            <label for="goods-description-<?php echo e($record->id); ?>" class="col-sm-12 col-form-label col-form-label-sm">Description</label>
                            <input type="text" id="goods-description-<?php echo e($record->id); ?>" class="form-control" placeholder="Description">
                        </div>
                    </div>
                    <div class="form-group row mb-1">
                        <div class="col-sm-12 input-group input-group-sm">
                            <label for="goods-amount-<?php echo e($record->id); ?>" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">* </span>Price</label>
                            <input type="text" id="goods-amount-<?php echo e($record->id); ?>" class="form-control" placeholder="Price">
                        </div>
                        <span class="error invalid-feedback text-center" id="goods-amount-error-<?php echo e($record->id); ?>"></span>
                    </div>
                </form>
            </div>
            <div class="modal-footer py-1">
                <button onclick="editAddGoods(<?php echo e($record->id); ?>)" class="btn btn-success btn-sm">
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


<div class="modal fade" id="add-particulars-<?php echo e($record->id); ?>" data-backdrop="static" data-keyboard="false">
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
                <ul class="nav nav-pills mb-3" id="pills-tab-<?php echo e($record->id); ?>" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link billing-catalog active" id="pills-services-choice-tab-<?php echo e($record->id); ?>" 
                            data-toggle="pill" data-target="#pills-services-choice-<?php echo e($record->id); ?>" type="button" role="tab" 
                            aria-controls="pills-services-choice-<?php echo e($record->id); ?>" aria-selected="true">
                            Services
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link billing-catalog" id="pills-goods-choice-tab-<?php echo e($record->id); ?>" data-toggle="pill" 
                            data-target="#pills-goods-choice-<?php echo e($record->id); ?>" type="button" role="tab" aria-controls="pills-goods-choice-<?php echo e($record->id); ?>" 
                            aria-selected="false">
                            Goods
                        </button>
                    </li>
                </ul>
                <div class="tab-content" id="pills-tabContent-<?php echo e($record->id); ?>">
                    <span class="error invalid-feedback my-1" id="particulars-feedback-<?php echo e($record->id); ?>"></span>
                    <div class="tab-pane show active" id="pills-services-choice-<?php echo e($record->id); ?>" role="tabpanel" aria-labelledby="pills-services-choice-<?php echo e($record->id); ?>-tab">
                        <div class="row">
                            <table class="table table-sm table-striped table-borderless" id="particulars-service-table-<?php echo e($record->id); ?>">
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
                    <div class="tab-pane" id="pills-goods-choice-<?php echo e($record->id); ?>" role="tabpanel" aria-labelledby="pills-goods-choice-<?php echo e($record->id); ?>-tab">
                        <div class="row">
                            <table class="table table-sm table-striped table-borderless" id="particulars-goods-table-<?php echo e($record->id); ?>">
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
                <button onclick="editAddParticulars(<?php echo e($record->id); ?>)" class="btn btn-success btn-sm">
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

<div class="modal fade" id="add-diagnosis-<?php echo e($record->id); ?>" data-backdrop="static" data-keyboard="false">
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
                    <label for="diagnosis-select-container-<?php echo e($record->id); ?>" class="col-form-label">Select Diagnosis to Add</label>

                    <input class="form-control form-control-sm" style="width: 100%;" type="text" name="diagnosisInput" id="diagnosis-<?php echo e($record->id); ?>" oninput="this.value = this.value.toUpperCase()" autocomplete="off">
<div class="suggestions" id="diagnosis-suggestions"></div>
<div id="diagnosis-error" style="display: none; color: red;"></div>

                   <!--<select id="diagnosis-select-container-<?php echo e($record->id); ?>" class="form-control form-control-sm" style="width: 100%;">-->
                   <!--     <option></option>-->
                   <!--     <?php if($patient->visitingRecords()->exists()): ?>-->
                   <!--         <?php $__currentLoopData = $patient->visitingRecords()->latest()->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>-->
                   <!--             <option value="<?php echo e($value->assessment); ?>"><?php echo e($value->assessment); ?></option>-->
                   <!--         <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>-->
                   <!--     <?php endif; ?>-->
                   <!-- </select> -->
                    
                    <span class="error invalid-feedback text-center" id="diagnosis-error-select-<?php echo e($record->id); ?>"></span>
                </div>
            </div>
            <div class="modal-footer py-1">
                <button onclick="editAddDiagnosis(<?php echo e($record->id); ?>)" class="btn btn-success btn-sm">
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

<div class="modal fade" id="add-remarks-<?php echo e($record->id); ?>" data-backdrop="static" data-keyboard="false">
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
                    <label for="remarks-select-container-<?php echo e($record->id); ?>" class="col-form-label">Select Remarks to Add</label>
                    <input class="form-control form-control-sm" style="width: 100%;" type="text" name="remarksInput" id="remarks-<?php echo e($record->id); ?>" oninput="this.value = this.value.toUpperCase()" autocomplete="off">
                    <div class="remarks_data" id="remarks-suggestions"></div>
                    <div id="remarks-error" style="display: none; color: red;"></div>
                    
    
 
                    <!--<select id="remarks-select-container-<?php echo e($record->id); ?>" class="form-control form-control-sm" style="width: 100%;">-->
                    <!--    <option></option>-->
                    <!--    <?php if($patient->visitingRecords()->exists()): ?>-->
                    <!--        <?php $__currentLoopData = $patient->visitingRecords()->latest()->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>-->
                    <!--            <option value="<?php echo e($value->remarks); ?>"><?php echo e($value->remarks); ?></option>-->
                    <!--        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>-->
                    <!--    <?php endif; ?>-->
                    <!--</select> -->
                    <span class="error invalid-feedback text-center" id="remarks-error-select-<?php echo e($record->id); ?>"></span>
                </div>
            </div>
            <div class="modal-footer py-1">
                <button onclick="editAddRemarks(<?php echo e($record->id); ?>)" class="btn btn-success btn-sm">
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
<script>
    // Convert the entire collection of diagnosis and remarks to JavaScript variables
    const diagnosisItems = <?php echo json_encode($items->pluck('name'), 15, 512) ?>;
    const remarksItems = <?php echo json_encode($items1->pluck('name'), 15, 512) ?>;

    // Function to process rows and display data in the table
    function populateRows(dataType, cellClass, previousItems) {
        document.querySelectorAll('tr').forEach((row, index) => {
            if (index === 0) return; // Skip the header

            const jsonData = previousItems[index - 1]; // Adjust index for header row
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
    populateRows('diagnosis', '.diagnosis-cell', diagnosisItems);
    populateRows('remarks', '.remarks-cell', remarksItems);

    // Get unique inputs for autocomplete suggestions
    const uniqueDiagnosisItems = [...new Set(diagnosisItems.flatMap(diagnosis => {
        try {
            return JSON.parse(diagnosis);
        } catch {
            return [];
        }
    }))];

    const uniqueRemarksItems = [...new Set(remarksItems.flatMap(remark => {
        try {
            return JSON.parse(remark);
        } catch {
            return [];
        }
    }))];

    // Function to show suggestions
    function displaySuggestions(inputField, suggestionsDiv, uniqueInputs) {
    suggestionsDiv.innerHTML = ''; // Clear previous suggestions
    const value = inputField.value.trim();
    if (!value) return;

    const filteredInputs = uniqueInputs.filter(input => input.toLowerCase().includes(value.toLowerCase()));

    if (filteredInputs.length > 0) {
        // If there are filtered inputs, display them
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
    } else {
        // If no results found, show the "No results" message
        const noResultsMessage = document.createElement('div');
        noResultsMessage.className = 'suggestion-item no-results';
        noResultsMessage.textContent = 'No results found. Could you please input in the references?';
        suggestionsDiv.appendChild(noResultsMessage);
    }
}


    // Add event listeners for input fields
    document.getElementById('diagnosis-<?php echo e($record->id); ?>').addEventListener('input', function() {
        displaySuggestions(this, document.getElementById('diagnosis-suggestions'), uniqueDiagnosisItems);
    });

    document.getElementById('remarks-<?php echo e($record->id); ?>').addEventListener('input', function() {
        displaySuggestions(this, document.getElementById('remarks-suggestions'), uniqueRemarksItems);
    });
</script><?php /**PATH C:\Users\PC\Desktop\project\bital_emr\resources\views/patients/billings/edit.blade.php ENDPATH**/ ?>