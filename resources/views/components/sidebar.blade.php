{{-- Detailed Comment: Sidebar shell follows the shared <aside> pattern with a logo header, collapsible icon rail marker, and a scrollable nav body --}}
<aside id="admin_sidebar" class="d-flex flex-column">
    <div class="sidebar-header d-flex align-items-center justify-content-center px-2 py-3">
        {{-- Detailed Comment: Dynamically render the active clinic logo with the default asset as fallback --}}
        <img class="sidebar-logo antialiased" src="{{ asset($activeTheme->logo_path ?? 'images/logo.png') }}"
            alt="company_logo">
        <span class="sidebar-collapsed-mark">K</span>
    </div>

    <div class="sidebar-body flex-grow-1 overflow-auto px-2 pb-2">
        <ul class="nav nav-pills flex-column flex-nowrap gap-1">
            {{-- Admin --}}
            @if (auth()->guard('admin')->check())
            <li class="nav-item">
                <a class="nav-link text-dark {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                    href="{{ route('admin.dashboard') }}">
                    <i class="fa-solid fa-dashboard"></i> Dashboard
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-dark {{ request()->routeIs('doctor.patients') ? 'active' : '' }}"
                    href="{{ route('doctor.patients') }}">
                    <i class="fa-solid fa-users"></i> Patients Masterlist
                </a>
            </li>

            <li class="nav-item">
                <button class="d-flex align-items-center gap-2 nav-link w-100 text-start text-dark"
                    data-bs-toggle="collapse" data-bs-target="#myConsulBtn" type="button" aria-controls="myConsulBtn"
                    aria-expanded="{{ request()->routeIs('admin.consultations.*') ? 'true' : 'false' }}">
                    <i class="fa-solid fa-staff-snake"></i>
                    My Consultation
                    <i class="fa-solid fa-caret-down ms-auto"></i>
                </button>
                <div class="collapse {{ request()->routeIs('admin.consultations.*') ? 'show' : '' }}" id="myConsulBtn">
                    <div class="card card-body bg-transparent border-0 p-0 gap-1 flex-column">
                        <!-- <a class="nav-link text-dark sidebar-sublink {{ request()->routeIs('admin.consultations.requests') ? 'active' : '' }}"
                                href="{{ route('admin.consultations.requests') }}">
                                Diagnostic Requests
                            </a> -->
                        <a class="nav-link text-dark sidebar-sublink {{ request()->routeIs('admin.consultations.billing') ? 'active' : '' }}"
                            href="{{ route('admin.consultations.billing') }}">
                            Billing
                        </a>
                        <a class="nav-link text-dark sidebar-sublink {{ request()->routeIs('admin.consultations.settlements') ? 'active' : '' }}"
                            href="{{ route('admin.consultations.settlements') }}">
                            Payment & Settlements
                        </a>
                    </div>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link text-dark {{ request()->routeIs('admin.secretary') ? 'active' : '' }}"
                    href="{{ route('admin.secretary') }}">
                    <i class="fa-solid fa-user-pen"></i> Secretary Console
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-dark {{ request()->routeIs('admin.hmo') ? 'active' : '' }}"
                    href="{{ route('admin.hmo') }}">
                    <i class="fa-solid fa-building"></i> HMO
                </a>
            </li>

            {{-- Detailed Comment: PhilHealth Integration menu toggle controlled by PHILHEALTH_INTEGRATION_ENABLED .env flag --}}
            @if (config('services.philhealth.enabled', true))
            <li class="nav-item">
                <button class="d-flex align-items-center gap-2 nav-link w-100 text-start text-dark"
                    data-bs-toggle="collapse" data-bs-target="#philhealthMenuBtn" type="button" aria-controls="philhealthMenuBtn"
                    aria-expanded="{{ request()->routeIs('admin.philhealth.*') ? 'true' : 'false' }}">
                    <i class="fa-solid fa-file-waveform"></i>
                    PhilHealth Integration
                    <i class="fa-solid fa-caret-down ms-auto"></i>
                </button>
                <div class="collapse {{ request()->routeIs('admin.philhealth.*') ? 'show' : '' }}" id="philhealthMenuBtn">
                    <div class="card card-body bg-transparent border-0 p-0 gap-1 flex-column">
                        <a class="nav-link text-dark sidebar-sublink {{ request()->routeIs('admin.philhealth.overview') ? 'active' : '' }}"
                            href="{{ route('admin.philhealth.overview') }}">
                            Overview
                        </a>
                        <a class="nav-link text-dark sidebar-sublink {{ request()->routeIs('admin.philhealth.management') ? 'active' : '' }}"
                            href="{{ route('admin.philhealth.management') }}">
                            Management
                        </a>
                        <a class="nav-link text-dark sidebar-sublink {{ request()->routeIs('admin.philhealth.uploading') ? 'active' : '' }}"
                            href="{{ route('admin.philhealth.uploading') }}">
                            Uploading &amp; Transmittal
                        </a>
                        <a class="nav-link text-dark sidebar-sublink {{ request()->routeIs('admin.philhealth.tools') ? 'active' : '' }}"
                            href="{{ route('admin.philhealth.tools') }}">
                            Tools &amp; Maintenance
                        </a>
                        <a class="nav-link text-dark sidebar-sublink {{ request()->routeIs('admin.philhealth.consultations') ? 'active' : '' }}"
                            href="{{ route('admin.philhealth.consultations') }}">
                            Consultations
                        </a>
                        <a class="nav-link text-dark sidebar-sublink {{ request()->routeIs('admin.philhealth.masterlist') ? 'active' : '' }}"
                            href="{{ route('admin.philhealth.masterlist') }}">
                            Masterlist
                        </a>
                    </div>
                </div>
            </li>
            @endif

            <li class="nav-item">
                <button class="d-flex align-items-center gap-2 nav-link w-100 text-start text-dark"
                    data-bs-toggle="collapse" data-bs-target="#stockSrvBtn" type="button" aria-controls="stockSrvBtn"
                    aria-expanded="{{ request()->routeIs('admin.stocks.*') ? 'true' : 'false' }}">
                    <i class="fa-solid fa-table-list"></i>
                    Stocks & Services
                    <i class="fa-solid fa-caret-down ms-auto"></i>
                </button>
                <div class="collapse {{ request()->routeIs('admin.stocks.*') ? 'show' : '' }}" id="stockSrvBtn">
                    <div class="card card-body bg-transparent border-0 p-0 gap-1 flex-column">
                        <a class="nav-link text-dark sidebar-sublink {{ request()->routeIs('admin.stocks.management') ? 'active' : '' }}"
                            href="{{ route('admin.stocks.management') }}">
                            Management
                        </a>
                        <a class="nav-link text-dark sidebar-sublink {{ request()->routeIs('admin.stocks.groupings') ? 'active' : '' }}"
                            href="{{ route('admin.stocks.groupings') }}">
                            Grouping Management
                        </a>
                        <a class="nav-link text-dark sidebar-sublink {{ request()->routeIs('admin.stocks.ledger') ? 'active' : '' }}"
                            href="{{ route('admin.stocks.ledger') }}">
                            Stocks Ledger
                        </a>
                        <a class="nav-link text-dark sidebar-sublink {{ request()->routeIs('admin.stocks.inventory') ? 'active' : '' }}"
                            href="{{ route('admin.stocks.inventory') }}">
                            Inventory
                        </a>
                    </div>
                </div>
            </li>

            {{-- Detailed Comment: Collapsible Settings menu providing access to Theme Settings, Facility Profile, and Patient Classification --}}
            <li class="nav-item">
                <button class="d-flex align-items-center gap-2 nav-link w-100 text-start text-dark"
                    data-bs-toggle="collapse" data-bs-target="#settingsBtn" type="button" aria-controls="settingsBtn"
                    aria-expanded="{{ (request()->routeIs('admin.settings.*') || request()->routeIs('admin.profile')) ? 'true' : 'false' }}">
                    <i class="fa-solid fa-sliders"></i>
                    Settings
                    <i class="fa-solid fa-caret-down ms-auto"></i>
                </button>
                <div class="collapse {{ (request()->routeIs('admin.settings.*') || request()->routeIs('admin.profile')) ? 'show' : '' }}" id="settingsBtn">
                    <div class="card card-body bg-transparent border-0 p-0 gap-1 flex-column">
                        <a class="nav-link text-dark sidebar-sublink {{ request()->routeIs('admin.settings.theme') ? 'active' : '' }}"
                            href="{{ route('admin.settings.theme') }}">
                            <i class="fa-solid fa-palette me-1"></i> Theme Settings
                        </a>
                        <a class="nav-link text-dark sidebar-sublink {{ request()->routeIs('admin.settings.patient_classification') ? 'active' : '' }}"
                            href="{{ route('admin.settings.patient_classification') }}">
                            <i class="fa-solid fa-tags me-1"></i> Patient Classification
                        </a>
                        <a class="nav-link text-dark sidebar-sublink {{ request()->routeIs('admin.profile') ? 'active' : '' }}"
                            href="{{ route('admin.profile') }}">
                            <i class="fa-solid fa-building me-1"></i> Facility Profile
                        </a>
                    </div>
                </div>
            </li>

            <li class="nav-item">
                <button class="d-flex align-items-center gap-2 nav-link w-100 text-start text-dark"
                    data-bs-toggle="collapse" data-bs-target="#utilitiesBtn" type="button" aria-controls="utilitiesBtn"
                    aria-expanded="{{ request()->routeIs('admin.utilities.*') ? 'true' : 'false' }}">
                    <i class="fa-solid fa-gear"></i>
                    Utilities
                    <i class="fa-solid fa-caret-down ms-auto"></i>
                </button>
                <div class="collapse {{ request()->routeIs('admin.utilities.*') ? 'show' : '' }}" id="utilitiesBtn">
                    <div class="card card-body bg-transparent border-0 p-0 gap-1 flex-column">
                        <a class="nav-link text-dark sidebar-sublink {{ request()->routeIs('admin.utilities.chargecat') ? 'active' : '' }}"
                            href="{{ route('admin.utilities.chargecat') }}">
                            Charges Category
                        </a>
                        <a class="nav-link text-dark sidebar-sublink {{ request()->routeIs('admin.utilities.diagcat') ? 'active' : '' }}"
                            href="{{ route('admin.utilities.diagcat') }}">
                            Diagnostic Category
                        </a>
                    </div>
                </div>
            </li>

            <li class="nav-item">
                <button class="d-flex align-items-center gap-2 nav-link w-100 text-start text-dark"
                    data-bs-toggle="collapse" data-bs-target="#usersBtn" type="button" aria-controls="usersBtn"
                    aria-expanded="{{ request()->routeIs('admin.users.*') ? 'true' : 'false' }}">
                    <i class="fa-solid fa-user-gear"></i>
                    Users Management
                    <i class="fa-solid fa-caret-down ms-auto"></i>
                </button>
                <div class="collapse {{ request()->routeIs('admin.users.*') ? 'show' : '' }}" id="usersBtn">
                    <div class="card card-body bg-transparent border-0 p-0 gap-1 flex-column">
                        <!-- Detailed Comment: Sub-menu item rebranded to Secretaries/Admin Users referencing new route -->
                        <a class="nav-link text-dark sidebar-sublink {{ (request()->routeIs('admin.users.secretaries_admin') || request()->routeIs('admin.users.secretaries')) ? 'active' : '' }}"
                            href="{{ route('admin.users.secretaries_admin') }}">
                            Secretaries/Admin Users
                        </a>
                        <a class="nav-link text-dark sidebar-sublink {{ request()->routeIs('admin.users.doctors') ? 'active' : '' }}"
                            href="{{ route('admin.users.doctors') }}">
                            Doctors
                        </a>
                    </div>
                </div>
            </li>
            @endif

            @if (auth()->guard('secretary')->check())
            <li class="nav-item">
                <a class="nav-link text-dark {{ request()->routeIs('secretary.queue') ? 'active' : '' }}"
                    href="{{ route('secretary.queue') }}">
                    <i class="fa-solid fa-list-ul"></i> Patient Queue
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-dark" href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#secretary_profile_modal">
                    <i class="fa-solid fa-user-nurse"></i> My Profile
                </a>
            </li>
            @endif

            @if (auth()->guard('doctor')->check())
            <li class="nav-item">
                <a class="nav-link text-dark {{ request()->routeIs('doctor.dashboard') ? 'active' : '' }}"
                    href="{{ route('doctor.dashboard') }}">
                    <i class="fa-solid fa-gauge"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-dark {{ request()->routeIs('doctor.consultation') ? 'active' : '' }}"
                    href="{{ route('doctor.consultation') }}">
                    <i class="fa-solid fa-stethoscope"></i> Consultation
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-dark {{ request()->routeIs('doctor.patients') ? 'active' : '' }}"
                    href="{{ route('doctor.patients') }}">
                    <i class="fa-solid fa-users"></i> Patients Masterlist
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-dark" href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#doctor_profile_modal">
                    <i class="fa-solid fa-user-doctor"></i> My Profile
                </a>
            </li>
            @endif
        </ul>
    </div>
</aside>
