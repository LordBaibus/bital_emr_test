<div class="modal fade" id="new-laboratory-record-modal" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">New Laboratory Record</h5>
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
                
               <form id="new-laboratory-record-form" method="POST" action="<?php echo e(route('laboratory_records.save')); ?>" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    <div class="row g-2 mb-1">
        <div class="col-6">
            <div class="form-group row mb-1">
                <label for="entry-date" class="col-sm-12 col-form-label col-form-label-sm">
                    <span class="text-danger">*</span> Date
                </label>
                <div class="col-sm-12 input-group input-group-sm">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                    </div>
                    <input type="text" id="entry-date" name="entry_date" required 
                        class="form-control <?php $__errorArgs = ['entry_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                        placeholder="mm/dd/yyyy" value="<?php echo e(old('entry_date', Carbon\Carbon::now()->format('m/d/Y'))); ?>" 
                        autocomplete="off">
                </div>
            </div>
            <div class="form-group row mb-3">
                <label for="result" class="col-sm-12 col-form-label col-form-label-sm">Result</label>
                <div class="col-sm-12 input-group input-group-sm">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                    </div>
                    <textarea id="result" name="result" 
                        class="form-control <?php $__errorArgs = ['result'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                        placeholder="Result" rows="3"><?php echo e(old('result', '')); ?></textarea>
                </div>
            </div>
        </div>
        <div class="col-6">
            <div class="col">
                <div style="outline: 1px solid black; height: 180px; width: 180px; margin: auto; margin-top: 10px;">
                    <p style="text-align: center; font-weight: bold; margin: 0; border-bottom: 1px solid black;">Image Attachment</p>
                    <span class="btn w-100 h-100 m-auto p-0" onclick="document.querySelector('#laboratory_image_<?php echo e($patient->id); ?>').click()">
                        <div class="d-flex justify-content-center align-items-center m-auto" style="height: 150px; width: 150px;">
                            <i id="img-icon-<?php echo e($patient->id); ?>" class="far fa-image fa-2x"></i>
                            <div style="width: 150px; height: 150px; overflow-x: auto; display: none;" id="img-container-<?php echo e($patient->id); ?>">
                                <div id="img-preview-<?php echo e($patient->id); ?>" class="d-flex">
                                </div>
                            </div>
                        </div>
                    </span>
                </div>
            </div>
            
            <div class="col">
                <div style="width: 180px; margin: auto;">
                    <input id="laboratory_image_<?php echo e($patient->id); ?>" name="laboratory_image[]" type="file" style="display: none;" accept="image/*" multiple onchange="displayUpdateImage(this, <?php echo e($patient->id); ?>)">
                    <button type="button" onclick="document.querySelector('#laboratory_image_<?php echo e($patient->id); ?>').click()" class="btn btn-sm btn-light w-100 d-block" style="border: 1px solid gray; border-radius: 0; margin-top: 5px;">
                        Browse Photo...
                    </button>
                    <button type="button" onclick="showUpdateModal(<?php echo e($patient->id); ?>)" class="btn btn-sm btn-light w-100 d-block" style="border: 1px solid gray; border-radius: 0; margin-top: 5px;">
                      Take Photo...
                    </button>
                    <button type="button" onclick="clearUpdatePhotos(<?php echo e($patient->id); ?>)" class="btn btn-sm btn-light w-100 d-block" style="border: 1px solid gray; border-radius: 0; margin-top: 5px;">
                        Clear Photo...
                    </button>
                </div>
            </div>
        </div>
    </div>
    <input type="hidden" id="imageRotation-<?php echo e($patient->id); ?>" name="image_rotation" value="<?php echo e($patient->image_rotation); ?>">
    <input type="hidden" name="patient" value="<?php echo e($patient->id); ?>">
</form>
</div>
<div class="modal-footer py-1">
<button id="rotateButton" type="button" class="btn btn-secondary btn-sm" onclick="onRotateButtonClick(<?php echo e($patient->id); ?>)">
    <i class=" fa fa-rotate-right px-1"></i>
    Rotate</button>
<button onclick="sendNewLaboratoryRecord()" class="btn btn-success btn-sm">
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

<div class="modal fade" id="capture-image-modal-<?php echo e($patient->id); ?>" data-backdrop="static" keyboard="false" tabindex="-1">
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
    <video id="video-<?php echo e($patient->id); ?>" style="width: 100%; height: auto;"></video>
</div>

<canvas id="canvas-<?php echo e($patient->id); ?>" style="width: 100%; height: auto;" class="d-none"></canvas>
</div>
<div class="modal-footer py-1 justify-content-center">
<button id="startbutton-<?php echo e($patient->id); ?>" onclick="takeUpdatePicture(<?php echo e($patient->id); ?>)" class="btn btn-primary btn-sm">Take Photo</button>
</div>
</div>
</div>
</div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"><?php /**PATH C:\Users\PC\Desktop\project\bital_emr\resources\views/patients/laboratory-records/create.blade.php ENDPATH**/ ?>