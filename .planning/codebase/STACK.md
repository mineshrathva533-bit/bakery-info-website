# Tech Stack

## Core Technologies
- **Backend Framework**: [Laravel 11.36.1](file:///e:/product/composer.json)
- **Language / Runtime**: PHP 8.2+ ([PHP 8.2.12](file:///e:/product/.env))
- **Database**: SQLite (via `database/database.sqlite`), with MySQL/MariaDB dump backup available (`informativewebsite.sql`)
- **Web Server Options**:
  - `php artisan serve` (CLI development server, local port 8000)
  - Apache / XAMPP (`C:\xampp\htdocs\product` junction configured)

## Frontend & Styling Architecture
- **Templating Engine**: Laravel Blade (`resources/views/`)
- **Theme Foundation**: Cartzilla E-Commerce Bootstrap 5 Theme ([theme.min.css](file:///e:/product/public/assets/css/theme.min.css))
- **Design System Layer**: [advanced-luxury.css](file:///e:/product/public/assets/css/advanced-luxury.css) (Royal Gold, Glassmorphism, Cinzel & Plus Jakarta Sans typography)
- **Icon System**: Cartzilla Font Icons ([cartzilla-icons.min.css](file:///e:/product/public/assets/icons/cartzilla-icons.min.css))
- **Interactive UI Components**:
  - Swiper Carousel 11 ([swiper-bundle.min.css](file:///e:/product/public/assets/vendor/swiper/swiper-bundle.min.css), [swiper-bundle.min.js](file:///e:/product/public/assets/vendor/swiper/swiper-bundle.min.js))
  - Simplebar Custom Scrollbar ([simplebar.min.css](file:///e:/product/public/assets/vendor/simplebar/simplebar.min.css))
  - Glightbox Lightbox Preview ([glightbox.min.css](file:///e:/product/public/assets/vendor/glightbox/glightbox.min.css))
  - Bootstrap 5 Theme bundle ([theme.min.js](file:///e:/product/public/assets/js/theme.min.js))
- **PWA Configuration**: Valid web app manifest ([manifest.json](file:///e:/product/public/manifest.json))

## Assets Pipeline
- Assets are precompiled static bundles stored directly in `public/assets/`
- Vite config present in [vite.config.js](file:///e:/product/vite.config.js) and [package.json](file:///e:/product/package.json) for potential custom bundling
