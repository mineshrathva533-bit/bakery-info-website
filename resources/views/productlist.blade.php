@extends('main')
@section('body')

@php
use App\Models\Category;
$categories = Category::all();
@endphp

<div class="container py-4 py-lg-5">
    <!-- Breadcrumb & Page Header -->
    <nav class="mb-3" aria-label="breadcrumb">
        <ol class="breadcrumb fs-sm">
            <li class="breadcrumb-item"><a href="{{url('/')}}" class="text-decoration-none">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Artisan Delicacies</li>
        </ol>
    </nav>

    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4 pb-2 border-bottom">
        <div>
            <span class="royal-badge mb-2">Heritage Confectionery</span>
            <h1 class="font-display fs-2 mb-1">Our Complete Delicacies</h1>
            <p class="text-muted fs-sm mb-0">Handcrafted pure desi ghee sweets, crunchy farsan, and premium nuts.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-body-tertiary text-body border px-3 py-2 rounded-pill fs-xs fw-semibold" id="productCountBadge">
                Showing {{ count($products) }} Products
            </span>
        </div>
    </div>

    <!-- Search & Filter Controls Bar -->
    <div class="glass-panel p-3 p-md-4 mb-4">
        <div class="row g-3 align-items-center justify-content-between">
            <!-- Real-time Live Search Input -->
            <div class="col-12 col-md-6 col-lg-5">
                <div class="search-glass-container">
                    <i class="ci-search search-glass-icon"></i>
                    <input type="text" id="productSearchInput" class="search-glass-input" 
                           placeholder="Search sweets, farsan, dry fruits (e.g. Kaju, Ladoo)..."
                           autocomplete="off">
                </div>
            </div>

            <!-- Sort By Selector -->
            <div class="col-12 col-md-6 col-lg-4 text-md-end d-flex align-items-center justify-content-md-end gap-2">
                <label for="productSortSelect" class="fs-xs text-muted text-nowrap fw-bold text-uppercase">Sort By:</label>
                <select id="productSortSelect" class="form-select form-select-sm rounded-pill w-auto" style="min-width: 170px;">
                    <option value="featured">Featured / Best Seller</option>
                    <option value="price-asc">Price: Low to High</option>
                    <option value="price-desc">Price: High to Low</option>
                    <option value="rating-desc">Customer Rating</option>
                </select>
            </div>
        </div>

        <!-- Category Filter Chips -->
        <div class="d-flex flex-wrap gap-2 mt-3 pt-3 border-top align-items-center" id="categoryChips">
            <span class="fs-xs text-muted fw-bold text-uppercase me-1">Category:</span>
            <button type="button" class="filter-chip-btn active" data-category="all">
                All Delicacies
            </button>
            @foreach ($categories as $cat)
            <button type="button" class="filter-chip-btn" data-category="{{ $cat->id }}">
                {{ $cat->name }}
            </button>
            @endforeach
        </div>
    </div>

    <!-- Product Grid -->
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4" id="productGrid">
        @foreach ($products as $pro)
        @php
            $price = $pro->price ?? 450;
            $mrp = $pro->mrp ?? ($price + 50);
            $savings = max(0, $mrp - $price);
            $weight = $pro->weight ?? '500g Box';
            $badge = $pro->badge ?? 'Pure Desi Ghee';
            $rating = $pro->rating ?? '4.9';
            $reviews = $pro->reviews_count ?? 150;
            $waMessage = "Hello Mohanlalji & Sons, I would like to order: " . $pro->name . " (" . $weight . " @ ₹" . $price . "). Please share delivery details.";
        @endphp
        <div class="col product-item-col" 
             data-name="{{ strtolower($pro->name) }}" 
             data-description="{{ strtolower($pro->description) }}"
             data-category-id="{{ $pro->category_id }}"
             data-price="{{ $price }}"
             data-rating="{{ $rating }}">
            <div class="luxury-card h-100 d-flex flex-column">
                <!-- Image Wrapper -->
                <div class="product-img-wrapper position-relative">
                    <img src="{{asset('product/'.$pro->image1)}}" class="main-img" alt="{{$pro->name}}" onerror="this.src='{{asset('img/recipe-1.png')}}'">
                    
                    <!-- Top Badges Overlay -->
                    <div class="position-absolute top-0 start-0 m-2 z-2 d-flex flex-column gap-1 align-items-start">
                        <span class="badge bg-warning text-dark fw-bold rounded-pill shadow-sm" style="font-size: 0.65rem;">
                            {{ $badge }}
                        </span>
                    </div>

                    <!-- Vegetarian Dot Indicator (Top Right) -->
                    <div class="position-absolute top-0 end-0 m-2 z-2" title="100% Vegetarian">
                        <span class="veg-indicator shadow-sm"></span>
                    </div>

                    <!-- Hover Quick Details Action -->
                    <div class="product-hover-actions">
                        <a href="{{url('/productdetails')}}/{{$pro->id}}" class="btn btn-sm btn-light rounded-pill px-3 shadow fw-semibold">
                            Quick Details &rarr;
                        </a>
                    </div>
                </div>

                <!-- Product Body Details -->
                <div class="product-body">
                    <div>
                        <!-- Category & Star Rating Bar -->
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <small class="text-muted fw-semibold" style="font-size: 0.725rem;">
                                {{ $pro->category->name ?? 'Royal Specialty' }}
                            </small>
                            <div class="star-rating-box">
                                <i class="ci-star-filled"></i>
                                <span>{{ $rating }}</span>
                                <span class="text-muted" style="font-size: 0.65rem;">({{ $reviews }})</span>
                            </div>
                        </div>

                        <!-- Product Title -->
                        <h3 class="fs-6 fw-bold mb-1">
                            <a href="{{url('/productdetails')}}/{{$pro->id}}" class="text-body text-decoration-none">
                                {{$pro->name}}
                            </a>
                        </h3>

                        <!-- Pack Weight Pill -->
                        <div class="mb-2">
                            <span class="pack-weight-pill">
                                <i class="ci-package" style="font-size: 0.65rem;"></i>
                                {{ $weight }}
                            </span>
                        </div>

                        <!-- Brief Description -->
                        <p class="text-muted fs-xs mb-3" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.5;">
                            {{$pro->description}}
                        </p>
                    </div>

                    <div>
                        <!-- Price & MRP Line -->
                        <div class="d-flex align-items-baseline mb-3 pt-2 border-top">
                            <span class="price-tag-gold">₹{{ number_format($price, 0) }}</span>
                            @if($mrp > $price)
                            <span class="price-mrp">₹{{ number_format($mrp, 0) }}</span>
                            <span class="save-badge">Save ₹{{ number_format($savings, 0) }}</span>
                            @endif
                        </div>

                        <!-- Dual Action Buttons -->
                        <div class="d-flex gap-2">
                            <a href="{{url('/productdetails')}}/{{$pro->id}}" class="btn btn-sm btn-outline-dark rounded-pill w-50 py-2 fw-semibold">
                                Details
                            </a>
                            <a href="https://wa.me/917947146962?text={{ urlencode($waMessage) }}" 
                               target="_blank" 
                               rel="noopener noreferrer"
                               class="btn-whatsapp-order w-50"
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

    <!-- Zero Results Message (Hidden by default) -->
    <div id="noProductsFound" class="glass-panel p-5 text-center my-5 mx-auto d-none" style="max-width: 500px;">
        <i class="ci-search display-3 text-warning mb-3"></i>
        <h4 class="font-display">No Matching Delicacies Found</h4>
        <p class="text-muted fs-sm mb-4">We couldn't find any items matching your search or selected category. Try searching with a different term.</p>
        <button type="button" id="resetFiltersBtn" class="btn btn-royal-gold rounded-pill px-4">
            Reset All Filters
        </button>
    </div>
