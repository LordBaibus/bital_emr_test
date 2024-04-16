<div class="modal fade" id="edit-laboratory-record-modal-{{$record->id}}" data-backdrop="static" data-keyboard="false" tabindex="-1">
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
                        <span class="border-bottom border-dark text-wrap px-2"> {{ $patient->full_name }} </span>
                    </div>
                    <div class="col-auto">
                        <span class="font-weight-bold">Age:</span>
                        <span class="border-bottom border-dark text-wrap px-2">{{ $patient->age }}</span>
                    </div>
                    <div class="col">
                        <span class="font-weight-bold">Address:</span>
                        <span class="border-bottom border-dark px-2"> {{ $patient->address }} </span>
                    </div>
                </div>

                <div class="row mt-3 mb-2 justify-content-center">
                    <h5 class="font-weight-bold"><u>LABORATORY RECORD</u></h5>
                </div>
                
                <form id="edit-laboratory-record-form-{{$record->id}}" method="POST" action="{{ route('laboratory_records.update', $record) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row g-2 mb-1">
                        <div class="col-6">
                            <div class="form-group row mb-1">
                                <label for="entry-date-{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Date</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                    </div>
                                    <input type="text" id="entry-date-{{$record->id}}" name="entry_date" required 
                                        class="form-control @if($errors->has('update')) @error('entry_date') is-invalid @enderror @endif" 
                                        placeholder="mm/dd/yyyy" value="{{ $errors->has('update') ? old('entry_date') : $record->entry_date->format('m/d/Y') }}" 
                                        autocomplete="off">
                                </div>
                            </div>
                            <div class="form-group row mb-3">
                                <label for="result-{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm">Result</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="result-{{$record->id}}" name="result" 
                                        class="form-control @if($errors->has('update')) @error('result') is-invalid @enderror @endif" 
                                        placeholder="Result" value="{{ $errors->has('update') ? old('result') : $record->result }}" rows="3">{{ $record->result }}</textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="col">
                                <div style="outline: 1px solid black; height: 180px; width: 180px; margin: auto; margin-top: 10px;">
                                    <p style="text-align: center; font-weight: bold; margin: 0; border-bottom: 1px solid black;">Image Attachment</p>
                                    <span class="btn w-100 h-100 m-auto p-0" onclick="document.querySelector('#laboratory_image_{{$record->id}}').click()">
                                        <div class="d-flex justify-content-center align-items-center m-auto" style="height: 150px; width: 150px;">
                                            <i id="img-icon-{{$record->id}}" class="far fa-image fa-2x" style="display: none;"></i>
                                            <img src="{{ $record->laboratory_image }}" id="img-preview-{{$record->id}}" width="150" height="150" style="display: block;">
                                        </div>
                                    </span>
                                </div>
                            </div>
                            <div class="col">
                                <div style="width: 180px; margin: auto;">
                                    <input id="laboratory_image_{{$record->id}}" name="laboratory_image" type="file" style="display: none;" accept="image/*" >
                                    <button type="button" onclick="document.querySelector('#laboratory_image_{{$record->id}}').click()" class="btn btn-sm btn-light w-100 d-block" style="border: 1px solid gray; border-radius: 0; margin-top: 5px;">
                                        Browse Photo...
                                    </button>
                                    <button type="button" onclick="showUpdateModal({{$record->id}})" class="btn btn-sm btn-light w-100 d-block" style="border: 1px solid gray; border-radius: 0; margin-top: 5px;">
                                        Take Photo...
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="patient" value="{{$patient->id}}">

                </form>
            </div>
            <div class="modal-footer py-1">
                <button onclick="sendUpdateLaboratoryRecord({{$record->id}})" class="btn btn-success btn-sm">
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

<div class="modal fade" id="capture-image-modal-{{$record->id}}" data-backdrop="static" keyboard="false" tabindex="-1">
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
                    <video id="video-{{$record->id}}" style="width: 100%; height: auto;"></video>
                </div>
                
                <canvas id="canvas-{{$record->id}}" style="width: 100%; height: auto;" class="d-none"></canvas>
            </div>
            <div class="modal-footer py-1 justify-content-center">
                <button id="startbutton-{{$record->id}}" class="btn btn-primary btn-sm">Take Photo</button>
            </div>
        </div>
    </div>
</div>
