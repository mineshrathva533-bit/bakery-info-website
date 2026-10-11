<header class="navbar navbar-expand-lg bg-body border-bottom sticky-top z-fixed px-3 px-lg-4 py-2 shadow-sm">
    <div class="container-fluid px-0 d-flex align-items-center justify-content-between">
        
        <!-- Brand & Mobile Toggler -->
        <div class="d-flex align-items-center gap-3">
            <button type="button" class="navbar-toggler border-0 p-0 d-lg-none" data-bs-toggle="offcanvas"
                data-bs-target="#accountSidebar" aria-controls="accountSidebar" aria-label="Toggle navigation">
                <i class="ci-menu fs-4"></i>
            </button>

@php
$siteSetting = \App\Models\Setting::first();
$currentUser = Auth::user();
@endphp

            <a class="navbar-brand d-flex align-items-center gap-2 m-0 text-decoration-none" href="{{url('admin')}}">
                <div class="rounded-circle p-1 d-flex align-items-center justify-content-center overflow-hidden" 
                     style="width: 38px; height: 38px; background: rgba(212,175,55,0.15); border: 1px solid var(--royal-gold);">
                    <img src="{{asset('img/'.($siteSetting->logo ?? 'logo.png'))}}" style="width: 100%; height: 100%; object-fit: contain;" alt="Logo" onerror="this.src='{{asset('img/logo.png')}}'">
                </div>
                <div class="lh-1">
                    <span class="d-block font-display fw-bold text-body fs-6">{{ $siteSetting->company_name ?? 'MOHANLALJI' }} <span class="text-gold-gradient">ADMIN</span></span>
                    <small class="text-muted fw-semibold text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.08em;">Control Console</small>
                </div>
            </a>
        </div>

        <!-- Right Side Header Controls -->
        <div class="d-flex align-items-center gap-2 gap-sm-3">
            <!-- Jump to Live Web -->
            <a href="{{url('/')}}" target="_blank" 
               class="btn btn-sm btn-outline-warning rounded-pill px-3 py-1 d-none d-sm-inline-flex align-items-center gap-2 fw-semibold text-decoration-none"
               title="View Public Storefront">
                <i class="ci-external-link fs-xs"></i>
                <span class="small">Live Store</span>
            </a>

            <!-- Theme Switcher -->
            <div class="dropdown">
                <button type="button"
                    class="theme-switcher btn btn-icon btn-sm btn-outline-secondary fs-base border-0 rounded-circle animate-scale"
                    data-bs-toggle="dropdown" data-bs-display="dynamic" aria-expanded="false"
                    aria-label="Toggle theme">
                    <span class="theme-icon-active d-flex animate-target">
                        <i class="ci-sun"></i>
                    </span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end glass-panel shadow-lg p-2"
                    style="min-width: 9rem; border-radius: 1rem;">
                    <li>
                        <button type="button" class="dropdown-item rounded-pill active py-2" data-bs-theme-value="light" aria-pressed="true">
                            <span class="theme-icon d-flex fs-sm me-2"><i class="ci-sun text-warning"></i></span>
                            <span class="theme-label small fw-semibold">Light</span>
                        </button>
                    </li>
                    <li>
                        <button type="button" class="dropdown-item rounded-pill py-2" data-bs-theme-value="dark" aria-pressed="false">
                            <span class="theme-icon d-flex fs-sm me-2"><i class="ci-moon text-info"></i></span>
                            <span class="theme-label small fw-semibold">Dark</span>
                        </button>
                    </li>
                    <li>
                        <button type="button" class="dropdown-item rounded-pill py-2" data-bs-theme-value="auto" aria-pressed="false">
                            <span class="theme-icon d-flex fs-sm me-2"><i class="ci-auto"></i></span>
                            <span class="theme-label small fw-semibold">Auto</span>
                        </button>
                    </li>
                </ul>
            </div>

            <!-- Admin Profile Avatar Pill (Linked to Settings) -->
            <div class="d-flex align-items-center gap-2 ps-2 border-start">
                <a href="{{url('settings')}}" class="d-flex align-items-center gap-2 text-decoration-none text-body" title="Admin Settings">
                    <div class="rounded-circle overflow-hidden border border-warning flex-shrink-0" 
                         style="width: 36px; height: 36px; background: #1E293B;">
                        <img src="{{asset('img/'.($currentUser->image ?? 'admin_avatar.svg'))}}" class="w-100 h-100 object-fit-cover" alt="Admin" onerror="this.src='{{asset('img/admin_avatar.svg')}}'">
                    </div>
                    <div class="d-none d-md-block text-start lh-1">
                        <span class="d-block fw-bold fs-xs text-body">{{ $currentUser->name ?? 'Admin Executive' }}</span>
                        <small class="text-muted fs-xxs">Super Admin</small>
                    </div>
                </a>
                <a href="{{url('logout')}}" class="btn btn-icon btn-sm btn-outline-danger border-0 rounded-circle ms-1" title="Sign Out">
                    <i class="ci-log-out fs-sm"></i>
                </a>
            </div>
        </div>
    </div>
</header>