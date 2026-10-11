@extends('backend.main')
@section('backendbody')

<div class="d-flex align-items-center justify-content-between gap-3 mb-4">
    <div>
        <span class="royal-badge mb-1">Product Editor</span>
        <h1 class="font-display fs-2 mb-1">Edit: {{$product->name}}</h1>
        <p class="text-muted fs-sm mb-0">Update delicacy details, category association, and product imagery.</p>
    </div>
    <a href="{{url('productslist')}}" class="btn btn-outline-secondary rounded-pill px-4">
        &larr; Back to Products
    </a>
</div>

<div class="glass-panel p-4 p-md-5 shadow-sm">
    <form class="needs-validation" novalidate="" action="{{url('updateproduct')}}" enctype="multipart/form-data" method="POST">
        @csrf
        <input type="hidden" name="id" value="{{$product->id}}">

        <div class="row g-3 mb-4">
            <div class="col-md-7">
                <label for="ProductTitle" class="form-label fs-xs text-uppercase fw-bold text-muted">Product Title *</label>
                <input type="text" class="form-control rounded-pill px-3 py-2" id="ProductTitle" 
                       name="name" value="{{$product->name}}" required="">
            </div>
            <div class="col-md-5">
                <label for="CategorySelect" class="form-label fs-xs text-uppercase fw-bold text-muted">Category *</label>
                <select class="form-select rounded-pill px-3 py-2" id="CategorySelect" name="category_id">
                    @foreach ($data as $td)
                        <option value="{{$td->id}}" @if ($td->id == $product->category_id) selected @endif>
                            {{$td->name}}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <label for="ProductPrice" class="form-label fs-xs text-uppercase fw-bold text-muted">Selling Price (₹) *</label>
                <input type="number" step="1" class="form-control rounded-pill px-3 py-2" id="ProductPrice" 
                       name="price" value="{{$product->price ?? 450}}" required="">
            </div>
            <div class="col-md-3">
                <label for="ProductMrp" class="form-label fs-xs text-uppercase fw-bold text-muted">MRP (₹)</label>
                <input type="number" step="1" class="form-control rounded-pill px-3 py-2" id="ProductMrp" 
                       name="mrp" value="{{$product->mrp ?? 500}}">
            </div>
            <div class="col-md-3">
                <label for="ProductWeight" class="form-label fs-xs text-uppercase fw-bold text-muted">Pack Weight</label>
                <input type="text" class="form-control rounded-pill px-3 py-2" id="ProductWeight" 
                       name="weight" value="{{$product->weight ?? '500g Box'}}">
            </div>
            <div class="col-md-3">
                <label for="ProductBadge" class="form-label fs-xs text-uppercase fw-bold text-muted">Highlight Badge</label>
                <input type="text" class="form-control rounded-pill px-3 py-2" id="ProductBadge" 
                       name="badge" value="{{$product->badge ?? 'Pure Desi Ghee'}}">
            </div>
        </div>

        <!-- 4 Images with Current Preview & New Upload -->
        <div class="mb-4">
            <label class="form-label fs-xs text-uppercase fw-bold text-muted mb-2">Product Images</label>
            <div class="row g-3">
                @foreach (['image1', 'image2', 'image3', 'image4'] as $imgField)
                <div class="col-6 col-md-3">
                    <div class="p-3 border rounded-4 text-center bg-body h-100 d-flex flex-column justify-content-between">
                        <div>
                            <small class="text-muted fw-bold d-block mb-2">{{ ucfirst($imgField) }}</small>
                            <div class="ratio ratio-1x1 rounded-3 overflow-hidden border mb-2" style="background: #F8F9FA;">
                                <img src="{{asset('product/'.$product->$imgField)}}" class="w-100 h-100 object-fit-cover" alt="Image" onerror="this.src='{{asset('img/recipe-1.png')}}'">
                            </div>
                        </div>
                        <div>
                            <small class="text-muted fs-xxs d-block mb-1">Replace Image</small>
                            <input type="file" class="form-control form-control-sm" name="{{$imgField}}" accept="image/*">
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="mb-4">
            <label for="descriptionText" class="form-label fs-xs text-uppercase fw-bold text-muted">Description &amp; Highlights *</label>
            <textarea class="form-control rounded-4 p-3" id="descriptionText" name="description" rows="5" required="">{{$product->description}}</textarea>
        </div>

        <div class="d-flex justify-content-end gap-3 pt-3 border-top">
            <a href="{{url('productslist')}}" class="btn btn-secondary rounded-pill px-4">Cancel</a>
            <button type="submit" class="btn btn-royal-gold rounded-pill px-5 shadow-sm">Save Changes &rarr;</button>
        </div>
    </form>
</div>

@endsection