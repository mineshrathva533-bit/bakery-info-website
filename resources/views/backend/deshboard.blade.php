@extends('backend.main')
@section('backendbody')

@php
use App\Models\Category;
use App\Models\Products;
use App\Models\Banner;
use App\Models\Contactlist;

$catCount = Category::count();
$prodCount = Products::count();
$bannerCount = Banner::count();
$inquiryCount = Contactlist::count();
@endphp

<!-- Page Title & Quick Action Header -->
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
    <div>
        <span class="royal-badge mb-1">Executive Console</span>
        <h1 class="font-display fs-2 mb-1">Dashboard Overview</h1>
        <p class="text-muted fs-sm mb-0">Welcome back, Admin. Real-time metrics and customer inquiries.</p>
    </div>

    <!-- Quick Action Bar -->
    <div class="d-flex flex-wrap gap-2">
        <a href="{{url('productslist')}}" class="btn btn-sm btn-royal-gold rounded-pill px-3 py-2 shadow-sm">
            <i class="ci-plus me-1"></i> Add Product
        </a>
        <a href="{{url('Categorylist')}}" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-2">
            <i class="ci-plus me-1"></i> Add Category
        </a>
        <a href="{{url('topbannerlist')}}" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-2">
            <i class="ci-plus me-1"></i> Add Banner
        </a>
        <a href="{{url('settings')}}" class="btn btn-sm btn-outline-warning rounded-pill px-3 py-2 text-decoration-none">
            <i class="ci-settings me-1"></i> Settings &amp; Logo
        </a>
    </div>
</div>

<!-- 4 Key Performance Metric Cards -->
<div class="row g-3 g-md-4 mb-4">
    <!-- Total Products -->
    <div class="col-sm-6 col-xl-3">
        <div class="admin-stat-card h-100 d-flex align-items-center justify-content-between">
            <div>
                <span class="text-muted fs-xs text-uppercase fw-bold d-block mb-1">Live Products</span>
                <h3 class="font-display fs-2 mb-0">{{$prodCount}}</h3>
                <small class="text-success fw-semibold"><i class="ci-trending-up me-1"></i> Active in Catalog</small>
            </div>
            <div class="admin-stat-icon bg-warning bg-opacity-15 text-warning">
                <i class="ci-shopping-bag"></i>
            </div>
        </div>
    </div>

    <!-- Categories -->
    <div class="col-sm-6 col-xl-3">
        <div class="admin-stat-card h-100 d-flex align-items-center justify-content-between">
            <div>
                <span class="text-muted fs-xs text-uppercase fw-bold d-block mb-1">Collections</span>
                <h3 class="font-display fs-2 mb-0">{{$catCount}}</h3>
                <small class="text-info fw-semibold"><i class="ci-folder me-1"></i> Organized Segments</small>
            </div>
            <div class="admin-stat-icon bg-info bg-opacity-15 text-info">
                <i class="ci-grid"></i>
            </div>
        </div>
    </div>

    <!-- Active Banners -->
    <div class="col-sm-6 col-xl-3">
        <div class="admin-stat-card h-100 d-flex align-items-center justify-content-between">
            <div>
                <span class="text-muted fs-xs text-uppercase fw-bold d-block mb-1">Active Banners</span>
                <h3 class="font-display fs-2 mb-0">{{$bannerCount}}</h3>
                <small class="text-primary fw-semibold"><i class="ci-image me-1"></i> Hero Promotions</small>
            </div>
            <div class="admin-stat-icon bg-primary bg-opacity-15 text-primary">
                <i class="ci-layers"></i>
            </div>
        </div>
    </div>

    <!-- Inquiries -->
    <div class="col-sm-6 col-xl-3">
        <div class="admin-stat-card h-100 d-flex align-items-center justify-content-between">
            <div>
                <span class="text-muted fs-xs text-uppercase fw-bold d-block mb-1">Inquiries</span>
                <h3 class="font-display fs-2 mb-0">{{$inquiryCount}}</h3>
                <small class="text-success fw-semibold"><i class="ci-bell me-1"></i> Leads &amp; Orders</small>
            </div>
            <div class="admin-stat-icon bg-success bg-opacity-15 text-success">
                <i class="ci-mail"></i>
            </div>
        </div>
    </div>
</div>

<!-- Customer Inquiries Table Section -->
<div class="glass-panel p-4 shadow-sm">
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-4">
        <div>
            <h3 class="font-display fs-4 mb-1">Recent Customer Inquiries &amp; Orders</h3>
            <p class="text-muted fs-xs mb-0">Messages submitted through the public website contact portal.</p>
        </div>
        <div class="position-relative" style="max-width: 280px; width: 100%;">
            <input type="text" id="inquirySearchInput" class="form-control form-control-sm rounded-pill px-3" 
                   placeholder="Search inquiries..." onkeyup="filterInquiries()">
        </div>
    </div>

    @if ($data->isEmpty())
        <div class="text-center py-5">
            <i class="ci-mail display-4 text-muted mb-3 d-block"></i>
            <h5 class="font-display fs-5">No Inquiries Yet</h5>
            <p class="text-muted fs-sm">Customer inquiries from the contact form will automatically populate here.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle fs-sm table-hover mb-0" id="inquiriesTable">
                <thead class="table-light">
                    <tr>
                        <th scope="col" style="width: 50px;">#</th>
                        <th scope="col">Patron</th>
                        <th scope="col">Contact</th>
                        <th scope="col">Inquiry Subject</th>
                        <th scope="col">Message Snippet</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data as $item)
                    <tr>
                        <td class="fw-bold text-muted">{{ $loop->iteration }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle bg-warning bg-opacity-20 text-warning fw-bold d-flex align-items-center justify-content-center" 
                                     style="width: 32px; height: 32px; font-size: 0.75rem;">
                                    {{ strtoupper(substr($item->name, 0, 1)) }}
                                </div>
                                <span class="fw-semibold text-body">{{$item->name}}</span>
                            </div>
                        </td>
                        <td>
                            <a href="mailto:{{$item->email}}" class="text-muted text-decoration-none d-flex align-items-center gap-1">
                                <i class="ci-mail fs-xs"></i> {{$item->email}}
                            </a>
                        </td>
                        <td>
                            <span class="badge bg-body-secondary text-body fw-semibold px-2 py-1 rounded-pill">
                                {{$item->subject}}
                            </span>
                        </td>
                        <td style="max-width: 280px;">
                            <span class="text-truncate d-block text-muted" title="{{$item->message}}">
                                {{$item->message}}
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="d-flex justify-content-end gap-1">
                                <a href="mailto:{{$item->email}}?subject=Re: {{urlencode($item->subject)}}" 
                                   class="btn btn-sm btn-icon btn-outline-secondary rounded-circle" title="Reply via Email">
                                    <i class="ci-mail"></i>
                                </a>
                                <a href="https://wa.me/?text=Hello%20{{urlencode($item->name)}}%2C%20regarding%20your%20inquiry%20at%20Mohanlalji%20%26%20Sons..." 
                                   target="_blank" class="btn btn-sm btn-icon btn-outline-success rounded-circle" title="Contact on WhatsApp">
                                    <i class="ci-message-circle"></i>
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
function filterInquiries() {
    var input = document.getElementById("inquirySearchInput");
    var filter = input.value.toLowerCase();
    var table = document.getElementById("inquiriesTable");
    var tr = table.getElementsByTagName("tr");

    for (var i = 1; i < tr.length; i++) {
        var text = tr[i].textContent.toLowerCase();
        tr[i].style.display = text.indexOf(filter) > -1 ? "" : "none";
    }
}
</script>

@endsection