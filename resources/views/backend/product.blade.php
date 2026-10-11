@extends('backend.main')
@section('backendbody')

<!-- Add Product Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content glass-panel border shadow-xl">
            <div class="modal-header border-bottom pb-3">
                <div>
                    <h5 class="modal-title font-display fs-5" id="addProductModalLabel">Add New Product Delicacy</h5>
                    <small class="text-muted">Create a new item in the catalog with up to 4 images.</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form class="needs-validation" novalidate="" action="{{url('addproducts')}}" enctype="multipart/form-data" method="POST">
                    @csrf
                    <div class="row g-3 mb-3">
                        <div class="col-md-7">
                            <label for="prodName" class="form-label fs-xs text-uppercase fw-bold text-muted">Product Title *</label>
                            <input type="text" class="form-control rounded-pill px-3" id="prodName" name="name" 
                                   placeholder="e.g. Royal Kaju Katli (Silver Vark)" required="">
                            <div class="invalid-feedback">Product name is required.</div>
                        </div>
                        <div class="col-md-5">
                            <label for="prodCat" class="form-label fs-xs text-uppercase fw-bold text-muted">Category *</label>
                            <select class="form-select rounded-pill px-3" id="prodCat" name="category_id" required="">
                                <option value="">Select Category...</option>
                                @foreach ($data as $cat)
                                    <option value="{{$cat->id}}">{{$cat->name}}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback">Please choose a category.</div>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-3">
                            <label for="prodPrice" class="form-label fs-xs text-uppercase fw-bold text-muted">Selling Price (₹) *</label>
                            <input type="number" step="1" class="form-control rounded-pill px-3" id="prodPrice" name="price" placeholder="520" value="450" required="">
                        </div>
                        <div class="col-md-3">
                            <label for="prodMrp" class="form-label fs-xs text-uppercase fw-bold text-muted">MRP (₹)</label>
                            <input type="number" step="1" class="form-control rounded-pill px-3" id="prodMrp" name="mrp" placeholder="580" value="500">
                        </div>
                        <div class="col-md-3">
                            <label for="prodWeight" class="form-label fs-xs text-uppercase fw-bold text-muted">Pack Weight</label>
                            <input type="text" class="form-control rounded-pill px-3" id="prodWeight" name="weight" placeholder="500g Box" value="500g Box">
                        </div>
                        <div class="col-md-3">
                            <label for="prodBadge" class="form-label fs-xs text-uppercase fw-bold text-muted">Highlight Badge</label>
                            <input type="text" class="form-control rounded-pill px-3" id="prodBadge" name="badge" placeholder="Pure Desi Ghee" value="Pure Desi Ghee">
                        </div>
                    </div>

                    <!-- 4 Images Upload Cards -->
                    <div class="mb-3">
                        <label class="form-label fs-xs text-uppercase fw-bold text-muted">Product Images (Up to 4) *</label>
                        <div class="row g-2">
                            <div class="col-6 col-md-3">
                                <div class="p-2 border rounded-3 text-center bg-body">
                                    <small class="text-muted d-block mb-1">Primary Image *</small>
                                    <input type="file" class="form-control form-control-sm" name="image1" required="" accept="image/*">
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="p-2 border rounded-3 text-center bg-body">
                                    <small class="text-muted d-block mb-1">Angle 2</small>
                                    <input type="file" class="form-control form-control-sm" name="image2" accept="image/*">
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="p-2 border rounded-3 text-center bg-body">
                                    <small class="text-muted d-block mb-1">Angle 3</small>
                                    <input type="file" class="form-control form-control-sm" name="image3" accept="image/*">
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="p-2 border rounded-3 text-center bg-body">
                                    <small class="text-muted d-block mb-1">Angle 4</small>
                                    <input type="file" class="form-control form-control-sm" name="image4" accept="image/*">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="prodDesc" class="form-label fs-xs text-uppercase fw-bold text-muted">Product Description &amp; Highlights *</label>
                        <textarea class="form-control rounded-4 p-3" id="prodDesc" name="description" rows="4" 
                                  placeholder="Describe taste profile, pure ghee formulation, shelf life, and packaging details..." required=""></textarea>
                        <div class="invalid-feedback">Description is required.</div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-royal-gold rounded-pill px-5 shadow-sm">Save Product</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Header Section -->
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
    <div>
        <span class="royal-badge mb-1">Catalogue Management</span>
        <h1 class="font-display fs-2 mb-1">Products &amp; Confectionery</h1>
        <p class="text-muted fs-sm mb-0">Manage all sweets, namkeen, cookies, and dry fruits in your catalog.</p>
    </div>
    <div>
        <button type="button" class="btn btn-royal-gold rounded-pill px-4 py-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#addProductModal">
            <i class="ci-plus me-1"></i> Add New Product
        </button>
    </div>
