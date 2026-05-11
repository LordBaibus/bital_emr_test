<div class="modal fade" id="edit-laboratory-record-modal-<?php echo e($record->id); ?>" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">Edit Laboratory Record</h5>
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
                    <h5 class="font-weight-bold"><u>LABORATORY RECORD</u></h5>
                </div>
                
                <form id="edit-laboratory-record-form-<?php echo e($record->id); ?>" method="POST" action="<?php echo e(route('laboratory_records.update', $record)); ?>" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <div class="row g-2 mb-1">
                        <div class="col-6">
                            <div class="form-group row mb-1">
                                <label for="entry-date-<?php echo e($record->id); ?>" class="col-sm-12 col-form-label col-form-label-sm">
                                    <span class="text-danger">*</span> Date
                                </label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                    </div>
                                    <input type="text" id="entry-date-<?php echo e($record->id); ?>" name="entry_date" required 
                                        class="form-control <?php if($errors->has('update')): ?> <?php $__errorArgs = ['entry_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>" 
                                        placeholder="mm/dd/yyyy" value="<?php echo e($errors->has('update') ? old('entry_date') : $record->entry_date->format('m/d/Y')); ?>" 
                                        autocomplete="off">
                                </div>
                            </div>
                            <div class="form-group row mb-3">
                                <label for="result-<?php echo e($record->id); ?>" class="col-sm-12 col-form-label col-form-label-sm">Result</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="result-<?php echo e($record->id); ?>" name="result" 
                                        class="form-control <?php if($errors->has('update')): ?> <?php $__errorArgs = ['result'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>" 
                                        placeholder="Result" rows="3"><?php echo e($errors->has('update') ? old('result') : $record->result); ?></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="col">
                                <div style="outline: 1px solid black; height: 180px; width: 180px; margin: auto; margin-top: 10px;">
                                    <p style="text-align: center; font-weight: bold; margin: 0; border-bottom: 1px solid black;">Image Attachment</p>
                                    <span class="btn w-100 h-100 m-auto p-0" onclick="document.querySelector('#laboratory_image_<?php echo e($record->id); ?>').click()">
                                        <div class="d-flex justify-content-center align-items-center m-auto" style="height: 150px; width: 150px;">
                                            <i id="img-icon-<?php echo e($record->id); ?>" class="far fa-image fa-2x" style="display: none;"></i>
                                            <div id="img-container-<?php echo e($record->id); ?>" style="width: 150px; height: 150px; overflow: hidden;">
                                                <div id="img-preview-<?php echo e($record->id); ?>" style="position: relative;">
                                                    <?php if($record->laboratory_image): ?>
                                                        <?php $__currentLoopData = explode('(ending)', rtrim($record->laboratory_image, '(ending)')); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <img src="<?php echo e($image); ?>" width="150" height="125" style="border: 1px solid black; margin: 3px; transform: rotate(<?php echo e($record->image_rotation); ?>deg);">
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </span>
                                </div>
                            </div>
                            <div class="col">
                                <div style="width: 180px; margin: auto;">
                                    <input id="laboratory_image_<?php echo e($record->id); ?>" name="laboratory_image[]" type="file" style="display: none;" accept="image/*" multiple onchange="displayUpdateImage(this, <?php echo e($record->id); ?>)">
                                    <button type="button" onclick="document.querySelector('#laboratory_image_<?php echo e($record->id); ?>').click()" class="btn btn-sm btn-light w-100 d-block" style="border: 1px solid gray; border-radius: 0; margin-top: 5px;">
                                        Browse Photo...
                                    </button>
                                    <button type="button" onclick="showUpdateModal(<?php echo e($record->id); ?>)" class="btn btn-sm btn-light w-100 d-block" style="border: 1px solid gray; border-radius: 0; margin-top: 5px;">
                                        Take Photo...
                                    </button>
                                    <button type="button" onclick="clearUpdatePhotos(<?php echo e($record->id); ?>)" class="btn btn-sm btn-light w-100 d-block" style="border: 1px solid gray; border-radius: 0; margin-top: 5px;">
                                        Clear Photo...
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" id="imageRotation-<?php echo e($record->id); ?>" name="image_rotation" value="<?php echo e($record->image_rotation); ?>">
                    <input type="hidden" name="patient" value="<?php echo e($patient->id); ?>">
                </form>
            </div>
            <div class="modal-footer py-1">
                <button id="rotateButton" type="button" class="btn btn-secondary btn-sm" onclick="onRotateButtonClick(<?php echo e($record->id); ?>)"> <i class=" fa fa-rotate-right px-1"></i>
                    Rotate</button>
                <button onclick="sendUpdateLaboratoryRecord(<?php echo e($record->id); ?>)" class="btn btn-success btn-sm">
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

<div class="modal fade" id="capture-image-modal-<?php echo e($record->id); ?>" data-backdrop="static" keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-alphamed p-2 text-white align-items-center">
                <h5 class="modal-title">Take Photo</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="camera">
                    <video id="video-<?php echo e($record->id); ?>" style="width: 100%; height: auto;"></video>
                </div>
                
                <canvas id="canvas-<?php echo e($record->id); ?>" style="width: 100%; height: auto;" class="d-none"></canvas>
            </div>
            <div class="modal-footer py-1 justify-content-center">
                <button id="startbutton-<?php echo e($record->id); ?>" onclick="takeUpdatePicture(<?php echo e($record->id); ?>)" class="btn btn-primary btn-sm">Take Photo</button>
            </div>
        </div>
    </div>
</div>

<script>
    // Rotates the image for a specific record
    function rotateImage(recordId) {
        const imgPreview = document.getElementById(`img-preview-${recordId}`);
        const imageRotationInput = document.getElementById(`imageRotation-${recordId}`);

        if (imgPreview) {
            let currentRotation = parseInt(imageRotationInput.value) || 0;
            currentRotation = (currentRotation + 90) % 360; // Rotate by 90 degrees
            imgPreview.style.transform = `rotate(${currentRotation}deg)`; // Apply rotation
            imageRotationInput.value = currentRotation; // Update hidden input field
        }
    }

    // Function to be called when the 'Rotate' button is clicked
    function onRotateButtonClick(recordId) {
        rotateImage(recordId);
    }

    // Displays images from file input for a specific record
    function displayUpdateImage(input, recordId) {
        const imgContainer = document.getElementById(`img-container-${recordId}`);
        const imgPreview = document.getElementById(`img-preview-${recordId}`);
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
                        img.style.transform = `rotate(${document.getElementById(`imageRotation-${recordId}`).value}deg)`; // Apply current rotation
                        imgPreview.appendChild(img);
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
    }

    // Clears the images and resets rotation for a specific record
    function clearUpdatePhotos(recordId) {
        const imgContainer = document.getElementById(`img-container-${recordId}`);
        const imgPreview = document.getElementById(`img-preview-${recordId}`);
        imgPreview.innerHTML = ''; // Clear image previews
        imgContainer.style.display = 'none'; // Hide image container
        document.getElementById(`laboratory_image_${recordId}`).value = ''; // Clear file input
        document.getElementById(`imageRotation-${recordId}`).value = '0'; // Reset rotation value
    }

    // Submits the form for a specific record
    function sendUpdateLaboratoryRecord(recordId) {
        document.getElementById(`edit-laboratory-record-form-${recordId}`).submit(); // Submit the form
    }
</script>
<?php /**PATH C:\Users\PC\Desktop\project\bital_emr\resources\views/patients/laboratory-records/edit.blade.php ENDPATH**/ ?>