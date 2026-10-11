# External Integrations & Services

## Overview
Mohanlalji & Sons web platform uses lightweight, zero-dependency external integrations optimized for reliability and zero external downtime.

## Active Integrations

### 1. WhatsApp Instant Order Link Generator
- **Type**: Click-to-Chat API (`https://api.whatsapp.com/send` / `https://wa.me/`)
- **Location**: Handled directly in storefront product details view ([resources/views/productdetails.blade.php](file:///e:/product/resources/views/productdetails.blade.php)).
- **Mechanism**: Dynamically generates pre-filled WhatsApp messages incorporating:
  - Product title & selected packaging weight (e.g., 250g, 500g, 1kg)
  - Calculated price and quantity
  - Delivery request note
- **Target Number**: Configurable via admin settings ([app/Models/Setting.php](file:///e:/product/app/Models/Setting.php)).

### 2. Google Fonts CDN
- **Type**: Typography CDN
- **Fonts**:
  - `Cinzel` (Weights: 500, 600, 700, 800) - Heritage display headlines
  - `Outfit` (Weights: 300, 400, 500, 600, 700, 800) - Modern body & labels
  - `Plus Jakarta Sans` - Clean data & pricing typography
- **Integration**: Preconnect & loaded in [resources/views/main.blade.php](file:///e:/product/resources/views/main.blade.php).

### 3. Database Layer
- **Primary**: SQLite local database ([database/database.sqlite](file:///e:/product/database/database.sqlite)).
- **Compatibility**: MySQL / MariaDB dump provided in [informativewebsite.sql](file:///e:/product/informativewebsite.sql).
- **ORM**: Laravel Eloquent ORM.

### 4. Local Bundled Vendor Libraries
- **Swiper.js 11**: Hero banner slider and related product carousels.
- **Simplebar**: Luxury branded custom scrollbars for offcanvas menus and product tables.
- **Glightbox**: High-resolution image zoom and modal lightboxes.
- **Cartzilla Icons Font**: Local WOFF2 icons font bundle.

### 5. Media & Upload Handling
- **Storage**: Direct file persistence into public directory folders:
  - `public/product/` for product images and multi-angle galleries
  - `public/Category/` for collection badges
  - `public/banner/` for hero slideshow graphics
  - `public/img/` for company logos and admin avatars
