<li class="nav-item" data-toggle="tooltip" data-title="Visiting Record">
    <a href="{{ session()->has('patient') ? route('visiting_records.view', session('patient')) : route('visiting_records.index') }}" class="nav-link ">
        <i class="fas fa-file-alt fa-lg"></i>
    </a>
</li>

<li class="nav-item" data-toggle="tooltip" data-title="Laboratory Record">
    <a href="{{ session()->has('patient') ? route('medical_certificates.out_patient.view', session('patient')) : route('laboratory_records.index') }}" class="nav-link ">
        <i class="fas fa-microscope fa-lg"></i>
    </a>
</li>

<li class="nav-item" data-toggle="tooltip" data-title="Prescription">
    <a href="{{ session()->has('patient') ? route('medical_certificates.out_patient.view', session('patient')) : route('prescriptions.index') }}" class="nav-link ">
        <i class="fas fa-prescription fa-lg"></i>
    </a>
</li>

<li class="nav-item" data-toggle="tooltip" data-title="Laboratory Request">
    <a href="{{ session()->has('patient') ? route('medical_certificates.out_patient.view', session('patient')) : route('laboratory_requests.index') }}" class="nav-link ">
        <i class="fas fa-flask fa-lg"></i>
    </a>
</li>

<li class="nav-item dropdown" data-toggle="tooltip" data-placement="auto" data-title="Medical Forms">
    <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" aria-expanded="false">
        <i class="fas fa-list fa-lg"></i>
    </a>

    <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
        <a class="dropdown-item" href="{{ session()->has('patient') ? route('medical_certificates.out_patient.view', session('patient')) : route('medical_certificates.out_patient.index') }}">
            <i class="fas fa-file-export fa-2x"></i>
            Medical Certificate (Out-Patient)
        </a>
        <a class="dropdown-item" href="{{ session()->has('patient') ? route('medical_certificates.out_patient.view', session('patient')) : route('medical_certificates.in_patient.index') }}">
            <i class="fas fa-file-import fa-2x"></i>
            Medical Certificate (In-Patient)
        </a>
        <a class="dropdown-item" href="{{ session()->has('patient') ? route('medical_certificates.out_patient.view', session('patient')) : route('referral_forms.index') }}">
            <i class="fas fa-file-prescription fa-2x mr-2"></i>
            Referral Forms
        </a>
        <a class="dropdown-item" href="{{ session()->has('patient') ? route('medical_certificates.out_patient.view', session('patient')) : route('admitting_orders.index') }}">
            <i class="fas fa-file-download fa-2x mr-2"></i>
            Admitting Orders
        </a>
        <a class="dropdown-item" href="{{ session()->has('patient') ? route('medical_certificates.out_patient.view', session('patient')) : route('procedure_forms.index') }}">
            <i class="fas fa-file-upload fa-2x mr-2"></i>
            Procedure Form
        </a>
        <a class="dropdown-item" href="{{ session()->has('patient') ? route('medical_certificates.out_patient.view', session('patient')) : route('operative_techniques.index') }}">
            <i class="fas fa-file-archive fa-2x mr-2"></i>
            Operative Technique
        </a>
        <a class="dropdown-item" href="{{ session()->has('patient') ? route('medical_certificates.out_patient.view', session('patient')) : route('medical_clearance.index') }}">
            <i class="fas fa-file-medical fa-2x mr-2"></i>
            Medical Clearance
        </a>
        <a class="dropdown-item" href="{{ session()->has('patient') ? route('medical_certificates.out_patient.view', session('patient')) : route('clinical_abstract.index') }}">
            <i class="fas fa-file-contract fa-2x mr-2"></i>
            Clinical Abstract
        </a>
    </ul>
</li>

<li class="nav-item" data-toggle="tooltip" data-title="Billing">
    <a href="{{ session()->has('patient') ? route('medical_certificates.out_patient.view', session('patient')) : route('billing.index') }}" class="nav-link ">
        <i class="fas fa-file-invoice-dollar fa-lg"></i>
    </a>
</li>


<li class="nav-item" data-toggle="tooltip" data-title="Appointments">
    <a href="{{ session()->has('patient') ? route('medical_certificates.out_patient.view', session('patient')) : route('appointments.index') }}" class="nav-link ">
        <i class="fas fa-calendar-check fa-lg"></i>
    </a>
</li>