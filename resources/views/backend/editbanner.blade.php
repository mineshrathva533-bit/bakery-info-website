@extends('backend.main')
@section('backendbody')

<div class="d-flex align-items-center justify-content-between gap-3 mb-4">
    <div>
        <span class="royal-badge mb-1">Banner Editor</span>
        <h1 class="font-display fs-2 mb-1">Edit Hero Slide</h1>
        <p class="text-muted fs-sm mb-0">Update promotional text, headline, and hero photography.</p>
    </div>
    <a href="{{url('topbannerlist')}}" class="btn btn-outline-secondary rounded-pill px-4">
        &larr; Back to Banners
    </a>
</div>

<div class="glass-panel p-4 p-md-5 shadow-sm" style="max-width: 780px;">
    <form class="needs-validation" novalidate="" action="{{url('updatebanner')}}" enctype="multipart/form-data" method="POST">
        @csrf
        <input type="hidden" name="id" value="{{$data->id}}">

        <div class="row g-3 mb-3">
            <div class="col-md-5">
                <label for="bHeading1" class="form-label fs-xs text-uppercase fw-bold text-muted">Tag / Badge (Heading 1) *</label>
                <input type="text" name="heading1" class="form-control rounded-pill px-3 py-2" id="bHeading1" 
                       value="{{$data->heading1}}" required="">
            </div>
            <div class="col-md-7">
                <label for="bHeading2" class="form-label fs-xs text-uppercase fw-bold text-muted">Main Headline (Heading 2) *</label>
                <input type="text" name="heading2" class="form-control rounded-pill px-3 py-2" id="bHeading2" 
                       value="{{$data->heading2}}" required="">
            </div>
        </div>

        <div class="mb-4">
            <label for="bParagrap" class="form-label fs-xs text-uppercase fw-bold text-muted">Subtitle Description *</label>
            <textarea name="paragrap" class="form-control rounded-4 p-3" id="bParagrap" rows="3" required="">{{$data->paragrap}}</textarea>
        </div>

        <div class="row align-items-center g-3 mb-4 p-3 border rounded-4 bg-body">
            <div class="col-md-4">
                <small class="text-muted d-block mb-1">Current Banner</small>
                <div class="ratio ratio-16x9 rounded-3 overflow-hidden border">
                    <img src="{{asset('banner/'.$data->image)}}" class="w-100 h-100 object-fit-cover" alt="Banner" onerror="this.src='{{asset('img/recipe-1.png')}}'">
                </div>
            </div>
            <div class="col-md-8">
                <label for="bNewImg" class="form-label fs-xs text-uppercase fw-bold text-muted">Upload New Banner Image</label>
                <input type="file" class="form-control form-control-sm rounded-pill" id="bNewImg" name="image" accept="image/*">
                <small class="text-muted fs-xxs">Leave empty to keep existing image (16:9 ratio recommended).</small>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-3 pt-3 border-top">
            <a href="{{url('topbannerlist')}}" class="btn btn-secondary rounded-pill px-4">Cancel</a>
            <button type="submit" class="btn btn-royal-gold rounded-pill px-5 shadow-sm">Update Banner &rarr;</button>
        </div>
    </form>
</div>

@endsection