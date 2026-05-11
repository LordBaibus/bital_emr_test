<div class="container-fluid">
    <div class="row border-dark border-bottom">
        <h3>BIR Registration</h3>
        <div class="ml-auto">
            <button type="submit" id="bir-save-button" class="btn btn-success mx-1" disabled form="bir-form">
                <i class="fas fa-check"></i>
                Save
            </button>
            <button type="button" class="btn btn-dark mx-1" onclick="editButton('bir-form')">
                <i class="fas fa-edit"></i>
                <span id="bir-edit-btn">
                    Edit
                </span>
            </button>
        </div>
    </div>

    <div class="container-fluid border-dark border-bottom" style="max-height: 520px; overflow-y: auto;">
        <form id="bir-form" action="<?php echo e(route('owner_profile.bir_form')); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <fieldset id="bir-form-fieldset" disabled>
                <input type="hidden" name="tab" value="bir-form">

                <div class="form-group row g-2">
                    <div class="col-lg-6 col-sm-12">
                        <label for="registered_name" class="col-form-label">Registered Name<span class="text-danger"> *</span></label>
                        <input type="text" id="registered_name" name="registered_name" class="form-control" required 
                        placeholder="Registered Name" value="<?php echo e($errors->any() ? old('registered_name') : $owner?->birForm?->registered_name); ?>">
                        <?php $__errorArgs = ['registered_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <span class="error invalid-feedback font-weight-bold">
                            <?php echo e($message); ?>

                        </span>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="col-lg-6 col-sm-12">
                        <label for="tin" class="col-form-label">Tax Identification Number<span class="text-danger"> *</span></label>
                        <input type="text" id="tin" name="tin" class="form-control" required 
                        placeholder="#############" value="<?php echo e($errors->any() ? old('tin') : $owner?->birForm?->tin); ?>">
                        <?php $__errorArgs = ['tin'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <span class="error invalid-feedback font-weight-bold">
                            <?php echo e($message); ?>

                        </span>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
        
                <div class="form-group row px-2">
                    <label for="registered_address" class="col-form-label">Registered Address<span class="text-danger"> *</span></label>
                    <input type="text" id="registered_address" name="registered_address" class="form-control" required 
                    placeholder="Registered Address" value="<?php echo e($errors->any() ? old('registered_address') : $owner?->birForm?->registered_address); ?>">
                    <?php $__errorArgs = ['registered_address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="error invalid-feedback font-weight-bold">
                        <?php echo e($message); ?>

                    </span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
        
                <h6 class="font-weight-bold">Classification<span class="text-danger mr-3"> *</span>
                    <?php $__errorArgs = ['classification'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="error invalid-feedback font-weight-bold">
                        <?php echo e($message); ?>

                    </span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </h6>
        
                <div class="form-check form-check-inline">
                    <input type="radio" class="form-check-input" id="vat" name="classification" value="VAT" required 
                        <?php if($errors->any() ? (old('classification') === 'VAT') : ($owner?->birForm?->classification === 'VAT')): echo 'checked'; endif; ?>>
                    <label for="vat" class="form-check-label">VAT</label>
                </div>
        
                <div class="form-check form-check-inline">
                    <input type="radio" class="form-check-input" id="non_vat" name="classification" value="Non-VAT" 
                        <?php if($errors->any() ? (old('classification') === 'Non-VAT') : ($owner?->birForm?->classification === 'Non-VAT')): echo 'checked'; endif; ?>>
                    <label for="non_vat" class="form-check-label">Non-VAT</label>
                </div>
        
                <div class="form-check col-lg-6">
                    <input type="radio" class="form-check-input" id="exempted" name="classification" value="Exempted" 
                        <?php if($errors->any() ? (old('classification') === 'Exempted') : ($owner?->birForm?->classification === 'Exempted')): echo 'checked'; endif; ?>>
                    <label for="exempted" class="form-check-label">
                        Exempted from Withholding Tax <br>
                        <span class="text-danger mr-2 font-weight-bold">(</span>The law allows exemption from withholding tax from individuals whose gross remittances from sales or
                        services/goods by Electronic Marketplace Operators does not exceed 500,000.00 pesos.<span class="text-danger font-weight-bold ml-2">)</span>
                    </label>
                </div>
        
                <div class="form-group row px-2 col-lg-6 col-sm-12">
                    <label for="certificate_of_registration" class="col-form-label">Certificate of Registration</label>
                    <div class="custom-file">
                        <input type="file" id="certificate_of_registration" name="certificate_of_registration"  class="custom-file-input">
                        <label for="certificate_of_registration" class="custom-file-label"><?php echo e($owner?->birForm?->certificate_of_registration ? 'Re-upload your certificate when updating' : 'Upload your BIR form 2303'); ?></label>
                    </div>
                    <?php if($errors->any()): ?>
                        <span class="text-danger">Please reupload your file again.</span>
                    <?php else: ?>
                        <?php if($owner?->birForm?->certificate_of_registration): ?>
                            <a href="<?php echo e(asset("storage/{$owner?->birForm->certificate_of_registration}")); ?>" class="ml-5 mt-2" target="_blank">
                                <u>View certificate</u>
                            </a>
                        <?php else: ?>
                            <span class="ml-5 mt-2 text-muted">No uploaded file yet</span>
                        <?php endif; ?>
                    <?php endif; ?>
                    <?php $__errorArgs = ['certificate_of_registration'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="error invalid-feedback font-weight-bold">
                        <?php echo e($message); ?>

                    </span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </fieldset>
        </form>
    </div>
</div><?php /**PATH C:\Users\PC\Desktop\project\alphamed-emr\resources\views/users/owner/bir-form.blade.php ENDPATH**/ ?>