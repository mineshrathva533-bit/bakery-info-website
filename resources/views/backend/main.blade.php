<!DOCTYPE html>
<html lang="en" data-bs-theme="light" data-pwa="true">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, viewport-fit=cover">

    <title>Admin Portal • Mohanlalji &amp; Sons</title>
    <meta name="description" content="Mohanlalji & Sons Administrative Management System">
    
    <link rel="icon" type="image/png" href="{{asset('img/logo.png')}}" sizes="32x32">
    <link rel="apple-touch-icon" href="{{asset('img/logo.png')}}">

    <!-- Theme switcher -->
    <script src="{{asset('assets/js/theme-switcher.js')}}"></script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700;800&family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font icons -->
    <link rel="stylesheet" href="{{asset('assets/icons/cartzilla-icons.min.css')}}">

    <!-- Bootstrap + Theme styles -->
    <link rel="stylesheet" href="{{asset('assets/css/theme.min.css')}}" id="theme-styles">
    
    <!-- Advanced Luxury & Admin Styles -->
    <link rel="stylesheet" href="{{asset('assets/css/advanced-luxury.css')}}">
</head>

<body class="bg-body-tertiary">

    <!-- Admin Top Navbar -->
    @include('backend.header')

    <!-- Page Content Container -->
    <main class="content-wrapper">
        <div class="container-fluid px-3 px-lg-4 py-4">
            <div class="row g-4">
                <!-- Sidebar Navigation -->
                @include('backend.sidebar')

                <!-- Main Content Area -->
                <div class="col-lg-9 col-xl-10">
                    @yield('backendbody')
                </div>
            </div>
        </div>
    </main>

    <!-- Admin Footer -->
    <footer class="footer py-3 mt-auto border-top bg-body">
        <div class="container-fluid px-4 d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2 text-muted fs-xs">
            <div>
                &copy; {{date('Y')}} <strong class="text-body">Mohanlalji &amp; Sons</strong>. Administrative Console.
            </div>
            <div class="d-flex align-items-center gap-3">
                <a href="{{url('/')}}" target="_blank" class="text-decoration-none text-gold-gradient fw-bold">
                    <i class="ci-external-link me-1"></i> Visit Live Store
                </a>
                <span>v2.5 Pro</span>
            </div>
        </div>
    </footer>

    <!-- Mobile Offcanvas Menu Toggle Floating Button -->
    <button type="button"
        class="fixed-bottom z-sticky w-100 btn btn-dark rounded-0 d-lg-none py-3 shadow-lg"
        data-bs-toggle="offcanvas" data-bs-target="#accountSidebar" aria-controls="accountSidebar">
        <i class="ci-menu fs-base me-2"></i> Open Navigation Menu
    </button>

    <!-- Bootstrap & Vendor scripts -->
    <script src="{{asset('assets/js/theme.min.js')}}"></script>
</body>
</html>