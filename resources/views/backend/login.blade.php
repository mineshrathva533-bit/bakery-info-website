<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, viewport-fit=cover">
    
    <title>Executive Login • Mohanlalji &amp; Sons</title>
    
    <link rel="icon" type="image/png" href="{{asset('img/logo.png')}}" sizes="32x32">
    
    <!-- Theme switcher -->
    <script src="{{asset('assets/js/theme-switcher.js')}}"></script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700;800&family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font icons -->
    <link rel="stylesheet" href="{{asset('assets/icons/cartzilla-icons.min.css')}}">
    <!-- Bootstrap + Theme styles -->
    <link rel="stylesheet" href="{{asset('assets/css/theme.min.css')}}">
    <!-- Advanced Luxury Styles -->
    <link rel="stylesheet" href="{{asset('assets/css/advanced-luxury.css')}}">
</head>

<body class="bg-body-tertiary d-flex align-items-center min-vh-100 py-4 py-lg-0">
    <div class="container-fluid px-3 px-lg-5">
        <div class="row align-items-center min-vh-100 g-0">
            
            <!-- Left Side: Login Form Box -->
            <div class="col-lg-5 col-xl-4 mx-auto py-5">
                <div class="glass-panel p-4 p-sm-5 shadow-xl position-relative overflow-hidden">
                    
                    <!-- Top Heritage Brand -->
                    <div class="d-flex align-items-center gap-3 mb-4 pb-2 border-bottom">
                        <div class="rounded-circle p-1 shadow-sm d-flex align-items-center justify-content-center" 
                             style="width: 50px; height: 50px; background: rgba(212,175,55,0.2); border: 1.5px solid var(--royal-gold);">
                            <img src="{{asset('img/logo.png')}}" class="w-100 h-100 object-fit-contain" alt="Logo">
                        </div>
                        <div class="lh-1">
                            <span class="d-block font-display fw-bold fs-5 text-body">MOHANLALJI <span class="text-gold-gradient">&amp; SONS</span></span>
                            <small class="text-muted fw-semibold text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.1em;">Executive Portal</small>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h2 class="font-display fs-3 text-body mb-1">Welcome Back</h2>
                        <p class="text-muted fs-sm mb-0">Sign in to manage product delicacies, categories &amp; banners.</p>
                    </div>

                    <!-- Error Alert -->
                    @if ($errors->any())
                        <div class="alert alert-danger rounded-4 py-2 px-3 fs-sm mb-4" role="alert">
                            <i class="ci-close-circle me-1"></i> {{ $errors->first() }}
                        </div>
                    @endif

                    <!-- Login Form -->
                    <form action="{{route('login')}}" method="POST" class="needs-validation" novalidate="">
                        @csrf
                        <div class="mb-3">
                            <label for="adminEmail" class="form-label fs-xs text-uppercase fw-bold text-muted">Email Address</label>
                            <div class="position-relative">
                                <input type="email" class="form-control rounded-pill px-3 py-2 ps-4" 
                                       id="adminEmail" name="email" value="{{ old('email', 'admin@gmail.com') }}" 
                                       placeholder="admin@gmail.com" required="">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="adminPassword" class="form-label fs-xs text-uppercase fw-bold text-muted">Password</label>
                            <div class="position-relative">
                                <input type="password" class="form-control rounded-pill px-3 py-2 ps-4" 
                                       id="adminPassword" name="password" value="admin123" 
                                       placeholder="••••••••" required="">
                            </div>
                        </div>

                        <div class="d-flex align-items-center justify-content-between mb-4 fs-sm">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="rememberMe" checked="">
                                <label class="form-check-label text-muted" for="rememberMe">Remember me</label>
                            </div>
                            <button type="button" class="btn btn-link p-0 text-gold-gradient text-decoration-none fw-semibold fs-xs" 
                                    onclick="document.getElementById('adminEmail').value='admin@gmail.com'; document.getElementById('adminPassword').value='admin123';">
                                Autofill Demo Admin
                            </button>
                        </div>

                        <button type="submit" class="btn btn-lg btn-royal-gold rounded-pill w-100 py-3 shadow-sm mb-3">
                            Authenticate &rarr;
                        </button>
                    </form>

                    <div class="text-center pt-3 border-top">
                        <a href="{{url('/')}}" class="text-muted fs-xs text-decoration-none d-inline-flex align-items-center gap-1">
                            &larr; Return to Public Storefront
                        </a>
                    </div>
                </div>
            </div>

            <!-- Right Side: Luxury Royal Brand Showcase (visible on lg screens) -->
            <div class="col-lg-7 col-xl-7 d-none d-lg-block p-4">
                <div class="rounded-5 p-5 text-white h-100 d-flex flex-column justify-content-between position-relative overflow-hidden shadow-2xl" 
                     style="min-height: 580px; background: linear-gradient(135deg, #111827 0%, #1A120B 60%, #0B0F19 100%); border: 1.5px solid var(--royal-gold);">
                    
                    <!-- Decorative Golden Orb -->
                    <div class="position-absolute top-0 end-0 w-75 h-75 opacity-25 pointer-events-none" 
                         style="background: radial-gradient(circle, #D4AF37 0%, transparent 60%);"></div>

                    <!-- Top Bar in Showcase -->
                    <div class="d-flex align-items-center justify-content-between position-relative z-1">
                        <span class="royal-badge">
                            <i class="ci-shield-check me-1"></i> Secured Access Control
                        </span>
                        <span class="text-warning small fw-bold">Est. 1974 • Royal Heritage</span>
                    </div>

                    <!-- Center Showcase Message -->
                    <div class="position-relative z-1 my-auto py-5" style="max-width: 560px;">
                        <h1 class="font-display fs-1 text-white mb-3">
                            Purveyors of <span class="text-gold-gradient">Royal Delicacies</span> &amp; Festive Grandeur
                        </h1>
                        <p class="text-light opacity-85 fs-sm mb-4" style="line-height: 1.8;">
                            "Every sweet tells a story of devotion, pure cow ghee, and generational integrity. As administrators of the Mohanlalji &amp; Sons heritage, uphold our sacred commitment to purity."
                        </p>

                        <!-- Highlights Pills -->
                        <div class="d-flex flex-wrap gap-2">
                            <span class="badge bg-white bg-opacity-10 text-light rounded-pill px-3 py-2 fs-xs">
                                <i class="ci-check text-warning me-1"></i> Real-time Inquiries Sync
                            </span>
                            <span class="badge bg-white bg-opacity-10 text-light rounded-pill px-3 py-2 fs-xs">
                                <i class="ci-check text-warning me-1"></i> Multi-Image Product Showcase
                            </span>
                            <span class="badge bg-white bg-opacity-10 text-light rounded-pill px-3 py-2 fs-xs">
                                <i class="ci-check text-warning me-1"></i> Hero Carousel Campaigns
                            </span>
                        </div>
                    </div>

                    <!-- Bottom Showcase Footer -->
                    <div class="position-relative z-1 pt-4 border-top border-white border-opacity-10 d-flex align-items-center justify-content-between text-muted fs-xs">
                        <span>Authorized Store Personnel Only</span>
                        <span class="text-warning">Mohanlalji &amp; Sons &copy; {{date('Y')}}</span>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="{{asset('assets/js/theme.min.js')}}"></script>
</body>
</html>