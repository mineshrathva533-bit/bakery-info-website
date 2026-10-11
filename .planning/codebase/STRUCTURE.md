# Directory Structure

```
e:/product/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── MainController.php   # Storefront and admin endpoints
│   │   └── Middleware/
│   │       └── checkLogin.php       # Auth guard for admin portal
│   └── Models/
│       ├── Banner.php
│       ├── Category.php
│       ├── Contactlist.php
│       ├── Products.php
│       ├── Setting.php
│       └── User.php
├── config/                          # Laravel configs (app, database, etc.)
├── database/
│   ├── database.sqlite              # Active SQLite database
│   └── migrations/                  # Schema migrations
├── public/
│   ├── assets/
│   │   ├── css/
│   │   │   ├── advanced-luxury.css  # Luxury design system styles
│   │   │   └── theme.min.css        # Base Cartzilla Bootstrap theme
│   │   ├── fonts/                   # Local variable fonts
│   │   ├── icons/                   # Cartzilla icon font
│   │   ├── js/                      # Theme and switcher scripts
│   │   └── vendor/                  # Swiper, Simplebar, Glightbox
│   ├── banner/                      # Uploaded hero banner images
│   ├── Category/                    # Uploaded category thumbnails
│   ├── img/                         # Core site images, company logo & user avatar
│   ├── product/                     # Uploaded product imagery
│   ├── index.php                    # HTTP Front Controller
│   └── manifest.json                # PWA manifest
├── resources/
│   └── views/
│       ├── backend/                 # Admin dashboard, products, banners, settings
│       ├── about.blade.php          # Heritage about us page
│       ├── categorylist.blade.php   # Category products page
│       ├── contact.blade.php        # Inquiries form & contact info
│       ├── footer.blade.php         # Global footer with dynamic settings
│       ├── header.blade.php         # Global header with dynamic branding
│       ├── index.blade.php          # Luxury homepage showcase
│       ├── main.blade.php           # Master storefront layout
│       ├── productdetails.blade.php # Single product presentation & WhatsApp order
│       └── productlist.blade.php    # Complete delicacy catalogue with filters
├── routes/
│   └── web.php                      # Application routes
├── .env                             # Environment settings
└── .htaccess                        # Apache root rewrite rules
```
