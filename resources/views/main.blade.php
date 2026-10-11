<!DOCTYPE html>
<html lang="en" data-bs-theme="light" data-pwa="true">

<head>
    <meta charset="utf-8">

    <!-- Viewport -->
    <meta name="viewport"
        content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, viewport-fit=cover">

    <!-- SEO Meta Tags -->
    <title>Mohanlalji &amp; Sons | Royal Sweets, Dry Fruits &amp; Artisanal Farsan • Est. 1974</title>
    <meta name="description" content="Handcrafted pure Desi Ghee Indian sweets, premium roasted dry fruit gift boxes, and authentic artisanal namkeen farsan by Mohanlalji &amp; Sons since 1974.">
    <meta name="keywords" content="Mohanlalji and sons, royal indian sweets, desi ghee mithai, kaju katli, motichoor ladoo, anjeer barfi, ratlami sev, farsan, festive gift hampers, wedding sweets">
    <meta name="author" content="Mohanlalji &amp; Sons Heritage Confectionery">

    <!-- Webmanifest + Favicon / App icons -->
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <link rel="manifest" href="{{asset('manifest.json')}}">
    <link rel="icon" type="image/png" href="{{asset('img/logo.png')}}" sizes="32x32">
    <link rel="apple-touch-icon" href="{{asset('img/logo.png')}}">

    <!-- Theme switcher (color modes) -->
    <script src="{{asset('assets/js/theme-switcher.js')}}"></script>

    <!-- Preloaded local web font (Inter) -->
    <link rel="preload" href="{{asset('assets/fonts/inter-variable-latin.woff2')}}" as="font" type="font/woff2" crossorigin="">

    <!-- Font icons -->
    <link rel="preload" href="{{asset('assets/icons/cartzilla-icons.woff2')}}" as="font" type="font/woff2" crossorigin="">
    <link rel="stylesheet" href="{{asset('assets/icons/cartzilla-icons.min.css')}}">

    <!-- Vendor styles -->
    <link rel="stylesheet" href="{{asset('assets/vendor/swiper/swiper-bundle.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendor/simplebar/simplebar.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendor/glightbox/glightbox.min.css')}}">

    <!-- Google Fonts (Cinzel, Outfit, Plus Jakarta Sans) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700;800&family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap + Theme styles -->
    <link rel="preload" href="{{asset('assets/css/theme.min.css')}}" as="style">
    <link rel="stylesheet" href="{{asset('assets/css/theme.min.css')}}" id="theme-styles">
    
    <!-- Advanced Luxury Design System -->
    <link rel="stylesheet" href="{{asset('assets/css/advanced-luxury.css')}}">
</head>


<!-- Body -->

