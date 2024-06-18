<div class="modal fade" id="new-procedure-form-modal" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">New Procedure Form</h5>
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
                    <h5 class="font-weight-bold"><u>PROCEDURE FORM</u></h5>
                </div>

                <form id="new-procedure-form" method="POST" action="{{ route('procedure_forms.save') }}" enctype="multipart/form-data" autocomplete="on">
                    @csrf
                    <input type="hidden" name="patient" value="{{$patient->id}}">

                    <div class="row g-3 mb-0">
                        <div class="col">
                            <div class="form-group row mb-1">
                                <label for="type_of_procedure" class="col-sm-12 col-form-label col-form-label-sm">Type of Procedure:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <input type="text" id="type_of_procedure" name="type_of_procedure"
                                        class="form-control @if($errors->has('store')) @error('type_of_procedure') is-invalid @enderror @endif"
                                        placeholder="Type of Procedure" value="{{ $errors->has('store') ? old('type_of_procedure') : '' }}">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group row mb-1">
                                <label for="attending_physician" class="col-sm-12 col-form-label col-form-label-sm ">Attending Physician:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user-md"></i></span>
                                    </div>
                                    <input type="text" id="attending_physician" name="attending_physician"
                                        class="form-control @if($errors->has('store')) @error('attending_physician') is-invalid @enderror @endif"
                                        placeholder="Attending Physician" value="{{ $errors->has('store') ? old('attending_physician') : '' }}">
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group row mb-1">
                                <label for="date" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Date:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                    </div>
                                    <input type="text" id="date" name="date" required
                                    class="form-control @if($errors->has('store')) @error('date') is-invalid @enderror @endif" 
                                    placeholder="mm/dd/yyyy" autocomplete="off" 
                                    value="{{ $errors->has('store') ? old('date') : Carbon\Carbon::now()->format('m/d/Y') }}">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row g-2 mb-0">
                        <div class="col-6">
                            <div class="form-group row mb-1">
                                <label for="indication" class="col-sm-12 col-form-label col-form-label-sm">Indication:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea type="text" id="indication" name="indication"
                                        class="form-control @if($errors->has('store')) @error('indication') is-invalid @enderror @endif"
                                        placeholder="Indication" value="{{ $errors->has('store') ? old('indication') : ''}}">{{ $errors->has('store') ? old('indication') : ''}}</textarea>
                                </div>
                            </div>
                            <div class="form-group row mb-1">
                                <label for="diagnosis" class="col-sm-12 col-form-label col-form-label-sm">Diagnosis:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea id="diagnosis" name="diagnosis" placeholder="Diagnosis"
                                        class="form-control @if($errors->has('store')) @error('diagnosis') is-invalid @enderror @endif"
                                        value="{{ $errors->has('store') ? old('diagnosis') : '' }}">{{ $errors->has('store') ? old('diagnosis') : '' }}</textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group row mb-1">
                                <label for="findings" class="col-sm-12 col-form-label col-form-label-sm">Findings:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea id="findings" name="findings" rows="6" placeholder="Findings"
                                        class="form-control @if($errors->has('store')) @error('findings') is-invalid @enderror @endif"
                                        value="{{ $errors->has('store') ? old('findings') : '' }}">{{ $errors->has('store') ? old('findings') : '' }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row g-2">
                        <div class="col-6">
                            <div class="form-group row mb-1">
                                <label for="medications" class="col-sm-12 col-form-label col-form-label-sm">Medications:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file"></i></span>
                                    </div>
                                    <textarea id="medications" name="medications" placeholder="Medications"
                                        class="form-control @if($errors->has('store')) @error('medications') is-invalid @enderror @endif"
                                        value="{{ $errors->has('store') ? old('medications') : '' }}">{{ $errors->has('store') ? old('medications') : '' }}</textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group row mb-1">
                                <label for="images" class="col-sm-12 col-form-label col-form-label-sm">Images:</label>
                                <div class="col-sm-12 input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-image"></i></span>
                                    </div>
                                    <input type="file" name="image[]" id="images" class="form-control form-control-file" multiple accept="image/*">
                                </div>
                            </div>
                        </div>
                    </div>

                </form>

            </div>
            <div class="modal-footer py-1">
                <button onclick="sendNewProcedureForm()" class="btn btn-success btn-sm">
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