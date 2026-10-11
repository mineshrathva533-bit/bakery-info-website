@extends('backend.main')
@section('backendbody')

<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-panel border shadow-xl">
            <div class="modal-header border-bottom pb-3">
                <div>
                    <h5 class="modal-title font-display fs-5" id="addCategoryModalLabel">Add New Category</h5>
                    <small class="text-muted">Create a new collection category for delicacies.</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form class="needs-validation" enctype="multipart/form-data" action="{{url('addcategory')}}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="catName" class="form-label fs-xs text-uppercase fw-bold text-muted">Category Title *</label>
                        <input type="text" name="name" class="form-control rounded-pill px-3 py-2" id="catName" 
                               placeholder="e.g. Royal Sweets &amp; Mithai" required="">
                        <div class="invalid-feedback">Category name is required.</div>
                    </div>
                    <div class="mb-4">
                        <label for="catImg" class="form-label fs-xs text-uppercase fw-bold text-muted">Category Visual Icon / Photo *</label>
                        <input type="file" class="form-control rounded-pill px-3 py-2" id="catImg" name="image" required="" accept="image/*">
                        <div class="invalid-feedback">Category image is required.</div>
                    </div>
                    <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-royal-gold rounded-pill px-5 shadow-sm">Save Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Header Section -->
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
    <div>
        <span class="royal-badge mb-1">Collection Management</span>
        <h1 class="font-display fs-2 mb-1">Categories Directory</h1>
        <p class="text-muted fs-sm mb-0">Organize your sweets, savories, and gifting hampers into categories.</p>
    </div>
    <div>
        <button type="button" class="btn btn-royal-gold rounded-pill px-4 py-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
            <i class="ci-plus me-1"></i> Add Category
        </button>
    </div>
</div>

<!-- Category Directory Card -->
<div class="glass-panel p-4 shadow-sm">
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-4">
        <div class="d-flex align-items-center gap-2">
            <h3 class="font-display fs-4 mb-0">Active Categories</h3>
            <span class="badge bg-body-secondary text-body rounded-pill fs-xs">{{count($data)}} Categories</span>
        </div>
        <div class="position-relative" style="max-width: 280px; width: 100%;">
            <input type="text" id="categorySearchInput" class="form-control form-control-sm rounded-pill px-3" 
                   placeholder="Search categories..." onkeyup="filterCategories()">
        </div>
    </div>

    @if ($data->isEmpty())
        <div class="text-center py-5">
            <i class="ci-folder display-4 text-muted mb-3 d-block"></i>
            <h5 class="font-display fs-5">No Categories Yet</h5>
            <p class="text-muted fs-sm mb-3">Create your first category to group your confectionery items.</p>
            <button type="button" class="btn btn-sm btn-royal-gold rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                + Add Category
            </button>
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle fs-sm table-hover mb-0" id="categoriesTable">
                <thead class="table-light">
                    <tr>
                        <th scope="col" style="width: 70px;">Icon</th>
                        <th scope="col">Category Name</th>
                        <th scope="col">Public URL</th>
                        <th scope="col" class="text-end" style="width: 140px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data as $item)
                    <tr>
                        <td>
                            <div class="rounded-circle overflow-hidden border p-1" style="width: 50px; height: 50px; background: rgba(212,175,55,0.1);">
                                <img src="{{asset('Category/'.$item->image)}}" class="w-100 h-100 object-fit-cover rounded-circle" alt="{{$item->name}}" onerror="this.src='{{asset('img/logo.png')}}'">
                            </div>
                        </td>
                        <td>
                            <a href="{{url('/category/'.$item->id)}}" target="_blank" class="fw-bold text-body text-decoration-none fs-6">
                                {{$item->name}}
                            </a>
                        </td>
                        <td>
                            <code class="text-muted fs-xs">/category/{{$item->id}}</code>
                        </td>
                        <td class="text-end">
                            <div class="d-flex justify-content-end gap-1">
                                <a href="{{url('/category/'.$item->id)}}" target="_blank" 
                                   class="btn btn-sm btn-icon btn-outline-secondary rounded-circle" title="View Collection on Web">
                                    <i class="ci-external-link"></i>
                                </a>
                                <a href="{{url('editcategory', $item->id)}}" 
                                   class="btn btn-sm btn-icon btn-outline-primary rounded-circle" title="Edit Category">
                                    <i class="ci-edit"></i>
                                </a>
                                <a href="{{url('deletecategory', $item->id)}}" 
                                   class="btn btn-sm btn-icon btn-outline-danger rounded-circle" 
                                   onclick="return confirm('Are you sure you want to delete category: {{$item->name}}?');" title="Delete Category">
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
function filterCategories() {
    var input = document.getElementById("categorySearchInput");
    var filter = input.value.toLowerCase();
    var table = document.getElementById("categoriesTable");
    var tr = table.getElementsByTagName("tr");

    for (var i = 1; i < tr.length; i++) {
        var text = tr[i].textContent.toLowerCase();
        tr[i].style.display = text.indexOf(filter) > -1 ? "" : "none";
    }
}
</script>

@endsection