
    
<?php $__env->startSection('content'); ?>
<div class="content-header p-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="m-0 p-0 font-weight-bold"><i class="fas fa-user-md px-2"></i><?php echo e(__('Owner\'s Profile')); ?></h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item">
                        <a href="<?php echo e(route('dashboard')); ?>">
                            <?php echo e(__('Dashboard')); ?>

                        </a>
                    </li>
                    <li class="breadcrumb-item">
                        <?php echo e(__('Users')); ?>

                    </li>
                    <li class="breadcrumb-item <?php echo e(str_contains(Request::path(), 'users/profile') ? 'active' : ''); ?>">
                        <?php echo e(__('Owner\'s Profile')); ?>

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
                <div class="card card-outline card-alphamed">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-5 col-sm-3">
                                <div class="nav flex-column nav-tabs h-100" id="vert-tabs-tab" role="tablist" aria-orientation="vertical">
                                    <a class="nav-link text-dark <?php echo e(session('status') ? '' : 'active'); ?>" id="vert-tabs-overview-tab" data-toggle="pill" 
                                    href="#vert-tabs-overview" role="tab" aria-controls="vert-tabs-overview" aria-selected="false">
                                        <b>Overview</b>
                                    </a>
                                    <a class="nav-link text-dark <?php echo e(session('status') === 'details saved' ? 'active' : ''); ?>" id="vert-tabs-edit-details-tab" data-toggle="pill" 
                                    href="#vert-tabs-edit-details" role="tab" aria-controls="vert-tabs-edit-details" aria-selected="false">
                                        <b>Edit Details</b>
                                    </a>
                                    <a class="nav-link text-dark <?php echo e((session('status') === 'bir saved' or session('status') === 'no details') ? 'active' : ''); ?>" id="vert-tabs-bir-form-tab" data-toggle="pill" 
                                    href="#vert-tabs-bir-form" role="tab" aria-controls="vert-tabs-bir-form" aria-selected="false">
                                        <b>BIR Form 2303</b>
                                    </a>
                                    <a class="nav-link text-dark" id="vert-tabs-social-media-tab" data-toggle="pill" 
                                    href="#vert-tabs-social-media" role="tab" aria-controls="vert-tabs-social-media" aria-selected="true">
                                        <b>Social Media</b>
                                    </a>
                                </div>
                            </div>
                            <div class="col-7 col-sm-9">
                                <div class="tab-content" id="vert-tabs-tabContent">
                                    <div class="tab-pane text-left fade <?php echo e(session('status') ? '' : 'active show'); ?>" id="vert-tabs-overview" role="tabpanel" aria-labelledby="vert-tabs-overview-tab">
                                        <?php echo $__env->make('users.owner.overview', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                    </div>
                                    <div class="tab-pane text-left fade <?php echo e(session('status') === 'details saved' ? 'active show' : ''); ?>" id="vert-tabs-edit-details" role="tabpanel" aria-labelledby="vert-tabs-edit-details-tab">
                                        <?php echo $__env->make('users.owner.edit-details', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                    </div>
                                    <div class="tab-pane text-left fade <?php echo e((session('status') === 'bir saved' or session('status') === 'no details') ? 'active show' : ''); ?>" id="vert-tabs-bir-form" role="tabpanel" aria-labelledby="vert-tabs-bir-form-tab">
                                        <?php echo $__env->make('users.owner.bir-form', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                    </div>
                                    <div class="tab-pane text-left fade" id="vert-tabs-social-media" role="tabpanel" aria-labelledby="vert-tabs-social-media-tab">
                                        <div class="container-fluid">
                                            <div class="row">
                                                <h3>Social Media</h3>

                                                <div class="container-fluid border-dark border-bottom" style="max-height: 520px; overflow-y: auto;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script type="module">
    $(function() {
        bsCustomFileInput.init()

        $( [
            '#date_of_birth', 
            '#date_of_issuance', 
            '#date_of_validity',
            '#philhealth_date_of_issuance',
            '#philhealth_date_of_validity',
            '#ptr_date_of_issuance',
            '#ptr_date_of_validity',
            '#s2_date_of_issuance',
            '#s2_date_of_validity'
        ].toString() ).datepicker({
            changeYear: true,
            changeMonth: true,
        })
        
    })
</script>

<style>
    .fc .fc-daygrid-day.fc-day-today {
    background-color: #e7d2cc;
}

.form-control:focus:not(#login-form .form-control) {
    outline: 3px solid #80bdff;
}

.billing-catalog.active {
    background-color: #343a40 !important;
}

.billing-catalog:hover {
    color: white !important;
    background-color: #343a40 !important;
}

.nav-tabs .nav-item.show .nav-link, .nav-tabs .nav-link.active {
    color: white !important;
    background-color: #28a745 !important;
}

.nav-tabs.flex-column {
    box-shadow: 4px 0 0 #28a745;;
}

.fc-header-toolbar {
    display: none !important;
}

.card-out-patient, .card-collection {
    border: 2px solid #28a745;;
}

.card-in-patient {
    border: 2px solid rgba(0, 0, 0, 0.52);
}
    </style>
<script>

    function saveDetailsForm() {
        let clinicData = []
        let scheduleData = []
        let roomNumberData = []

        const clinicFields = document.querySelectorAll('#clinic-col input')
        const scheduleFields = document.querySelectorAll('#schedule-col input')
        const roomNumberFields = document.querySelectorAll('#room-number-col input')
        // const logoFields = document.querySelectorAll('#logo-col input')

        const clinicInput = document.querySelector('#clinic-input')
        const scheduleInput = document.querySelector('#schedule-input')
        const roomNumberInput = document.querySelector('#room-number-input')
        // const logoInput = document.querySelector('#logo-input')

        const dt = new DataTransfer()

        clinicFields.forEach((element, index) => {
            clinicData.push(element.value)
            scheduleData.push(scheduleFields[index].value)
            roomNumberData.push(roomNumberFields[index].value)
            // const [file] = logoFields[index].files 
            // if (file) {
            //     dt.items.add(file)
            // }
        })

        // logoInput.files = dt.files

        clinicInput.value = JSON.stringify(clinicData)
        scheduleInput.value = JSON.stringify(scheduleData)
        roomNumberInput.value = JSON.stringify(roomNumberData)

        let inPatientClinicData = []

        const inPatientClinicFields = document.querySelectorAll('#in-patient-clinic-col input')
        const inPatientClinicInput = document.querySelector('#in-patient-clinic-input')

        inPatientClinicFields.forEach(element => {
            if(element.value !== '') {
                inPatientClinicData.push(element.value)
            }
        })

        inPatientClinicInput.value = JSON.stringify(inPatientClinicData)

        let hmoListData = []

        const hmoListFields = document.querySelectorAll('#hmo-list-row input')
        const hmoListInput = document.querySelector('#hmo-list-input')

        hmoListFields.forEach(element => {
            if(element.value !== '') {
                hmoListData.push(element.value)
            }
        })

        hmoListInput.value = JSON.stringify(hmoListData)

        document.querySelector('#personal-information-form').submit()
    }

    function insertAfter(referenceNode, newNode) {
        referenceNode.parentNode.insertBefore(newNode, referenceNode.nextSibling)
    }

    function addClinicField() {
        const clinicLastChild = document.querySelector('#clinic-col').lastElementChild
        const clinicId = clinicLastChild.id.match(/\d+/g)
        const clinicElement = document.createElement('input')
        clinicElement.setAttribute('type', 'text')
        clinicElement.id = 'clinic' + (parseInt(clinicId) + 1)
        clinicElement.setAttribute('class', 'form-control mb-1')
        clinicElement.setAttribute('required', '')
        clinicElement.setAttribute('placeholder', 'Clinic')

        const scheduleLastChild = document.querySelector('#schedule-col').lastElementChild
        const scheduleElement = document.createElement('input')
        scheduleElement.setAttribute('type', 'text')
        scheduleElement.id = 'schedule' + (parseInt(clinicId) + 1)
        scheduleElement.setAttribute('class', 'form-control mb-1')
        scheduleElement.setAttribute('required', '')
        scheduleElement.setAttribute('placeholder', 'Schedule')

        const roomNumberLastChild = document.querySelector('#room-number-col').lastElementChild
        const roomNumberElement = document.createElement('input')
        roomNumberElement.setAttribute('type', 'text')
        roomNumberElement.id = 'room_number' + (parseInt(clinicId) + 1)
        roomNumberElement.setAttribute('class', 'form-control mb-1')
        roomNumberElement.setAttribute('required', '')
        roomNumberElement.setAttribute('placeholder', 'Room Number')

        // const logoLastChild = document.querySelector('#logo-col').lastElementChild
        // const logoElement = document.createElement('input')
        // logoElement.setAttribute('type', 'file')
        // logoElement.id = 'logo' + (parseInt(clinicId) + 1)
        // logoElement.setAttribute('class', 'form-control mb-1')
        // logoElement.setAttribute('required', '')

        // const logoLabel = document.createElement('label')
        // logoLabel.setAttribute('class', 'custom-file-label')
        // logoLabel.setAttribute('for', logoElement.id)
        // logoLabel.innerText = 'Logo'
        
        // const logoDiv = document.createElement('div')
        // logoDiv.setAttribute('class', 'custom-file mb-1')

        // logoDiv.appendChild(logoElement)
        // logoDiv.appendChild(logoLabel)

        if(parseInt(clinicId) < 5) {
            insertAfter(clinicLastChild, clinicElement)
            insertAfter(scheduleLastChild, scheduleElement)
            insertAfter(roomNumberLastChild, roomNumberElement)
            // insertAfter(logoLastChild, logoElement)
        }
    }

    function addInPatientClinic() {
        const clinicLastChild = document.querySelector('#in-patient-input-col').lastElementChild
        const clinicId = clinicLastChild.lastElementChild.id.match(/\d+/g)
        const clinicElement = document.createElement('input')
        clinicElement.setAttribute('type', 'text')
        clinicElement.id = 'in_patient_clinic' + (parseInt(clinicId) + 1)
        clinicElement.setAttribute('class', 'form-control mb-1')
        clinicElement.setAttribute('required', '')
        clinicElement.setAttribute('placeholder', 'In-Patient Clinic')
        
        const clinicDiv = document.createElement('div')
        clinicDiv.setAttribute('class', 'col-lg-3 col-md-6 col-sm-12')
        clinicDiv.appendChild(clinicElement)

        insertAfter(clinicLastChild, clinicDiv)
    }

    function addListOfHmo() {
        const listLastChild = document.querySelector('#hmo-list-row').lastElementChild
        const listId = listLastChild.lastElementChild.id.match(/\d+/g)
        const listElement = document.createElement('div')
        listElement.setAttribute('class', 'col-lg-4 col-sm-12')
        const inputElement = document.createElement('input')
        inputElement.setAttribute('type', 'text')
        inputElement.id = 'hmo_list' + (parseInt(listId) + 1)
        inputElement.setAttribute('class', 'form-control mb-1')
        inputElement.setAttribute('placeholder', 'List of HMO Accreditation')
        listElement.appendChild(inputElement)

        insertAfter(listLastChild, listElement)

    }

    function editButton(form) {
        if(form == 'personal-information') {
            const personalInformationBtn = document.querySelector('#personal-information-edit-btn')
            document.querySelector('#details-save-button').toggleAttribute('disabled')
            document.querySelector('#personal-information-fieldset').toggleAttribute('disabled')
            document.querySelector('#first_name').focus()

            if(personalInformationBtn.innerText === 'Edit') {
                personalInformationBtn.parentNode.classList.remove('btn-dark')
                personalInformationBtn.parentNode.classList.add('btn-danger')
                personalInformationBtn.parentNode.firstElementChild.classList.remove('fa-edit')
                personalInformationBtn.parentNode.firstElementChild.classList.add('fa-times')
                personalInformationBtn.innerText = 'Cancel'
            } else {
                personalInformationBtn.parentNode.classList.remove('btn-danger')
                personalInformationBtn.parentNode.classList.add('btn-dark')
                personalInformationBtn.parentNode.firstElementChild.classList.add('fa-edit')
                personalInformationBtn.parentNode.firstElementChild.classList.remove('fa-times')
                personalInformationBtn.innerText = 'Edit'
            }
        } else if(form == 'bir-form') {
            const birBtn = document.querySelector('#bir-edit-btn')
            document.querySelector('#bir-form-fieldset').toggleAttribute('disabled')
            document.querySelector('#bir-save-button').toggleAttribute('disabled')
            document.querySelector('#registered_name').focus()

            if(birBtn.innerText === 'Edit') {
                birBtn.parentNode.classList.remove('btn-dark')
                birBtn.parentNode.classList.add('btn-danger')
                birBtn.parentNode.firstElementChild.classList.remove('fa-edit')
                birBtn.parentNode.firstElementChild.classList.add('fa-times')
                birBtn.innerText = 'Cancel'
            } else {
                birBtn.parentNode.classList.remove('btn-danger')
                birBtn.parentNode.classList.add('btn-dark')
                birBtn.parentNode.firstElementChild.classList.add('fa-edit')
                birBtn.parentNode.firstElementChild.classList.remove('fa-times')
                birBtn.innerText = 'Edit'
            }
        }
    }
</script>

<?php if(session('status') === 'details saved'): ?>
<script type="module">
    Toast.fire({
        icon: 'success',
        text: 'Personal information details saved!'
    })
</script>
<?php elseif(session('status') === 'bir saved'): ?>
<script type="module">
    Toast.fire({
        icon: 'success',
        text: 'BIR registration saved!'
    })
</script>
<?php elseif(session('status') === 'no details'): ?>
<script type="module">
    Toast.fire({
        icon: 'error',
        text: 'No personal information details yet!'
    })
</script>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\PC\Desktop\project\alphamed-emr\resources\views/users/owner/index.blade.php ENDPATH**/ ?>