<div class="container-fluid">
    <div class="row border-dark border-bottom">
        <h3>Owner's Profile</h3>
    </div>
    <div class="container-fluid border-dark border-bottom" style="max-height: 520px; overflow-y: auto;">
        <div class="row mt-2">
            <h5 class="font-weight-bold ml-auto text-muted underline"><u>Personal Information</u></h5>
        </div>
        <div class="row mt-2">
            <h1 class="ml-2">{{ $owner ? "{$owner?->full_name}, {$owner?->title}," : 'NO OWNER DETAILS YET' }}</h1>
        </div>
        <div class="row">
            {{-- Birthday --}}
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Date of Birth: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span>{{ $owner?->date_of_birth ? $owner?->date_of_birth?->format('F d, Y') : 'N/A' }}</span>
            </div>

            {{-- Sex --}}
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Sex: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span>{{ $owner?->sex ? $owner?->sex : 'N/A' }}</span>
            </div>

            {{-- Nationality --}}
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Nationality: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span>{{ $owner?->nationality ? $owner->nationality : 'N/A' }}</span>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Tag name: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span>{{ data_get($owner, 'tag-name', 'N/A') }}</span>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Background color: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span>{{ $owner?->background ? $owner->background : 'N/A' }}</span>
            </div>

            {{-- Mobile Number --}}
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Mobile Number: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span>{{ $owner?->mobile_number ? $owner->mobile_number : 'N/A' }}</span>
            </div>

            {{-- Email --}}
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Email: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span>{{ $owner?->email ? $owner?->email : 'N/A' }}</span>
            </div>

            {{-- Specialty --}}
            <div class="col-lg-4 col-md-6 col-sm-12 mt-4">
                <span class="font-weight-bold">Specialty: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12 mt-4">
                <span>{{ $owner?->specialty ? $owner?->specialty : 'N/A' }}</span>
            </div>

            {{-- Place of Residency --}}
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Place of Residency: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span>{{ $owner?->specialty_residency ? $owner?->specialty_residency : 'N/A' }}</span>
            </div>

            {{-- Year Completed --}}
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Year Completed: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span>{{ $owner?->specialty_year_completed ? $owner?->specialty_year_completed : 'N/A' }}</span>
            </div>

            {{-- Specialty Fellowship --}}
            <div class="col-lg-4 col-md-6 col-sm-12 mt-4">
                <span class="font-weight-bold">Specialty (Fellowship): </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12 mt-4">
                <span>{{ $owner?->specialty_fellowship ? $owner?->specialty_fellowship : 'N/A' }}</span>
            </div>

            {{-- Place of Residency --}}
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Place of Residency: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span>{{ $owner?->specialty_fellowship_residency ? $owner?->specialty_fellowship_residency : 'N/A' }}</span>
            </div>

            {{-- Year Completed --}}
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Year Completed: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span>{{ $owner?->specialty_fellowship_year_completed ? $owner?->specialty_fellowship_year_completed : 'N/A' }}</span>
            </div>
            
            {{-- Email --}}
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Email: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span>{{ $owner?->email ? $owner?->email : 'N/A' }}</span>
            </div>

            {{-- Clinic --}}
            <div class="col-lg-4 col-md-6 col-sm-12 mt-4">
                <span class="font-weight-bold">Clinic: </span><br>
                @if ($owner)
                    @foreach ($owner?->clinic as $item)
                        <span class="ml-3">{{ $item ? $item : 'N/A' }},</span><br>
                    @endforeach
                @else
                    <span class="ml-3">N/A</span>
                @endif
            </div>

            {{-- Schedule --}}
            <div class="col-lg-4 col-md-6 col-sm-12 mt-4">
                <span class="font-weight-bold">Schedule: </span><br>
                @if ($owner)
                    @foreach ($owner?->schedule as $item)
                        <span class="ml-3">{{ $item ? $item : 'N/A' }},</span><br>
                    @endforeach
                @else
                    <span class="ml-3">N/A</span>
                @endif
            </div>

            {{-- Room Number --}}
            <div class="col-lg-4 col-md-6 col-sm-12 mt-4">
                <span class="font-weight-bold">Room Number: </span><br>
                @if ($owner)
                    @foreach ($owner?->room_number as $item)
                        <span class="ml-3">{{ $item ? $item : 'N/A' }},</span><br>
                    @endforeach
                @else
                    <span class="ml-3">N/A</span>
                @endif
            </div>

            {{-- In-Patient Clinic --}}
            <div class="col-lg-4 col-md-6 col-sm-12 mt-4">
                <span class="font-weight-bold">In-Patient Clinic: </span><br>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12 mt-4">
                @if ($owner)
                    @foreach ($owner?->in_patient_clinic as $item)
                        <span>{{ $item ? $item : 'N/A' }},</span><br>
                    @endforeach
                @else
                    <span>N/A</span>
                @endif
            </div>

            {{-- Medical School --}}
            <div class="col-lg-4 col-md-6 col-sm-12 mt-4">
                <span class="font-weight-bold">Medical School: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12 mt-4">
                <span>{{ $owner?->medical_school ? $owner?->medical_school : 'N/A' }}</span>
            </div>

            {{-- Board Certification --}}
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Board Certification: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span>{{ $owner?->board_certification ? $owner?->board_certification : 'N/A' }}</span>
            </div>

            {{-- Others --}}
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Others: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span>{{ $owner?->others ? $owner?->others : 'N/A' }}</span>
            </div>

            {{-- Medical Organization --}}
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Medical Organization: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span>{{ $owner?->medical_organization ? $owner?->medical_organization : 'N/A' }}</span>
            </div>

            {{-- PRC License --}}
            <div class="col-lg-4 col-md-6 col-sm-12 mt-4">
                <span class="font-weight-bold">PRC License: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12 mt-4">
                <span>{{ $owner?->prc_license ? $owner?->prc_license : 'N/A' }}</span>
            </div>

            {{-- Date of Issuance --}}
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Date of Issuance: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span>{{ $owner?->prc_date_of_issuance ? $owner?->prc_date_of_issuance?->format('F d, Y') : 'N/A' }}</span>
            </div>

            {{-- Date of Validity --}}
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Date of Validity: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span>{{ $owner?->prc_date_of_validity ? $owner?->prc_date_of_validity?->format('F d, Y') : 'N/A' }}</span>
            </div>

            {{-- Philhealth Accreditation No. --}}
            <div class="col-lg-4 col-md-6 col-sm-12 mt-4">
                <span class="font-weight-bold">Philhealth Accreditation No.: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12 mt-4">
                <span>{{ $owner?->philhealth_accreditation_number ? $owner?->philhealth_accreditation_number : 'N/A' }}</span>
            </div>

            {{-- Date of Issuance --}}
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Date of Issuance: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span>{{ $owner?->philhealth_date_of_issuance ? $owner?->philhealth_date_of_issuance?->format('F d, Y') : 'N/A' }}</span>
            </div>

            {{-- Date of Validity --}}
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Date of Validity: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span>{{ $owner?->philhealth_date_of_validity ? $owner?->philhealth_date_of_validity?->format('F d, Y') : 'N/A' }}</span>
            </div>

            {{-- PTR License --}}
            <div class="col-lg-4 col-md-6 col-sm-12 mt-4">
                <span class="font-weight-bold">PTR License: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12 mt-4">
                <span>{{ $owner?->ptr_license ? $owner?->ptr_license : 'N/A' }}</span>
            </div>

            {{-- Date of Issuance --}}
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Date of Issuance: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span>{{ $owner?->ptr_date_of_issuance ? $owner?->ptr_date_of_issuance?->format('F d, Y') : 'N/A' }}</span>
            </div>

            {{-- Date of Validity --}}
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Date of Validity: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span>{{ $owner?->ptr_date_of_validity ? $owner?->ptr_date_of_validity?->format('F d, Y') : 'N/A' }}</span>
            </div>

            {{-- S2 License --}}
            <div class="col-lg-4 col-md-6 col-sm-12 mt-4">
                <span class="font-weight-bold">S2 License: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12 mt-4">
                <span>{{ $owner?->s2_license ? $owner?->s2_license : 'N/A' }}</span>
            </div>

            {{-- Date of Issuance --}}
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Date of Issuance: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span>{{ $owner?->s2_date_of_issuance ? $owner?->s2_date_of_issuance?->format('F d, Y') : 'N/A' }}</span>
            </div>

            {{-- Date of Validity --}}
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Date of Validity: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span>{{ $owner?->s2_date_of_validity ? $owner?->s2_date_of_validity?->format('F d, Y') : 'N/A' }}</span>
            </div>

            @if($owner)
                @if($owner->hmo_accreditation === 'Accept')
                    {{-- HMO Accreditation --}}
                    <div class="col-lg-4 col-md-6 col-sm-12 mt-4">
                        <span class="font-weight-bold">HMO Accreditation: </span>
                    </div>
                    <div class="col-lg-8 col-md-6 col-sm-12 mt-4">
                        <span>{{ $owner?->hmo_accreditation ? 'I accept patients covered by HMO' : 'N/A' }}</span>
                    </div>

                    {{-- List of HMO Accreditation --}}
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <span class="font-weight-bold">List of HMO Accreditation: </span>
                    </div>
                    <div class="col-lg-8 col-md-6 col-sm-12">
                        @foreach ($owner?->list_of_hmo_accreditation as $item)
                            <span>{{ $item }},</span><br>
                        @endforeach
                    </div>
                @elseif($owner->hmo_accreditation === 'Decline')
                    {{-- HMO Accreditation --}}
                    <div class="col-lg-4 col-md-6 col-sm-12 mt-4">
                        <span class="font-weight-bold">HMO Accreditation: </span>
                    </div>
                    <div class="col-lg-8 col-md-6 col-sm-12 mt-4">
                        <span>{{ $owner?->hmo_accreditation ? 'I don\'t accept HMO coverage' : 'N/A' }}</span>
                    </div>

                    {{-- List of HMO Accreditation --}}
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <span class="font-weight-bold">List of HMO Accreditation: </span>
                    </div>
                    <div class="col-lg-8 col-md-6 col-sm-12">
                        @foreach ($owner?->list_of_hmo_accreditation as $item)
                            <span>N/A</span><br>
                        @endforeach
                    </div>
                @endif
            @else
                {{-- HMO Accreditation --}}
                <div class="col-lg-4 col-md-6 col-sm-12 mt-4">
                    <span class="font-weight-bold">HMO Accreditation: </span>
                </div>
                <div class="col-lg-8 col-md-6 col-sm-12 mt-4">
                    <span>N/A</span>
                </div>
            @endif
        </div>

        <div class="row mt-2">
            <h5 class="font-weight-bold ml-auto text-muted underline"><u>BIR Form 2303</u></h5>
        </div>
        <div class="row">
            {{-- Registered Name --}}
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Registered Name: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span>{{ $owner?->birForm?->registered_name ? $owner?->birForm?->registered_name : 'N/A' }}</span>
            </div>

            {{-- TIN --}}
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Tax Identification Number: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span>{{ $owner?->birForm?->tin ? $owner?->birForm?->tin : 'N/A' }}</span>
            </div>

            {{-- Registered Address --}}
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Registered Address: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                <span>{{ $owner?->birForm?->registered_address ? $owner?->birForm?->registered_address : 'N/A' }}</span>
            </div>

            {{-- Classification --}}
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Classification: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                @if ($owner?->birForm?->classification)
                    @if ($owner?->birForm?->classification === 'Exempted')
                        <span>Exempted from Withholding Tax</span>
                    @else
                        <span>{{ $owner?->birForm?->classification }}</span>
                    @endif
                @else
                    <span>N/A</span>
                @endif
            </div>

            {{-- Certificate --}}
            <div class="col-lg-4 col-md-6 col-sm-12">
                <span class="font-weight-bold">Certificate of Registration: </span>
            </div>
            <div class="col-lg-8 col-md-6 col-sm-12">
                @if ($owner?->birForm?->certificate_of_registration)
                    <a href="{{ asset("storage/{$owner?->birForm?->certificate_of_registration}") }}" target="_blank">
                        <u>View certificate</u>
                    </a>
                @else
                    <span>N/A</span>
                @endif
            </div>

        </div>
    </div>
</div>