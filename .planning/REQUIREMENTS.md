# Requirements Specification: Mohanlalji & Sons Web Platform

## Project Overview
Mohanlalji & Sons is a heritage Indian confectionery platform (Est. 1974) serving pure desi ghee sweets, artisan farsan, dry fruit hampers, and wedding gift boxes.

## Functional Requirements

### 1. Storefront Experience
- **FR-01 [Homepage]**: Luxury hero carousel with dynamic banners, curated categories grid, signature delicacies showcase, authentic customer testimonials, and heritage story banner.
- **FR-02 [Delicacy Catalogue]**: Comprehensive product listing (`/productlist`) with live instant search, category filtering chips, price/rating sorting, and zero-match state.
- **FR-03 [Category Collections]**: Dedicated collection pages (`/category/{id}`) showcasing category banners and product grids.
- **FR-04 [Product Details & Ordering]**: Rich product view (`/productdetails/{id}`) featuring:
  - Multi-image gallery switcher (4 angles/presentations)
  - Pack weight selector (250g, 500g, 1kg) with dynamic price calculation
  - Quantity counter (+/-)
  - One-click dynamic WhatsApp order link generator
  - Artisan culinary specification tabs (Crafting, Ingredients, Shelf life, Packaging)
  - Related sweets recommendations carousel
- **FR-05 [Brand Heritage & Story]**: Dedicated About Us page (`/about`) presenting the brand's founding since 1974, traditional values, and quality purity pledge.
- **FR-06 [Inquiries & Customer Service]**: Dynamic Contact Us page (`/contact`) with inquiry submission form, live Google Map location, store operating hours, direct phone, and WhatsApp communication channels.

### 2. Administrative Control Portal
- **FR-07 [Secure Admin Authentication]**: Session-based login (`/login`) with protection against brute-force, password visibility toggle, and auth middleware (`checkLogin`).
- **FR-08 [Dynamic Hero Banners]**: Add, update, delete, and preview promotional banner slides (`/topbannerlist`).
- **FR-09 [Category Management]**: Manage category records with titles and featured imagery (`/Categorylist`).
- **FR-10 [Product Catalog Management]**: Full CRUD on delicacies (`/productslist`) with title, category, description, price, MRP, weight, badge, veg/non-veg flag, and 4 high-resolution photo uploads.
- **FR-11 [Company & Profile Settings]**: Centralized control (`/settings`) allowing:
  - Live preview and updating of Company Logo
  - Modification of Brand Name, Tagline, Phone, WhatsApp, Email, Store Address, Timings, and Social media links
  - Admin Profile Avatar photo update
  - Admin display name, login email, and password credential update
- **FR-12 [Storefront Synchronization]**: Public header, footer, and contact sections dynamically pull company details from the settings database.

## Non-Functional Requirements
- **NFR-01 [Performance]**: Sub-second initial response on local PHP server; preloaded font assets and cached stylesheets.
- **NFR-02 [Aesthetics]**: Heritage Royal Luxury visual design system with Gold palette, Cinzel serif headings, glassmorphic cards, and micro-interactions.
- **NFR-03 [Responsiveness]**: 100% fluid mobile, tablet, and desktop responsiveness with touch-friendly navigation drawer.
- **NFR-04 [Data Integrity]**: SQLite database with relational constraints and automated timestamps.
