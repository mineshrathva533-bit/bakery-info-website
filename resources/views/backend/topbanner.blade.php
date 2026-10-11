@extends('backend.main')
@section('backendbody')

<!-- Add Banner Modal -->
<div class="modal fade" id="addBannerModal" tabindex="-1" aria-labelledby="addBannerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content glass-panel border shadow-xl">
            <div class="modal-header border-bottom pb-3">
                <div>
                    <h5 class="modal-title font-display fs-5" id="addBannerModalLabel">Add New Hero Banner</h5>
                    <small class="text-muted">Create a prominent promotional slide for the homepage hero carousel.</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form class="needs-validation" enctype="multipart/form-data" action="{{url('addbanner')}}" method="POST">
                    @csrf
                    <div class="row g-3 mb-3">
                        <div class="col-md-5">
                            <label for="bHeading1" class="form-label fs-xs text-uppercase fw-bold text-muted">Tag / Badge (Heading 1) *</label>
                            <input type="text" name="heading1" class="form-control rounded-pill px-3 py-2" id="bHeading1" 
                                   placeholder="e.g. Royal Heritage Collection" required="">
                            <div class="invalid-feedback">Tag heading is required.</div>
                        </div>
                        <div class="col-md-7">
                            <label for="bHeading2" class="form-label fs-xs text-uppercase fw-bold text-muted">Main Headline (Heading 2) *</label>
                            <input type="text" name="heading2" class="form-control rounded-pill px-3 py-2" id="bHeading2" 
                                   placeholder="e.g. Handcrafted Pure Desi Ghee Sweets" required="">
                            <div class="invalid-feedback">Main headline is required.</div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="bParagrap" class="form-label fs-xs text-uppercase fw-bold text-muted">Subtitle Description *</label>
                        <textarea name="paragrap" class="form-control rounded-4 p-3" id="bParagrap" rows="3" 
                                  placeholder="Brief description about the culinary tradition or festive collection..." required=""></textarea>
                        <div class="invalid-feedback">Description is required.</div>
                    </div>

                    <div class="mb-4">
                        <label for="bImg" class="form-label fs-xs text-uppercase fw-bold text-muted">Banner Image (16:9 Recommended) *</label>
                        <input type="file" class="form-control rounded-pill px-3 py-2" id="bImg" name="image" required="" accept="image/*">
                        <div class="invalid-feedback">Banner image is required.</div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-royal-gold rounded-pill px-5 shadow-sm">Save Banner</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Header Section -->
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
    <div>
        <span class="royal-badge mb-1">Visual Marketing</span>
        <h1 class="font-display fs-2 mb-1">Homepage Hero Banners</h1>
        <p class="text-muted fs-sm mb-0">Manage slides, headlines, and festive campaigns featured on the homepage.</p>
    </div>
    <div>
        <button type="button" class="btn btn-royal-gold rounded-pill px-4 py-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#addBannerModal">
            <i class="ci-plus me-1"></i> Add New Banner
        </button>
    </div>
</div>

<!-- Banners Showcase & Table -->
<div class="glass-panel p-4 shadow-sm">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h3 class="font-display fs-4 mb-0">Active Hero Slides ({{count($data)}})</h3>
    </div>

    @if ($data->isEmpty())
        <div class="text-center py-5">
            <i class="ci-image display-4 text-muted mb-3 d-block"></i>
            <h5 class="font-display fs-5">No Banners Configured</h5>
            <p class="text-muted fs-sm mb-3">Add promotional hero banners to engage visitors on the public storefront.</p>
            <button type="button" class="btn btn-sm btn-royal-gold rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addBannerModal">
                + Add Banner
            </button>
        </div>
    @else
        <div class="row g-4">
            @foreach ($data as $item)
            <div class="col-md-6 col-xl-4">
                <div class="card h-100 rounded-4 overflow-hidden border shadow-sm">
                    <!-- Banner Visual -->
                    <div class="ratio ratio-16x9 bg-dark position-relative">
                        <img src="{{asset('banner/'.$item->image)}}" class="w-100 h-100 object-fit-cover" alt="Banner" onerror="this.src='{{asset('img/recipe-1.png')}}'">
                        <span class="royal-badge position-absolute top-0 start-0 m-2 z-2" style="font-size: 0.65rem;">
                            {{$item->heading1}}
                        </span>
                    </div>

                    <!-- Banner Information -->
                    <div class="p-3 d-flex flex-column justify-content-between flex-grow-1">
                        <div>
                            <h4 class="fs-6 fw-bold mb-1">{{$item->heading2}}</h4>
                            <p class="text-muted fs-xs mb-3" style="line-height: 1.5;">
                                {{$item->paragrap}}
                            </p>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                            <a href="{{url('editbanner', $item->id)}}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                <i class="ci-edit me-1"></i> Edit
                            </a>
                            <a href="{{url('deletebanner', $item->id)}}" 
                               class="btn btn-sm btn-outline-danger rounded-pill px-3"
                               onclick="return confirm('Are you sure you want to delete this banner?');">
                                <i class="ci-trash me-1"></i> Delete
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>

@endsection