</div>

<!-- Interactive Client-side Filter, Search, and Sort Script -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('productSearchInput');
    const categoryButtons = document.querySelectorAll('#categoryChips .filter-chip-btn');
    const sortSelect = document.getElementById('productSortSelect');
    const productGrid = document.getElementById('productGrid');
    const productCols = Array.from(document.querySelectorAll('.product-item-col'));
    const countBadge = document.getElementById('productCountBadge');
    const noResults = document.getElementById('noProductsFound');
    const resetBtn = document.getElementById('resetFiltersBtn');

    let activeCategory = 'all';
    let searchQuery = '';

    function filterAndSortProducts() {
        let visibleCount = 0;

        productCols.forEach(col => {
            const name = col.getAttribute('data-name') || '';
            const desc = col.getAttribute('data-description') || '';
            const catId = col.getAttribute('data-category-id') || '';

            const matchesCategory = (activeCategory === 'all' || catId === activeCategory);
            const matchesSearch = !searchQuery || name.includes(searchQuery) || desc.includes(searchQuery);

            if (matchesCategory && matchesSearch) {
                col.classList.remove('d-none');
                visibleCount++;
            } else {
                col.classList.add('d-none');
            }
        });

        // Update Counter
        if (countBadge) {
            countBadge.textContent = `Showing ${visibleCount} Delicacies`;
        }

        // Toggle Empty State
        if (visibleCount === 0) {
            noResults.classList.remove('d-none');
        } else {
            noResults.classList.add('d-none');
        }

        // Apply Sorting
        sortVisibleProducts();
    }

    function sortVisibleProducts() {
        const sortValue = sortSelect ? sortSelect.value : 'featured';
        const visibleItems = productCols.filter(col => !col.classList.contains('d-none'));

        visibleItems.sort((a, b) => {
            const priceA = parseFloat(a.getAttribute('data-price')) || 0;
            const priceB = parseFloat(b.getAttribute('data-price')) || 0;
            const ratingA = parseFloat(a.getAttribute('data-rating')) || 0;
            const ratingB = parseFloat(b.getAttribute('data-rating')) || 0;

            if (sortValue === 'price-asc') {
                return priceA - priceB;
            } else if (sortValue === 'price-desc') {
                return priceB - priceA;
            } else if (sortValue === 'rating-desc') {
                return ratingB - ratingA;
            }
            return 0; // Default order
        });

        visibleItems.forEach(item => productGrid.appendChild(item));
    }

    // Category click handler
    categoryButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            categoryButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            activeCategory = this.getAttribute('data-category');
            filterAndSortProducts();
        });
    });

    // Real-time search handler
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            searchQuery = this.value.trim().toLowerCase();
            filterAndSortProducts();
        });
    }

    // Sort dropdown handler
    if (sortSelect) {
        sortSelect.addEventListener('change', function () {
            sortVisibleProducts();
        });
    }

    // Reset filters button
    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            if (searchInput) searchInput.value = '';
            searchQuery = '';
            activeCategory = 'all';
            categoryButtons.forEach(b => b.classList.remove('active'));
            const allBtn = document.querySelector('#categoryChips [data-category="all"]');
            if (allBtn) allBtn.classList.add('active');
            if (sortSelect) sortSelect.value = 'featured';
            filterAndSortProducts();
        });
    }
});
</script>

@endsection