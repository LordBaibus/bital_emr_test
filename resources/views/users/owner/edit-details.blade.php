<div class="container-fluid">
    <div class="row border-dark border-bottom">
        <h3>Personal Information</h3>
        <div class="ml-auto">
            <button type="button" class="btn btn-success mx-1" onclick="submitForm('personal-information')">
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

    <div class="container-fluid border-dark border-bottom" style="max-height: 400px; overflow-y: auto;">
        <form id="personal-information-form" action="{{ route('owner_profile.edit_details') }}" method="POST">
            @csrf
            <input type="hidden" name="tab" value="personal-information">

            <div class="form-group row g-3 mb-1">
                <div class="col-lg-4 col-sm-12">
                    <label for="first_name" class="col-form-label">First Name<span class="text-danger"> *</span></label>
                    <input type="text" id="first_name" class="form-control" disabled
                    placeholder="First Name">
                </div>
                <div class="col-lg-4 col-sm-12">
                    <label for="middle_name" class="col-form-label">Middle Name<span class="text-danger"> *</span></label>
                    <input type="text" id="middle_name" class="form-control" disabled
                    placeholder="Middle Name">
                </div>
                <div class="col-lg-4 col-sm-12">
                    <label for="last_name" class="col-form-label">Last Name<span class="text-danger"> *</span></label>
                    <input type="text" id="last_name" class="form-control" disabled
                    placeholder="Last Name">
                </div>
            </div>
            <div class="form-group row g-3 mb-1">
                <div class="col-lg-4 col-sm-12">
                    <label for="date_of_birth" class="col-form-label">Date of Birth<span class="text-danger"> *</span></label>
                    <input type="text" id="date_of_birth" class="form-control" disabled
                    placeholder="mm/dd/yyyy">
                </div>
                <div class="col-lg-4 col-sm-12">
                    <label for="sex" class="col-form-label">Sex<span class="text-danger"> *</span></label>
                    <input type="text" id="sex" class="form-control" disabled
                    placeholder="Sex">
                </div>
                <div class="col-lg-4 col-sm-12">
                    <label for="nationality" class="col-form-label">Nationality</label>
                    <input type="text" id="nationality" class="form-control" disabled
                    placeholder="Nationality">
                </div>
            </div>
            <div class="form-group row g-3 mb-1">
                <div class="col-lg-4 col-sm-12">
                    <label for="title" class="col-form-label">Title</label>
                    <input type="text" id="title" class="form-control" disabled
                    placeholder="Title">
                </div>
                <div class="col-lg-4 col-sm-12">
                    <label for="mobile" class="col-form-label">Mobile Number</label>
                    <input type="text" id="mobile" class="form-control" disabled
                    placeholder="Mobile Number">
                </div>
                <div class="col-lg-4 col-sm-12">
                    <label for="email" class="col-form-label">Email</label>
                    <input type="text" id="email" class="form-control" disabled
                    placeholder="Email">
                </div>
            </div>
            <div class="form-group row g-3 mb-1">
                <div class="col-lg-4 col-sm-12">
                    <label for="specialty" class="col-form-label">Specialty<span class="text-danger"> *</span></label>
                    <input type="text" id="specialty" class="form-control" disabled
                    placeholder="Specialty">
                </div>
                <div class="col-lg-4 col-sm-12">
                    <label for="specialty_place_of_residency" class="col-form-label">Place of Residency</label>
                    <input type="text" id="specialty_place_of_residency" class="form-control" disabled
                    placeholder="Place of Residency">
                </div>
                <div class="col-lg-4 col-sm-12">
                    <label for="specialty_year_completed" class="col-form-label">Year Completed</label>
                    <input type="text" id="specialty_year_completed" class="form-control" disabled
                    placeholder="yyyy">
                </div>
            </div>
            <div class="form-group row g-3 mb-1">
                <div class="col-lg-4 col-sm-12">
                    <label for="specialty_fellowship" class="col-form-label">Specialty (Fellowship)<span class="text-danger"> *</span></label>
                    <input type="text" id="specialty_fellowship" class="form-control" disabled
                    placeholder="Specialty">
                </div>
                <div class="col-lg-4 col-sm-12">
                    <label for="specialty_fellowship_place_of_residency" class="col-form-label">Place of Residency</label>
                    <input type="text" id="specialty_fellowship_place_of_residency" class="form-control" disabled
                    placeholder="Place of Residency">
                </div>
                <div class="col-lg-4 col-sm-12">
                    <label for="specialty_fellowship_year_completed" class="col-form-label">Year Completed</label>
                    <input type="text" id="specialty_fellowship_year_completed" class="form-control" disabled
                    placeholder="yyyy">
                </div>
            </div>
            <div class="form-group row g-3 mb-1">
                <div class="col-lg-4 col-sm-12">
                    <label for="clinic" class="col-form-label">Clinic<span class="text-danger"> *</span></label>
                    <input type="text" id="clinic" class="form-control" disabled
                    placeholder="Clinic">
                </div>
                <div class="col-lg-4 col-sm-12">
                    <label for="schedule" class="col-form-label">Schedule<span class="text-danger"> *</span></label>
                    <input type="text" id="schedule" class="form-control" disabled
                    placeholder="Schedule">
                </div>
                <div class="col-lg-4 col-sm-12">
                    <label for="room_number" class="col-form-label">Room Number<span class="text-danger"> *</span></label>
                    <input type="text" id="room_number" class="form-control" disabled
                    placeholder="Room Number">
                </div>
            </div>
            <div class="form-group row g-3 mb-1">
                <div class="col-lg-4 col-sm-12">
                    <label for="medical_school" class="col-form-label">Medical School</label>
                    <input type="text" id="medical_school" class="form-control" disabled
                    placeholder="Medical School">
                </div>
                <div class="col-lg-4 col-sm-12">
                    <label for="board_certification" class="col-form-label">Board Certification</label>
                    <input type="text" id="board_certification" class="form-control" disabled
                    placeholder="Board Certification">
                </div>
            </div>
            <div class="form-group row g-3 mb-1">
                <div class="col-lg-4 col-sm-12">
                    <label for="others" class="col-form-label">Others</label>
                    <input type="text" id="others" class="form-control" disabled
                    placeholder="Others">
                </div>
                <div class="col-lg-4 col-sm-12">
                    <label for="medical_organization" class="col-form-label">Medical Organization</label>
                    <input type="text" id="medical_organization" class="form-control" disabled
                    placeholder="Medical Organization">
                </div>
            </div>
            <div class="form-group row g-3 mb-1">
                <div class="col-lg-4 col-sm-12">
                    <label for="prc_license" class="col-form-label"><span class="text-danger"> *</span>PRC License</label>
                    <input type="text" id="prc_license" class="form-control" disabled
                    placeholder="PRC License">
                </div>
                <div class="col-lg-4 col-sm-12">
                    <label for="date_of_issuance" class="col-form-label"><span class="text-danger"> *</span>Date of Issuance</label>
                    <input type="text" id="date_of_issuance" class="form-control" disabled
                    placeholder="mm/dd/yyyy">
                </div>
                <div class="col-lg-4 col-sm-12">
                    <label for="date_of_validity" class="col-form-label"><span class="text-danger"> *</span>Date of Validity</label>
                    <input type="text" id="date_of_validity" class="form-control" disabled
                    placeholder="mm/dd/yyyy">
                </div>
            </div>
            <div class="form-group row g-3 mb-1">
                <div class="col-lg-4 col-sm-12">
                    <label for="philhealth_accreditation" class="col-form-label"><span class="text-danger"> *</span>PhilHealth Accreditation No.</label>
                    <input type="text" id="philhealth_accreditation" class="form-control" disabled
                    placeholder="PhilHealth Accreditation No.">
                </div>
                <div class="col-lg-4 col-sm-12">
                    <label for="philhealth_date_of_issuance" class="col-form-label"><span class="text-danger"> *</span>Date of Issuance</label>
                    <input type="text" id="philhealth_date_of_issuance" class="form-control" disabled
                    placeholder="mm/dd/yyyy">
                </div>
                <div class="col-lg-4 col-sm-12">
                    <label for="philhealth_date_of_validity" class="col-form-label"><span class="text-danger"> *</span>Date of Validity</label>
                    <input type="text" id="philhealth_date_of_validity" class="form-control" disabled
                    placeholder="mm/dd/yyyy">
                </div>
            </div>
            <div class="form-group row g-3 mb-1">
                <div class="col-lg-4 col-sm-12">
                    <label for="s2_license" class="col-form-label">S2 License</label>
                    <input type="text" id="s2_license" class="form-control" disabled
                    placeholder="S2 License">
                </div>
                <div class="col-lg-4 col-sm-12">
                    <label for="s2_date_of_issuance" class="col-form-label">Date of Issuance</label>
                    <input type="text" id="s2_date_of_issuance" class="form-control" disabled
                    placeholder="mm/dd/yyyy">
                </div>
                <div class="col-lg-4 col-sm-12">
                    <label for="s2_date_of_validity" class="col-form-label">Date of Validity</label>
                    <input type="text" id="s2_date_of_validity" class="form-control" disabled
                    placeholder="mm/dd/yyyy">
                </div>
            </div>

            <h6 class="font-weight-bold my-2">HMO Accreditation</h6>

            <div class="form-check">
                <input type="radio" class="form-check-input" id="accept_hmo" name="hmo_accreditation" value="Accept" disabled>
                <label for="accept_hmo" class="form-check-label">I accept patients covered by HMO</label>
            </div>
            <div class="form-check">
                <input type="radio" class="form-check-input" id="decline_hmo" name="hmo_accreditation" value="Decline" disabled>
                <label for="decline_hmo" class="form-check-label">I don't accept HMO coverage</label>
            </div>

            <div class="form-group row mb-1">
                <div class="col-lg-4 col-sm-12">
                    <label for="hmo_list" class="col-form-label">List of HMO Accreditation</label>
                    <input type="text" id="hmo_list" class="form-control" disabled>
                </div>
            </div>
            
        </form>
    </div>
</div>