

<?php $__env->startSection('content'); ?>
<div class="content-header p-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="m-0 p-0 font-weight-bold"><i class="fas fa-microscope px-2"></i><?php echo e(__('Laboratory Records')); ?></h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item">
                        <a href="<?php echo e(route('dashboard')); ?>">
                            <?php echo e(__('Dashboard')); ?>

                        </a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="<?php echo e(route('patients.index')); ?>">
                            <?php echo e(__('Patients')); ?>

                        </a>
                    </li>
                    <li class="breadcrumb-item <?php echo e(str_contains(Request::path(), 'laboratory-records/view') ? 'active' : ''); ?>">
                        <?php echo e(__('Laboratory Records')); ?>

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
                    <div style=" max-height: 355px;   overflow-y:auto; overflow-x:none;">
                    <div class="card-header py-2">
                        <button class="btn btn-sm btn-dark" 
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', \App\Models\Patients\LaboratoryRecord::class)): ?> data-toggle="modal" data-target="#new-laboratory-record-modal" <?php else: ?> onclick="noAccess()" <?php endif; ?>>
                            <i class="fas fa-plus-circle mx-1"></i>
                            <?php echo e(__('Add New Record')); ?>

                        </button>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', \App\Models\Patients\LaboratoryRecord::class)): ?>
                        <?php echo $__env->make('patients.laboratory-records.create', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    <?php endif; ?>
               
                        <button class="btn btn-sm btn-dark" 
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('createtabulated', \App\Models\Patients\LaboratoryRecord::class)): ?> data-toggle="modal" data-target="#new-tabulated-record-modal" <?php else: ?> onclick="noAccess()" <?php endif; ?>>
                        <i class="fas fa-plus-circle mx-1"></i>
                        <?php echo e(__('Add New Tabulated Record')); ?>

                    </button>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('createtabulated', \App\Models\Patients\LaboratoryRecord::class)): ?>
                    <?php echo $__env->make('patients.laboratory-records.createtabulated', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <?php endif; ?>
                <a href="<?php echo e(session()->has('patient') ? route('patients.index') : route('laboratory_records.index')); ?>" class="btn btn-light rounded-circle py-1 float-right">
                    <i class="fas fa-times"></i>
                </a>
                       
                    </div>
                    <div class="card-body " >
                        <div class="row mb-4">
                            <div class="col-sm-12">
                                <span class="bg-alphamed text-white p-1 font-weight-bold" style="letter-spacing: 1px;">
                                    <span class="bg-dark p-1 text-uppercase">Patient:</span>
                                    <?php echo e($patient->full_name); ?>

                                    <span class="bg-dark p-1 text-uppercase">Age:</span>
                                    <?php echo e($patient->age); ?>

                                </span>
                            </div>
                        </div>
                        
                        <table id="recordList" class="table table-sm table-responsive-md table-responsive-sm table-striped table-bordered nowrap" >
                            <thead class="table-dark">
                                <tr>
                                    <th>Record Number</th>
                                    <th>Date</th>
                                    <th>Details</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody >
                                <?php $__currentLoopData = $laboratoryRecords; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td>
                                            <i class="fas fa-print mx-2"></i>
                                            <?php echo e($record->record_number); ?>

                                        </td>
                                        <td><?php echo e($record->entry_date->format('m/d/Y')); ?></td>
                                        <td style="width: 50%; word-wrap: break-word; overflow-wrap: break-word; white-space: normal;">
                                            <?php echo e($record->result); ?>

                                        </td>
                                        <td class="text-center">
                                            <button data-toggle="tooltip" data-placement="bottom" data-title="View Record" type="button" class="btn btn-primary btn-sm" 
                                            onclick="<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view', $record)): ?> viewLaboratoryRecordModal(<?php echo e($record->id); ?>) <?php else: ?> noAccess() <?php endif; ?>">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view', $record)): ?> <?php echo $__env->make('patients.laboratory-records.view', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?> <?php endif; ?>

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Edit Record" type="button" class="btn btn-success btn-sm" 
                                            onclick="<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $record)): ?> editLaboratoryRecordModal(<?php echo e($record->id); ?>) <?php else: ?> noAccess() <?php endif; ?>">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $record)): ?> <?php echo $__env->make('patients.laboratory-records.edit', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?> <?php endif; ?>

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Delete Record" type="button" class="btn btn-danger btn-sm" 
                                            onclick="<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete', $record)): ?> deleteLaboratoryRecordModal(<?php echo e($record->id); ?>) <?php else: ?> noAccess() <?php endif; ?>">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete', $record)): ?> <?php echo $__env->make('patients.laboratory-records.delete', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?> <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-outline card-alphamed">
       
                    <div class="card-body ">
                        <div class="line-container">
                            <span class="custom-line">Tabulated Laboratory Records</span>
                        </div>
                     
                
                        <div class="card-body " style="margin-top: -30px;" >
                            <table id="recordList" class="table table-sm table-responsive-md table-responsive-sm table-striped table-bordered nowrap" >
                              
                                <tbody >
                                    <?php $__currentLoopData = $tabulated; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td>
                                                <i class="fas fa-print mx-2"></i>
                                                <?php echo e($record->record_number); ?>

                                            </td>
                                            <td><?php echo e($record->created_at->format('m/d/Y')); ?></td>
                                            
                                            <td class="text-center">
                                                <button data-toggle="tooltip" data-placement="bottom" data-title="View Record" type="button" class="btn btn-primary btn-sm" 
                                                onclick="<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view', $record)): ?> viewRecordModaltabulated(<?php echo e($record->id); ?>) <?php else: ?> noAccess() <?php endif; ?>">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view', $record)): ?> <?php echo $__env->make('patients.tabulated-record.view', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?> <?php endif; ?>
    
                                                <button data-toggle="tooltip" data-placement="bottom" data-title="Edit Record" type="button" class="btn btn-success btn-sm" 
                                            onclick="<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $record)): ?> editRecordModaltabulated(<?php echo e($record->id); ?>) <?php else: ?> noAccess() <?php endif; ?>">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $record)): ?> <?php echo $__env->make('patients.laboratory-records.edittabulated', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?> <?php endif; ?>
    
                                                <button data-toggle="tooltip" data-placement="bottom" data-title="Delete Record" type="button" class="btn btn-danger btn-sm" 
                                                onclick="<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete', $record)): ?> deleteRecordModaltabulated(<?php echo e($record->id); ?>) <?php else: ?> noAccess() <?php endif; ?>">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete', $record)): ?> <?php echo $__env->make('patients.tabulated-record.delete', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?> <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                      
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<a id="billing-link" class="d-none" href="<?php echo e(route('billings.view', $patient)); ?>"></a>
<a id="prescription-link" class="d-none" href="<?php echo e(route('prescriptions.view', $patient)); ?>"></a>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>

<?php if($errors->has('store')): ?>
<script type="module">
    $(function() {
        $('#new-laboratory-record-modal').modal('show')

        Toast.fire({
            icon: "error",
            title: "Update all invalid inputs!"
        })
    })
</script>

<?php elseif($errors->has('update')): ?>
<script type="module">
    $(function() {
        const userId = <?php echo e($errors->first('update')); ?>

        $(`#edit-laboratory-record-modal-${userId}`).modal('show')
        
        Toast.fire({
            icon: "error",
            title: "Update all invalid inputs!"
        })
    })
</script>
<?php endif; ?>

<script type="module">
    $(function() {
        $('#recordList').DataTable({
            autoWidth: false,
            responsive: true,
            order: [],
            columnDefs: [{ orderable: false, targets: 3,}]
        })

        $('#entry-date').datepicker({
            changeYear: true,
            changeMonth: true,
        })
    })
</script>

<script type="module">
    $(function() {
        $('#tabulatedList').DataTable({
            autoWidth: false,
            responsive: true,
            order: [],
            lengthChange: false, // Hide the "Show entries" dropdown
            searching: false, // Disable the search functionality
            columnDefs: [{ orderable: true, targets: 3,}]
        })

        $('#entry-date').datepicker({
            changeYear: true,
            changeMonth: true,
        })
    })
</script>
 <script>
        // Rotates the image for a specific record
        function rotateImage(patientId) {
            const imgPreview = document.getElementById(`img-preview-${patientId}`);
            const imageRotationInput = document.getElementById(`imageRotation-${patientId}`);
    
            if (imgPreview) {
                let currentRotation = parseInt(imageRotationInput.value) || 0;
                currentRotation = (currentRotation - 90) % 360; // Rotate by 90 degrees
                imgPreview.style.transform = `rotate(${currentRotation}deg)`; // Apply rotation
                imageRotationInput.value = currentRotation; // Update hidden input field
            }
        }
    
        // Function to be called when the 'Rotate' button is clicked
        function onRotateButtonClick(patientId) {
            rotateImage(patientId);
        }
    
        // Displays images from file input for a specific record
        function displayUpdateImage(input, patientId) {
            const imgContainer = document.getElementById(`img-container-${patientId}`);
            const imgPreview = document.getElementById(`img-preview-${patientId}`);
              document.getElementById('imageRotation').value = '0'; 
            imgContainer.style.display = 'block'; // Show the image container
            imgPreview.innerHTML = ''; // Clear previous previews
    
            const files = input.files;
            if (files.length > 0) {
                Array.from(files).forEach(file => {
                    if (file.type.startsWith('image/')) {
                        const reader = new FileReader();
                        reader.onload = (event) => {
                            const img = document.createElement('img');
                            img.src = event.target.result;
                            img.style.width = '150px'; // Adjust width
                            img.style.height = '125px'; // Adjust height
                            img.style.border = '1px solid black';
                            img.style.margin = '3px';
                            img.style.transform = `rotate(${document.getElementById(`imageRotation-${patientId}`).value}deg)`; // Apply current rotation
                            imgPreview.appendChild(img);
                        };
                        reader.readAsDataURL(file);
                    }
                });
            }
        }
    
        // Clears the images and resets rotation for a specific record
        function clearUpdatePhotos(patientId) {
            const imgContainer = document.getElementById(`img-container-${patientId}`);
            const imgPreview = document.getElementById(`img-preview-${patientId}`);
            imgPreview.innerHTML = ''; // Clear image previews
            imgContainer.style.display = 'none'; // Hide image container
            document.getElementById(`laboratory_image_${patientId}`).value = ''; // Clear file input
            document.getElementById(`imageRotation-${patientId}`).value = '0'; // Reset rotation value
        }
    
        // Submits the form for a specific record
        function sendUpdateLaboratoryRecord(patientId) {
            document.getElementById(`edit-laboratory-record-form-${patientId}`).submit(); // Submit the form
        }
    </script>
<script>
function sendNewTabulatedRecord() {
        const newTabulatedRecordForm = $('#new-tabulated-record-form')

        newTabulatedRecordForm.validate({
            errorPlacement: $.noop
        })
        
        if(newTabulatedRecordForm.valid()) {
            newTabulatedRecordForm.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }
    function deleteRecordModaltabulated(recordId) {
        Swal.fire({
            title: 'Delete Record?',
            icon: 'warning',
            text: 'Are you sure you want to delete this tabulated record?',
            allowOutsideClick: false,
            showConfirmButton: true,
            confirmButtonText: 'Delete',
            confirmButtonColor: '#dc3545',
            showCancelButton: true,
            focusCancel: true,
        }).then(result => {
            if(result.isConfirmed) {
                $(`#delete-tabulated-record-form-${recordId}`).submit()
            }
        })
    }
    function sendNewLaboratoryRecord() {
        const newLaboratoryRecordForm = $('#new-laboratory-record-form')

        newLaboratoryRecordForm.validate({
            errorPlacement: $.noop
        })
        
        if(newLaboratoryRecordForm.valid()) {
            newLaboratoryRecordForm.submit()
            // console.log(newLaboratoryRecordForm);
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }

    function sendNewTabulated() {
        const newTabulatedForm = $('#new-tabulated-form')

        newTabulatedForm.validate({
            errorPlacement: $.noop
        })
        
        if(newTabulatedForm.valid()) {
            newTabulatedForm.submit()
           
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }
    function sendUpdateTabulatedRecord(recordId) {
        const updateTabulatedRecordForm  = $(`#edit-tabulated-record-form-${recordId}`)

        updateTabulatedRecordForm .validate({
            errorPlacement: $.noop
        })

        if(updateTabulatedRecordForm .valid()) {
            updateTabulatedRecordForm .submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }

    function viewRecordModaltabulated(recordId) {
        $(`#view-tabulated-record-modal-${recordId}`).modal('show')
    }

    function editRecordModaltabulated(recordId) {
        $(`#edit-tabulated-record-modal-${recordId}`).modal('show')
        $(`#tabulated-date-${recordId}`).datepicker({
            changeYear: true,
            changeMonth: true,
        })
        $(`#next-tabulated-${recordId}`).datepicker({
            changeYear: true,
            changeMonth: true,
        })

        $(`#diagnosis-select-${recordId}`).select2({
            dropdownParent: $(`#edit-tabulated-record-modal-${recordId}`),
            width: 250,
            placeholder: 'Add diagnosis',
            ajax: {
                url: "/get-icd-10-descriptions",
                dataType: 'json',
                delay: 250,
                processResults: function (data) {
                    return {
                        results: $.map(data, function (item) {
                            return {
                                text: item.description,
                                id: item.description
                            }
                        })
                    };
                },
                cache: true
            }
        })
    }


    function sendUpdateLaboratoryRecord(recordId) {
        const updateLaboratoryRecordModal = $(`#edit-laboratory-record-form-${recordId}`)

        updateLaboratoryRecordModal.validate({
            errorPlacement: $.noop
        })

        if(updateLaboratoryRecordModal.valid()) {
            updateLaboratoryRecordModal.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }

    function viewLaboratoryRecordModal(recordId) {
        $(`#view-laboratory-record-modal-${recordId}`).modal('show')
    }

    function editLaboratoryRecordModal(recordId) {
        let imageFile = document.querySelector(`#laboratory_image_${recordId}`)
        const imageUrl = document.querySelectorAll(`#img-preview-${recordId} img`)
        const dT = new DataTransfer()

        imageUrl.forEach((element, index) => {
            let file = dataURLtoFile(element.src, `updateLabeImage${index+1}`)
            dT.items.add(file)
        })

        imageFile.files = dT.files

        $(`#edit-laboratory-record-modal-${recordId}`).modal('show')

        $(`#edit-laboratory-record-modal-${recordId}`).on('shown.bs.modal', function() {
            document.querySelector(`#result-${recordId}`).focus()
            document.querySelector(`#edit-laboratory-record-modal-${recordId}`).addEventListener('paste', (event) => {
                document.querySelector(`#laboratory_image_${recordId}`).files = event.clipboardData.files
                document.querySelector(`#laboratory_image_${recordId}`).dispatchEvent(new Event('change'))
            })
        })
    }

    function dataURLtoFile(dataurl, filename) {
        let arr = dataurl.split(','),
            mime = arr[0].match(/:(.*?);/)[1],
            bstr = atob(arr[1]),
            n = bstr.length,
            u8arr = new Uint8Array(n);

        while (n--) {
            u8arr[n] = bstr.charCodeAt(n)
        }

        return new File([u8arr], filename, { type: mime });
    }

    function deleteLaboratoryRecordModal(recordId) {
        Swal.fire({
            title: 'Delete Record?',
            icon: 'warning',
            text: 'Are you sure you want to delete this laboratory record?',
            allowOutsideClick: false,
            showConfirmButton: true,
            confirmButtonText: 'Delete',
            confirmButtonColor: '#dc3545',
            showCancelButton: true,
            focusCancel: true,
        }).then(result => {
            if(result.isConfirmed) {
                $(`#delete-laboratory-record-form-${recordId}`).submit()
            }
        })
        
    }

    function displayImage(input) {
        if(input.files) {
            document.querySelector('#img-container').style.display = 'block'
            document.querySelector('#img-icon').style.display = 'none'

            while (document.querySelector('#img-preview').firstElementChild) {
                document.querySelector('#img-preview').removeChild(document.querySelector('#img-preview').firstElementChild)
            }

            Array.from(input.files).forEach(file => {
                const img = document.createElement('img')
                img.setAttribute('width', '150')
                img.setAttribute('height', '125')
                img.setAttribute('style', 'border: 1px solid black; margin: 3px;')
                img.src = URL.createObjectURL(file)
                document.querySelector('#img-preview').appendChild(img)
            })
        }
    }

    function displayUpdateImage(input, recordId) {
        if(input.files) {
            document.querySelector(`#img-container-${recordId}`).style.display = 'block'
            document.querySelector(`#img-icon-${recordId}`).style.display = 'none'

            while (document.querySelector(`#img-preview-${recordId}`).firstElementChild) {
                document.querySelector(`#img-preview-${recordId}`).removeChild(document.querySelector(`#img-preview-${recordId}`).firstElementChild)
            }

            Array.from(input.files).forEach(file => {
                const img = document.createElement('img')
                img.setAttribute('width', '150')
                img.setAttribute('height', '125')
                img.setAttribute('style', 'border: 1px solid black; margin: 3px;')
                img.src = URL.createObjectURL(file)
                document.querySelector(`#img-preview-${recordId}`).appendChild(img)
            })
        }
    }

    function clearPhotos() {
        document.querySelector('#img-container').style.display = 'none'
        document.querySelector('#img-icon').style.display = 'block'
        document.querySelector('#laboratory_image').value = ''

        while (document.querySelector('#img-preview').firstElementChild) {
            document.querySelector('#img-preview').removeChild(document.querySelector('#img-preview').firstElementChild)
        }
    }

    function clearUpdatePhotos(recordId) {
        document.querySelector(`#img-container-${recordId}`).style.display = 'none'
        document.querySelector(`#img-icon-${recordId}`).style.display = 'block'
        document.querySelector(`#laboratory_image_${recordId}`).value = ''

        while (document.querySelector(`#img-preview-${recordId}`).firstElementChild) {
            document.querySelector(`#img-preview-${recordId}`).removeChild(document.querySelector(`#img-preview-${recordId}`).firstElementChild)
        }
    }
</script>


<script>

    const width = 900
    let height = 0

    let streaming = false

    let video = null
    let canvas = null

    function showModal() {
        
        $('#capture-image-modal').modal('show')

        video = document.querySelector('#video')
        canvas = document.querySelector('#canvas')

        navigator.mediaDevices.getUserMedia({
            video: true,
            audio: false,
        }).then((stream) => {
            video.srcObject = stream
            video.play()
        }).catch((err) => {
            console.log(`An error occured: ${err}`)
        })

        video.addEventListener('canplay', (event) => {
            if(!streaming) {
                height = video.videoHeight / (video.videoWidth / width)

                if(isNaN(height)) {
                    height = width / (4 / 3)
                }

                video.setAttribute('width', width)
                video.setAttribute('height', height)
                canvas.setAttribute('width', width)
                canvas.setAttribute('height', height)
                streaming = true
            }
        }, false)
    }

    function takePicture() {
        let image = document.querySelector('#laboratory_image')
        let count = image.files.length
        const context = canvas.getContext('2d')
        canvas.width = width
        canvas.height = height
        context.drawImage(video, 0, 0, width, height)

        canvas.toBlob((blob) => {
            let file = new File([blob], `newLabImage${count+1}.png`, {type: 'image/png'})
            appendPhoto(file)
        })

        $('#capture-image-modal').modal('hide')
    }

    function appendPhoto(file) {
        const data = new DataTransfer()
        const images = document.querySelector('#laboratory_image')

        Array.from(images.files).forEach((file) => {
            data.items.add(file)
        })

        data.items.add(file)

        images.files = data.files
        images.dispatchEvent(new Event('change'))
    }

    $('#capture-image-modal').on('hidden.bs.modal', function() {
        video.srcObject.getTracks().forEach((track) => {
            track.stop()
            streaming = false
        })
    })
</script>

<script>

    $('#new-laboratory-record-modal').on('shown.bs.modal', function() {
        document.querySelector('#result').focus()
        document.querySelector('#new-laboratory-record-modal').addEventListener('paste', (event) => {
            imgInput.files = event.clipboardData.files
            imgInput.dispatchEvent(new Event('change'))
        })
    })

</script>

<script>
    const updateWidth = 900
    let updateHeight = 0

    let updateStreaming = false

    let updateVideo = null
    let updateCanvas = null

    function showUpdateModal(recordId) {
        $(`#capture-image-modal-${recordId}`).modal('show')

        updateVideo = document.querySelector(`#video-${recordId}`)
        updateCanvas = document.querySelector(`#canvas-${recordId}`)

        navigator.mediaDevices.getUserMedia({
            video: true,
            audio: false
        }).then(function(stream) {
            updateVideo.srcObject = stream
            updateVideo.play()
        }).catch(function(err){
            console.log('An error occured: ' + `${err}`)
        })

        updateVideo.addEventListener('canplay', (event) => {
            if (!updateStreaming) {
                updateHeight = updateVideo.videoHeight / (updateVideo.videoWidth / updateWidth)

                if (isNaN(updateHeight)) {
                    updateHeight = updateWidth / (4 / 3)
                }

                updateVideo.setAttribute("width", updateWidth)
                updateVideo.setAttribute("height", updateHeight)
                updateCanvas.setAttribute("width", updateWidth)
                updateCanvas.setAttribute("height", updateHeight)
                updateStreaming = true;
            }
        }, false )
    }

    function takeUpdatePicture(recordId) {
        let image = document.querySelector(`#laboratory_image_${recordId}`)
        let count = image.files.length
        let context = updateCanvas.getContext('2d');
        updateCanvas.width = updateWidth;
        updateCanvas.height = updateHeight;
        context.drawImage(updateVideo, 0, 0, updateWidth, updateHeight);

        updateCanvas.toBlob((blob) => {
            let file = new File([blob], `updateLabeImage${count+1}.png`, {type: 'image/png'})
            appendUpdatePhoto(file, recordId)
        })

        closeEditModal(recordId)
    }

    function appendUpdatePhoto(file, recordId) {
        const data = new DataTransfer()
        const images = document.querySelector(`#laboratory_image_${recordId}`)

        Array.from(images.files).forEach((file) => {
            data.items.add(file)
        })

        data.items.add(file)

        images.files = data.files
        images.dispatchEvent(new Event('change'))
    }

    function closeEditModal(recordId) {
        $(`#capture-image-modal-${recordId}`).modal('hide')
        document.querySelector(`#video-${recordId}`).srcObject.getTracks().forEach((track) => {
            track.stop()
        })
    }
</script>
<style>
    .line-container {
         /* Center the text and line container */
        margin: 10px 0;    /* Vertical spacing around the line */
        position: relative; /* Position context for the line */
    }
    
    .custom-line {
        display: inline-block; /* Treat the line as an inline-block to allow text centering */
        position: relative;    /* Position context for the text overlay */
        background-color: #212529; /* Line color */
        color: white;     
        width: 100%;
        padding: 10px 10px 10px 0;
        font-weight: bold;      /* Text color */
        padding: 10px;        /* Padding to increase the area of the line */
        margin: 0;            /* Remove default margin */
    }
    
    .custom-line::before {
        content: '';           /* Create an empty pseudo-element */
        display: block;        /* Make the pseudo-element a block-level element */
        height: 2px;           /* Line thickness */
        background-color: #212529; /* Line color */
        width: 100%;           /* Full width of the container */
        position: absolute;    /* Position relative to the .custom-line */
        top: 50%;              /* Center the line vertically */
        left: 0;               /* Align with the left edge */
        z-index: -1;           /* Place the line behind the text */
    }
    .button-grid {
        display: grid;               /* Use grid layout */
        grid-template-columns: repeat(2, 1fr); /* Create a 2-column layout */
        gap: 10px;                   /* Spacing between buttons */
        justify-content: center;     /* Center the grid within its container */
        margin: 20px;                /* Margin around the grid container */
    }
    
    .custom-button {
        background-color: #295F98; /* Background color */
        color: white;              /* Text color */
        padding: 10px 20px;        /* Padding inside the button */
        text-decoration: none;     /* Remove underline from links */
        border-radius: 5px;        /* Rounded corners */
        font-size: 14px;           /* Font size */
        text-align: center;        /* Center text horizontally */
        display: block;            /* Make button a block-level element */
        border: 1px solid #295F98; /* Border matching the background color */
        transition: background-color 0.3s; /* Smooth transition for hover effect */
    }
    
    .custom-button:hover {
        background-color: #ffffff; /* Darker background color on hover */
    }
    </style>
<?php if(session('status') === 'saved'): ?>
<script type="module">
    Swal.fire({
       title: 'Billing ,Laboratory or Prescription',
       text: 'Shall we bill the patient now or Go to Laboratory or Prescriptions ?',
        icon: 'question',
        showConfirmButton: false, // Hide default confirm button
        allowOutsideClick: false,
        focusCancel: false,
        footer: `
            <div style="display: flex; justify-content: space-between; flex-wrap: wrap;">

  <a href="<?php echo e(session()->has('patient') ? route('billings.view', session('patient')) : route('billings.index')); ?>"
                   id="billing-button"
                   class="custom-button"
                   style="background-color: #28a745; color: white; margin: 5px;padding: 10px 20px; text-decoration: none; border-radius: 5px; font-size: 14px; text-align: center;">
                   Billing
                </a>
                  <a href="<?php echo e(session()->has('patient') ? route('prescriptions.view', session('patient')) : route('prescriptions.index')); ?>"
                   id="billing-button"
                   class="custom-button"
                   style="background-color: #007bff; color: white; margin: 5px;padding: 10px 20px; text-decoration: none; border-radius: 5px; font-size: 14px; text-align: center;">
                  Prescription
                </a>
        
                    <a href="<?php echo e(session()->has('patient') ? route('laboratory_requests.view', session('patient')) : route('laboratory_requests.index')); ?>"
                   id="billing-button"
                   class="custom-button"
                   style="background-color: 295F98; color: white; margin: 5px;padding: 10px 8px; text-decoration: none; border-radius: 5px; font-size: 14px; text-align: center;">
               Lab Request
                </a>

                 <button onclick="$('#laboratory-image-<?php echo e($laboratoryrecord->id); ?>').print()" 
                       class="btn btn-secondary">
                    <i class="fas fa-print px-1"></i>
                    Print
                 </button>

                  <a href=""
                   id="close-button"
                   class="custom-button"
                   style="background-color: #EE4E4E; color: white; margin: 5px; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-size: 14px; text-align: center;">
                   Close
                </a>
            </div>
        `,
    }).then(() => {
        // Optionally handle any additional logic after the Swal dialog
        setTimeout(() => {
            const footer = document.querySelector('#swal2-footer');
            if (footer) {
                footer.addEventListener('click', (event) => {
                    const target = event.target;
                    if (target.id === 'close-button') {
                        // Redirect to the specified route
                    
                    }
                    // Optionally handle other button clicks if needed
                });
            }
        }, 100); // Ensure SweetAlert2 is fully rendered
    });
</script>
<?php elseif(session('status') === 'save'): ?>
<script type="module">
    Swal.fire({
       title: 'Billing ,Laboratory or Prescription', 
       text: 'Shall we bill the patient now or Go to Laboratory or Prescriptions ?',
        icon: 'question',
        showConfirmButton: false, // Hide default confirm button
        allowOutsideClick: false,
        focusCancel: false,
        footer: `
            <div style="display: flex; justify-content: space-between; flex-wrap: wrap;">

  <a href="<?php echo e(session()->has('patient') ? route('billings.view', session('patient')) : route('billings.index')); ?>"
                   id="billing-button"
                   class="custom-button"
                   style="background-color: #28a745; color: white; margin: 5px;padding: 10px 20px; text-decoration: none; border-radius: 5px; font-size: 14px; text-align: center;">
                   Billing
                </a>
                  <a href="<?php echo e(session()->has('patient') ? route('prescriptions.view', session('patient')) : route('prescriptions.index')); ?>"
                   id="billing-button"
                   class="custom-button"
                   style="background-color: #007bff; color: white; margin: 5px;padding: 10px 20px; text-decoration: none; border-radius: 5px; font-size: 14px; text-align: center;">
                  Prescription
                </a>
        
                    <a href="<?php echo e(session()->has('patient') ? route('laboratory_requests.view', session('patient')) : route('laboratory_requests.index')); ?>"
                   id="billing-button"
                   class="custom-button"
                   style="background-color: 295F98; color: white; margin: 5px;padding: 10px 8px; text-decoration: none; border-radius: 5px; font-size: 14px; text-align: center;">
               Lab Request
                </a>

              
    <button onclick="$('#tabulated-record-document-<?php echo e($tabulatedrecord->id); ?>').print()" class="btn btn-secondary">
        <i class="fas fa-print px-1"></i>
        Print
    </button>


                  <a href=""
                   id="close-button"
                   class="custom-button"
                   style="background-color: #EE4E4E; color: white; margin: 5px; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-size: 14px; text-align: center;">
                   Close
                </a>
            </div>
        `,
    }).then(() => {
        // Optionally handle any additional logic after the Swal dialog
        setTimeout(() => {
            const footer = document.querySelector('#swal2-footer');
            if (footer) {
                footer.addEventListener('click', (event) => {
                    const target = event.target;
                    if (target.id === 'close-button') {
                        // Redirect to the specified route
                    
                    }
                    // Optionally handle other button clicks if needed
                });
            }
        }, 100); // Ensure SweetAlert2 is fully rendered
    });
</script>

<?php elseif(session('status') === 'updated'): ?>
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Laboratory record has been updated!'
        })
    })
</script>
<?php elseif(session('status') === 'deleted'): ?>
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Laboratory record has been deleted!'
        })
    })
</script>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\PC\Desktop\project\bital_emr\resources\views/patients/laboratory-records/show.blade.php ENDPATH**/ ?>