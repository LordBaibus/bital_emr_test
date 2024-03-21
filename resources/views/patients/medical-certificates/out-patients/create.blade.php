<div class="modal fade" id="new-out-patient-modal" data-backdrop="static" keyboard="false" tab-index="-1">
    <div class="modal-dialog modal-dialog-scrollable ">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed p-2 text-white align-items-center">
                <h5 class="modal-title">New Medical Certificate (Out-Patient)</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-sm-2">
                        <span class="font-weight-bold">Name:</span>
                    </div>
                    <div class="col">
                        <span class="border-bottom border-dark text-wrap px-2"> {{ $patient->first_name . ' ' . $patient->middle_name . ' ' . $patient->last_name }} </span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-2">
                        <span class="font-weight-bold">Age:</span>
                    </div>
                    <div class="col">
                        @if($patient->birthdate->age < 1)
                            @if($patient->birthdate->diffInMonths() < 1)
                                @if ($patient->birthdate->diffInDays() < 2)
                                    <span class="border-bottom border-dark text-wrap px-2">{{ number_format($patient->birthdate->diffInDays(), 0, '', '') }} day old</span>
                                @else
                                    <span class="border-bottom border-dark text-wrap px-2">{{ number_format($patient->birthdate->diffInDays(), 0, '', '') }} days old</span>
                                @endif
                            @else
                                @if ($patient->birthdate->diffInMonths() < 2)
                                    <span class="border-bottom border-dark text-wrap px-2">{{ number_format($patient->birthdate->diffInMonths(), 0, '', '') }} month old</span>
                                @else
                                    <span class="border-bottom border-dark text-wrap px-2">{{ number_format($patient->birthdate->diffInMonths(), 0, '', '') }} months old</span>
                                @endif
                            @endif
                        @else
                            @if($patient->birthdate->age < 2)
                                <span class="border-bottom border-dark text-wrap px-2">{{ $patient->birthdate->age }} year old</span>
                            @else
                                <span class="border-bottom border-dark text-wrap px-2">{{ $patient->birthdate->age }} years old</span>
                            @endif
                        @endif
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-2">
                        <span class="font-weight-bold">Address:</span>
                    </div>
                    <div class="col">
                        <span class="border-bottom border-dark px-2"> {{ $patient->address }} </span>
                    </div>
                </div>
                <div class="row my-4 justify-content-center">
                    <h5 class="font-weight-bold"><u>MEDICAL CERTIFICATE</u></h5>
                </div>
                
                <form id="new-out-patient-form" method="POST" action="{{ route('out_patients.save') }}">
                    @csrf
                    <div class="form-group row mb-2">
                        <label for="date_of_consult" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Date of Consult:</label>
                        <div class="col-sm-6 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                            </div>
                            <input type="text" id="date_of_consult" name="date_of_consult" required class="form-control @if($errors->has('store')) @error('date_of_consult') is-invalid @enderror @endif" placeholder="mm/dd/yyyy" value="{{ $errors->has('store') ? old('date_of_consult') : '' }}" autocomplete="off">
                        </div>
                    </div>
                    <div class="form-group row mb-1">
                        <label for="diagnosis" class="col-sm-3 col-form-label col-form-label-sm"><span class="text-danger">*</span> Diagnosis:</label>
                        <div class="col-sm-6 input-group input-group-sm mb-2">
                            <select type="text" id="visit-record-diagnosis-container" class="form-control form-control-sm">
                                <option></option>
                                @if($patient->visitingRecords()->exists())
                                    @foreach ($patient->visitingRecords()->latest()->get() as $value)
                                        <option>{{ $value->visit_number }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="col-sm-3 input-group input-group-sm mb-2">
                            <button type="button" class="btn btn-sm btn-success px-2">
                                Add
                            </button>
                        </div>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            <textarea type="text" id="diagnosis" name="diagnosis" required class="form-control @if($errors->has('store')) @error('diagnosis') is-invalid @enderror @endif" placeholder="Diagnosis" value="{{ $errors->has('store') ? old('diagnosis') : '' }}"></textarea>
                        </div>
                    </div>
                    <div class="form-group row mb-2">
                        <label for="operation" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Operation:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            <textarea type="text" id="operation" name="operation" required class="form-control @if($errors->has('store')) @error('operation') is-invalid @enderror @endif" placeholder="Operation" value="{{ $errors->has('store') ? old('operation') : '' }}"></textarea>
                        </div>
                    </div>
                    <div class="form-group row mb-1">
                        <label for="remarks" class="col-sm-3 col-form-label col-form-label-sm">Remarks:</label>
                        <div class="col-sm-6 input-group input-group-sm mb-2">
                            <select type="text" id="visit-record-remarks-container" class="form-control form-control-sm">
                                <option></option>
                                @if($patient->visitingRecords()->exists())
                                    @foreach ($patient->visitingRecords()->latest()->get() as $value)
                                        <option>{{ $value->visit_number }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="col-sm-3 input-group input-group-sm mb-2">
                            <button type="button" class="btn btn-sm btn-success px-2">
                                Add
                            </button>
                        </div>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file"></i></span>
                            </div>
                            <textarea type="text" id="remarks" name="remarks" class="form-control @if($errors->has('store')) @error('remarks') is-invalid @enderror @endif" placeholder="Remarks" value="{{ $errors->has('store') ? old('remarks') : '' }}"></textarea>
                        </div>
                    </div>
                    <div class="form-group row mb-1">
                        <label for="physician" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> Physician:</label>
                        <div class="col-sm-12 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                            </div>
                            <input type="text" id="physician" name="physician" required class="form-control @if($errors->has('store')) @error('physician') is-invalid @enderror @endif" placeholder="Physician" value="{{ $errors->has('store') ? old('physician') : '' }}">
                        </div>
                    </div>
                    <div class="form-group row g-2 mb-2">
                        <div class="col px-0">
                            <label for="license_number" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> License No.:</label>
                            <div class="col-sm-12 input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-credit-card"></i></span>
                                </div>
                                <input type="text" id="license_number" name="license_number" required class="form-control @if($errors->has('store')) @error('license_number') is-invalid @enderror @endif" placeholder="License Number" value="{{ $errors->has('store') ? old('license_number') : '' }}">
                            </div>
                        </div>
                        <div class="col px-0">
                            <label for="ptr" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span> PTR:</label>
                            <div class="col-sm-12 input-group input-group-sm">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-credit-card"></i></span>
                                </div>
                                <input type="text" id="ptr" name="ptr" required class="form-control @if($errors->has('store')) @error('ptr') is-invalid @enderror @endif" placeholder="PTR" value="{{ $errors->has('store') ? old('ptr') : '' }}">
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="patient" value="{{ $patient->id }}">
                </form>
            </div>
            <div class="modal-footer py-1">
                <button onclick="sendNewOutPatient()" class="btn btn-success btn-sm">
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


{{-- 
<div class="col-sm-12">
    <span>Certificate No. <input id="" class="form-control form-control-sm d-inline w-auto"></span>
</div>
<div class="col-sm-12">
    <span>To Whom It May Concern;</span>
</div>
<div class="col-sm-12">
    <p class="text-justify mb-0">
        This is to certify that 
        <span class="border-bottom border-dark text-wrap px-2 mr-2"> {{ $patient->first_name . ' ' . $patient->middle_name . ' ' . $patient->last_name }}, </span>
        @if($patient->birthdate->age < 1)
            @if($patient->birthdate->diffInMonths() < 1)
                @if ($patient->birthdate->diffInDays() < 2)
                    <span class="border-bottom border-dark text-wrap px-2">{{ number_format($patient->birthdate->diffInDays(), 0, '', '') }}</span>day old
                @else
                    <span class="border-bottom border-dark text-wrap px-2">{{ number_format($patient->birthdate->diffInDays(), 0, '', '') }}</span>days old
                @endif
            @else
                @if ($patient->birthdate->diffInMonths() < 2)
                    <span class="border-bottom border-dark text-wrap px-2">{{ number_format($patient->birthdate->diffInMonths(), 0, '', '') }}</span>month old 
                @else
                    <span class="border-bottom border-dark text-wrap px-2">{{ number_format($patient->birthdate->diffInMonths(), 0, '', '') }}</span>months old 
                @endif
            @endif
        @else
            @if($patient->birthdate->age < 2)
                <span class="border-bottom border-dark text-wrap px-2">{{ $patient->birthdate->age }}</span>year old
            @else
                <span class="border-bottom border-dark text-wrap px-2">{{ $patient->birthdate->age }}</span>years old
            @endif
        @endif
        a resident of <span class="border-bottom border-dark text-wrap px-2 mx-2">{{ $patient->address }}, </span> was seen and examined at the clinic on
        <input id="" class="form-control form-control-sm d-inline w-auto"> and was diagnosed to have:

        

    </p>
</div> --}}