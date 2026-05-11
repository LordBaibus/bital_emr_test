<?php if(str_contains(Request::path(), 'patients')): ?>
<?php if(session()->has('patient')): ?>
<li class="nav-items" data-toggle="tooltip" >
    <a   style="font-size: 13px; " href="<?php echo e(session()->has('patient') ? route('visiting_records.view', session('patient')) : route('visiting_records.index')); ?>" class="nav-link ">
    Visiting Record
    </a>
</li>

<li class="nav-items" data-toggle="tooltip" >
    <a  style="font-size: 13px; "href="<?php echo e(session()->has('patient') ? route('laboratory_records.view', session('patient')) : route('laboratory_records.index')); ?>" class="nav-link ">
    Laboratory Record
    </a>
</li>

<li class="nav-items" data-toggle="tooltip" >
    <a    style="font-size: 13px;"href="<?php echo e(session()->has('patient') ? route('prescriptions.view', session('patient')) : route('prescriptions.index')); ?>" class="nav-link ">
    Prescription
    </a>
</li>

<li class="nav-items" data-toggle="tooltip">
    <a   style="font-size: 13px;" href="<?php echo e(session()->has('patient') ? route('laboratory_requests.view', session('patient')) : route('laboratory_requests.index')); ?>" class="nav-link ">
       Laboratory Request
    </a>
</li>

<li class="nav-items dropdown" data-toggle="tooltip" data-placement="auto" >
    <a   style="font-size: 13px;" class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" aria-expanded="false">
     Medical Forms
    </a>

    <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
        <a   class="dropdown-item" href="<?php echo e(session()->has('patient') ? route('out_patients.view', session('patient')) : route('out_patients.index')); ?>">

            Medical Certificate (Out-Patient)
        </a>
        <a class="dropdown-item" href="<?php echo e(session()->has('patient') ? route('in_patients.view', session('patient')) : route('in_patients.index')); ?>">

            Medical Certificate (In-Patient)
        </a>
        <a class="dropdown-item" href="<?php echo e(session()->has('patient') ? route('referral_forms.view', session('patient')) : route('referral_forms.index')); ?>">

            Referral Forms
        </a>
        <a class="dropdown-item" href="<?php echo e(session()->has('patient') ? route('admitting_orders.view', session('patient')) : route('admitting_orders.index')); ?>">
           
            Admitting Orders
        </a>
        <a class="dropdown-item" href="<?php echo e(session()->has('patient') ? route('procedure_forms.view', session('patient')) : route('procedure_forms.index')); ?>">
  
            Procedure Form
        </a>
        <a class="dropdown-item" href="<?php echo e(session()->has('patient') ? route('operative_techniques.view', session('patient')) : route('operative_techniques.index')); ?>">
         
            Operative Technique
        </a>
        <a class="dropdown-item" href="<?php echo e(session()->has('patient') ? route('medical_clearances.view', session('patient')) : route('medical_clearances.index')); ?>">

            Medical Clearance
        </a>
        <a class="dropdown-item" href="<?php echo e(session()->has('patient') ? route('clinical_abstracts.view', session('patient')) : route('clinical_abstracts.index')); ?>">

            Clinical Abstract
        </a>
    </ul>
</li>

<li class="nav-items" data-toggle="tooltip">
    <a   style="font-size: 13px;" href="<?php echo e(session()->has('patient') ? route('billings.view', session('patient')) : route('billings.index')); ?>" class="nav-link ">
        Billing
    </a>
</li>


<li class="nav-items dropdown" data-toggle="tooltip" data-placement="auto" >
    <a style="font-size: 13px;" class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" aria-expanded="false">
      Appointments
    </a>

    <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
        <a class="dropdown-item" href="<?php echo e(route('appointments.out_patients')); ?>">
           
            Out-Patient Appointments
        </a>
        <a class="dropdown-item" href="<?php echo e(route('appointments.in_patients')); ?>">
    
            In-Patient Appointments
        </a>
        <a class="dropdown-item" href="<?php echo e(session()->has('patient') ? route('appointments.view', session('patient')) : route('appointments.index')); ?>">
         
            Patient Appointments
        </a>
    </ul>
    
</li>
      <?php endif; ?>
        <?php endif; ?>



<?php /**PATH C:\Users\PC\Desktop\project\alphamed-emr\resources\views/layouts/top-navigation.blade.php ENDPATH**/ ?>