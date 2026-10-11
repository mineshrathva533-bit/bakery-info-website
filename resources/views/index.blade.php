@extends('main')
@section('body')

<!-- =========================================================================
     HERO SECTION: ROYAL CAROUSEL & HERITAGE SHOWCASE
========================================================================= -->
<section class="position-relative overflow-hidden pt-3 pb-5">
    <!-- Subtle Background Ambient Glow -->
    <div class="position-absolute top-0 start-50 translate-middle-x w-100 h-100 pointer-events-none opacity-25" 
         style="background: radial-gradient(circle at 50% 20%, rgba(212, 175, 55, 0.25) 0%, transparent 60%); z-index: 0;"></div>

    <div class="container position-relative z-1">
        <div class="row align-items-center g-4">
            <!-- Left Banner Slider & Visual Showcase -->
            <div class="col-lg-8">
                <div class="glass-panel p-2 p-md-3 shadow-lg position-relative overflow-hidden">
                    <div class="swiper" data-swiper='{
                        "effect": "fade",
                        "loop": true,
                        "autoplay": { "delay": 4500, "disableOnInteraction": false },
                        "pagination": { "el": ".hero-pagination", "clickable": true },
                        "navigation": { "prevEl": ".hero-prev", "nextEl": ".hero-next" }
                    }'>
                        <div class="swiper-wrapper">
                            @if ($data1->isEmpty())
                                <div class="swiper-slide">
                                    <div class="ratio ratio-16x9 rounded-4 overflow-hidden position-relative">
                                        <img src="{{asset('img/recipe-1.png')}}" class="w-100 h-100 object-fit-cover" alt="Royal Sweets">
                                        <div class="position-absolute bottom-0 start-0 w-100 p-4 p-md-5" 
                                             style="background: linear-gradient(0deg, rgba(11,15,25,0.92) 0%, rgba(11,15,25,0.4) 60%, transparent 100%);">
                                            <span class="royal-badge mb-2">Heritage Recipe</span>
                                            <h2 class="text-white font-display fs-2 mb-1">Handcrafted Royal Mithai</h2>
                                            <p class="text-light opacity-85 fs-sm mb-0">Crafted exclusively in 100% pure cow ghee with dry fruits.</p>
                                        </div>
                                    </div>
                                </div>
                            @else
                                @foreach ($data1 as $td)
                                    <div class="swiper-slide">
                                        <div class="ratio ratio-16x9 rounded-4 overflow-hidden position-relative">
                                            <img src="{{asset('banner/'.$td->image)}}" class="w-100 h-100 object-fit-cover" alt="{{$td->heading1}}">
                                            <div class="position-absolute bottom-0 start-0 w-100 p-3 p-md-5" 
                                                 style="background: linear-gradient(0deg, rgba(11,15,25,0.95) 0%, rgba(11,15,25,0.45) 60%, transparent 100%);">
                                                <span class="royal-badge mb-2">{{$td->heading1 ?? 'Royal Heritage'}}</span>
                                                <h2 class="text-white font-display fs-3 fs-md-2 mb-2">{{$td->heading2}}</h2>
                                                <p class="text-light opacity-85 fs-sm d-none d-md-block mb-3" style="max-width: 600px;">
                                                    {{$td->paragrap}}
                                                </p>
                                                <a href="{{url('productlist')}}" class="btn btn-sm btn-royal-gold rounded-pill px-4">
                                                    Explore Delicacies &rarr;
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>

                        <!-- Navigation Controls -->
                        <button type="button" class="hero-prev btn btn-icon btn-sm glass-pill rounded-circle position-absolute top-50 start-0 translate-middle-y ms-3 z-3 shadow" aria-label="Previous">
                            <i class="ci-chevron-left text-body"></i>
                        </button>
                        <button type="button" class="hero-next btn btn-icon btn-sm glass-pill rounded-circle position-absolute top-50 end-0 translate-middle-y me-3 z-3 shadow" aria-label="Next">
                            <i class="ci-chevron-right text-body"></i>
                        </button>

                        <!-- Bullets -->
                        <div class="hero-pagination position-absolute bottom-0 start-50 translate-middle-x mb-2 z-3 text-center"></div>
                    </div>
                </div>
            </div>

            <!-- Right Hero Card: Heritage Introduction & Quick Action -->
            <div class="col-lg-4">
                <div class="glass-panel p-4 p-xl-5 text-start h-100 d-flex flex-column justify-content-between position-relative overflow-hidden">
                    <div class="position-absolute top-0 end-0 p-4 opacity-10 pointer-events-none">
                        <i class="ci-gift display-1 text-warning"></i>
                    </div>

                    <div>
                        <span class="royal-badge mb-3">
                            <i class="ci-star-filled me-1"></i> Established 1974
                        </span>
                        <h1 class="font-display fs-2 fs-xl-1 lh-sm mb-3">
                            Taste of <span class="text-gold-gradient">Royal Royalty</span> &amp; Pure Tradition
                        </h1>
                        <p class="text-muted fs-sm mb-4" style="line-height: 1.7;">
                            For over 5 decades, Mohanlalji &amp; Sons has been the revered destination for pristine Desi Ghee sweets, crunchy artisanal namkeen, and handcrafted festive hampers.
                        </p>
                    </div>

                    <!-- Dual CTAs -->
                    <div class="d-flex flex-column gap-2 mb-4">
                        <a href="{{url('productlist')}}" class="btn btn-royal-gold rounded-pill py-2 text-center">
                            Browse Collection &rarr;
                        </a>
                        <a href="https://wa.me/917947146962?text=Hello%20Mohanlalji%20%26%20Sons%2C%20I%20would%20like%20to%20order%20sweets%20and%20dry%20fruits." 
                           target="_blank" class="btn btn-outline-success rounded-pill py-2 text-center fw-semibold d-flex align-items-center justify-content-center gap-2">
                            <i class="ci-message-circle fs-base"></i> Order on WhatsApp
                        </a>
                    </div>

                    <!-- Trust Stats Mini-Bar -->
                    <div class="row g-2 pt-3 border-top text-center">
                        <div class="col-4">
                            <h5 class="font-display text-gold-gradient mb-0 fs-5">50+</h5>
                            <small class="text-muted fs-xs">Years Legacy</small>
                        </div>
                        <div class="col-4 border-start border-end">
                            <h5 class="font-display text-gold-gradient mb-0 fs-5">100%</h5>
                            <small class="text-muted fs-xs">Pure Ghee</small>
                        </div>
                        <div class="col-4">
                            <h5 class="font-display text-gold-gradient mb-0 fs-5">25k+</h5>
                            <small class="text-muted fs-xs">Families</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- =========================================================================
     COLLECTIONS / CATEGORIES SHOWCASE