</div>

<!-- Products Table Container -->
<div class="glass-panel p-4 shadow-sm">
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-4">
        <div class="d-flex align-items-center gap-2">
            <h3 class="font-display fs-4 mb-0">Product Directory</h3>
            <span class="badge bg-body-secondary text-body rounded-pill fs-xs">{{count($products)}} Items</span>
        </div>
        <div class="position-relative" style="max-width: 280px; width: 100%;">
            <input type="text" id="productSearchInput" class="form-control form-control-sm rounded-pill px-3" 
                   placeholder="Search products..." onkeyup="filterProducts()">
        </div>
    </div>

    @if ($products->isEmpty())
        <div class="text-center py-5">
            <i class="ci-shopping-bag display-4 text-muted mb-3 d-block"></i>
            <h5 class="font-display fs-5">No Products Added</h5>
            <p class="text-muted fs-sm mb-3">Your catalog is currently empty. Add your first signature product delicacy.</p>
            <button type="button" class="btn btn-sm btn-royal-gold rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addProductModal">
                + Add Product
            </button>
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle fs-sm table-hover mb-0" id="productsTable">
                <thead class="table-light">
                    <tr>
                        <th scope="col" style="width: 60px;">Image</th>
                        <th scope="col">Product Title</th>
                        <th scope="col">Category</th>
                        <th scope="col">Price / Pack</th>
                        <th scope="col">Description</th>
                        <th scope="col" class="text-end" style="width: 140px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $pro)
                    <tr>
                        <td>
                            <div class="rounded-3 overflow-hidden border" style="width: 50px; height: 50px;">
                                <img src="{{asset('product/'.$pro->image1)}}" class="w-100 h-100 object-fit-cover" alt="{{$pro->name}}" onerror="this.src='{{asset('img/recipe-1.png')}}'">
                            </div>
                        </td>
                        <td>
                            <a href="{{url('/productdetails')}}/{{$pro->id}}" target="_blank" class="fw-bold text-body text-decoration-none">
                                {{$pro->name}}
                            </a>
                            <small class="d-block text-success fw-semibold"><i class="ci-check fs-xxs"></i> {{ $pro->badge ?? 'Pure Ghee' }}</small>
                        </td>
                        <td>
                            <span class="badge bg-warning bg-opacity-15 text-warning-emphasis px-2 py-1 rounded-pill">
                                {{ $pro->category->name ?? 'Uncategorized' }}
                            </span>
                        </td>
                        <td>
                            <div class="fw-bold text-gold-gradient">₹{{ number_format($pro->price ?? 450, 0) }}</div>
                            <small class="text-muted d-block" style="font-size: 0.75rem;">{{ $pro->weight ?? '500g' }}</small>
                        </td>
                        <td style="max-width: 280px;">
                            <span class="text-truncate d-block text-muted" title="{{$pro->description}}">
                                {{$pro->description}}
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="d-flex justify-content-end gap-1">
                                <a href="{{url('/productdetails')}}/{{$pro->id}}" target="_blank" 
                                   class="btn btn-sm btn-icon btn-outline-secondary rounded-circle" title="Preview on Website">
                                    <i class="ci-external-link"></i>
                                </a>
                                <a href="{{url('/editproduct')}}/{{$pro->id}}" 
                                   class="btn btn-sm btn-icon btn-outline-primary rounded-circle" title="Edit Product">
                                    <i class="ci-edit"></i>
                                </a>
                                <a href="{{url('/deleteproduct')}}/{{$pro->id}}" 
                                   class="btn btn-sm btn-icon btn-outline-danger rounded-circle" 
                                   onclick="return confirm('Are you sure you want to delete {{$pro->name}}?');" title="Delete Product">
                                    <i class="ci-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<script>
function filterProducts() {
    var input = document.getElementById("productSearchInput");
    var filter = input.value.toLowerCase();
    var table = document.getElementById("productsTable");
    var tr = table.getElementsByTagName("tr");

    for (var i = 1; i < tr.length; i++) {
        var text = tr[i].textContent.toLowerCase();
        tr[i].style.display = text.indexOf(filter) > -1 ? "" : "none";
    }
}
</script>

@endsection