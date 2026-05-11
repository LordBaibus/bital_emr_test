<div class="container-fluid">
    <div class="row border-dark border-bottom">
        <h3>Personal Information</h3>
        <div class="ml-auto">
            <button type="submit" id="details-save-button" class="btn btn-success mx-1" disabled form="personal-information-form">
                <i class="fas fa-check"></i>
                Save
            </button>
            <button type="button" class="btn btn-dark mx-1" onclick="editButton('personal-information')">
                <i class="fas fa-edit"></i>
                <span id="personal-information-edit-btn">
                    Edit
                </span>
            </button>
        </div>
    </div>

    <div class="container-fluid border-dark border-bottom" style="max-height: 520px; overflow-y: auto;">
        <form id="personal-information-form" action="{{ route('owner_profile.edit_details') }}" method="POST" enctype="multipart/form-data" onsubmit="event.preventDefault(); saveDetailsForm()">
            @csrf
            <input type="hidden" name="tab" value="personal-information">

            <fieldset id="personal-information-fieldset" disabled>
                {{-- hidden inputs to be filled later --}}
                <input type="hidden" id="clinic-input" name="clinic" value="">
                <input type="hidden" id="schedule-input" name="schedule" value="">
                <input type="hidden" id="room-number-input" name="room_number" value="">
           
                <input type="hidden" id="in-patient-clinic-input" name="in_patient_clinic" value="">
                <input type="hidden" id="hmo-list-input" name="list_of_hmo_accreditation" value="">

                <div class="form-group row g-3 mb-1">
                    <div class="col-lg-4 col-sm-12">
                        <label for="first_name" class="col-form-label">First Name<span class="text-danger"> *</span></label>
                        <input type="text" id="first_name" name="first_name" class="form-control" required placeholder="First Name" 
                            value="{{ $errors->any() ? old('first_name') : $owner?->first_name }}">
                        @error('first_name')
                        <span class="error invalid-feedback font-weight-bold">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                    <div class="col-lg-4 col-sm-12">
                        <label for="middle_name" class="col-form-label">Middle Name</label>
                        <input type="text" id="middle_name" name="middle_name" class="form-control" placeholder="Middle Name" 
                            value="{{ $errors->any() ? old('middle_name') : $owner?->middle_name }}">
                        @error('middle_name')
                        <span class="error invalid-feedback font-weight-bold">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                    <div class="col-lg-4 col-sm-12">
                        <label for="last_name" class="col-form-label">Last Name<span class="text-danger"> *</span></label>
                        <input type="text" id="last_name" name="last_name" class="form-control" required placeholder="Last Name" 
                            value="{{ $errors->any() ? old('last_name') : $owner?->last_name }}">
                        @error('last_name')
                        <span class="error invalid-feedback font-weight-bold">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                </div>

                <div class="form-group row g-3 mb-1">
                    <div class="col-lg-4 col-sm-12">
                        <label for="date_of_birth" class="col-form-label">Date of Birth<span class="text-danger"> *</span></label>
                        <input type="text" id="date_of_birth" name="date_of_birth" class="form-control" required placeholder="mm/dd/yyyy" 
                            value="{{ $errors->any() ? old('date_of_birth') : $owner?->date_of_birth?->format('m/d/Y') }}">
                        @error('date_of_birth')
                        <span class="error invalid-feedback font-weight-bold">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                    <div class="col-lg-4 col-sm-12">
                        <label for="sex" class="col-form-label">Sex<span class="text-danger"> *</span></label>
                        <select name="sex" id="sex" class="form-control" required>
                            <option disabled selected value="">Select option</option>
                            <option value="Male" @selected($errors->any() ? (old('sex') === 'Male' ) : ($owner?->sex === 'Male') )>Male</option>
                            <option value="Female" @selected($errors->any() ? (old('sex') === 'Female' ) : ($owner?->sex === 'Female') )>Female</option>
                        </select>
                        @error('sex')
                        <span class="error invalid-feedback font-weight-bold">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                    <div class="col-lg-4 col-sm-12">
                        <label for="nationality" class="col-form-label">Nationality</label>
                        <input type="text" id="nationality" name="nationality" class="form-control" placeholder="Nationality" 
                            value="{{ $errors->any() ? old('nationality') : $owner?->nationality }}">
                        @error('nationality')
                        <span class="error invalid-feedback font-weight-bold">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                </div>

                <div class="form-group row g-3 mb-1">
                    <div class="col-lg-4 col-sm-12">
                        <label for="title" class="col-form-label">Title</label>
                        <input type="text" id="title" name="title" class="form-control" placeholder="Title" 
                            value="{{ $errors->any() ? old('title') : $owner?->title }}">
                        @error('title')
                        <span class="error invalid-feedback font-weight-bold">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                    <div class="col-lg-4 col-sm-12">
                        <label for="mobile" class="col-form-label">Mobile Number</label>
                        <input type="text" id="mobile" name="mobile_number" class="form-control" placeholder="Mobile Number" 
                            value="{{ $errors->any() ? old('mobile_number') : $owner?->mobile_number }}">
                        @error('mobile_number')
                        <span class="error invalid-feedback font-weight-bold">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                    <div class="col-lg-4 col-sm-12">
                        <label for="email" class="col-form-label">Email</label>
                        <input type="text" id="email" name="email" class="form-control" placeholder="Email" 
                            value="{{ $errors->any() ? old('email') : $owner?->email }}">
                        @error('email')
                        <span class="error invalid-feedback font-weight-bold">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                </div>

                <div class="form-group row g-3 mb-1">
                    <div class="col-lg-4 col-sm-12">
                        <label for="specialty" class="col-form-label">Specialty<span class="text-danger"> *</span></label>
                        <input type="text" id="specialty" name="specialty" class="form-control" required placeholder="Specialty" 
                            value="{{ $errors->any() ? old('specialty') : $owner?->specialty }}">
                        @error('specialty')
                        <span class="error invalid-feedback font-weight-bold">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                    <div class="col-lg-4 col-sm-12">
                        <label for="specialty_residency" class="col-form-label">Place of Residency</label>
                        <input type="text" id="specialty_residency" name="specialty_residency" class="form-control" placeholder="Place of Residency" 
                            value="{{ $errors->any() ? old('specialty_residency') : $owner?->special_residency }}">
                        @error('specialty_residency')
                        <span class="error invalid-feedback font-weight-bold">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                    <div class="col-lg-4 col-sm-12">
                        <label for="specialty_year_completed" class="col-form-label">Year Completed</label>
                        <input type="text" id="specialty_year_completed" name="specialty_year_completed" class="form-control" placeholder="yyyy" 
                            value="{{ $errors->any() ? old('specialty_year_completed') : $owner?->special_year_completed }}">
                        @error('specialty_year_completed')
                        <span class="error invalid-feedback font-weight-bold">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                </div>

                <div class="form-group row g-3 mb-1">
                    <div class="col-lg-4 col-sm-12">
                        <label for="specialty_fellowship" class="col-form-label">Specialty (Fellowship)<span class="text-danger"> *</span></label>
                        <input type="text" id="specialty_fellowship" name="specialty_fellowship" class="form-control" required placeholder="Specialty" 
                            value="{{ $errors->any() ? old('specialty_fellowship') : $owner?->specialty_fellowship }}">
                        @error('specialty_fellowship')
                        <span class="error invalid-feedback font-weight-bold">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                    <div class="col-lg-4 col-sm-12">
                        <label for="specialty_fellowship_residency" class="col-form-label">Place of Residency</label>
                        <input type="text" id="specialty_fellowship_residency" name="specialty_fellowship_residency" class="form-control" placeholder="Place of Residency" 
                            value="{{ $errors->any() ? old('specialty_fellowship_residency') : $owner?->specialty_fellowship_residency }}">
                        @error('specialty_fellowship_residency')
                        <span class="error invalid-feedback font-weight-bold">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                    <div class="col-lg-4 col-sm-12">
                        <label for="specialty_fellowship_year_completed" class="col-form-label">Year Completed</label>
                        <input type="text" id="specialty_fellowship_year_completed" name="specialty_fellowship_year_completed" class="form-control" placeholder="yyyy" 
                            value="{{ $errors->any() ? old('specialty_fellowship_year_completed') : $owner?->specialty_fellowship_year_completed }}">
                        @error('specialty_fellowship_year_completed')
                        <span class="error invalid-feedback font-weight-bold">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                </div>

                <div class="form-group row g-3 mb-1">
                    <div class="col-lg-4 col-sm-12" id="clinic-col">
                        <label for="clinic1" class="col-form-label">Clinic<span class="text-danger"> *</span></label>
                        @if($errors->any())
                        @foreach((array) json_decode(old('clinic'), true) as $index => $item)
                            <input type="text" id="clinic{{$index+1}}" class="form-control mb-1" required placeholder="Clinic" value="{{$item}}">
                        @endforeach
                    @else
                        @if ($owner && is_array($owner->clinic))
                            @foreach ($owner->clinic as $index => $item)
                                <input type="text" id="clinic{{$index+1}}" class="form-control mb-1" required placeholder="Clinic" value="{{$item}}">
                            @endforeach
                        @else
                            <input type="text" id="clinic1" class="form-control mb-1" required placeholder="Clinic">
                        @endif
                    @endif
                    </div>
                    @error('clinic')
                    <span class="error invalid-feedback font-weight-bold">
                        {{ $message }}
                    </span>
                    @enderror

                    <div class="col-lg-4 col-sm-12" id="schedule-col">
                        <label for="schedule1" class="col-form-label">Schedule<span class="text-danger"> *</span></label>
                        @if ($errors->any())
                            @foreach (json_decode(old('schedule'), true) as $index => $item)
                                <input type="text" id="schedule{{$index+1}}" class="form-control mb-1" required placeholder="Schedule" value="{{$item}}">
                            @endforeach
                        @else
                            @if ($owner)
                                @foreach ($owner->schedule as $index => $item)
                                    <input type="text" id="schedule{{$index+1}}" class="form-control mb-1" required placeholder="Schedule" value="{{$item}}">
                                @endforeach
                            @else
                                <input type="text" id="schedule1" class="form-control mb-1" required placeholder="Schedule">
                            @endif
                        @endif
                    </div>
                    @error('schedule')
                    <span class="error invalid-feedback font-weight-bold">
                        {{ $message }}
                    </span>
                    @enderror

                    <div class="col-lg-3 col-sm-12" id="room-number-col">
                        <label for="room_number1" class="col-form-label">Room Number<span class="text-danger"> *</span></label>
                        @if ($errors->any())
                            @foreach (json_decode(old('room_number'), true) as $index => $item)
                                <input type="text" id="room_number{{$index+1}}" class="form-control mb-1" required placeholder="Room Number" value="{{$item}}">
                            @endforeach
                        @else
                            @if ($owner)
                                @foreach ($owner->room_number as $index => $item)
                                    <input type="text" id="room_number{{$index+1}}" class="form-control mb-1" required placeholder="Room Number" value="{{$item}}">
                                @endforeach
                            @else
                                <input type="text" id="room_number1" class="form-control mb-1" required placeholder="Room Number">
                            @endif
                        @endif
                    </div>
                    @error('room_number')
                    <span class="error invalid-feedback font-weight-bold">
                        {{ $message }}
                    </span>
                    @enderror

                    {{-- <div class="col-lg-3 col-sm-12" id="logo-col">
                        <label for="logo1" class="col-form-label">Logo<span class="text-danger"> *</span></label>
                        @if ($errors->any())
                            @foreach (json_decode(old('logo'), true) as $index => $item)
                                <input type="file" id="logo{{$index+1}}" class="form-control mb-1" required>
                            @endforeach
                        @else
                            @if ($owner)
                                @foreach ($owner->logo as $index => $item)
                                    <input type="file" id="logo{{$index+1}}" class="form-control mb-1" required>
                                @endforeach
                            @else
                                <input type="file" id="logo1" class="form-control mb-1" required>
                            @endif
                        @endif
                    </div>
                    @error('logo')
                    <span class="error invalid-feedback font-weight-bold">
                        {{ $message }}
                    </span>
                    @enderror --}}

                    <div class="col-lg-1 col-sm-12 mt-2">
                        <button type="button" class="btn btn-dark btn-sm" onclick="addClinicField()">Add</button>
                    </div>
                </div>
                <fieldset id="med-school-fieldset">
                    <div class="form-group row g-3 mb-1">
                        <div class="col-lg-4 col-sm-12">
                            <label for="left_logo" class="col-form-label">Left Logo</label>
                            <input type="file" id="left_logo" name="left_logo" class="form-control mb-1"  value="{{ $errors->any() ? old('left_logo') : $owner?->left_logo }}" accept="image/png, image/jpeg" />

                            @error('left_logo')
                            <span class="error invalid-feedback font-weight-bold">
                                {{ $message }}
                            </span>
                            @enderror
                     
                        </div>
                        <div class="col-lg-4 col-sm-12">
                            <label for="right_logo" class="col-form-label">Right Logo</label>
                            <input type="file" id="right_logo" name="right_logo" class="form-control mb-1" value="{{ $errors->any() ? old('right_logo') : $owner?->right_logo }}" accept="image/png, image/jpeg" />
                            @error('right_logo')
                            <span class="error invalid-feedback font-weight-bold">
                                {{ $message }}
                            </span>
                            @enderror
                        
                        </div>
                    </div>
                </fieldset>

                <div class="form-group row mb-1">
                    <div class="col-lg-11 col-sm-12 mt-2" id="in-patient-clinic-col">
                        <label for="in_patient_clinic1" class="col-form-label">List of In-Patient Clinic<span class="text-danger"> *</span></label>
                        @if($errors->any())
                            <div class="row" id="in-patient-input-col">
                                @foreach(json_decode(old('in_patient_clinic'), true) as $index => $item)
                                    <div class="col-lg-3 col-md-6 col-sm-12">
                                        <input type="text" id="in_patient_clinic{{$index+1}}" class="form-control mb-1" required placeholder="In-Patient Clinic" value="{{$item}}">
                                    </div>
                                @endforeach
                            </div>
                        @else
                            @if ($owner)
                                <div class="row" id="in-patient-input-col">
                                    @foreach ($owner->in_patient_clinic as $index => $item)
                                        <div class="col-lg-3 col-md-6 col-sm-12">
                                            <input type="text" id="in_patient_clinic{{$index+1}}" class="form-control mb-1" required placeholder="In-Patient Clinic" value="{{$item}}">
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="row" id="in-patient-input-col">
                                    <div class="col-lg-3 col-md-6 col-sm-12">
                                        <input type="text" id="in_patient_clinic1" class="form-control mb-1" required placeholder="In-Patient Clinic">
                                    </div>
                                </div>
                            @endif
                        @endif
                    </div>
                    @error('in_patient_clinic1')
                    <span class="error invalid-feedback font-weight-bold">
                        {{ $message }}
                    </span>
                    @enderror
                    <div class="col-lg-1 col-sm-12 mt-2">
                        <button type="button" class="btn btn-dark btn-sm" onclick="addInPatientClinic()">Add</button>
                    </div>
                </div>
                <fieldset id="med-school-fieldset">
                    <div class="form-group row g-3 mb-1">
                        <div class="col-lg-4 col-sm-12">
                            <label for="tag-name" class="col-form-label">Tag Name</label>
                            <input type="text" id="tag-name" name="tag-name" class="form-control" placeholder="Tag-name" 
                            value="{{ $errors->any() ? old('tag-name') : data_get($owner, 'tag-name') }}">
                            @error('tag-name')
                            <span class="error invalid-feedback font-weight-bold">
                                {{ $message }}
                            </span>
                            @enderror
                        </div>
                        <div class="col-lg-4 col-sm-12">
                            <label for="background" class="col-form-label">Background</label>
                            <input type="text" id="background" name="background" class="form-control" placeholder="Background Color" 
                                value="{{$errors->any() ? old('background') : $owner?->background }}">
                            @error('background')
                            <span class="error invalid-feedback font-weight-bold">
                                {{ $message }}
                            </span>
                            @enderror
                        </div>
                    </div>
                </fieldset>

                <fieldset id="med-school-fieldset">
                    <div class="form-group row g-3 mb-1">
                        <div class="col-lg-4 col-sm-12">
                            <label for="medical_school" class="col-form-label">Medical School</label>
                            <input type="text" id="medical_school" name="medical_school" class="form-control" placeholder="Medical School" 
                                value="{{$errors->any() ? old('medical_school') : $owner?->medical_school }}">
                            @error('medical_school')
                            <span class="error invalid-feedback font-weight-bold">
                                {{ $message }}
                            </span>
                            @enderror
                        </div>
                        <div class="col-lg-4 col-sm-12">
                            <label for="board_certification" class="col-form-label">Board Certification</label>
                            <input type="text" id="board_certification" name="board_certification" class="form-control" placeholder="Board Certification" 
                                value="{{$errors->any() ? old('board_certification') : $owner?->board_certification }}">
                            @error('board_certification')
                            <span class="error invalid-feedback font-weight-bold">
                                {{ $message }}
                            </span>
                            @enderror
                        </div>
                    </div>
                </fieldset>


               

                <fieldset id="others-fieldset">
                    <div class="form-group row g-3 mb-1">
                        <div class="col-lg-4 col-sm-12">
                            <label for="others" class="col-form-label">Others</label>
                            <input type="text" id="others" name="others" class="form-control" placeholder="Others" 
                                value="{{$errors->any() ? old('others') : $owner?->others }}">
                            @error('others')
                            <span class="error invalid-feedback font-weight-bold">
                                {{ $message }}
                            </span>
                            @enderror
                        </div>
                        <div class="col-lg-4 col-sm-12">
                            <label for="medical_organization" class="col-form-label">Medical Organization</label>
                            <input type="text" id="medical_organization" name="medical_organization" class="form-control" placeholder="Medical Organization" 
                                value="{{$errors->any() ? old('medical_organization') : $owner?->medical_organization }}">
                            @error('medical_organization')
                            <span class="error invalid-feedback font-weight-bold">
                                {{ $message }}
                            </span>
                            @enderror
                        </div>
                    </div>
                </fieldset>

                <div class="form-group row g-3 mb-1">
                    <div class="col-lg-4 col-sm-12">
                        <label for="prc_license" class="col-form-label"><span class="text-danger"> *</span>PRC License</label>
                        <input type="text" id="prc_license" name="prc_license" class="form-control" required placeholder="PRC License" 
                            value="{{$errors->any() ? old('prc_license') : $owner?->prc_license }}">
                        @error('prc_license')
                        <span class="error invalid-feedback font-weight-bold">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                    <div class="col-lg-4 col-sm-12">
                        <label for="date_of_issuance" class="col-form-label"><span class="text-danger"> *</span>Date of Issuance</label>
                        <input type="text" id="date_of_issuance" name="prc_date_of_issuance" class="form-control" required placeholder="mm/dd/yyyy" 
                            value="{{$errors->any() ? old('prc_date_of_issuance') : $owner?->prc_date_of_issuance?->format('m/d/Y') }}">
                        @error('prc_date_of_issuance')
                        <span class="error invalid-feedback font-weight-bold">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                    <div class="col-lg-4 col-sm-12">
                        <label for="date_of_validity" class="col-form-label"><span class="text-danger"> *</span>Date of Validity</label>
                        <input type="text" id="date_of_validity" name="prc_date_of_validity" class="form-control" required placeholder="mm/dd/yyyy" 
                            value="{{$errors->any() ? old('prc_date_of_validity') : $owner?->prc_date_of_validity?->format('m/d/Y')}}">
                        @error('prc_date_of_validity')
                        <span class="error invalid-feedback font-weight-bold">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                </div>

                <div class="form-group row g-3 mb-1">
                    <div class="col-lg-4 col-sm-12">
                        <label for="philhealth_accreditation" class="col-form-label"><span class="text-danger"> *</span>PhilHealth Accreditation No.</label>
                        <input type="text" id="philhealth_accreditation" name="philhealth_accreditation_number" class="form-control" required placeholder="PhilHealth Accreditation No." 
                            value="{{$errors->any() ? old('philhealth_accreditation_number') : $owner?->philhealth_accreditation_number }}">
                        @error('philhealth_accreditation_number')
                        <span class="error invalid-feedback font-weight-bold">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                    <div class="col-lg-4 col-sm-12">
                        <label for="philhealth_date_of_issuance" class="col-form-label"><span class="text-danger"> *</span>Date of Issuance</label>
                        <input type="text" id="philhealth_date_of_issuance" name="philhealth_date_of_issuance" class="form-control" required placeholder="mm/dd/yyyy" 
                            value="{{$errors->any() ? old('philhealth_date_of_issuance') : $owner?->philhealth_date_of_issuance?->format('m/d/Y') }}">
                        @error('philhealth_date_of_issuance')
                        <span class="error invalid-feedback font-weight-bold">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                    <div class="col-lg-4 col-sm-12">
                        <label for="philhealth_date_of_validity" class="col-form-label"><span class="text-danger"> *</span>Date of Validity</label>
                        <input type="text" id="philhealth_date_of_validity" name="philhealth_date_of_validity" class="form-control" required placeholder="mm/dd/yyyy" 
                            value="{{$errors->any() ? old('philhealth_date_of_validity') : $owner?->philhealth_date_of_validity?->format('m/d/Y') }}">
                        @error('philhealth_date_of_validity')
                        <span class="error invalid-feedback font-weight-bold">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                </div>

                <div class="form-group row g-3 mb-1">
                    <div class="col-lg-4 col-sm-12">
                        <label for="ptr_license" class="col-form-label"><span class="text-danger"> *</span>PTR License</label>
                        <input type="text" id="ptr_license" name="ptr_license" class="form-control" required placeholder="PTR License" 
                            value="{{$errors->any() ? old('ptr_license') : $owner?->ptr_license }}">
                        @error('ptr_license')
                        <span class="error invalid-feedback font-weight-bold">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                    <div class="col-lg-4 col-sm-12">
                        <label for="ptr_date_of_issuance" class="col-form-label"><span class="text-danger"> *</span>Date of Issuance</label>
                        <input type="text" id="ptr_date_of_issuance" name="ptr_date_of_issuance" class="form-control" required placeholder="mm/dd/yyyy" 
                            value="{{$errors->any() ? old('ptr_date_of_issuance') : $owner?->ptr_date_of_issuance?->format('m/d/Y') }}">
                        @error('ptr_date_of_issuance')
                        <span class="error invalid-feedback font-weight-bold">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                    <div class="col-lg-4 col-sm-12">
                        <label for="ptr_date_of_validity" class="col-form-label"><span class="text-danger"> *</span>Date of Validity</label>
                        <input type="text" id="ptr_date_of_validity" name="ptr_date_of_validity" class="form-control" required placeholder="mm/dd/yyyy" 
                            value="{{$errors->any() ? old('ptr_date_of_validity') : $owner?->ptr_date_of_validity?->format('m/d/Y') }}">
                        @error('ptr_date_of_validity')
                        <span class="error invalid-feedback font-weight-bold">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                </div>

                <div class="form-group row g-3 mb-1">
                    <div class="col-lg-4 col-sm-12">
                        <label for="s2_license" class="col-form-label">S2 License</label>
                        <input type="text" id="s2_license" name="s2_license" class="form-control" placeholder="S2 License" 
                            value="{{$errors->any() ? old('s2_license') : $owner?->s2_license }}">
                        @error('s2_license')
                        <span class="error invalid-feedback font-weight-bold">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                    <div class="col-lg-4 col-sm-12">
                        <label for="s2_date_of_issuance" class="col-form-label">Date of Issuance</label>
                        <input type="text" id="s2_date_of_issuance" name="s2_date_of_issuance" class="form-control" placeholder="mm/dd/yyyy" 
                            value="{{$errors->any() ? old('s2_date_of_issuance') : $owner?->s2_date_of_issuance?->format('m/d/Y') }}">
                        @error('s2_date_of_issuance')
                        <span class="error invalid-feedback font-weight-bold">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                    <div class="col-lg-4 col-sm-12">
                        <label for="s2_date_of_validity" class="col-form-label">Date of Validity</label>
                        <input type="text" id="s2_date_of_validity" name="s2_date_of_validity" class="form-control" placeholder="mm/dd/yyyy" 
                            value="{{$errors->any() ? old('s2_date_of_validity') : $owner?->s2_date_of_validity?->format('m/d/Y') }}">
                        @error('s2_date_of_validity')
                        <span class="error invalid-feedback font-weight-bold">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>
                </div>

                <h6 class="font-weight-bold my-2">HMO Accreditation</h6>

                <div class="form-check">
                    <input type="radio" class="form-check-input" id="accept_hmo" name="hmo_accreditation" value="Accept" required 
                        @checked($errors->any() ? (old('hmo_accreditation') === 'Accept') : ($owner?->hmo_accreditation === 'Accept'))>
                    <label for="accept_hmo" class="form-check-label">I accept patients covered by HMO</label>
                </div>
                <div class="form-check">
                    <input type="radio" class="form-check-input" id="decline_hmo" name="hmo_accreditation" value="Decline" 
                    @checked($errors->any() ? (old('hmo_accreditation') === 'Decline') : ($owner?->hmo_accreditation === 'Decline'))>
                    <label for="decline_hmo" class="form-check-label">I don't accept HMO coverage</label>
                </div>
                @error('hmo_accreditation')
                <span class="error invalid-feedback font-weight-bold">
                    {{ $message }}
                </span>
                @enderror

                <div class="form-group row mb-1" id="hmo-list-row">
                    <label for="hmo_list1" class="col-form-label col-lg-9 col-md-6 col-sm-12">List of HMO Accreditation</label>
                    <div class=" col-lg-3 col-md-6 col-sm-12 d-flex justify-content-end">
                        <button type="button" class="btn btn-sm btn-dark mb-1" onclick="addListOfHmo()">Add</button>
                    </div>
                    @if ($errors->any() && json_decode(old('list_of_hmo_accreditation'), true))
                        @foreach (json_decode(old('list_of_hmo_accreditation'), true) as $index => $item)
                            <div class="col-lg-4 col-sm-12">
                                <input type="text" id="hmo_list{{$index+1}}" class="form-control mb-1" placeholder="List of HMO Accreditation" 
                                    value="{{$item}}">
                            </div>
                        @endforeach
                        @error('list_of_hmo_accreditation')
                        <span class="error invalid-feedback font-weight-bold">
                            {{ $message }}
                        </span>
                        @enderror
                    @else
                        @if ($owner && $owner['list_of_hmo_accreditation'])
                            @foreach ($owner->list_of_hmo_accreditation as $index => $item)
                                <div class="col-lg-4 col-sm-12">
                                    <input type="text" id="hmo_list{{$index+1}}" class="form-control mb-1" placeholder="List of HMO Accreditation" 
                                        value="{{$item}}">
                                </div>
                            @endforeach
                        @else
                            <div class="col-lg-4 col-sm-12">
                                <input type="text" id="hmo_list1" class="form-control mb-1" placeholder="List of HMO Accreditation">
                            </div>
                            <div class="col-lg-4 col-sm-12">
                                <input type="text" id="hmo_list2" class="form-control mb-1" placeholder="List of HMO Accreditation">
                            </div>
                            <div class="col-lg-4 col-sm-12">
                                <input type="text" id="hmo_list3" class="form-control mb-1" placeholder="List of HMO Accreditation">
                            </div>
                        @endif
                    @endif
                </div>
            </fieldset>
        </form>
    </div>

</div>