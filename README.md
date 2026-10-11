# 👑 Mohanlalji & Sons — Heritage Luxury Confectionery Web Platform

> **A high-end, full-stack enterprise web platform crafted for a heritage Indian confectionery brand (Est. 1974), featuring pure desi ghee mithai, artisanal namkeen, roasted dry fruits, and luxury festive gift hampers.**

---

## 📌 Project Overview

**Mohanlalji & Sons** is an e-commerce and brand showcase web application engineered with **Laravel 11** and modern web standards. Built to reflect royal Indian heritage, the application combines a bespoke luxury design system (Royal Gold, Cinzel serif typography, glassmorphism) with high-performance storefront features and an administrative portal for live catalog and company settings management.

### Key Highlights
- 🍯 **Heritage Brand Showcase**: Est. 1974 narrative emphasizing 100% pure desi ghee, natural ingredients, and authentic recipes.
- 🛍️ **Interactive Delicacy Catalogue**: Instant client-side search, category filter chips, and multi-criteria sorting (Price, Rating, Bestseller).
- 📦 **Dynamic Packaging & Pricing**: Weight selection (250g, 500g, 1kg) with real-time price recalculation and multi-angle photo gallery (4 images per product).
- 📲 **Instant WhatsApp Direct Order**: Automatically constructs pre-formatted WhatsApp chat orders containing chosen product title, packaging weight, quantity, and total price.
- ⚙️ **Centralized Admin Management Portal**: Comprehensive control over products, categories, hero banner slides, customer inquiries, and brand/company settings with live image previews.
- 🔄 **Real-Time Storefront Synchronization**: Storefront header, footer, contact info, and logo dynamically update from the admin settings database without manual code changes.

---

## 💻 Technology Stack

