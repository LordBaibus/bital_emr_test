<div class="sidebar">
    <div class="user-panel mt-3 pb-3 mb-1 d-flex">
        <div class="image">
            <img src="{{ asset('images/user-placeholder.png') }}" alt="User Profile"
                class="img-circle elevation-2">
        </div>
        <div class="info">
            <a href="#" class="d-block">{{ Auth::user()->username }}</a>
        </div>
    </div>


    
    <nav>
        <ul class="nav nav-pills nav-sidebar flex-column nav-child-indent" data-widget="treeview" role="menu" data-accordion="false">
            <li class="nav-header font-weight-bold text-white-50">MAIN NAVIGATION</li>

            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link {{ Request::path() === '/' ? 'active' : ''}}" >
                    <i class="nav-icon fas fa-th"></i>
                    <p>
                        Dashboard
                    </p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('patients.index') }}" class="nav-link {{ str_contains(Request::path(), 'patients/') ? 'active' : ''}}">
                    <i class="nav-icon fas fa-wheelchair"></i>
                    <p>
                        Patient Information
                    </p>
                </a>
            </li>

            <li class="nav-item">
                <a href="#" class="nav-link {{ str_contains(Request::path(), 'references') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-chart-pie"></i>
                    <p>
                        References
                        <i class="right fas fa-angle-left"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview nav-child-indent">
                    <li class="nav-item">
                        <a href="{{ route('services.index') }}" class="nav-link {{ str_contains(Request::path(), 'services') ? 'active' : ''}}">
                            <i class="nav-icon fas fa-concierge-bell"></i>
                            <p>Services</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('goods.index') }}" class="nav-link {{ str_contains(Request::path(), 'goods') ? 'active' : ''}}">
                            <i class="nav-icon fas fa-box"></i>
                            <p>Goods</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('medications.index') }}" class="nav-link {{ str_contains(Request::path(), 'medications') ? 'active' : ''}}">
                            <i class="nav-icon	fas fa-pills"></i>
                            <p>Medications</p>
                        </a>
                    </li>

                   <li class="nav-item">
                        <a href="{{ route('remarks.index') }}" class="nav-link {{ str_contains(Request::path(), 'remarks') ? 'active' : ''}}">
                            <i class="nav-icon	fas fa-comments"></i>
                            <p>Remarks</p>
                        </a>
                    </li>
                <li class="nav-item">
                        <a href="{{ route('diagnosis.index') }}" class="nav-link {{ str_contains(Request::path(), 'diagnosis') ? 'active' : ''}}">
                            <i class="nav-icon 	fas fa-stethoscope"></i>
                            <p>Diagnosis</p>
                        </a>
                    </li>
                         <li class="nav-item">
                        <a href="{{ route('laboratory-packages.index') }}" class="nav-link {{ str_contains(Request::path(), 'laboratory-packages') ? 'active' : ''}}">
                            <i class="nav-icon 	fas fa-vial"></i>
                            <p>Laboratory Packages</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('tabulated-list.index') }}" class="nav-link {{ str_contains(Request::path(), 'tabulated-list') ? 'active' : ''}}">
                            <i class="nav-icon 	fas fa-table"></i>
                            <p>Tabulated List</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('clearance.index') }}" class="nav-link {{ str_contains(Request::path(), 'clearance') ? 'active' : ''}}">
                            <i class="nav-icon fas fa-clipboard-list"></i> <!-- New Icon -->
                            <p>Clearance Recommendation</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('remarkmedication.index') }}" class="nav-link {{ str_contains(Request::path(), 'remarkmedication') ? 'active' : ''}}">
                            <i class="nav-icon fas fa-syringe"></i> <!-- Syringe Icon -->
                            <p>Remarks Medication</p>
                        </a>
                    </li>
                </ul>
            </li>

            <li class="nav-item">
                <a href="#" class="nav-link {{ str_contains(Request::path(), 'users') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-user"></i>
                    <p>
                        Users
                        <i class="right fas fa-angle-left"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview nav-child-indent">
                    <li class="nav-item">
                        <a href="{{ route('owner_profile.index') }}" class="nav-link {{ str_contains(Request::path(), 'users/profile') ? 'active' : ''}}">
                            <i class="nav-icon fas fa-user-md"></i>
                            <p>Owner's Profile</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('user_credentials.index') }}" class="nav-link {{ str_contains(Request::path(), 'users/credentials/') ? 'active' : ''}}">
                            <i class="nav-icon fas fa-users"></i>
                            <p>User Credentials</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('user_accounts.index') }}" class="nav-link {{ str_contains(Request::path(), 'users/accounts/') ? 'active' : ''}}">
                            <i class="nav-icon fas fa-user"></i>
                            <p>User Accounts</p>
                        </a>
                    </li>
                </ul>
            </li>

            <li class="nav-item">
                <a href="{{ route('records_manager.billings') }}" class="nav-link {{ str_contains(Request::path(), 'records-manager') ? 'active' : ' ' }}">
                    <i class="nav-icon fas fa-folder"></i>
                    <p>
                        Records Manager
                        {{-- <i class="right fas fa-angle-left"></i> --}}
                    </p>
                </a>
                {{-- <ul class="nav nav-treeview nav-child-indent">
                    <li class="nav-item">
                        <a href="{{ route('records_manager.patients') }}" class="nav-link {{ str_contains(Request::path(), 'patients-report') ? 'active' : ''}}">
                            <i class="nav-icon fas fa-file"></i>
                            <p>Patient Information</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('records_manager.medications') }}" class="nav-link {{ str_contains(Request::path(), 'medications-report') ? 'active' : ''}}">
                            <i class="nav-icon fas fa-file"></i>
                            <p>Medications</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('records_manager.billings') }}" class="nav-link {{ str_contains(Request::path(), 'billings-report') ? 'active' : ''}}">
                            <i class="nav-icon fas fa-file"></i>
                            <p>Billing Information</p>
                        </a>
                    </li>
                </ul> --}}
            </li>

            {{-- <li class="nav-item">
                <a href="{{ route('settings') }}" class="nav-link {{ Request::path() === 'settings' ? 'active' : ' ' }}">
                    <i class="nav-icon fas fa-cog"></i>
                    <p>
                        Settings
                    </p>
                </a>
            </li> --}}

        </ul>
    </nav>
</div>

<style>
    .bg-alphamed, .sidebar-dark-primary .nav-sidebar > .nav-item > .nav-link.active {
        background-color: {{ $owner->background ?? '#26619c' }}; /* Default to green if background is null */
    }
    
    .card-alphamed.card-outline {
        border-top: 3px solid {{ $owner->background ?? '#26619c' }}; /* Default to green if background is null */
    }
    
    .dataTables_paginate .page-item.active .page-link {
        background-color: {{ $owner->background ?? '#26619c' }}; /* Default to green if background is null */
        border-color: {{ $owner->background ?? '#26619c' }}; /* Default to green if background is null */
    }
</style>