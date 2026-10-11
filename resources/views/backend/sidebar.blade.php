@php
use App\Models\Category;
use App\Models\Products;
use App\Models\Banner;
use App\Models\Contactlist;

$catCount = Category::count();
$prodCount = Products::count();
$bannerCount = Banner::count();
$inquiryCount = Contactlist::count();
@endphp

<aside class="col-lg-3 col-xl-2">
    <div class="offcanvas-lg offcanvas-start glass-panel p-3 h-100 shadow-sm" id="accountSidebar" style="border-radius: 1.25rem;">
        
        <!-- Header for mobile offcanvas -->
        <div class="offcanvas-header pb-3 mb-2 border-bottom d-lg-none">
            <h5 class="offcanvas-title font-display fs-6" id="accountSidebarLabel">Admin Navigation</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#accountSidebar" aria-label="Close"></button>
        </div>

        <!-- Navigation Links -->
        <div class="offcanvas-body d-flex flex-column justify-content-between p-0 h-100">
            <div>
                <small class="text-uppercase text-muted fw-bold px-3 py-2 d-block fs-xxs" style="letter-spacing: 0.1em;">
                    Management
                </small>

                <nav class="d-flex flex-column gap-1">
                    <!-- Dashboard -->
                    <a class="admin-nav-item {{ Request::is('admin*') ? 'active' : '' }}" href="{{url('admin')}}">
                        <i class="ci-grid fs-5"></i>
                        <span>Dashboard</span>
                        @if($inquiryCount > 0)
                        <span class="badge {{ Request::is('admin*') ? 'bg-dark text-white' : 'bg-warning text-dark' }} rounded-pill ms-auto fs-xs">
                            {{$inquiryCount}}
                        </span>
                        @endif
                    </a>

                    <!-- Category -->
                    <a class="admin-nav-item {{ Request::is('*ategory*') ? 'active' : '' }}" href="{{url('Categorylist')}}">
                        <i class="ci-folder fs-5"></i>
                        <span>Categories</span>
                        <span class="badge {{ Request::is('*ategory*') ? 'bg-dark text-white' : 'bg-body-secondary text-body' }} rounded-pill ms-auto fs-xs">
                            {{$catCount}}
                        </span>
                    </a>

                    <!-- Products -->
                    <a class="admin-nav-item {{ Request::is('*product*') ? 'active' : '' }}" href="{{url('productslist')}}">
                        <i class="ci-shopping-bag fs-5"></i>
                        <span>Products</span>
                        <span class="badge {{ Request::is('*product*') ? 'bg-dark text-white' : 'bg-body-secondary text-body' }} rounded-pill ms-auto fs-xs">
                            {{$prodCount}}
                        </span>
                    </a>

                    <!-- Banners -->
                    <a class="admin-nav-item {{ Request::is('*banner*') ? 'active' : '' }}" href="{{url('topbannerlist')}}">
                        <i class="ci-image fs-5"></i>
                        <span>Top Banners</span>
                        <span class="badge {{ Request::is('*banner*') ? 'bg-dark text-white' : 'bg-body-secondary text-body' }} rounded-pill ms-auto fs-xs">
                            {{$bannerCount}}
                        </span>
                    </a>

                    <!-- Company & Profile Settings -->
                    <a class="admin-nav-item {{ Request::is('*setting*') ? 'active' : '' }}" href="{{url('settings')}}">
                        <i class="ci-settings fs-5"></i>
                        <span>Company &amp; Settings</span>
                    </a>
                </nav>

                <small class="text-uppercase text-muted fw-bold px-3 pt-4 pb-2 d-block fs-xxs" style="letter-spacing: 0.1em;">
                    Storefront
                </small>
                <nav class="d-flex flex-column gap-1">
                    <a class="admin-nav-item text-muted" href="{{url('/')}}" target="_blank">
                        <i class="ci-globe fs-5"></i>
                        <span>View Storefront</span>
                        <i class="ci-external-link ms-auto fs-xs"></i>
                    </a>
                </nav>
            </div>

            <!-- Bottom Profile & Logout -->
            <div class="pt-3 mt-4 border-top">
                <a href="{{url('settings')}}" class="d-flex align-items-center gap-2 p-2 rounded-3 text-decoration-none text-body bg-body-tertiary mb-2">
                    <div class="rounded-circle overflow-hidden border border-warning flex-shrink-0" style="width: 38px; height: 38px; background: #1E293B;">
                        <img src="{{asset('img/'.(Auth::user()->image ?? 'admin_avatar.svg'))}}" class="w-100 h-100 object-fit-cover" alt="Admin" onerror="this.src='{{asset('img/admin_avatar.svg')}}'">
                    </div>
                    <div class="lh-1 overflow-hidden">
                        <span class="d-block fw-bold fs-xs text-truncate">{{ Auth::user()->name ?? 'Admin Executive' }}</span>
                        <small class="text-muted" style="font-size: 0.65rem;">Settings &rarr;</small>
                    </div>
                </a>
                <a class="admin-nav-item text-danger py-2" href="{{url('logout')}}">
                    <i class="ci-log-out fs-5"></i>
                    <span>Log Out</span>
                </a>
            </div>
        </div>

    </div>
</aside>