### 1. Backend & Server
- **Framework**: [Laravel 11.x](https://laravel.com/) (Modern PHP MVC Framework)
- **Language & Runtime**: PHP 8.2+
- **Database**: SQLite (Active Local Engine) / MySQL & MariaDB compatible
- **ORM**: Eloquent ORM (Relational models & timestamps)
- **Authentication**: Laravel Session-based Auth with custom `checkLogin` middleware guard
- **Development Server**: PHP CLI Server (`php artisan serve`) & Apache/XAMPP compatibility

### 2. Frontend & Styling
- **Templating Engine**: Laravel Blade (`resources/views/`)
- **Base Framework**: Bootstrap 5 (Cartzilla E-Commerce Framework)
- **Design System**: Bespoke `advanced-luxury.css`
  - Royal Gold accents (`#D4AF37`, `#AA7C11`, `#800020`)
  - Warm cream background (`#FDFBF7`) & Royal deep dark accents (`#1A130B`)
  - Glassmorphic navigation headers, cards, and floating pills
- **Typography (Google Fonts CDN + Local)**:
  - `Cinzel` — Royal Serif display headings
  - `Outfit` — Modern body typography & badge labels
  - `Plus Jakarta Sans` — Clean figures & pricing labels
  - `Inter` (Variable Latin local webfont)
- **Iconography**: Cartzilla Font Icons (`.woff2`) & FontAwesome

### 3. JavaScript & Interactive Plugins
- **Swiper.js 11**: Touch-enabled hero banner slideshow and related products carousel
- **Simplebar**: Luxury branded custom scrollbars
- **Glightbox**: High-definition lightbox image zoom
- **Theme Switcher**: Color mode support (Light / Dark mode architecture)
- **Vanilla JavaScript**: Real-time catalog filtering, thumbnail gallery switcher, dynamic WhatsApp order link generator

### 4. Build Tools & DevOps
- **Package Managers**: Composer (PHP) & NPM (Node.js)
- **Asset Bundler**: Vite 6.0 (`vite.config.js`) & Laravel Vite Plugin
- **CSS Preprocessors**: PostCSS & TailwindCSS 3.4
- **PWA Ready**: Web App Manifest (`manifest.json`) and mobile home screen optimizations

---

## 🏗️ Architecture & Modules

```
e:/product/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── MainController.php       # Storefront & Admin business logic
│   │   └── Middleware/
│   │       └── checkLogin.php           # Admin route security guard
│   └── Models/
│       ├── Banner.php                   # Hero slider slides
│       ├── Category.php                 # Confectionery categories
│       ├── Contactlist.php              # Customer inquiries
│       ├── Products.php                 # Delicacy items, pricing, weights
│       ├── Setting.php                  # Brand identity & store settings
│       └── User.php                     # Admin authentication & avatars
├── database/
│   ├── database.sqlite                  # SQLite database file
│   └── migrations/                      # Schema migrations
├── public/
│   ├── assets/
│   │   ├── css/advanced-luxury.css      # Luxury gold design system
│   │   ├── css/theme.min.css            # Base Bootstrap theme
│   │   └── vendor/                      # Swiper, Simplebar, Glightbox
│   ├── banner/                          # Uploaded slider banners
│   ├── Category/                        # Uploaded category thumbnails
│   ├── img/                             # Logos, branding & user avatars
│   ├── product/                         # High-res product photography
│   └── manifest.json                    # PWA Webmanifest
└── resources/views/
    ├── backend/                         # Admin portal views & settings
    ├── index.blade.php                  # Luxury homepage showcase
    ├── productlist.blade.php            # Delicacies catalogue with live filters
    ├── productdetails.blade.php         # Product page with pack selector & WhatsApp
    ├── categorylist.blade.php           # Category-filtered catalogue
    ├── about.blade.php                  # Heritage story (Est. 1974)
    ├── contact.blade.php                # Contact page with dynamic store info
    └── main.blade.php                   # Master storefront layout
```

---

## 🚀 Key Features

### 🛒 Storefront
1. **Hero Experience**: Full-width Swiper hero banner with animated headings, badges, and quick CTAs.
2. **Instant Search & Filters**: Live searching by sweet name, filtering by category (Desi Ghee Mithai, Namkeen, Dry Fruits, Gift Hampers), and sorting by price or rating.
3. **Product Presentation**: Multi-image thumbnail switcher, dynamic weight selection (250g / 500g / 1kg) with automated price computation, culinary tabs (Ingredients, Shelf Life, Crafting Process), and related recommendations.
4. **WhatsApp Ordering**: 1-click WhatsApp order generation with pre-populated order summaries.
5. **Brand Story & Trust**: About page detailing the 50-year heritage since 1974, purity pledge (100% pure desi ghee, no preservatives).
6. **Customer Inquiries**: Contact page with inquiry submission storing directly to the admin database.

### 🔐 Admin Portal (`/admin`)
1. **Access Guard**: Protected by session-based authentication at `/login`.
2. **Product Catalog CRUD**: Manage title, category, description, price, MRP, weight, badge, veg/non-veg flag, and 4 high-resolution photo uploads.
3. **Category Management**: Create, update, or remove categories with cover photos.
4. **Hero Banner Slides**: Add, modify, and delete promotional banner slides.
5. **Inquiries Manager**: View all customer messages and contact requests.
6. **Brand & Store Settings (`/settings`)**:
   - Live preview upload for Company Logo
   - Modify Company Name, Tagline, Phone, WhatsApp, Email, Store Address, Timings, and Social media links
   - Update Admin Avatar (with circular live preview), Name, Email, and Password

---

## 🔑 Default Admin Credentials

- **Login URL**: `http://localhost:8000/login`
- **Email**: `admin@gmail.com`
- **Password**: `admin123`

---

## ⚡ How to Run Locally

### Prerequisites
- PHP >= 8.2 (with SQLite and PDO extensions enabled)
- Composer
- Node.js & NPM (optional, for asset rebuilds)

### Setup & Launch
```bash
# 1. Install PHP dependencies
composer install

# 2. Set up environment
cp .env.example .env
php artisan key:generate

# 3. Run database migrations
php artisan migrate

# 4. Start local development server
php artisan serve --port=8000
```
Open **[http://localhost:8000](http://localhost:8000)** in your browser.
