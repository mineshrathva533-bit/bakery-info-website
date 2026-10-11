@extends('backend.main')
@section('backendbody')

<div class="d-flex align-items-center justify-content-between gap-3 mb-4">
    <div>
        <span class="royal-badge mb-1">Category Editor</span>
        <h1 class="font-display fs-2 mb-1">Edit: {{$data->name}}</h1>
        <p class="text-muted fs-sm mb-0">Update collection title and visual asset.</p>
    </div>
    <a href="{{url('Categorylist')}}" class="btn btn-outline-secondary rounded-pill px-4">
        &larr; Back to Categories
    </a>
</div>

<div class="glass-panel p-4 p-md-5 shadow-sm" style="max-width: 680px;">
    <form class="needs-validation" novalidate="" action="{{url('updatecategory')}}" enctype="multipart/form-data" method="POST">
        @csrf
        <input type="hidden" name="id" value="{{$data->id}}">

        <div class="mb-4">
            <label for="CategoryName" class="form-label fs-xs text-uppercase fw-bold text-muted">Category Title *</label>
            <input type="text" name="name" class="form-control rounded-pill px-3 py-2" id="CategoryName" 
                   value="{{$data->name}}" required="">
            <div class="invalid-feedback">Category title is required.</div>
        </div>

        <div class="row align-items-center g-3 mb-4 p-3 border rounded-4 bg-body">
            <div class="col-auto">
                <small class="text-muted d-block mb-1">Current Image</small>
                <div class="rounded-circle overflow-hidden border p-1" style="width: 70px; height: 70px; background: rgba(212,175,55,0.1);">
                    <img src="{{asset('Category/'.$data->image)}}" class="w-100 h-100 object-fit-cover rounded-circle" alt="{{$data->name}}" onerror="this.src='{{asset('img/logo.png')}}'">
                </div>
            </div>
            <div class="col">
                <label for="CategoryNewImg" class="form-label fs-xs text-uppercase fw-bold text-muted">Upload New Image (Optional)</label>
                <input type="file" class="form-control form-control-sm rounded-pill" id="CategoryNewImg" name="image" accept="image/*">
                <small class="text-muted fs-xxs">Leave empty to keep existing image.</small>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-3 pt-3 border-top">
            <a href="{{url('Categorylist')}}" class="btn btn-secondary rounded-pill px-4">Cancel</a>
            <button type="submit" class="btn btn-royal-gold rounded-pill px-5 shadow-sm">Update Category &rarr;</button>
        </div>
    </form>
</div>

@endsection