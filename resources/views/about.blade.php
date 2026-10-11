@extends('main')
@section('body')

<div class="container py-4 py-lg-5">
    <!-- Breadcrumb -->
    <nav class="mb-3" aria-label="breadcrumb">
        <ol class="breadcrumb fs-sm">
            <li class="breadcrumb-item"><a href="{{url('/')}}" class="text-decoration-none">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">About Our Heritage</li>
        </ol>
    </nav>

    <!-- Heritage Hero Banner -->
    <section class="glass-panel p-4 p-md-5 mb-5 position-relative overflow-hidden" 
             style="background: linear-gradient(135deg, rgba(212,175,55,0.15) 0%, rgba(17,24,39,0.04) 100%);">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="royal-badge mb-3">Since 1974 • Generational Mastery</span>
                <h1 class="font-display fs-2 fs-md-1 mb-3">
                    Five Decades of <span class="text-gold-gradient">Royal Purity</span> &amp; Culinary Devotion
                </h1>
                <p class="text-body fs-sm mb-4" style="line-height: 1.8;">
                    Welcome to <strong>Mohanlalji &amp; Sons</strong>, a distinguished name synonymous with uncompromising taste, time-honored traditions, and confectionery excellence. Established five decades ago, our journey began with a single vision: to prepare delicious, honest, and wholesome Indian sweets and artisanal farsan that bring celebratory joy to every family household.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{url('productlist')}}" class="btn btn-royal-gold rounded-pill px-4 py-2">
                        Discover Our Delicacies &rarr;
                    </a>
                    <a href="{{url('contact')}}" class="btn btn-outline-dark rounded-pill px-4 py-2">
                        Get in Touch
                    </a>
                </div>
            </div>
            <div class="col-lg-5 text-center">
                <div class="ratio ratio-4x3 rounded-5 overflow-hidden shadow-lg border border-2 border-royal-gold">
                    <img src="{{asset('img/product/ABOUTUS.png')}}" alt="About Mohanlalji & Sons" class="w-100 h-100 object-fit-cover" onerror="this.src='{{asset('img/recipe-1.png')}}'">
                </div>
            </div>
        </div>
    </section>

    <!-- The 4 Sacred Pillars -->
    <section class="mb-5 pb-3">
        <div class="text-center mx-auto mb-5" style="max-width: 600px;">
            <span class="royal-badge mb-2">Our Culinary Oath</span>
            <h2 class="font-display fs-2 mb-2">The Pillars of Our Craft</h2>
            <p class="text-muted fs-sm mb-0">What sets every box of Mohanlalji &amp; Sons apart from commercial confectionery.</p>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
            <div class="col">
                <div class="glass-panel p-4 h-100">
                    <div class="rounded-circle mb-3 p-3 text-warning d-inline-flex" style="background: rgba(212,175,55,0.15);">
                        <i class="ci-check-circle fs-3"></i>
                    </div>
                    <h4 class="fs-6 fw-bold mb-2">100% Pure Cow Ghee</h4>
                    <p class="text-muted fs-xs mb-0">We categorically reject palm oils, hydrogenated fats, and synthetic aromas. Every batch uses lab-verified pure dairy ghee.</p>
                </div>
            </div>

            <div class="col">
                <div class="glass-panel p-4 h-100">
                    <div class="rounded-circle mb-3 p-3 text-warning d-inline-flex" style="background: rgba(212,175,55,0.15);">
                        <i class="ci-star-filled fs-3"></i>
                    </div>
                    <h4 class="fs-6 fw-bold mb-2">Generational Recipes</h4>
                    <p class="text-muted fs-xs mb-0">Master artisans preserve original proportions of stone-ground cardamom, pure Kashmiri saffron, and freshly roasted pistachios.</p>
                </div>
            </div>

            <div class="col">
                <div class="glass-panel p-4 h-100">
                    <div class="rounded-circle mb-3 p-3 text-warning d-inline-flex" style="background: rgba(212,175,55,0.15);">
                        <i class="ci-shield-check fs-3"></i>
                    </div>
                    <h4 class="fs-6 fw-bold mb-2">State-of-the-Art Hygiene</h4>
                    <p class="text-muted fs-xs mb-0">While our culinary secrets are ancient, our preparation and packaging adhere strictly to modern FSSAI food-grade protocols.</p>
                </div>
            </div>

            <div class="col">
                <div class="glass-panel p-4 h-100">
                    <div class="rounded-circle mb-3 p-3 text-warning d-inline-flex" style="background: rgba(212,175,55,0.15);">
                        <i class="ci-heart fs-3"></i>
                    </div>
                    <h4 class="fs-6 fw-bold mb-2">Warm Indian Hospitality</h4>
                    <p class="text-muted fs-xs mb-0">We treat every patron as an honored guest, crafting bespoke festive packaging for family celebrations and wedding ceremonies.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Timeline of Excellence -->
    <section class="glass-panel p-4 p-md-5 mb-5">
        <div class="text-center mx-auto mb-5" style="max-width: 600px;">
            <span class="royal-badge mb-2">Our Milestones</span>
            <h2 class="font-display fs-2 mb-2">A Journey Across Five Decades</h2>
            <p class="text-muted fs-sm mb-0">From humble beginnings to becoming a benchmark of festive gifting.</p>
        </div>

        <div class="row g-4 text-center text-md-start">
            <div class="col-md-3">
                <div class="border-top border-warning border-3 pt-3">
                    <span class="text-gold-gradient fw-bold font-display fs-3">1974</span>
                    <h5 class="fs-6 fw-bold mb-1">Foundational Roots</h5>
                    <p class="text-muted fs-xs mb-0">Established as a traditional village confectionery committed to pure ghee mithai and warm hospitality.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="border-top border-warning border-3 pt-3">
                    <span class="text-gold-gradient fw-bold font-display fs-3">1996</span>
                    <h5 class="fs-6 fw-bold mb-1">Dry Fruit &amp; Kaju Mastery</h5>
                    <p class="text-muted fs-xs mb-0">Pioneered signature silver-vark Kaju Katli and luxury dry fruit confectioneries that gained acclaim across Gujarat.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="border-top border-warning border-3 pt-3">
                    <span class="text-gold-gradient fw-bold font-display fs-3">2012</span>
                    <h5 class="fs-6 fw-bold mb-1">Modernized Hygiene Facilities</h5>
                    <p class="text-muted fs-xs mb-0">Upgraded to precision vacuum-sealed production lines enabling pan-India transport without loss of fresh aroma.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="border-top border-warning border-3 pt-3">
                    <span class="text-gold-gradient fw-bold font-display fs-3">Today</span>
                    <h5 class="fs-6 fw-bold mb-1">Cherished by 25k+ Patrons</h5>
                    <p class="text-muted fs-xs mb-0">Continuing the sacred legacy of purity, serving thousands of weddings, Diwali celebrations, and corporate galas.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="rounded-5 p-4 p-md-5 text-center text-white position-relative overflow-hidden" 
             style="background: linear-gradient(135deg, #111827 0%, #1A120B 100%); border: 1.5px solid var(--royal-gold);">
        <div class="position-relative z-1 py-3">
            <span class="royal-badge mb-3">Experience Royalty</span>
            <h2 class="font-display fs-2 text-white mb-3">Taste The Legacy of Authentic Pure Ghee</h2>
            <p class="text-light opacity-85 fs-sm mx-auto mb-4" style="max-width: 580px;">
                Order your favorite traditional sweets or collaborate with our gifting team for wedding sweet boxes and festive hampers.
            </p>
            <div class="d-flex justify-content-center gap-3">
                <a href="{{url('productlist')}}" class="btn btn-royal-gold rounded-pill px-4 py-2">
                    Shop Products &rarr;
                </a>
                <a href="{{url('contact')}}" class="btn btn-royal-outline rounded-pill px-4 py-2">
                    Contact Us
                </a>
            </div>
        </div>
    </section>
</div>

@endsection