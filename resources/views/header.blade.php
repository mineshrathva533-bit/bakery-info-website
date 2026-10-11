@php
use App\Models\Category;
use App\Models\Setting;
$category = Category::all();
$companySetting = Setting::first();
@endphp

<header class="navbar-sticky sticky-top container z-fixed px-2 mt-2 mt-md-3" data-sticky-element="">
    <div class="navbar navbar-expand-lg flex-nowrap glass-panel px-3 py-2 px-lg-4 shadow-lg mx-1" style="border-radius: 9999px;">
        
        <!-- Mobile offcanvas menu toggler (Hamburger) -->
        <button type="button" class="navbar-toggler border-0 shadow-none ps-0" data-bs-toggle="offcanvas" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar brand (Logo + Heritage Identity) -->
        <a class="navbar-brand d-flex align-items-center gap-2 position-relative z-1 me-3 me-xl-4 text-decoration-none" href="{{url('/')}}">
            <div class="rounded-circle overflow-hidden p-1 shadow-sm d-flex align-items-center justify-content-center" 
                 style="width: 44px; height: 44px; background: linear-gradient(135deg, rgba(212,175,55,0.2), rgba(212,175,55,0.05)); border: 1.5px solid var(--royal-gold);">
                <img src="{{asset('img/'.($companySetting->logo ?? 'logo.png'))}}" style="width: 100%; height: 100%; object-fit: contain;" alt="Logo" onerror="this.src='{{asset('img/logo.png')}}'">
            </div>
            <div class="d-none d-sm-block text-start lh-1">
                <span class="d-block font-display fw-bold text-body fs-6" style="letter-spacing: 0.04em;">{{ $companySetting->company_name ?? 'MOHANLALJI & SONS' }}</span>
                <span class="text-muted text-uppercase fw-semibold" style="font-size: 0.65rem; letter-spacing: 0.12em;">{{ $companySetting->tagline ?? 'Royal Confectionery • Est. 1974' }}</span>
            </div>
        </a>

        <!-- Main navigation offcanvas -->
        <nav class="offcanvas offcanvas-start" id="navbarNav" tabindex="-1" aria-labelledby="navbarNavLabel">
            <div class="offcanvas-header py-3 px-4 border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <img src="{{asset('img/logo.png')}}" width="36" height="36" alt="Logo">
                    <div>
                        <h5 class="offcanvas-title font-display fs-6 mb-0" id="navbarNavLabel">Mohanlalji &amp; Sons</h5>
                        <small class="text-gold-gradient fw-bold">Heritage Taste &amp; Sweets</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body pt-3 pb-4 py-lg-0 mx-lg-auto">
                <ul class="navbar-nav position-relative align-items-lg-center gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link fw-semibold px-3 py-2 rounded-pill {{ Request::is('/') ? 'active fw-bold text-gold-gradient' : '' }}" 
                           href="{{url('/')}}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold px-3 py-2 rounded-pill {{ Request::is('productlist*') ? 'active fw-bold text-gold-gradient' : '' }}" 
                           href="{{url('productlist')}}">Products</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle fw-semibold px-3 py-2 rounded-pill {{ Request::is('category*') ? 'active fw-bold text-gold-gradient' : '' }}" 
                           href="#" role="button" data-bs-toggle="dropdown" data-bs-trigger="hover" data-bs-auto-close="outside" aria-expanded="false">
                            Categories
                        </a>
                        <ul class="dropdown-menu glass-panel border shadow-lg py-2" style="--cz-dropdown-spacer: 0.75rem; min-width: 240px; border-radius: 1rem;">
                            @foreach ($category as $td)
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 py-2 px-3 fw-medium" href="{{url('/category')}}/{{$td->id}}">
                                    <span class="rounded-circle p-1 d-inline-flex align-items-center justify-content-center" style="background: rgba(212,175,55,0.15); width: 22px; height: 22px;">
                                        <i class="ci-check fs-xs text-warning"></i>
                                    </span>
                                    <span>{{$td->name}}</span>
                                </a>
                            </li>
                            @endforeach
                            <li class="dropdown-divider my-2"></li>
                            <li>
                                <a class="dropdown-item text-center small fw-bold text-gold-gradient py-1" href="{{url('productlist')}}">
                                    View All Delicacies &rarr;
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item"> 
                        <a class="nav-link fw-semibold px-3 py-2 rounded-pill {{ Request::is('about') ? 'active fw-bold text-gold-gradient' : '' }}" 
                           href="{{url('about')}}">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold px-3 py-2 rounded-pill {{ Request::is('contact') ? 'active fw-bold text-gold-gradient' : '' }}" 
                           href="{{url('contact')}}">Contact</a>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Right Quick Actions -->
        <div class="d-flex align-items-center gap-2 position-relative z-1 ms-auto ms-lg-0">
            <!-- Call Button -->
            <a class="btn btn-sm btn-royal-gold rounded-pill px-3 py-2 d-none d-md-inline-flex align-items-center gap-2 shadow-sm text-decoration-none" 
               href="tel:{{ $companySetting->phone ?? '+917947146962' }}">
                <i class="ci-phone fs-sm"></i>
                <span class="small fw-bold">Call Us</span>
            </a>

            <!-- Admin Portal Link -->
            <a class="btn btn-icon btn-sm btn-outline-secondary rounded-circle border-0" 
               href="{{url('admin')}}" 
               title="Admin Panel" 
               aria-label="Admin Dashboard">
                <i class="ci-settings fs-base"></i>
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
                            <span class="theme-label small fw-semibold">Light Mode</span>
                        </button>
                    </li>
                    <li>
                        <button type="button" class="dropdown-item rounded-pill py-2" data-bs-theme-value="dark" aria-pressed="false">
                            <span class="theme-icon d-flex fs-sm me-2"><i class="ci-moon text-info"></i></span>
                            <span class="theme-label small fw-semibold">Dark Mode</span>
                        </button>
                    </li>
                    <li>
                        <button type="button" class="dropdown-item rounded-pill py-2" data-bs-theme-value="auto" aria-pressed="false">
                            <span class="theme-icon d-flex fs-sm me-2"><i class="ci-auto"></i></span>
                            <span class="theme-label small fw-semibold">Auto System</span>
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</header>