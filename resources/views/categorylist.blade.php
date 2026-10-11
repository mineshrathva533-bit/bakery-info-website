@extends('main')
@section('body')

@php
use App\Models\Category;
$allCategories = Category::all();
@endphp

<div class="container py-4 py-lg-5">
    <!-- Breadcrumb -->
    <nav class="mb-3" aria-label="breadcrumb">
        <ol class="breadcrumb fs-sm">
            <li class="breadcrumb-item"><a href="{{url('/')}}" class="text-decoration-none">Home</a></li>
            <li class="breadcrumb-item"><a href="{{url('productlist')}}" class="text-decoration-none">All Delicacies</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $data->name ?? 'Category Collection' }}</li>
        </ol>
    </nav>

    <!-- Category Header Card -->
    <div class="glass-panel p-4 p-md-5 mb-4 position-relative overflow-hidden" 
         style="background: linear-gradient(135deg, rgba(212,175,55,0.12) 0%, rgba(17,24,39,0.03) 100%);">
        <div class="row align-items-center g-4 position-relative z-1">
            <div class="col-md-8">
                <span class="royal-badge mb-2">Heritage Collection</span>
                <h1 class="font-display fs-2 fs-md-1 mb-2">{{ $data->name ?? 'Royal Sweets & Mithai' }}</h1>
                <p class="text-muted fs-sm mb-3" style="max-width: 580px;">
                    Explore our celebrated selection of pure ghee preparations and handcrafted savories, crafted following authentic Indian culinary traditions since 1974.
                </p>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold fs-xs" id="catCountBadge">
                        {{ count($products) }} Items in this Category
                    </span>
                    <a href="{{url('productlist')}}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                        View All Collections &rarr;
                    </a>
                </div>
            </div>
            @if(isset($data->image) && $data->image)
            <div class="col-md-4 text-center text-md-end">
                <div class="rounded-circle overflow-hidden d-inline-block shadow-lg p-2" 
                     style="width: 140px; height: 140px; background: rgba(212,175,55,0.2); border: 2px solid var(--royal-gold);">
                    <img src="{{asset('Category/'.$data->image)}}" alt="{{$data->name}}" class="w-100 h-100 object-fit-cover rounded-circle" onerror="this.src='{{asset('img/logo.png')}}'">
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Category Quick Switcher Pills & In-Category Search -->
    <div class="glass-panel p-3 mb-4">
        <div class="row g-3 align-items-center justify-content-between">
            <div class="col-12 col-md-7">
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <span class="fs-xs text-muted fw-bold text-uppercase me-1">Collections:</span>
                    <a href="{{url('productlist')}}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                        All
                    </a>
                    @foreach ($allCategories as $cat)
                    <a href="{{url('/category')}}/{{$cat->id}}" 
                       class="btn btn-sm rounded-pill px-3 {{ (isset($data) && $data->id == $cat->id) ? 'btn-royal-gold shadow-sm' : 'btn-outline-secondary' }}">
                        {{$cat->name}}
                    </a>
                    @endforeach
                </div>
            </div>
            <div class="col-12 col-md-5 col-lg-4">
                <div class="search-glass-container ms-md-auto">
                    <i class="ci-search search-glass-icon"></i>
                    <input type="text" id="catSearchInput" class="search-glass-input" 
                           placeholder="Filter within this collection..."
                           autocomplete="off">
                </div>
            </div>
        </div>
    </div>

    <!-- Products Grid -->
    @if ($products->isEmpty())
        <div class="glass-panel p-5 text-center my-5 mx-auto" style="max-width: 500px;">
            <i class="ci-package display-3 text-warning mb-3"></i>
            <h4 class="font-display">Fresh Batch in Preparation</h4>
            <p class="text-muted fs-sm mb-4">Our master halwais are preparing fresh batches for this collection. In the meantime, explore our other delicacies.</p>
            <a href="{{url('productlist')}}" class="btn btn-royal-gold rounded-pill px-4">Browse All Products</a>
        </div>
    @else
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4" id="catProductGrid">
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
            <div class="col cat-product-col" 
                 data-name="{{ strtolower($pro->name) }}" 
                 data-description="{{ strtolower($pro->description) }}">
                <div class="luxury-card h-100 d-flex flex-column">
                    <!-- Image Box -->
                    <div class="product-img-wrapper position-relative">
                        <img src="{{asset('product/'.$pro->image1)}}" class="main-img" alt="{{$pro->name}}" onerror="this.src='{{asset('img/recipe-1.png')}}'">
                        
                        <div class="position-absolute top-0 start-0 m-2 z-2">
                            <span class="badge bg-warning text-dark fw-bold rounded-pill shadow-sm" style="font-size: 0.65rem;">
                                {{ $badge }}
                            </span>
                        </div>

                        <div class="position-absolute top-0 end-0 m-2 z-2" title="100% Vegetarian">
                            <span class="veg-indicator shadow-sm"></span>
                        </div>

                        <div class="product-hover-actions">
                            <a href="{{url('/productdetails')}}/{{$pro->id}}" class="btn btn-sm btn-light rounded-pill px-3 shadow fw-semibold">
                                Quick Details &rarr;
                            </a>
                        </div>
                    </div>

                    <!-- Details Content -->
                    <div class="product-body">
                        <div>
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <small class="text-muted fw-semibold" style="font-size: 0.725rem;">
                                    {{ $data->name ?? 'Royal Specialty' }}
                                </small>
                                <div class="star-rating-box">
                                    <i class="ci-star-filled"></i>
                                    <span>{{ $rating }}</span>
                                    <span class="text-muted" style="font-size: 0.65rem;">({{ $reviews }})</span>
                                </div>
                            </div>

                            <h3 class="fs-6 fw-bold mb-1">
                                <a href="{{url('/productdetails')}}/{{$pro->id}}" class="text-body text-decoration-none">
                                    {{$pro->name}}
                                </a>
                            </h3>

                            <div class="mb-2">
                                <span class="pack-weight-pill">
                                    <i class="ci-package" style="font-size: 0.65rem;"></i>
                                    {{ $weight }}
                                </span>
                            </div>

                            <p class="text-muted fs-xs mb-3" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.5;">
                                {{$pro->description}}
                            </p>
                        </div>

                        <div>
                            <div class="d-flex align-items-baseline mb-3 pt-2 border-top">
                                <span class="price-tag-gold">₹{{ number_format($price, 0) }}</span>
                                @if($mrp > $price)
                                <span class="price-mrp">₹{{ number_format($mrp, 0) }}</span>
                                <span class="save-badge">Save ₹{{ number_format($savings, 0) }}</span>
                                @endif
                            </div>

                            <!-- Action Buttons -->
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

        <div id="noCatProductsFound" class="glass-panel p-5 text-center my-5 mx-auto d-none" style="max-width: 500px;">
            <i class="ci-search display-3 text-warning mb-3"></i>
            <h4 class="font-display">No Matches Found</h4>
            <p class="text-muted fs-sm mb-4">No items matched your filter term in this collection.</p>
            <button type="button" onclick="document.getElementById('catSearchInput').value=''; document.getElementById('catSearchInput').dispatchEvent(new Event('input'));" class="btn btn-royal-gold rounded-pill px-4">
                Clear Filter
            </button>
        </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const catSearch = document.getElementById('catSearchInput');
    const cols = Array.from(document.querySelectorAll('.cat-product-col'));
    const countBadge = document.getElementById('catCountBadge');
    const noResults = document.getElementById('noCatProductsFound');

    if (catSearch) {
        catSearch.addEventListener('input', function () {
            const query = this.value.trim().toLowerCase();
            let count = 0;
            cols.forEach(col => {
                const name = col.getAttribute('data-name') || '';
                const desc = col.getAttribute('data-description') || '';
                if (!query || name.includes(query) || desc.includes(query)) {
                    col.classList.remove('d-none');
                    count++;
                } else {
                    col.classList.add('d-none');
                }
            });
            if (countBadge) {
                countBadge.textContent = `${count} Items in this Category`;
            }
            if (noResults) {
                if (count === 0) noResults.classList.remove('d-none');
                else noResults.classList.add('d-none');
            }
        });
    }
});
</script>

@endsection