========================================================================= -->
<section class="py-5 bg-body-tertiary position-relative">
    <div class="container position-relative z-1">
        <div class="text-center mx-auto mb-5" style="max-width: 620px;">
            <span class="royal-badge mb-2">Curated With Devotion</span>
            <h2 class="font-display fs-2 text-body mb-2">Royal Category Collections</h2>
            <p class="text-muted fs-sm mb-0">From generational melt-in-mouth mithai to gourmet roasted dry fruits.</p>
        </div>

        <div class="row row-cols-2 row-cols-md-4 g-4 justify-content-center">
            @foreach ($data as $cat)
            <div class="col">
                <a href="{{url('/category')}}/{{$cat->id}}" class="category-circle-card p-3 rounded-4 glass-panel h-100">
                    <div class="icon-wrapper">
                        <img src="{{asset('Category/'.$cat->image)}}" alt="{{$cat->name}}" onerror="this.src='{{asset('img/logo.png')}}'">
                    </div>
                    <h3 class="fs-6 fw-bold text-body mb-1">{{$cat->name}}</h3>
                    <span class="small text-gold-gradient fw-semibold">View Collection &rarr;</span>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>


<!-- =========================================================================
     FEATURED PRODUCTS / BEST SELLERS
========================================================================= -->
<section class="py-5">
    <div class="container">
        <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-4 pb-2">
            <div>
                <span class="royal-badge mb-2">Masterpiece Creations</span>
                <h2 class="font-display fs-2 mb-1">Our Signature Delicacies</h2>
                <p class="text-muted fs-sm mb-0">Prepared fresh every sunrise with purest ingredients and royal heritage.</p>
            </div>
            <a href="{{url('productlist')}}" class="btn btn-royal-outline rounded-pill px-4 align-self-start align-self-md-auto">
                Explore All ({{count($products)}}) &rarr;
            </a>
        </div>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4" id="products-grid">
            @foreach ($products as $pro)
            @php
                $price = $pro->price ?? 450;
                $mrp = $pro->mrp ?? ($price + 50);
                $savings = max(0, $mrp - $price);
                $weight = $pro->weight ?? '500g Box';
                $badge = $pro->badge ?? 'Pure Desi Ghee';
                $rating = $pro->rating ?? '4.9';
                $reviews = $pro->reviews_count ?? 150;
                $waText = urlencode("Hello Mohanlalji & Sons, I would like to order: " . $pro->name . " (" . $weight . " @ ₹" . $price . "). Please share delivery details.");
            @endphp
            <div class="col">
                <div class="luxury-card h-100 d-flex flex-column glass-panel border shadow-sm transition-all hover-translate-y">
                    <!-- Image Box -->
                    <div class="product-img-wrapper position-relative overflow-hidden" style="aspect-ratio: 1/1; background-color: #FAF8F5;">
                        <img src="{{asset('product/'.$pro->image1)}}" class="main-img w-100 h-100 object-fit-cover" alt="{{$pro->name}}" onerror="this.src='{{asset('img/recipe-1.png')}}'">
                        
                        <!-- Floating Badges: Pure Veg + Category Highlight -->
                        <div class="position-absolute top-0 start-0 w-100 p-2 z-2 d-flex align-items-center justify-content-between pointer-events-none">
                            <span class="badge bg-warning text-dark fw-bold rounded-pill shadow-sm fs-2xs px-2 py-1">
                                <i class="ci-star-filled me-1"></i>{{ $badge }}
                            </span>
                            <span class="veg-indicator shadow-sm" title="100% Pure Vegetarian"></span>
                        </div>

                        <!-- Hover Action Bar -->
                        <div class="product-hover-actions">
                            <a href="{{url('/productdetails')}}/{{$pro->id}}" class="btn btn-sm btn-light rounded-pill px-3 shadow fw-semibold">
                                <i class="ci-eye me-1"></i> Quick View
                            </a>
                        </div>
                    </div>

                    <!-- Details Content -->
                    <div class="p-3 d-flex flex-column flex-grow-1 justify-content-between">
                        <div>
                            <!-- Category and Rating Row -->
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <small class="text-gold-gradient fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">
                                    {{ $pro->category->name ?? 'Royal Delicacy' }}
                                </small>
                                <span class="star-rating-box">
                                    <i class="ci-star-filled"></i> {{ $rating }} <span class="text-muted fw-normal fs-3xs">({{ $reviews }})</span>
                                </span>
                            </div>

                            <!-- Product Name -->
                            <h3 class="fs-6 fw-bold mb-1 lh-sm">
                                <a href="{{url('/productdetails')}}/{{$pro->id}}" class="text-body text-decoration-none transition-all hover-text-gold">
                                    {{$pro->name}}
                                </a>
                            </h3>

                            <!-- Weight Pill -->
                            <div class="mb-2">
                                <span class="pack-weight-pill">
                                    <i class="ci-package fs-xs"></i> {{ $weight }}
                                </span>
                            </div>

                            <!-- Description -->
                            <p class="text-muted fs-xs mb-3 line-clamp-2" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.5;">
                                {{$pro->description}}
                            </p>
                        </div>

                        <div>
                            <!-- Price Row -->
                            <div class="d-flex align-items-baseline mb-3 pt-2 border-top">
                                <span class="price-tag-gold">₹{{ number_format($price, 0) }}</span>
                                @if($mrp > $price)
                                <span class="price-mrp">₹{{ number_format($mrp, 0) }}</span>
                                <span class="save-badge">Save ₹{{ number_format($savings, 0) }}</span>
                                @endif
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-flex gap-2">
                                <a href="{{url('/productdetails')}}/{{$pro->id}}" class="btn btn-sm btn-outline-secondary rounded-pill w-45 py-2 fw-semibold text-center">
                                    Details
                                </a>
                                <a href="https://wa.me/917947146962?text={{ $waText }}" 
                                   target="_blank" 
                                   rel="noopener noreferrer"
                                   class="btn-whatsapp-order w-55"
                                   title="Order on WhatsApp">
                                    <i class="ci-message-circle"></i>
                                    <span>Order</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
    </div>
