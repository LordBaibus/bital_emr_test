<div class="container-fluid">
    <div class="row border-dark border-bottom">
        <h3>Owner's Profile</h3>
    </div>
    <div class="container-fluid border-dark border-bottom" style="max-height: 520px; overflow-y: auto;">
        <div class="row mt-2">
            <h5 class="font-weight-bold ml-auto text-muted underline"><u>Personal Information</u></h5>
        </div>
        <div class="row mt-2">
            <h1 class="ml-2"><?php echo e($owner ? "{$owner?->full_name}, {$owner?->title}," : 'NO OWNER DETAILS YET'); ?></h1>
        </div>
        <div class="row">
            
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Date of Birth: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span><?php echo e($owner?->date_of_birth ? $owner?->date_of_birth?->format('F d, Y') : 'N/A'); ?></span>
            </div>

            
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Sex: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span><?php echo e($owner?->sex ? $owner?->sex : 'N/A'); ?></span>
            </div>

            
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Nationality: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span><?php echo e($owner?->nationality ? $owner->nationality : 'N/A'); ?></span>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Tag name: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span><?php echo e(data_get($owner, 'tag-name', 'N/A')); ?></span>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Background color: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span><?php echo e($owner?->background ? $owner->background : 'N/A'); ?></span>
            </div>

            
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Mobile Number: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span><?php echo e($owner?->mobile_number ? $owner->mobile_number : 'N/A'); ?></span>
            </div>

            
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Email: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span><?php echo e($owner?->email ? $owner?->email : 'N/A'); ?></span>
            </div>

            
            <div class="col-lg-4 col-md-6 col-sm-12 mt-4">
                <span class="font-weight-bold">Specialty: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12 mt-4">
                <span><?php echo e($owner?->specialty ? $owner?->specialty : 'N/A'); ?></span>
            </div>

            
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Place of Residency: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span><?php echo e($owner?->specialty_residency ? $owner?->specialty_residency : 'N/A'); ?></span>
            </div>

            
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Year Completed: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span><?php echo e($owner?->specialty_year_completed ? $owner?->specialty_year_completed : 'N/A'); ?></span>
            </div>

            
            <div class="col-lg-4 col-md-6 col-sm-12 mt-4">
                <span class="font-weight-bold">Specialty (Fellowship): </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12 mt-4">
                <span><?php echo e($owner?->specialty_fellowship ? $owner?->specialty_fellowship : 'N/A'); ?></span>
            </div>

            
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Place of Residency: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span><?php echo e($owner?->specialty_fellowship_residency ? $owner?->specialty_fellowship_residency : 'N/A'); ?></span>
            </div>

            
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Year Completed: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span><?php echo e($owner?->specialty_fellowship_year_completed ? $owner?->specialty_fellowship_year_completed : 'N/A'); ?></span>
            </div>
            
            
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Email: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span><?php echo e($owner?->email ? $owner?->email : 'N/A'); ?></span>
            </div>

            
            <div class="col-lg-4 col-md-6 col-sm-12 mt-4">
                <span class="font-weight-bold">Clinic: </span><br>
                <?php if($owner): ?>
                    <?php $__currentLoopData = $owner?->clinic; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <span class="ml-3"><?php echo e($item ? $item : 'N/A'); ?>,</span><br>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php else: ?>
                    <span class="ml-3">N/A</span>
                <?php endif; ?>
            </div>

            
            <div class="col-lg-4 col-md-6 col-sm-12 mt-4">
                <span class="font-weight-bold">Schedule: </span><br>
                <?php if($owner): ?>
                    <?php $__currentLoopData = $owner?->schedule; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <span class="ml-3"><?php echo e($item ? $item : 'N/A'); ?>,</span><br>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php else: ?>
                    <span class="ml-3">N/A</span>
                <?php endif; ?>
            </div>

            
            <div class="col-lg-4 col-md-6 col-sm-12 mt-4">
                <span class="font-weight-bold">Room Number: </span><br>
                <?php if($owner): ?>
                    <?php $__currentLoopData = $owner?->room_number; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <span class="ml-3"><?php echo e($item ? $item : 'N/A'); ?>,</span><br>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php else: ?>
                    <span class="ml-3">N/A</span>
                <?php endif; ?>
            </div>

            
            <div class="col-lg-4 col-md-6 col-sm-12 mt-4">
                <span class="font-weight-bold">In-Patient Clinic: </span><br>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12 mt-4">
                <?php if($owner): ?>
                    <?php $__currentLoopData = $owner?->in_patient_clinic; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <span><?php echo e($item ? $item : 'N/A'); ?>,</span><br>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php else: ?>
                    <span>N/A</span>
                <?php endif; ?>
            </div>

            
            <div class="col-lg-4 col-md-6 col-sm-12 mt-4">
                <span class="font-weight-bold">Medical School: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12 mt-4">
                <span><?php echo e($owner?->medical_school ? $owner?->medical_school : 'N/A'); ?></span>
            </div>

            
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Board Certification: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span><?php echo e($owner?->board_certification ? $owner?->board_certification : 'N/A'); ?></span>
            </div>

            
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Others: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span><?php echo e($owner?->others ? $owner?->others : 'N/A'); ?></span>
            </div>

            
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Medical Organization: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span><?php echo e($owner?->medical_organization ? $owner?->medical_organization : 'N/A'); ?></span>
            </div>

            
            <div class="col-lg-4 col-md-6 col-sm-12 mt-4">
                <span class="font-weight-bold">PRC License: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12 mt-4">
                <span><?php echo e($owner?->prc_license ? $owner?->prc_license : 'N/A'); ?></span>
            </div>

            
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Date of Issuance: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span><?php echo e($owner?->prc_date_of_issuance ? $owner?->prc_date_of_issuance?->format('F d, Y') : 'N/A'); ?></span>
            </div>

            
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Date of Validity: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span><?php echo e($owner?->prc_date_of_validity ? $owner?->prc_date_of_validity?->format('F d, Y') : 'N/A'); ?></span>
            </div>

            
            <div class="col-lg-4 col-md-6 col-sm-12 mt-4">
                <span class="font-weight-bold">Philhealth Accreditation No.: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12 mt-4">
                <span><?php echo e($owner?->philhealth_accreditation_number ? $owner?->philhealth_accreditation_number : 'N/A'); ?></span>
            </div>

            
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Date of Issuance: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span><?php echo e($owner?->philhealth_date_of_issuance ? $owner?->philhealth_date_of_issuance?->format('F d, Y') : 'N/A'); ?></span>
            </div>

            
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Date of Validity: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span><?php echo e($owner?->philhealth_date_of_validity ? $owner?->philhealth_date_of_validity?->format('F d, Y') : 'N/A'); ?></span>
            </div>

            
            <div class="col-lg-4 col-md-6 col-sm-12 mt-4">
                <span class="font-weight-bold">PTR License: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12 mt-4">
                <span><?php echo e($owner?->ptr_license ? $owner?->ptr_license : 'N/A'); ?></span>
            </div>

            
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Date of Issuance: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span><?php echo e($owner?->ptr_date_of_issuance ? $owner?->ptr_date_of_issuance?->format('F d, Y') : 'N/A'); ?></span>
            </div>

            
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Date of Validity: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span><?php echo e($owner?->ptr_date_of_validity ? $owner?->ptr_date_of_validity?->format('F d, Y') : 'N/A'); ?></span>
            </div>

            
            <div class="col-lg-4 col-md-6 col-sm-12 mt-4">
                <span class="font-weight-bold">S2 License: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12 mt-4">
                <span><?php echo e($owner?->s2_license ? $owner?->s2_license : 'N/A'); ?></span>
            </div>

            
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Date of Issuance: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span><?php echo e($owner?->s2_date_of_issuance ? $owner?->s2_date_of_issuance?->format('F d, Y') : 'N/A'); ?></span>
            </div>

            
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Date of Validity: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span><?php echo e($owner?->s2_date_of_validity ? $owner?->s2_date_of_validity?->format('F d, Y') : 'N/A'); ?></span>
            </div>

            <?php if($owner): ?>
                <?php if($owner->hmo_accreditation === 'Accept'): ?>
                    
                    <div class="col-lg-4 col-md-6 col-sm-12 mt-4">
                        <span class="font-weight-bold">HMO Accreditation: </span>
                    </div>
                    <div class="col-lg-8 col-md-6 col-sm-12 mt-4">
                        <span><?php echo e($owner?->hmo_accreditation ? 'I accept patients covered by HMO' : 'N/A'); ?></span>
                    </div>

                    
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <span class="font-weight-bold">List of HMO Accreditation: </span>
                    </div>
                    <div class="col-lg-8 col-md-6 col-sm-12">
                        <?php $__currentLoopData = $owner?->list_of_hmo_accreditation; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <span><?php echo e($item); ?>,</span><br>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php elseif($owner->hmo_accreditation === 'Decline'): ?>
                    
                    <div class="col-lg-4 col-md-6 col-sm-12 mt-4">
                        <span class="font-weight-bold">HMO Accreditation: </span>
                    </div>
                    <div class="col-lg-8 col-md-6 col-sm-12 mt-4">
                        <span><?php echo e($owner?->hmo_accreditation ? 'I don\'t accept HMO coverage' : 'N/A'); ?></span>
                    </div>

                    
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <span class="font-weight-bold">List of HMO Accreditation: </span>
                    </div>
                    <div class="col-lg-8 col-md-6 col-sm-12">
                        <?php $__currentLoopData = $owner?->list_of_hmo_accreditation; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <span>N/A</span><br>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                
                <div class="col-lg-4 col-md-6 col-sm-12 mt-4">
                    <span class="font-weight-bold">HMO Accreditation: </span>
                </div>
                <div class="col-lg-8 col-md-6 col-sm-12 mt-4">
                    <span>N/A</span>
                </div>
            <?php endif; ?>
        </div>

        <div class="row mt-2">
            <h5 class="font-weight-bold ml-auto text-muted underline"><u>BIR Form 2303</u></h5>
        </div>
        <div class="row">
            
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Registered Name: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span><?php echo e($owner?->birForm?->registered_name ? $owner?->birForm?->registered_name : 'N/A'); ?></span>
            </div>

            
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Tax Identification Number: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span><?php echo e($owner?->birForm?->tin ? $owner?->birForm?->tin : 'N/A'); ?></span>
            </div>

            
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Registered Address: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span><?php echo e($owner?->birForm?->registered_address ? $owner?->birForm?->registered_address : 'N/A'); ?></span>
            </div>

            
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Classification: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <?php if($owner?->birForm?->classification): ?>
                    <?php if($owner?->birForm?->classification === 'Exempted'): ?>
                        <span>Exempted from Withholding Tax</span>
                    <?php else: ?>
                        <span><?php echo e($owner?->birForm?->classification); ?></span>
                    <?php endif; ?>
                <?php else: ?>
                    <span>N/A</span>
                <?php endif; ?>
            </div>

            
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Certificate of Registration: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <?php if($owner?->birForm?->certificate_of_registration): ?>
                    <a href="<?php echo e(asset("storage/{$owner?->birForm?->certificate_of_registration}")); ?>" target="_blank">
                        <u>View certificate</u>
                    </a>
                <?php else: ?>
                    <span>N/A</span>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div><?php /**PATH C:\Users\PC\Desktop\project\alphamed-emr\resources\views/users/owner/overview.blade.php ENDPATH**/ ?>