@extends('main')
@section('body')

@php
    $basePrice = (float)($data->price ?? 450);
    $baseMrp = (float)($data->mrp ?? ($basePrice + 60));
    $baseWeight = $data->weight ?? '500g Box';
    $badge = $data->badge ?? 'Pure Desi Ghee';
    $rating = $data->rating ?? '4.9';
    $reviews = $data->reviews_count ?? 220;

    // Weight variations
    $price250g = round(($basePrice * 0.55) / 10) * 10;
    $mrp250g = round(($baseMrp * 0.55) / 10) * 10;
    
    $price500g = $basePrice;
    $mrp500g = $baseMrp;

    $price1kg = round(($basePrice * 1.90) / 10) * 10;
    $mrp1kg = round(($baseMrp * 1.90) / 10) * 10;
@endphp

<div class="container py-4 py-lg-5">
    <!-- Breadcrumb -->
    <nav class="mb-4" aria-label="breadcrumb">
        <ol class="breadcrumb fs-sm">
            <li class="breadcrumb-item"><a href="{{url('/')}}" class="text-decoration-none">Home</a></li>
            <li class="breadcrumb-item"><a href="{{url('productlist')}}" class="text-decoration-none">Delicacies</a></li>
            @if(isset($data->category))
            <li class="breadcrumb-item"><a href="{{url('/category')}}/{{$data->category->id}}" class="text-decoration-none">{{$data->category->name}}</a></li>
            @endif
            <li class="breadcrumb-item active" aria-current="page">{{$data->name}}</li>
        </ol>
    </nav>

    <!-- Product Showcase Stage -->
    <div class="row g-4 g-lg-5 mb-5 pb-3">
        <!-- Left: Image Gallery Stage -->
        <div class="col-lg-7">
            <div class="glass-panel p-3 p-md-4">
                <!-- Main Showcase Image -->
                <div class="ratio ratio-1x1 rounded-4 overflow-hidden mb-3 border position-relative" style="background-color: #F8F9FA;">
                    <img id="mainProductDisplay" src="{{asset('product/'.$data->image1)}}" 
                         alt="{{$data->name}}" class="w-100 h-100 object-fit-cover transition-all" onerror="this.src='{{asset('img/recipe-1.png')}}'">
                    
                    <!-- Top Left Badge -->
                    <span class="royal-badge position-absolute top-0 start-0 m-3 z-2">
                        <i class="ci-star-filled me-1"></i> {{$badge}}
                    </span>

                    <!-- Top Right Veg Indicator -->
                    <div class="position-absolute top-0 end-0 m-3 z-2 bg-white rounded-2 p-1 shadow-sm" title="100% Vegetarian Delicacy">
                        <span class="veg-indicator"></span>
                    </div>
                </div>

                <!-- 4 Thumbnails Selector -->
                <div class="row row-cols-4 g-2" id="galleryThumbs">
                    @php
                        $images = array_filter([$data->image1, $data->image2, $data->image3, $data->image4]);
                        if(empty($images)) { $images = [$data->image1]; }
                    @endphp
                    @foreach ($images as $index => $img)
                    <div class="col">
                        <div class="ratio ratio-1x1 rounded-3 overflow-hidden product-thumb {{ $loop->first ? 'active' : '' }}" 
                             onclick="switchMainGalleryImage('{{asset('product/'.$img)}}', this)"
                             style="background: #FFFFFF;">
                            <img src="{{asset('product/'.$img)}}" alt="Thumb {{$index+1}}" class="w-100 h-100 object-fit-cover" onerror="this.src='{{asset('img/recipe-1.png')}}'">
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Right: Purchase & Details Column -->
        <div class="col-lg-5">
            <div class="glass-panel p-4 p-md-5 h-100 d-flex flex-column justify-content-between">
                <div>
                    <!-- Trust & Certification Badges -->
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3 py-1 fs-xs fw-bold d-inline-flex align-items-center gap-1">
                            <span class="veg-indicator" style="width: 12px; height: 12px;"></span> 100% Vegetarian
                        </span>
                        <span class="badge bg-warning bg-opacity-15 text-warning-emphasis border border-warning border-opacity-25 rounded-pill px-3 py-1 fs-xs fw-bold">
                            <i class="ci-shield-check me-1"></i> FSSAI Certified
                        </span>
                        <span class="badge bg-info bg-opacity-15 text-info-emphasis border border-info border-opacity-25 rounded-pill px-3 py-1 fs-xs fw-bold">
                            Est. 1974 Heritage
                        </span>
                    </div>

                    <!-- Product Title -->
                    <h1 class="font-display fs-2 fs-xl-1 text-body mb-2">{{$data->name}}</h1>

                    <!-- Ratings & Category Line -->
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="star-rating-box">
                            <i class="ci-star-filled"></i>
                            <span class="fw-bold">{{$rating}}</span>
                            <span class="text-muted">({{$reviews}} Verified Customer Reviews)</span>
                        </div>
                        @if(isset($data->category))
                        <span class="text-muted">•</span>
                        <a href="{{url('/category')}}/{{$data->category->id}}" class="text-gold-gradient fw-bold text-decoration-none fs-xs">
                            {{$data->category->name}}
                        </a>
                        @endif
                    </div>

                    <!-- Dynamic Pricing Panel -->
                    <div class="p-3 rounded-3 mb-4" style="background: rgba(212, 175, 55, 0.08); border: 1px solid rgba(212, 175, 55, 0.25);">
                        <div class="d-flex align-items-baseline gap-2 mb-1">
                            <span class="fs-1 fw-bold text-gold-gradient" id="displayPrice">₹{{ number_format($price500g, 0) }}</span>
                            <span class="text-muted text-decoration-line-through fs-5" id="displayMrp">₹{{ number_format($mrp500g, 0) }}</span>
                            <span class="save-badge fs-xs" id="displaySavings">Save ₹{{ number_format($mrp500g - $price500g, 0) }}</span>
                        </div>
                        <small class="text-muted d-block">Inclusive of all taxes • Fresh batch made to order</small>
                    </div>

                    <!-- Weight Selection Group -->
                    <div class="mb-4">
                        <label class="fs-xs text-uppercase text-muted fw-bold d-block mb-2" style="letter-spacing: 0.08em;">
                            Select Pack Size:
                        </label>
                        <div class="weight-selector-group" id="weightSelectors">
                            <button type="button" class="weight-pill-btn" 
                                    data-weight="250g Sampler Box" 
                                    data-price="{{ $price250g }}" 
                                    data-mrp="{{ $mrp250g }}">
                                250g (Sampler) • ₹{{ number_format($price250g, 0) }}
                            </button>
                            <button type="button" class="weight-pill-btn active" 
                                    data-weight="500g Standard Box" 
                                    data-price="{{ $price500g }}" 
                                    data-mrp="{{ $mrp500g }}">
                                500g (Most Popular) • ₹{{ number_format($price500g, 0) }}
                            </button>
                            <button type="button" class="weight-pill-btn" 
                                    data-weight="1kg Royal Gift Tin" 
                                    data-price="{{ $price1kg }}" 
                                    data-mrp="{{ $mrp1kg }}">
                                1kg (Luxury Gift) • ₹{{ number_format($price1kg, 0) }}
                            </button>
                        </div>
                    </div>

                    <!-- Quantity Stepper -->
                    <div class="mb-4 d-flex align-items-center gap-3">
                        <label class="fs-xs text-uppercase text-muted fw-bold mb-0" style="letter-spacing: 0.08em;">Quantity:</label>
                        <div class="qty-stepper">
                            <button type="button" id="btnQtyMinus" aria-label="Decrease">&minus;</button>
                            <input type="number" id="inputQuantity" value="1" min="1" max="50" readonly>
                            <button type="button" id="btnQtyPlus" aria-label="Increase">&plus;</button>
                        </div>
                        <div class="fs-sm fw-semibold text-muted">
                            Total: <strong class="text-body fs-base" id="displayTotalPrice">₹{{ number_format($price500g, 0) }}</strong>
                        </div>
                    </div>

                    <!-- Description Excerpt -->
                    <div class="mb-4">
                        <p class="text-body fs-sm mb-0" style="line-height: 1.8;">
                            {{$data->description}}
                        </p>
                    </div>
                </div>

                <!-- Call to Action Buttons -->
                <div class="pt-3 border-top mt-auto">
                    <div class="d-flex flex-column gap-2">
                        <!-- Primary WhatsApp Order CTA -->
                        <a id="btnWhatsAppDirect" 
                           href="#" 
                           target="_blank" 
                           rel="noopener noreferrer"
                           class="btn btn-lg btn-success rounded-pill py-3 fw-bold d-flex align-items-center justify-content-center gap-2 shadow text-decoration-none"
                           style="background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);">
                            <i class="ci-message-circle fs-4"></i>
                            <span>Order on WhatsApp (Instant Confirmation)</span>
                        </a>

                        <!-- Secondary Call / Inquiry Buttons -->
                        <div class="d-flex gap-2">
                            <a href="tel:+917947146962" class="btn btn-outline-dark rounded-pill py-2 w-50 fw-semibold d-flex align-items-center justify-content-center gap-2">
                                <i class="ci-phone"></i> Call Store (+91 79471 46962)
                            </a>
                            <a href="{{url('contact')}}" class="btn btn-outline-secondary rounded-pill py-2 w-50 fw-semibold d-flex align-items-center justify-content-center gap-2">
                                <i class="ci-mail"></i> Corporate Gifting
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Deep Specifications & Heritage Tabs -->
    <div class="glass-panel p-4 p-md-5 mb-5">
        <ul class="nav nav-pills gap-2 mb-4 pb-2 border-bottom" id="productInfoTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active rounded-pill px-4 fw-semibold" id="tab-craft-btn" data-bs-toggle="pill" data-bs-target="#tab-craft" type="button" role="tab">
                    Artisanal Crafting
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link rounded-pill px-4 fw-semibold" id="tab-ingredients-btn" data-bs-toggle="pill" data-bs-target="#tab-ingredients" type="button" role="tab">
                    Ingredients &amp; Purity
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link rounded-pill px-4 fw-semibold" id="tab-shelf-btn" data-bs-toggle="pill" data-bs-target="#tab-shelf" type="button" role="tab">
                    Shelf Life &amp; Storage
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link rounded-pill px-4 fw-semibold" id="tab-packaging-btn" data-bs-toggle="pill" data-bs-target="#tab-packaging" type="button" role="tab">
                    Luxury Packaging
                </button>
            </li>
        </ul>

        <div class="tab-content" id="productInfoTabContent">
            <!-- Tab 1: Artisanal Crafting -->
            <div class="tab-pane fade show active" id="tab-craft" role="tabpanel">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-8">
                        <h4 class="font-display fs-4 mb-3">Generational Confectionery Heritage</h4>
                        <p class="text-body fs-sm" style="line-height: 1.8;">
                            Every batch of <strong>{{$data->name}}</strong> is hand-stirred in traditional heavy-bottom brass kadhais by our master halwais. We maintain the exact recipe formulated in 1974, ensuring the delicate balance of aromatics, slow-roasted nuts, and rich dairy goodness.
                        </p>
                        <div class="row row-cols-1 row-cols-sm-2 g-3 pt-2">
                            <div class="col d-flex align-items-center gap-2">
                                <i class="ci-check-circle text-warning fs-5"></i>
                                <span class="fs-sm fw-medium">Slow-simmered at controlled temperatures</span>
                            </div>
                            <div class="col d-flex align-items-center gap-2">
                                <i class="ci-check-circle text-warning fs-5"></i>
                                <span class="fs-sm fw-medium">Zero chemical preservatives or artificial colors</span>
                            </div>
                            <div class="col d-flex align-items-center gap-2">
                                <i class="ci-check-circle text-warning fs-5"></i>
                                <span class="fs-sm fw-medium">100% Pure A2 Cow Desi Ghee</span>
                            </div>
                            <div class="col d-flex align-items-center gap-2">
                                <i class="ci-check-circle text-warning fs-5"></i>
                                <span class="fs-sm fw-medium">Certified FSSAI food safety protocols</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 text-center">
                        <div class="p-4 rounded-4" style="background: rgba(212, 175, 55, 0.1); border: 1px dashed var(--royal-gold);">
                            <i class="ci-star display-4 text-warning mb-2"></i>
                            <h5 class="font-display fs-6 mb-1">50+ Years Heritage</h5>
                            <p class="text-muted fs-xs mb-0">Trusted by over 3 generations for Diwali, weddings, and celebratory moments.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab 2: Ingredients & Nutrition -->
            <div class="tab-pane fade" id="tab-ingredients" role="tabpanel">
                <div class="row g-4">
                    <div class="col-md-6">
                        <h5 class="font-display fs-5 mb-3">Key Natural Ingredients</h5>
                        <table class="luxury-specs-table">
                            <tbody>
                                <tr>
                                    <td>Primary Base:</td>
                                    <td class="text-body fw-medium">Finest handpicked nuts, grains &amp; pure cow milk solids</td>
                                </tr>
                                <tr>
                                    <td>Sweetener:</td>
                                    <td class="text-body fw-medium">Refined double-filtered sulphurless cane sugar / Khandsari</td>
                                </tr>
                                <tr>
                                    <td>Cooking Medium:</td>
                                    <td class="text-body fw-medium">100% Pure Traditional Desi Cow Ghee</td>
                                </tr>
                                <tr>
                                    <td>Aromatics:</td>
                                    <td class="text-body fw-medium">Green cardamom pods, royal Kashmiri saffron strands</td>
                                </tr>
                                <tr>
                                    <td>Allergen Note:</td>
                                    <td class="text-body fw-medium">Contains dairy and tree nuts (Cashews/Almonds/Pistachios)</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h5 class="font-display fs-5 mb-3">Nutritional Estimate (Per 100g)</h5>
                        <table class="luxury-specs-table">
                            <tbody>
                                <tr>
                                    <td>Energy:</td>
                                    <td class="text-body fw-medium">~ 480 - 520 kcal</td>
                                </tr>
                                <tr>
                                    <td>Protein:</td>
                                    <td class="text-body fw-medium">9.5g - 12.0g</td>
                                </tr>
                                <tr>
                                    <td>Total Carbohydrates:</td>
                                    <td class="text-body fw-medium">52.0g</td>
                                </tr>
                                <tr>
                                    <td>Healthy Fats:</td>
                                    <td class="text-body fw-medium">28.0g (from pure Desi Ghee &amp; Nuts)</td>
                                </tr>
                                <tr>
                                    <td>Dietary Classification:</td>
                                    <td class="text-success fw-bold"><i class="ci-check me-1"></i> 100% Lacto-Vegetarian</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Tab 3: Shelf Life & Storage -->
            <div class="tab-pane fade" id="tab-shelf" role="tabpanel">
                <div class="row g-4">
                    <div class="col-md-6">
                        <h5 class="font-display fs-5 mb-3">Freshness &amp; Shelf Life Guidelines</h5>
                        <ul class="list-unstyled d-flex flex-column gap-3 fs-sm">
                            <li class="d-flex align-items-start gap-2">
                                <i class="ci-check-circle text-warning fs-base mt-1"></i>
                                <div>
                                    <strong class="d-block text-body">Unopened Vacuum Sealed Box:</strong>
                                    <span class="text-muted">Best before 30 to 45 days from date of manufacturing printed on container.</span>
                                </div>
                            </li>
                            <li class="d-flex align-items-start gap-2">
                                <i class="ci-check-circle text-warning fs-base mt-1"></i>
                                <div>
                                    <strong class="d-block text-body">After Breaking Seal:</strong>
                                    <span class="text-muted">Consume within 10 to 14 days for optimal fragrance, crunch, and authentic melt.</span>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h5 class="font-display fs-5 mb-3">Storage Best Practices</h5>
                        <ul class="list-unstyled d-flex flex-column gap-3 fs-sm">
                            <li class="d-flex align-items-start gap-2">
                                <i class="ci-sun text-warning fs-base mt-1"></i>
                                <div>
                                    <strong class="d-block text-body">Store in a Cool &amp; Dry Place:</strong>
                                    <span class="text-muted">Keep away from direct sunlight, damp spaces, and strong odor surroundings.</span>
                                </div>
                            </li>
                            <li class="d-flex align-items-start gap-2">
                                <i class="ci-package text-warning fs-base mt-1"></i>
                                <div>
                                    <strong class="d-block text-body">Airtight Containment:</strong>
                                    <span class="text-muted">Transfer leftovers to an airtight tin or food-grade glass jar once outer seal is opened.</span>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Tab 4: Luxury Packaging -->
            <div class="tab-pane fade" id="tab-packaging" role="tabpanel">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-8">
                        <h5 class="font-display fs-5 mb-2">Royal Gold-Embossed Gifting Presentation</h5>
                        <p class="text-body fs-sm" style="line-height: 1.8;">
                            Every order from Mohanlalji &amp; Sons arrives packaged in our signature royal gold-embossed presentation boxes, fitted with food-grade protective cushions and airtight nitrogen-flushed seal. Ideal for Diwali, Raksha Bandhan, wedding invitations, and prestige corporate gifting.
                        </p>
                        <p class="text-muted fs-sm mb-0">
                            Custom ribbons, greeting cards, and corporate company logos can be arranged for bulk orders over 25 boxes.
                        </p>
                    </div>
                    <div class="col-lg-4 text-center">
                        <a href="{{url('contact')}}" class="btn btn-royal-gold rounded-pill px-4 py-2 fw-semibold">
                            Inquire Bulk Gifting
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Creations from the same collection -->
    @php
        $relatedProducts = $products->where('category_id', $data->category_id)->where('id', '!=', $data->id);
    @endphp

    @if($relatedProducts->isNotEmpty())
    <div class="pt-4 border-top">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <span class="royal-badge mb-1">Recommended Pairings</span>
                <h3 class="font-display fs-3 mb-0">More in this Collection</h3>
            </div>
            <a href="{{url('/category')}}/{{$data->category_id}}" class="btn btn-sm btn-royal-outline rounded-pill px-3">
                View All &rarr;
            </a>
        </div>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
            @foreach ($relatedProducts->take(4) as $rel)
            @php
                $relPrice = $rel->price ?? 450;
                $relMrp = $rel->mrp ?? ($relPrice + 50);
                $relSavings = max(0, $relMrp - $relPrice);
                $relWeight = $rel->weight ?? '500g Box';
                $relBadge = $rel->badge ?? 'Pure Desi Ghee';
                $relRating = $rel->rating ?? '4.9';
                $relWaMsg = "Hello Mohanlalji & Sons, I would like to order: " . $rel->name . " (" . $relWeight . " @ ₹" . $relPrice . "). Please share delivery details.";
            @endphp
            <div class="col">
                <div class="luxury-card h-100 d-flex flex-column">
                    <div class="product-img-wrapper position-relative">
                        <img src="{{asset('product/'.$rel->image1)}}" class="main-img" alt="{{$rel->name}}" onerror="this.src='{{asset('img/recipe-1.png')}}'">
                        <div class="position-absolute top-0 start-0 m-2 z-2">
                            <span class="badge bg-warning text-dark fw-bold rounded-pill shadow-sm" style="font-size: 0.65rem;">
                                {{ $relBadge }}
                            </span>
                        </div>
                        <div class="position-absolute top-0 end-0 m-2 z-2" title="100% Vegetarian">
                            <span class="veg-indicator shadow-sm"></span>
                        </div>
                        <div class="product-hover-actions">
                            <a href="{{url('/productdetails')}}/{{$rel->id}}" class="btn btn-sm btn-light rounded-pill px-3 shadow fw-semibold">
                                View Details &rarr;
                            </a>
                        </div>
                    </div>
                    <div class="product-body">
                        <div>
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <small class="text-muted fw-semibold" style="font-size: 0.725rem;">
                                    {{ $rel->category->name ?? 'Royal Delicacy' }}
                                </small>
                                <div class="star-rating-box">
                                    <i class="ci-star-filled"></i>
                                    <span>{{ $relRating }}</span>
                                </div>
                            </div>
                            <h4 class="fs-6 fw-bold mb-1">
                                <a href="{{url('/productdetails')}}/{{$rel->id}}" class="text-body text-decoration-none">
                                    {{$rel->name}}
                                </a>
                            </h4>
                            <div class="mb-2">
                                <span class="pack-weight-pill">
                                    <i class="ci-package" style="font-size: 0.65rem;"></i>
                                    {{ $relWeight }}
                                </span>
                            </div>
                        </div>

                        <div>
                            <div class="d-flex align-items-baseline mb-3 pt-2 border-top">
                                <span class="price-tag-gold">₹{{ number_format($relPrice, 0) }}</span>
                                @if($relMrp > $relPrice)
                                <span class="price-mrp">₹{{ number_format($relMrp, 0) }}</span>
                                <span class="save-badge">Save ₹{{ number_format($relSavings, 0) }}</span>
                                @endif
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{url('/productdetails')}}/{{$rel->id}}" class="btn btn-sm btn-outline-dark rounded-pill w-50 py-2 fw-semibold">
                                    Details
                                </a>
                                <a href="https://wa.me/917947146962?text={{ urlencode($relWaMsg) }}" 
                                   target="_blank" 
                                   rel="noopener noreferrer"
                                   class="btn-whatsapp-order w-50"
                                   title="Order on WhatsApp">
                                    <i class="ci-message-circle"></i> Order
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

