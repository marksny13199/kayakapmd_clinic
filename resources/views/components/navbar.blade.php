{{-- Detailed Comment: Compact app-navbar shell with a sidebar toggle and right-aligned account actions --}}
<header class="app-navbar d-flex align-items-center">
    {{-- Detailed Comment: Sidebar toggle keeps its existing id so components.js continues to control the sidebar --}}
    <button class="app-header-btn" id="hide-sidebar" type="button" title="Toggle sidebar" aria-expanded="true" aria-controls="admin_sidebar">
        <i class="fa-solid fa-bars"></i>
    </button>

    <div class="ms-auto d-flex align-items-center gap-1">
        {{-- Detailed Comment: Global theme dropdown keeps Light, Dark, and System modes while using the new compact header button style --}}
        <div class="dropdown" id="theme_switcher_dropdown">
            <button class="app-header-btn dropdown-toggle" id="bd-theme" type="button" title="Theme" aria-expanded="false" data-bs-toggle="dropdown" aria-label="Toggle theme">
                <i class="fa-solid fa-circle-half-stroke me-1" id="theme-active-icon"></i>
                <span class="d-none d-md-inline" id="theme-active-text">System</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="bd-theme" id="theme_options_menu">
                <li>
                    <button type="button" class="dropdown-item d-flex align-items-center justify-content-between" data-bs-theme-value="light" id="theme_option_light">
                        <span><i class="fa-solid fa-sun me-2 text-warning"></i> Light</span>
                        <i class="fa-solid fa-check text-primary theme-check-icon d-none"></i>
                    </button>
                </li>
                <li>
                    <button type="button" class="dropdown-item d-flex align-items-center justify-content-between" data-bs-theme-value="dark" id="theme_option_dark">
                        <span><i class="fa-solid fa-moon me-2 text-info"></i> Dark</span>
                        <i class="fa-solid fa-check text-primary theme-check-icon d-none"></i>
                    </button>
                </li>
                <li>
                    <button type="button" class="dropdown-item d-flex align-items-center justify-content-between" data-bs-theme-value="system" id="theme_option_system">
                        <span><i class="fa-solid fa-circle-half-stroke me-2 text-secondary"></i> System</span>
                        <i class="fa-solid fa-check text-primary theme-check-icon d-none"></i>
                    </button>
                </li>
            </ul>
        </div>

        {{-- Detailed Comment: Guard-specific profile actions are preserved with Font Awesome icons in the compact header style --}}
        @if (auth()->guard('doctor')->check())
            <button class="app-header-btn" type="button" title="Profile" data-bs-toggle="modal" data-bs-target="#doctor_profile_modal">
                <i class="fa-solid fa-user-doctor"></i> Profile
            </button>
        @elseif (auth()->guard('secretary')->check())
            <button class="app-header-btn" type="button" title="Profile" data-bs-toggle="modal" data-bs-target="#secretary_profile_modal">
                <i class="fa-solid fa-user-nurse"></i> Profile
            </button>
        @elseif (auth()->guard('admin')->check())
            <a class="app-header-btn" href="{{ route('admin.profile') }}" title="Profile">
                <i class="fa-solid fa-user-shield"></i> Profile
            </a>
        @endif

        {{-- Detailed Comment: Hidden POST form for native, environment-agnostic logout --}}
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
        <button class="app-header-btn" id="logout" type="button" title="Sign out">
            <span class="fa fa-arrow-right-from-bracket"></span> Sign out
        </button>
    </div>
</header>
