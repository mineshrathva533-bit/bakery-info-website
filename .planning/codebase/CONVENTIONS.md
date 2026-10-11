# Code Conventions & Style Guide

## Architecture Conventions

### 1. Controllers & Route Handling
- All main business logic and administrative controllers reside in [app/Http/Controllers/MainController.php](file:///e:/product/app/Http/Controllers/MainController.php).
- Route endpoints are defined in [routes/web.php](file:///e:/product/routes/web.php).
- Public routes are unauthenticated: `/`, `/about`, `/contact`, `/productlist`, `/category/{id}`, `/productdetails/{id}`.
- Admin routes are protected with the `checkLogin` middleware.

### 2. Models & Data Access
- Models reside in [app/Models/](file:///e:/product/app/Models/):
  - [Products.php](file:///e:/product/app/Models/Products.php)
  - [Category.php](file:///e:/product/app/Models/Category.php)
  - [Banner.php](file:///e:/product/app/Models/Banner.php)
  - [Contactlist.php](file:///e:/product/app/Models/Contactlist.php)
  - [Setting.php](file:///e:/product/app/Models/Setting.php)
  - [User.php](file:///e:/product/app/Models/User.php)
- Eloquent relationships:
  - `Products` belongsTo `Category` via `cat_id`.
  - `Category` hasMany `Products`.

### 3. Views & Templating
- Master layout for storefront: [resources/views/main.blade.php](file:///e:/product/resources/views/main.blade.php).
  - Uses `@include('header')` and `@include('footer')`.
  - Content yields inside `@yield('main')`.
- Admin backend templates reside in [resources/views/backend/](file:///e:/product/resources/views/backend/):
  - `main.blade.php`: Master admin layout with sidebar, navbar, and flash alerts.
  - Subviews for products, categories, banners, inquiries, and settings.

### 4. Design System & CSS
- Base framework: Cartzilla E-Commerce Bootstrap 5 theme (`theme.min.css`).
- Luxury theme override: [public/assets/css/advanced-luxury.css](file:///e:/product/public/assets/css/advanced-luxury.css).
- Design system variables:
  - `--brand-gold-primary: #D4AF37;`
  - `--brand-gold-deep: #AA7C11;`
  - `--brand-ruby: #800020;`
  - `--brand-cream-bg: #FDFBF7;`
  - `--brand-dark-royal: #1A130B;`

### 5. Media Upload Conventions
- Uploaded assets use unique timestamps or slug names and are stored under `public/`:
  - Category images: `public/Category/`
  - Product images: `public/product/`
  - Banner images: `public/banner/`
  - Company & Profile images: `public/img/`