<!-- Interactive Product Detail Dynamic Pricing & WhatsApp Order Script -->
<script>
function switchMainGalleryImage(src, element) {
    const mainImg = document.getElementById('mainProductDisplay');
    if (mainImg) {
        mainImg.style.opacity = '0.5';
        setTimeout(() => {
            mainImg.src = src;
            mainImg.style.opacity = '1';
        }, 150);
    }
    document.querySelectorAll('#galleryThumbs .product-thumb').forEach(thumb => {
        thumb.classList.remove('active');
    });
    if (element) {
        element.classList.add('active');
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const productName = @json($data->name);
    const weightButtons = document.querySelectorAll('#weightSelectors .weight-pill-btn');
    const displayPrice = document.getElementById('displayPrice');
    const displayMrp = document.getElementById('displayMrp');
    const displaySavings = document.getElementById('displaySavings');
    const displayTotalPrice = document.getElementById('displayTotalPrice');
    const inputQty = document.getElementById('inputQuantity');
    const btnPlus = document.getElementById('btnQtyPlus');
    const btnMinus = document.getElementById('btnQtyMinus');
    const btnWhatsApp = document.getElementById('btnWhatsAppDirect');

    let currentUnitPrice = {{ $price500g }};
    let currentUnitMrp = {{ $mrp500g }};
    let currentWeight = "500g Standard Box";
    let currentQty = 1;

    function updateCalculations() {
        const total = currentUnitPrice * currentQty;
        const totalMrp = currentUnitMrp * currentQty;
        const savings = Math.max(0, totalMrp - total);

        displayPrice.textContent = `₹${currentUnitPrice.toLocaleString('en-IN')}`;
        displayMrp.textContent = `₹${currentUnitMrp.toLocaleString('en-IN')}`;
        displaySavings.textContent = `Save ₹${savings.toLocaleString('en-IN')}`;
        displayTotalPrice.textContent = `₹${total.toLocaleString('en-IN')}`;

        // Construct dynamic WhatsApp message
        const message = `Hello Mohanlalji & Sons, I would like to order: ${currentQty} x ${productName} (${currentWeight}) totaling ₹${total}. Please confirm freshness and delivery details.`;
        const encodedUrl = `https://wa.me/917947146962?text=${encodeURIComponent(message)}`;
        
        if (btnWhatsApp) {
            btnWhatsApp.href = encodedUrl;
        }
    }

    // Weight selection listener
    weightButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            weightButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            currentUnitPrice = parseFloat(this.getAttribute('data-price')) || 0;
            currentUnitMrp = parseFloat(this.getAttribute('data-mrp')) || 0;
            currentWeight = this.getAttribute('data-weight') || '';

            updateCalculations();
        });
    });

    // Quantity stepper listeners
    if (btnPlus) {
        btnPlus.addEventListener('click', function () {
            currentQty = Math.min(50, currentQty + 1);
            inputQty.value = currentQty;
            updateCalculations();
        });
    }

    if (btnMinus) {
        btnMinus.addEventListener('click', function () {
            currentQty = Math.max(1, currentQty - 1);
            inputQty.value = currentQty;
            updateCalculations();
        });
    }

    // Initial update
    updateCalculations();
});
</script>

@endsection