<body>
    <!-- Shopping cart offcanvas (Empty state) -->
    <div class="offcanvas offcanvas-end pb-sm-2 px-sm-2" id="shoppingCart" tabindex="-1"
        aria-labelledby="shoppingCartLabel" style="width: 500px">
        <div class="offcanvas-header py-3 pt-lg-4">
            <h4 class="offcanvas-title" id="shoppingCartLabel">Shopping cart</h4>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body text-center">
            <svg class="d-block mx-auto mb-4" xmlns="http://www.w3.org/2000/svg" width="60" viewbox="0 0 29.5 30">
                <path class="text-body-tertiary"
                    d="M17.8 4c.4 0 .8-.3.8-.8v-2c0-.4-.3-.8-.8-.8-.4 0-.8.3-.8.8v2c0 .4.3.8.8.8zm3.2.6c.4.2.8 0 1-.4l.4-.9c.2-.4 0-.8-.4-1s-.8 0-1 .4l-.4.9c-.2.4 0 .9.4 1zm-7.5-.4c.2.4.6.6 1 .4s.6-.6.4-1l-.4-.9c-.2-.4-.6-.6-1-.4s-.6.6-.4 1l.4.9z"
                    fill="currentColor"></path>
                <path class="text-body-emphasis"
                    d="M10.7 24.5c-1.5 0-2.8 1.2-2.8 2.8S9.2 30 10.7 30s2.8-1.2 2.8-2.8-1.2-2.7-2.8-2.7zm0 4c-.7 0-1.2-.6-1.2-1.2s.6-1.2 1.2-1.2 1.2.6 1.2 1.2-.5 1.2-1.2 1.2zm11.1-4c-1.5 0-2.8 1.2-2.8 2.8a2.73 2.73 0 0 0 2.8 2.8 2.73 2.73 0 0 0 2.8-2.8c0-1.6-1.3-2.8-2.8-2.8zm0 4c-.7 0-1.2-.6-1.2-1.2s.6-1.2 1.2-1.2 1.2.6 1.2 1.2-.6 1.2-1.2 1.2zM8.7 18h16c.3 0 .6-.2.7-.5l4-10c.2-.5-.2-1-.7-1H9.3c-.4 0-.8.3-.8.8s.4.7.8.7h18.3l-3.4 8.5H9.3L5.5 1C5.4.7 5.1.5 4.8.5h-4c-.5 0-.8.3-.8.7s.3.8.8.8h3.4l3.7 14.6a3.24 3.24 0 0 0-2.3 3.1C5.5 21.5 7 23 8.7 23h16c.4 0 .8-.3.8-.8s-.3-.8-.8-.8h-16a1.79 1.79 0 0 1-1.8-1.8c0-1 .9-1.6 1.8-1.6z"
                    fill="currentColor"></path>
            </svg>
            <h6 class="mb-2">Your shopping cart is currently empty!</h6>
            <p class="fs-sm mb-4">Explore our wide range of products and add items to your cart to proceed with your
                purchase.</p>
            <a class="btn btn-dark rounded-pill" href="shop-catalog-furniture.html">Continue shopping</a>
        </div>
    </div>


    <!-- Navigation bar (Page header) -->
   @include('header')


    <!-- Page content -->
    <main class="content-wrapper">
        
        @yield('body')
       
    </main>


    <!-- Page footer -->
    @include('footer')


    <!-- Floating WhatsApp Quick Connect -->
    <a href="https://wa.me/917947146962?text=Hello%20Mohanlalji%20%26%20Sons%2C%20I%20would%20like%20to%20inquire%20about%20your%20products." 
       target="_blank" 
       rel="noopener noreferrer" 
       class="floating-whatsapp" 
       title="Order on WhatsApp">
        <i class="ci-message-circle fs-base"></i>
        <span>Order on WhatsApp</span>
    </a>

    <!-- Back to top button -->
    <div class="floating-buttons position-fixed top-50 end-0 z-sticky me-3 me-xl-4 pb-4">
        <a class="btn-scroll-top btn btn-sm bg-body border-0 rounded-pill shadow animate-slide-end" href="#top">
            Top
            <i class="ci-arrow-right fs-base ms-1 me-n1 animate-target"></i>
            <span class="position-absolute top-0 start-0 w-100 h-100 border rounded-pill z-0"></span>
            <svg class="position-absolute top-0 start-0 w-100 h-100 z-1" viewbox="0 0 62 32" fill="none"
                xmlns="http://www.w3.org/2000/svg">
                <rect x=".75" y=".75" width="60.5" height="30.5" rx="15.25" stroke="currentColor" stroke-width="1.5"
                    stroke-miterlimit="10"></rect>
            </svg>
        </a>
    </div>


    <!-- Vendor scripts -->
    <script src="{{asset('assets/vendor/swiper/swiper-bundle.min.js')}}"></script>
    <script src="{{asset('assets/vendor/simplebar/simplebar.min.js ')}}"></script>
    <script src="{{asset('assets/vendor/glightbox/glightbox.min.js ')}}"></script>

    <!-- Bootstrap + Theme scripts -->
    <script src="{{asset('assets/js/theme.min.js')}}"></script>


</body>

</html>