</section>


<!-- =========================================================================
     HERITAGE PILLARS: WHY MOHANLALJI & SONS
========================================================================= -->
<section class="py-5 bg-body-tertiary position-relative overflow-hidden">
    <div class="container position-relative z-1">
        <div class="text-center mx-auto mb-5" style="max-width: 650px;">
            <span class="royal-badge mb-2">Generations of Trust</span>
            <h2 class="font-display fs-2 mb-2">Why Connoisseurs Choose Us</h2>
            <p class="text-muted fs-sm mb-0">Our uncompromising benchmark of authenticity, ethics, and royal heritage.</p>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
            <div class="col">
                <div class="glass-panel p-4 h-100 text-center text-md-start">
                    <div class="rounded-circle mb-3 p-3 text-warning d-inline-flex" style="background: rgba(212,175,55,0.15);">
                        <i class="ci-check-circle fs-3"></i>
                    </div>
                    <h3 class="fs-6 fw-bold mb-2">100% Pure Cow Ghee</h3>
                    <p class="text-muted fs-xs mb-0">Zero hydrogenated vegetable oils or additives. Crafted solely in aromatic, certified pure dairy cow ghee.</p>
                </div>
            </div>

            <div class="col">
                <div class="glass-panel p-4 h-100 text-center text-md-start">
                    <div class="rounded-circle mb-3 p-3 text-warning d-inline-flex" style="background: rgba(212,175,55,0.15);">
                        <i class="ci-sparkles fs-3"></i>
                    </div>
                    <h3 class="fs-6 fw-bold mb-2">Time-Honored Recipes</h3>
                    <p class="text-muted fs-xs mb-0">Handed down since 1974, each recipe balances subtle natural sweetness, rich saffron, and crushed cardamom.</p>
                </div>
            </div>

            <div class="col">
                <div class="glass-panel p-4 h-100 text-center text-md-start">
                    <div class="rounded-circle mb-3 p-3 text-warning d-inline-flex" style="background: rgba(212,175,55,0.15);">
                        <i class="ci-shield-check fs-3"></i>
                    </div>
                    <h3 class="fs-6 fw-bold mb-2">FSSAI Certified Hygiene</h3>
                    <p class="text-muted fs-xs mb-0">Prepared in climate-controlled kitchen facilities with automated packaging and vacuum sealing.</p>
                </div>
            </div>

            <div class="col">
                <div class="glass-panel p-4 h-100 text-center text-md-start">
                    <div class="rounded-circle mb-3 p-3 text-warning d-inline-flex" style="background: rgba(212,175,55,0.15);">
                        <i class="ci-gift fs-3"></i>
                    </div>
                    <h3 class="fs-6 fw-bold mb-2">Wedding &amp; Corporate Hampers</h3>
                    <p class="text-muted fs-xs mb-0">Custom velvet and royal wooden gift boxes tailored for weddings, corporate galas, and Diwali festivities.</p>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- =========================================================================
     FESTIVE BANNER: LUXURY GIFTING PROMO
