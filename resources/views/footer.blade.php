@php
use App\Models\Category;
use App\Models\Setting;
$category = Category::all();
$footerSetting = Setting::first();
@endphp

<footer class="footer pt-5 pb-4 mt-5 position-relative overflow-hidden" 
        style="background: linear-gradient(180deg, #111827 0%, #080D1A 100%); color: #E5E7EB; border-top: 1px solid rgba(212, 175, 55, 0.3);">
    
    <!-- Subtle Golden Glow -->
    <div class="position-absolute top-0 start-50 translate-middle w-75 h-25 opacity-20 pointer-events-none" 
         style="background: radial-gradient(circle, #D4AF37 0%, transparent 70%); filter: blur(60px);"></div>

    <div class="container position-relative z-1 pt-2 pt-lg-4">
        <!-- Trust Pillars Bar -->
        <div class="row row-cols-2 row-cols-md-4 g-3 pb-5 mb-4 border-bottom" style="border-color: rgba(255, 255, 255, 0.08) !important;">
            <div class="col d-flex align-items-center gap-3">
                <div class="rounded-circle p-2 text-warning" style="background: rgba(212, 175, 55, 0.12); width: 44px; height: 44px; display: flex; align-items: center; justify-content: center;">
                    <i class="ci-check-circle fs-5"></i>
                </div>
                <div>
                    <h6 class="fs-sm mb-0 text-white fw-bold">100% Pure Desi Ghee</h6>
                    <small class="text-secondary" style="font-size: 0.75rem;">Generational Purity</small>
                </div>
            </div>
            <div class="col d-flex align-items-center gap-3">
                <div class="rounded-circle p-2 text-warning" style="background: rgba(212, 175, 55, 0.12); width: 44px; height: 44px; display: flex; align-items: center; justify-content: center;">
                    <i class="ci-shield fs-5"></i>
                </div>
                <div>
                    <h6 class="fs-sm mb-0 text-white fw-bold">FSSAI Certified</h6>
                    <small class="text-secondary" style="font-size: 0.75rem;">Highest Hygiene Standards</small>
                </div>
            </div>
            <div class="col d-flex align-items-center gap-3">
                <div class="rounded-circle p-2 text-warning" style="background: rgba(212, 175, 55, 0.12); width: 44px; height: 44px; display: flex; align-items: center; justify-content: center;">
                    <i class="ci-gift fs-5"></i>
                </div>
                <div>
                    <h6 class="fs-sm mb-0 text-white fw-bold">Luxury Gift Boxes</h6>
                    <small class="text-secondary" style="font-size: 0.75rem;">Wedding &amp; Corporate</small>
                </div>
            </div>
            <div class="col d-flex align-items-center gap-3">
                <div class="rounded-circle p-2 text-warning" style="background: rgba(212, 175, 55, 0.12); width: 44px; height: 44px; display: flex; align-items: center; justify-content: center;">
                    <i class="ci-delivery fs-5"></i>
                </div>
                <div>
                    <h6 class="fs-sm mb-0 text-white fw-bold">Express Delivery</h6>
                    <small class="text-secondary" style="font-size: 0.75rem;">Carefully Vacuum Packed</small>
                </div>
            </div>
        </div>

        <!-- Main Footer Links Grid -->
        <div class="row g-4 pb-5">
            <!-- Brand Info Column -->
            <div class="col-lg-4 pe-xl-5">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <img src="{{asset('img/'.($footerSetting->logo ?? 'logo.png'))}}" width="42" height="42" alt="Logo" class="object-fit-contain" onerror="this.src='{{asset('img/logo.png')}}'">
                    <div class="lh-1">
                        <span class="d-block font-display fw-bold text-white fs-5">{{ $footerSetting->company_name ?? 'MOHANLALJI & SONS' }}</span>
                        <span class="text-warning text-uppercase fw-semibold" style="font-size: 0.65rem; letter-spacing: 0.15em;">{{ $footerSetting->tagline ?? 'Royal Confectionery' }}</span>
                    </div>
                </div>
                <p class="fs-sm text-secondary mb-4" style="line-height: 1.7;">
                    {{ $footerSetting->about_text ?? 'Crafting celebratory Indian sweets, royal savories, and handpicked dry fruit hampers since 1974. Perfected with time-honored recipes, cow ghee, and unconditional love.' }}
                </p>
                <div class="d-flex gap-2">
                    @if(!empty($footerSetting->instagram_link))
                    <a class="btn btn-icon btn-sm rounded-circle border-0 text-white" style="background: rgba(255,255,255,0.08);" 
                       href="{{ $footerSetting->instagram_link }}" target="_blank" rel="noreferrer" title="Instagram">
                        <i class="ci-instagram"></i>
                    </a>
                    @endif
                    <a class="btn btn-icon btn-sm rounded-circle border-0 text-white" style="background: rgba(255,255,255,0.08);" 
                       href="https://wa.me/{{ $footerSetting->whatsapp ?? '917947146962' }}" target="_blank" rel="noreferrer" title="WhatsApp">
                        <i class="ci-message-circle"></i>
                    </a>
                    <a class="btn btn-icon btn-sm rounded-circle border-0 text-white" style="background: rgba(255,255,255,0.08);" 
                       href="tel:{{ $footerSetting->phone ?? '+917947146962' }}" title="Call Us">
                        <i class="ci-phone"></i>
                    </a>
                </div>
            </div>

            <!-- Categories -->
            <div class="col-6 col-md-3 col-lg-2">
                <h6 class="text-white text-uppercase fs-xs fw-bold mb-3" style="letter-spacing: 0.1em; color: var(--royal-gold) !important;">
                    Collections
                </h6>
                <ul class="nav flex-column gap-2 fs-sm">
                    @foreach ($category as $td)
                    <li>
                        <a class="nav-link p-0 text-secondary text-decoration-none transition-all hover-text-gold" 
                           href="{{url('/category')}}/{{$td->id}}">
                            {{$td->name}}
                        </a>
                    </li>
                    @endforeach
                    <li>
                        <a class="nav-link p-0 text-warning text-decoration-none fw-semibold" href="{{url('productlist')}}">
                            All Products &rarr;
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Navigation Links -->
            <div class="col-6 col-md-3 col-lg-2">
                <h6 class="text-white text-uppercase fs-xs fw-bold mb-3" style="letter-spacing: 0.1em; color: var(--royal-gold) !important;">
                    Quick Links
                </h6>
                <ul class="nav flex-column gap-2 fs-sm">
                    <li><a class="nav-link p-0 text-secondary text-decoration-none" href="{{url('/')}}">Home</a></li>
                    <li><a class="nav-link p-0 text-secondary text-decoration-none" href="{{url('about')}}">Our Heritage</a></li>
                    <li><a class="nav-link p-0 text-secondary text-decoration-none" href="{{url('productlist')}}">Royal Sweets</a></li>
                    <li><a class="nav-link p-0 text-secondary text-decoration-none" href="{{url('contact')}}">Store Locator</a></li>
                    <li><a class="nav-link p-0 text-secondary text-decoration-none" href="{{url('admin')}}">Staff Portal</a></li>
                </ul>
            </div>

            <!-- Newsletter & Hours -->
            <div class="col-md-6 col-lg-4">
                <h6 class="text-white text-uppercase fs-xs fw-bold mb-3" style="letter-spacing: 0.1em; color: var(--royal-gold) !important;">
                    Festive Updates &amp; Contact
                </h6>
                <p class="fs-sm text-secondary mb-3">
                    Subscribe to receive bespoke festival gifting catalogs and exclusive culinary offerings.
                </p>
                <form class="d-flex gap-2 mb-4" onsubmit="event.preventDefault(); alert('Thank you for subscribing to Mohanlalji & Sons festive updates!');">
                    <input type="email" class="form-control form-control-sm rounded-pill px-3" 
                           placeholder="Enter your email" required="" 
                           style="background: rgba(255,255,255,0.06); border-color: rgba(255,255,255,0.15); color: #FFF;">
                    <button type="submit" class="btn btn-sm btn-royal-gold rounded-pill px-3">Join</button>
                </form>

                <div class="fs-sm text-secondary">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <i class="ci-clock text-warning"></i>
                        <span>{{ $footerSetting->timing ?? 'Mon - Sun: 09:00 AM - 10:00 PM' }}</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <i class="ci-phone text-warning"></i>
                        <a href="tel:{{ $footerSetting->phone ?? '+917947146962' }}" class="text-secondary text-decoration-none">{{ $footerSetting->phone ?? '+91 7947146962' }}</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Copyright Bottom Bar -->
        <div class="border-top pt-4 d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 text-secondary fs-xs" 
             style="border-color: rgba(255, 255, 255, 0.08) !important;">
            <p class="mb-0">&copy; {{date('Y')}} Mohanlalji &amp; Sons. All rights reserved. Handcrafted with devotion &amp; royal pride.</p>
            <div class="d-flex gap-3">
                <a href="{{url('about')}}" class="text-secondary text-decoration-none">Heritage Story</a>
                <a href="{{url('contact')}}" class="text-secondary text-decoration-none">Inquiries</a>
                <a href="{{url('admin')}}" class="text-warning text-decoration-none fw-semibold">Admin Panel</a>
            </div>
        </div>
    </div>
</footer>