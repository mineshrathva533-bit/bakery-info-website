@extends('backend.main')
@section('backendbody')

<!-- Page Title & Header -->
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
    <div>
        <span class="royal-badge mb-1">Configuration &amp; Identity</span>
        <h1 class="font-display fs-2 mb-1">Company &amp; Profile Settings</h1>
        <p class="text-muted fs-sm mb-0">Update brand identity, company logo, store contact information, and admin security credentials.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{url('admin')}}" class="btn btn-outline-secondary rounded-pill px-3 py-2">
            &larr; Back to Dashboard
        </a>
        <a href="{{url('/')}}" target="_blank" class="btn btn-royal-gold rounded-pill px-3 py-2 shadow-sm">
            <i class="ci-external-link me-1"></i> Preview Store
        </a>
    </div>
</div>

<!-- Success / Error Feedback Alerts -->
@if(session('settings_success'))
    <div class="alert alert-success alert-dismissible fade show rounded-4 mb-4 shadow-sm" role="alert">
        <div class="d-flex align-items-center gap-2">
            <i class="ci-check-circle fs-5"></i>
            <div><strong>Success!</strong> {{ session('settings_success') }}</div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('profile_success'))
    <div class="alert alert-success alert-dismissible fade show rounded-4 mb-4 shadow-sm" role="alert">
        <div class="d-flex align-items-center gap-2">
            <i class="ci-check-circle fs-5"></i>
            <div><strong>Success!</strong> {{ session('profile_success') }}</div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show rounded-4 mb-4 shadow-sm" role="alert">
        <div class="d-flex align-items-center gap-2">
            <i class="ci-close-circle fs-5"></i>
            <div><strong>Please correct the following:</strong> {{ $errors->first() }}</div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row g-4 mb-5">
    <!-- =========================================================================
         SECTION 1: COMPANY IDENTITY & STORE DETAILS
    ========================================================================= -->
    <div class="col-lg-7">
        <div class="glass-panel p-4 p-md-5 h-100 shadow-sm">
            <div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom">
                <div>
                    <h3 class="font-display fs-4 mb-1">Company Details &amp; Logo</h3>
                    <p class="text-muted fs-xs mb-0">Changes reflect live on the public header, footer, and contact pages.</p>
                </div>
                <span class="badge bg-warning bg-opacity-15 text-warning-emphasis rounded-pill px-3 py-1 fs-xs fw-bold">
                    Storefront Brand
                </span>
            </div>

            <form action="{{route('admin.updatesettings')}}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate="">
                @csrf

                <!-- Company Logo Upload & Live Preview -->
                <div class="mb-4 p-3 rounded-4 bg-body border">
                    <label class="form-label fs-xs text-uppercase fw-bold text-muted d-block mb-2">Company Brand Logo</label>
                    <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3">
                        <div class="rounded-circle overflow-hidden p-2 d-flex align-items-center justify-content-center shadow-sm flex-shrink-0" 
                             style="width: 80px; height: 80px; background: rgba(212,175,55,0.15); border: 2px solid var(--royal-gold);">
                            <img id="logoPreview" src="{{asset('img/'.$setting->logo)}}" 
                                 class="w-100 h-100 object-fit-contain" alt="Company Logo" onerror="this.src='{{asset('img/logo.png')}}'">
                        </div>
                        <div class="flex-grow-1">
                            <input type="file" class="form-control form-control-sm rounded-pill mb-1" id="companyLogoInput" name="logo" accept="image/*"
                                   onchange="previewImage(this, 'logoPreview')">
                            <small class="text-muted d-block" style="font-size: 0.725rem;">
                                Recommended: Transparent PNG, SVG or JPG (Square or Circular, max 4MB).
                            </small>
                        </div>
                    </div>
                </div>

                <!-- Company Name & Tagline -->
                <div class="row g-3 mb-3">
                    <div class="col-md-7">
                        <label for="companyName" class="form-label fs-xs text-uppercase fw-bold text-muted">Company / Brand Name *</label>
                        <input type="text" class="form-control rounded-pill px-3 py-2" id="companyName" 
                               name="company_name" value="{{ old('company_name', $setting->company_name) }}" required="">
                    </div>
                    <div class="col-md-5">
                        <label for="companyTagline" class="form-label fs-xs text-uppercase fw-bold text-muted">Heritage Tagline</label>
                        <input type="text" class="form-control rounded-pill px-3 py-2" id="companyTagline" 
                               name="tagline" value="{{ old('tagline', $setting->tagline) }}">
                    </div>
                </div>

                <!-- Phone & WhatsApp -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="companyPhone" class="form-label fs-xs text-uppercase fw-bold text-muted">Phone Number *</label>
                        <input type="text" class="form-control rounded-pill px-3 py-2" id="companyPhone" 
                               name="phone" value="{{ old('phone', $setting->phone) }}" required="">
                    </div>
                    <div class="col-md-6">
                        <label for="companyWa" class="form-label fs-xs text-uppercase fw-bold text-muted">WhatsApp Number (Orders)</label>
                        <input type="text" class="form-control rounded-pill px-3 py-2" id="companyWa" 
                               name="whatsapp" value="{{ old('whatsapp', $setting->whatsapp) }}">
                        <small class="text-muted fs-xxs">Numbers with country code (e.g. 917947146962)</small>
                    </div>
                </div>

                <!-- Email & Timings -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="companyEmail" class="form-label fs-xs text-uppercase fw-bold text-muted">Official Email Address *</label>
                        <input type="email" class="form-control rounded-pill px-3 py-2" id="companyEmail" 
                               name="email" value="{{ old('email', $setting->email) }}" required="">
                    </div>
                    <div class="col-md-6">
                        <label for="companyTiming" class="form-label fs-xs text-uppercase fw-bold text-muted">Store Timings</label>
                        <input type="text" class="form-control rounded-pill px-3 py-2" id="companyTiming" 
                               name="timing" value="{{ old('timing', $setting->timing) }}">
                    </div>
                </div>

                <!-- Physical Address -->
                <div class="mb-3">
                    <label for="companyAddress" class="form-label fs-xs text-uppercase fw-bold text-muted">Store &amp; Kitchen Address</label>
                    <textarea class="form-control rounded-4 p-3" id="companyAddress" name="address" rows="2">{{ old('address', $setting->address) }}</textarea>
                </div>

                <!-- About Narrative Excerpt -->
                <div class="mb-3">
                    <label for="companyAbout" class="form-label fs-xs text-uppercase fw-bold text-muted">Brand Story &amp; Heritage Summary</label>
                    <textarea class="form-control rounded-4 p-3" id="companyAbout" name="about_text" rows="3">{{ old('about_text', $setting->about_text) }}</textarea>
                </div>

                <!-- Social Media Links -->
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="companyInsta" class="form-label fs-xs text-uppercase fw-bold text-muted">Instagram URL</label>
                        <input type="url" class="form-control rounded-pill px-3 py-2" id="companyInsta" 
                               name="instagram_link" value="{{ old('instagram_link', $setting->instagram_link) }}">
                    </div>
                    <div class="col-md-6">
                        <label for="companyFb" class="form-label fs-xs text-uppercase fw-bold text-muted">Facebook URL</label>
                        <input type="url" class="form-control rounded-pill px-3 py-2" id="companyFb" 
                               name="facebook_link" value="{{ old('facebook_link', $setting->facebook_link) }}">
                    </div>
                </div>

                <div class="d-flex justify-content-end pt-3 border-top">
                    <button type="submit" class="btn btn-royal-gold rounded-pill px-5 py-2 shadow-sm fw-bold">
                        Save Company Details &amp; Logo &rarr;
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- =========================================================================
         SECTION 2: ADMIN PROFILE & SECURITY
    ========================================================================= -->
    <div class="col-lg-5">
        <div class="glass-panel p-4 p-md-5 h-100 shadow-sm d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom">
                    <div>
                        <h3 class="font-display fs-4 mb-1">Admin Profile &amp; Photo</h3>
                        <p class="text-muted fs-xs mb-0">Update your avatar, login email, and security password.</p>
                    </div>
                    <span class="badge bg-primary bg-opacity-15 text-primary-emphasis rounded-pill px-3 py-1 fs-xs fw-bold">
                        Account
                    </span>
                </div>

                <form action="{{route('admin.updateprofile')}}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate="">
                    @csrf

                    <!-- Admin Avatar Upload & Live Preview -->
                    <div class="mb-4 p-3 rounded-4 bg-body border text-center">
                        <div class="position-relative d-inline-block mb-3">
                            <div class="rounded-circle overflow-hidden shadow-md mx-auto" 
                                 style="width: 100px; height: 100px; border: 3px solid var(--royal-gold); background: #1E293B;">
                                <img id="avatarPreview" src="{{asset('img/'.$user->image)}}" 
                                     class="w-100 h-100 object-fit-cover" alt="Admin Avatar" onerror="this.src='{{asset('img/admin_avatar.svg')}}'">
                            </div>
                            <span class="position-absolute bottom-0 end-0 bg-success border border-white rounded-circle p-1" title="Online Admin"></span>
                        </div>
                        <label for="adminAvatarInput" class="form-label fs-xs text-uppercase fw-bold text-muted d-block mb-1">Change Admin Photo</label>
                        <input type="file" class="form-control form-control-sm rounded-pill mx-auto" style="max-width: 280px;" 
                               id="adminAvatarInput" name="image" accept="image/*"
                               onchange="previewImage(this, 'avatarPreview')">
                        <small class="text-muted d-block mt-1" style="font-size: 0.725rem;">
                            Supports JPG, PNG, WEBP, SVG (Max 4MB).
                        </small>
                    </div>

                    <!-- Admin Name -->
                    <div class="mb-3">
                        <label for="adminName" class="form-label fs-xs text-uppercase fw-bold text-muted">Admin Full Name *</label>
                        <input type="text" class="form-control rounded-pill px-3 py-2" id="adminName" 
                               name="name" value="{{ old('name', $user->name) }}" required="">
                    </div>

                    <!-- Admin Email -->
                    <div class="mb-3">
                        <label for="adminEmailInput" class="form-label fs-xs text-uppercase fw-bold text-muted">Login Email Address *</label>
                        <input type="email" class="form-control rounded-pill px-3 py-2" id="adminEmailInput" 
                               name="email" value="{{ old('email', $user->email) }}" required="">
                        <small class="text-muted fs-xxs">Used to log in to the administrative portal.</small>
                    </div>

                    <!-- Change Password (Optional) -->
                    <div class="mb-4 pt-2 border-top">
                        <label for="adminNewPass" class="form-label fs-xs text-uppercase fw-bold text-muted">New Password (Leave blank to keep current)</label>
                        <input type="password" class="form-control rounded-pill px-3 py-2" id="adminNewPass" 
                               name="password" placeholder="••••••••" minlength="6">
                        <small class="text-muted fs-xxs">Minimum 6 characters. Leave empty if you don't wish to change password.</small>
                    </div>

                    <div class="d-flex justify-content-end pt-3 border-top">
                        <button type="submit" class="btn btn-royal-gold rounded-pill px-5 py-2 shadow-sm fw-bold">
                            Update Profile &amp; Photo &rarr;
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function previewImage(input, previewElementId) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById(previewElementId).src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

@endsection