========================================================================= -->
<section class="py-5">
    <div class="container">
        <div class="rounded-5 p-4 p-md-5 text-white position-relative overflow-hidden shadow-xl" 
             style="background: linear-gradient(135deg, #1A120B 0%, #2A1B0E 50%, #111827 100%); border: 1.5px solid var(--royal-gold);">
            
            <div class="position-absolute top-0 end-0 w-50 h-100 opacity-20 pointer-events-none" 
                 style="background: radial-gradient(circle, #D4AF37 0%, transparent 70%);"></div>

            <div class="row align-items-center g-4 position-relative z-1">
                <div class="col-lg-7">
                    <span class="royal-badge mb-3">Corporate &amp; Wedding Orders</span>
                    <h2 class="font-display fs-2 fs-md-1 text-white mb-3">
                        Curate Bespoke <span class="text-gold-gradient">Festive Hampers</span>
                    </h2>
                    <p class="text-light opacity-90 fs-sm mb-4" style="max-width: 540px; line-height: 1.7;">
                        Celebrate moments of joy with personalized gift packaging, silver vark delicacies, and premium California almonds. Bulk discounts available with pan-India express dispatch.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{url('contact')}}" class="btn btn-royal-gold rounded-pill px-4 py-2">
                            Request Custom Quotation &rarr;
                        </a>
                        <a href="tel:+917947146962" class="btn btn-royal-outline rounded-pill px-4 py-2">
                            <i class="ci-phone me-1"></i> +91 7947146962
                        </a>
                    </div>
                </div>

                <div class="col-lg-5 text-center">
                    <div class="glass-panel p-4 text-start border-royal-gold" style="background: rgba(255, 255, 255, 0.05);">
                        <h4 class="font-display fs-5 text-warning mb-2">Special Festive Perks</h4>
                        <ul class="list-unstyled fs-sm mb-0 d-flex flex-column gap-2 text-light opacity-90">
                            <li><i class="ci-check text-warning me-2"></i> Custom logo embossing on sweet boxes</li>
                            <li><i class="ci-check text-warning me-2"></i> Pan-India temperature-guarded shipping</li>
                            <li><i class="ci-check text-warning me-2"></i> Free tasting sample box for corporate bulk</li>
                            <li><i class="ci-check text-warning me-2"></i> Flexible assortment of sweets &amp; dry fruits</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- =========================================================================
     TESTIMONIALS & CUSTOMER REVIEWS
