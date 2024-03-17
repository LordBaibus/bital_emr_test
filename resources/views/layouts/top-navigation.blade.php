<li class="nav-item" data-toggle="tooltip" data-title="Visiting Record">
    <a href="{{ session()->has('patient') ? route('visiting_records.view', session('patient')) : route('visiting_records.index') }}" class="nav-link ">
        <i class="fas fa-file-alt fa-lg"></i>
    </a>
</li>

<li class="nav-item" data-toggle="tooltip" data-title="Laboratory Record">
    <a href="#" class="nav-link ">
        <i class="fas fa-microscope fa-lg"></i>
    </a>
</li>

<li class="nav-item" data-toggle="tooltip" data-title="Prescription">
    <a href="#" class="nav-link ">
        <i class="fas fa-prescription fa-lg"></i>
    </a>
</li>

<li class="nav-item" data-toggle="tooltip" data-title="Laboratory Request">
    <a href="#" class="nav-link ">
        <i class="fas fa-flask fa-lg"></i>
    </a>
</li>

<li class="nav-item dropdown" data-toggle="tooltip" data-placement="auto" data-title="Medical Forms">
    <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" aria-expanded="false">
        <i class="fas fa-list fa-lg"></i>
    </a>

    <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
        <a class="dropdown-item" href="">
            <i class="fas fa-file-signature fa-2x"></i>
            Medical Certificate
        </a>
        <a class="dropdown-item" href="">
            <i class="fas fa-file-prescription fa-2x mr-2"></i>
            Referral Form
        </a>
        <a class="dropdown-item" href="">
            <i class="fas fa-file-download fa-2x mr-2"></i>
            Admitting Order
        </a>
        <a class="dropdown-item" href="">
            <i class="fas fa-file-upload fa-2x mr-2"></i>
            Procedure Form
        </a>
        <a class="dropdown-item" href="">
            <i class="fas fa-file-archive fa-2x mr-2"></i>
            Operative Technique
        </a>
        <a class="dropdown-item" href="">
            <i class="fas fa-file-medical fa-2x mr-2"></i>
            Medical Clearance
        </a>
        <a class="dropdown-item" href="">
            <i class="fas fa-file-contract fa-2x mr-2"></i>
            Clinical Abstract
        </a>
    </ul>
</li>

<li class="nav-item" data-toggle="tooltip" data-title="Billing">
    <a href="#" class="nav-link ">
        <i class="fas fa-file-invoice-dollar fa-lg"></i>
    </a>
</li>


<li class="nav-item" data-toggle="tooltip" data-title="Appointments">
    <a href="#" class="nav-link ">
        <i class="fas fa-calendar-check fa-lg"></i>
    </a>
</li>