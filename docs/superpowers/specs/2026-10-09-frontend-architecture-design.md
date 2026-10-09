# Frontend Architecture Design Specification

- **Date:** 2026-10-09
- **Project:** Pickle Garden Website & Venue Portal
- **Topic:** Frontend Architecture (Public Site & Admin Panel)
- **Status:** Approved (Option A)

---

## 1. Overview & Architectural Intent

The goal is to establish the frontend architecture for the Pickle Garden venue platform, serving two distinct user groups with contrasting requirements:
1. **Public Site (`/`, `/about`, `/rates`, `/events`, `/promotions`, `/gallery`, `/membership`)**:
   - High-performance, mobile-first (<3s load on 4G), SEO-optimized, social-media ready with reliable Open Graph previews on WhatsApp/Instagram.
2. **Admin Panel (`/admin`)**:
   - Dense, high-productivity back-office dashboard for staff to manage multi-location operating hours, recurring event schedules, pricing tiers, member approvals, and media libraries.

---

## 2. Technology Stack Selection (Option A)

### 2.1 Public Frontend: Blade + Tailwind CSS v4 + Alpine.js
- **Server-Side Rendering (Blade)**: Delivers pre-rendered HTML for maximum speed and SEO. No Node.js SSR daemon needed in production.
- **Styling (Tailwind CSS v4)**: Utilizes the `@tailwindcss/vite` plugin with custom CSS custom properties (`--obsidian`, `--dark-card`, `--cream`, `--terracotta`) to uphold the luxury brand identity established in `resources/views/main.blade.php`.
- **Client Reactivity (Alpine.js)**:
  - Mobile drawer navigation and smooth scroll triggers.
  - Image gallery lightbox modal with touch swipe and category filtering.
  - Interactive multi-step membership registration wizard.
  - Real-time "Open Now / Closed" venue indicator based on current local time and admin schedules.
  - Bilingual interface toggle (BM / EN).

### 2.2 Admin Panel: Filament PHP v3 (Livewire 3 + Alpine.js + Tailwind)
- **Filament v3 at `/admin`**:
  - Native Laravel Livewire 3 full-stack reactivity without writing custom JavaScript.
  - Scoped role-based authorization (`Admin`, `Super Admin`) and multi-location tenancy.
  - Built-in data tables with search, status tabs (Pending, Active, Expired), and CSV export.
  - Form repeaters for complex weekly operating hours slots and multi-tier event pricing.
- **Media Management**:
  - `spatie/laravel-medialibrary` with `filament/spatie-laravel-media-library-plugin`.
  - Supports drag-and-drop bulk uploads, automatic thumbnail/WebP conversions, reordering, and private collections for member receipt uploads and parental consent waivers.

---

## 3. Directory & Component Structure

```
app/
├── Filament/
│   ├── Resources/
│   │   ├── LocationResource.php
│   │   ├── OperatingHourResource.php
│   │   ├── EventResource.php
│   │   ├── PromotionResource.php
│   │   ├── GalleryAlbumResource.php
│   │   ├── MemberResource.php
│   │   └── SettingResource.php
│   └── Pages/
│       └── Dashboard.php
├── Http/Controllers/
│   ├── HomeController.php
│   ├── EventController.php
│   ├── PromotionController.php
│   ├── GalleryController.php
│   └── MembershipController.php
resources/
├── css/
│   └── app.css                 # Tailwind v4 theme & luxury variables
├── js/
│   ├── app.js                  # Alpine.js initialization & registration
│   └── components/             # Alpine components (lightbox, wizard, filters)
│       ├── lightbox.js
│       └── registrationWizard.js
└── views/
    ├── layouts/
    │   └── public.blade.php    # Base layout with SEO & Open Graph meta
    ├── components/             # Reusable Blade components
    │   ├── hero.blade.php
    │   ├── event-card.blade.php
    │   ├── promo-card.blade.php
    │   ├── hours-badge.blade.php
    │   └── whatsapp-cta.blade.php
    └── public/
        ├── home.blade.php
        ├── about.blade.php
        ├── rates.blade.php
        ├── cafe.blade.php
        ├── events/
        │   ├── index.blade.php
        │   └── show.blade.php
        ├── promotions/
        │   └── index.blade.php
        ├── gallery/
        │   └── index.blade.php
        └── membership/
            ├── register.blade.php
            └── portal.blade.php
```

---

## 4. Package Installation Specifications

To implement this architecture, the following packages are required:

### 4.1 Composer (Backend & Admin)
```bash
composer require filament/filament:"^3.2" -W
composer require filament/spatie-laravel-media-library-plugin:"^3.2" -W
composer require spatie/laravel-medialibrary:"^11.0" -W
```

### 4.2 NPM (Frontend)
```bash
npm install alpinejs
```

---

## 5. Implementation Phasing & Next Steps

1. **Phase 1: Foundation & Dependencies Setup**:
   - Install Composer packages (`filament/filament`, `spatie/laravel-medialibrary`, and plugin).
   - Install `alpinejs` and configure `resources/js/app.js`.
   - Run Filament installation and generate Spatie migrations.
2. **Phase 2: Database Schema & Models**:
   - Implement migrations for Locations, Facilities, OperatingHours, Events, EventSessions, EventPricing, Promotions, Albums, Members, and Payments with Spatie Media collections.
3. **Phase 3: Filament Admin Resources**:
   - Build CRUD resources with Spatie uploaders, repeaters, and approval actions.
4. **Phase 4: Public Views & Alpine Interactivity**:
   - Structure modular Blade components using the dark/olive aesthetic.
   - Wire Alpine.js for lightbox, filtering, and the membership wizard.