========================================================================= -->
<section class="py-5 bg-body-tertiary">
    <div class="container">
        <div class="text-center mx-auto mb-5" style="max-width: 600px;">
            <span class="royal-badge mb-2">Cherished Memories</span>
            <h2 class="font-display fs-2 mb-2">Customer Testimonials</h2>
            <p class="text-muted fs-sm mb-0">What royal patrons say about our taste and uncompromising quality.</p>
        </div>

        <div class="row row-cols-1 row-cols-md-3 g-4">
            <div class="col">
                <div class="glass-panel p-4 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="text-warning mb-2 fs-sm">
                            <i class="ci-star-filled"></i><i class="ci-star-filled"></i><i class="ci-star-filled"></i><i class="ci-star-filled"></i><i class="ci-star-filled"></i>
                        </div>
                        <p class="fs-sm text-body mb-3" style="line-height: 1.6;">
                            "The Kaju Katli from Mohanlalji &amp; Sons has been our family tradition for Diwali since my childhood. The purity of desi ghee and the silky texture are unmatched anywhere else."
                        </p>
                    </div>
                    <div class="d-flex align-items-center gap-2 pt-2 border-top">
                        <div class="rounded-circle bg-warning text-dark fw-bold d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; font-size: 0.85rem;">
                            RP
                        </div>
                        <div>
                            <h6 class="fs-sm mb-0">Rajesh Patel</h6>
                            <small class="text-muted fs-xs">Ahmedabad • Verified Patron</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="glass-panel p-4 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="text-warning mb-2 fs-sm">
                            <i class="ci-star-filled"></i><i class="ci-star-filled"></i><i class="ci-star-filled"></i><i class="ci-star-filled"></i><i class="ci-star-filled"></i>
                        </div>
                        <p class="fs-sm text-body mb-3" style="line-height: 1.6;">
                            "Ordered 300 custom dry fruit and sweet hampers for my daughter’s wedding reception. Every single guest complimented the royal packaging and the fresh Motichoor Ladoos."
                        </p>
                    </div>
                    <div class="d-flex align-items-center gap-2 pt-2 border-top">
                        <div class="rounded-circle bg-warning text-dark fw-bold d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; font-size: 0.85rem;">
                            SK
                        </div>
                        <div>
                            <h6 class="fs-sm mb-0">Sunita Kothari</h6>
                            <small class="text-muted fs-xs">Mumbai • Wedding Client</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="glass-panel p-4 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="text-warning mb-2 fs-sm">
                            <i class="ci-star-filled"></i><i class="ci-star-filled"></i><i class="ci-star-filled"></i><i class="ci-star-filled"></i><i class="ci-star-filled"></i>
                        </div>
                        <p class="fs-sm text-body mb-3" style="line-height: 1.6;">
                            "Their artisanal Ratlami sev and roasted pistachios are the crispest savories we've ever tasted. You can truly tell they use fresh stone-ground spices and premium oils."
                        </p>
                    </div>
                    <div class="d-flex align-items-center gap-2 pt-2 border-top">
                        <div class="rounded-circle bg-warning text-dark fw-bold d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; font-size: 0.85rem;">
                            VM
                        </div>
                        <div>
                            <h6 class="fs-sm mb-0">Vikram Mehta</h6>
                            <small class="text-muted fs-xs">Surat • Regular Patron</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection