# Product Roadmap: Mohanlalji & Sons

## Overview
This roadmap organizes the development lifecycle of the Mohanlalji & Sons web platform into strategic milestones.

```mermaid
gantt
    title Roadmap Milestones
    dateFormat  YYYY-MM-DD
    section Completed
    M1: Core Catalog & Heritage Showcase      :done, m1, 2026-10-01, 2026-10-06
    M2: Professional Schema & Pricing         :done, m2, 2026-10-07, 2026-10-08
    M3: Dynamic Company & Admin Profile       :done, m3, 2026-10-08, 2026-10-09
    section Upcoming
    M4: Cart Checkout & Direct Order Flow     :active, m4, 2026-10-10, 2026-10-20
    M5: Payment Gateway & Tracking Portal     :m5, 2026-10-21, 2026-10-31
```

---

## Milestone 1: Core Catalog & Heritage Showcase (COMPLETED)
- [x] Initial Laravel 11 application scaffolding with SQLite database.
- [x] Luxury UI integration using Cartzilla Bootstrap 5 + `advanced-luxury.css`.
- [x] Public storefront views: Home, About Us, Delicacies, Category, Contact Us.
- [x] Admin portal foundation with auth middleware.
- [x] Resolution of Windows CLI concurrency limits and asset loading.

## Milestone 2: Professional Schema & Pricing (COMPLETED)
- [x] Database migrations adding `price`, `mrp`, `weight`, `badge`, `is_veg`, `rating` to products.
- [x] Photorealistic 8K imagery for all sweets and namkeen products.
- [x] Multi-angle presentation photo support (`image1` through `image4`).
- [x] Dynamic weight selector (250g, 500g, 1kg) with dynamic price calculation.
- [x] Instant WhatsApp order link generation.
- [x] Live client-side search, filtering chips, and sorting on `/productlist`.

## Milestone 3: Dynamic Company & Admin Profile Settings (COMPLETED)
- [x] Migrations for `settings` table and `image` field in `users`.
- [x] Centralized `/settings` administrative control panel with live image previews.
- [x] Dynamic brand logo, contact phone, whatsapp, email, address, and hours reflection across public headers, footers, and contact pages.
- [x] Admin profile avatar, email, and password management.

---

## Milestone 4: Cart Checkout & Direct Order Management (PLANNED)
- [ ] Offcanvas interactive shopping cart with item quantity management.
- [ ] Guest checkout flow with customer delivery address capture.
- [ ] Admin Order Management dashboard (`/orders`) for tracking order statuses.
- [ ] Email order confirmation notification.

## Milestone 5: Payment Gateway & Customer Account Portal (FUTURE)
- [ ] Integration of Razorpay / Cashfree UPI payment gateway.
- [ ] Customer account registration and order history dashboard.
- [ ] Delivery partner API integration (Shiprocket / Porter) for live order tracking.
