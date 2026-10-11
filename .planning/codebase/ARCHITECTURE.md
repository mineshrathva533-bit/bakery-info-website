# Architecture Overview

## Application Pattern
- **MVC Architecture**: Standard Laravel Model-View-Controller pattern.
- **Routing**: Defined in [routes/web.php](file:///e:/product/routes/web.php).
- **Controller Layer**: Centralized logic in [MainController.php](file:///e:/product/app/Http/Controllers/MainController.php) handling both public storefront operations and administrative portal management.

## Domain Models
1. **[Products](file:///e:/product/app/Models/Products.php)**: Product catalog items, prices/descriptions, MRP, weight, badge, veg indicator, rating, 4 image uploads, category association.
2. **[Category](file:///e:/product/app/Models/Category.php)**: Confectionery & sweet categories with banner artwork.
3. **[Banner](file:///e:/product/app/Models/Banner.php)**: Hero carousel slides with custom headings and hero images.
4. **[Contactlist](file:///e:/product/app/Models/Contactlist.php)**: Customer inquiries submitted via contact form.
5. **[Setting](file:///e:/product/app/Models/Setting.php)**: Dynamic brand and store configuration (company logo, name, tagline, phone, whatsapp, email, address, store hours, social links).
6. **[User](file:///e:/product/app/Models/User.php)**: Administrative authentication, avatar/profile image, email, and password.

## Authentication & Middleware
- Authentication managed through Laravel's built-in `Auth::attempt`.
- Protected administrative routes wrapped in custom middleware:
  - Middleware: `checkLogin` (in [routes/web.php](file:///e:/product/routes/web.php)) guarding `/admin`, `/Categorylist`, `/productslist`, `/topbannerlist`, and `/settings`.
