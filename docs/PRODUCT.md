# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Stack

Laravel 12 (PHP 8.3), Blade Templates, Tailwind CSS v4, Alpine.js, Filament PHP v3, Spatie Laravel Media Library, MySQL / MariaDB.

## Users

- **General Public / Casual Players:** Visitors on mobile devices (browsing from Instagram / WhatsApp links) looking for court rates, cafe operating hours, location details, upcoming events, and court booking links.
- **Registered Members:** Regular players seeking member-only rates, loyalty benefits, event early access, digital member ID cards, and status renewal.
- **Parents & Guardians:** Enrolling children in recurring coaching clinics and tournaments, requiring emergency contact capture and consent waivers.
- **Venue Staff & Managers (Admin):** Updating court/cafe hours and holiday closures, publishing events and promotions, verifying membership payment receipts, and exporting attendee/member lists.

## Product Purpose

Pickle Garden is a premier indoor pickleball venue with 3 covered hard courts, a specialty coffee cafe, a pro shop, and shower/surau amenities located in Seksyen 51A, Petaling Jaya, Malaysia. The platform exists to:
1. Provide a single reliable source of truth for venue information, court rates, operating hours, and promotions.
2. Build a member database owned by the venue with a structured registration and verification system.
3. Enable venue staff to publish promotions, manage recurring coaching programmes, and update hours within minutes without developer assistance.
4. Drive court bookings (via Courtsite integration) and general inquiries (via WhatsApp).

## Positioning

"Built for the rally after the rally." Unlike generic sports booking portals or social-media-only announcements, Pickle Garden provides an editorial, community-first destination that seamlessly pairs high-energy athletics with specialty cafe culture and social club membership.

## Operating Context

- **Mobile-First Reality:** Over 85% of traffic originates on mobile browsers via Instagram bio links and WhatsApp shares; pages must render in under 3 seconds on 4G networks.
- **Third-Party Booking Linkage:** Live court reservations occur via Courtsite; the site provides clear hourly rate structures and tracks outbound booking clicks while retaining direct control over member accounts and event sign-ups.
- **Local Currency & Payment:** Malaysian Ringgit (MYR), with Phase 1 membership payments handled through DuitNow QR bank transfers with receipt upload and manual staff verification.
- **Multi-Location Ready:** Designed from day one with location-scoped routing (`/locations/{slug}`) and facility-level hours, seamlessly accommodating future venue expansions.

## Capabilities and Constraints

- **Multi-Facility Operating Hours:** Independent weekly schedules for courts, cafe, and pro shop, with public holiday exceptions and live "Open Now / Closed" badges.
- **Recurring Programmes Engine:** Weekly event recurrence (e.g. Saturday Kids Clinics), session-level rescheduling/cancellation, and multi-tier pricing (session, package, monthly, member vs. public).
- **Media Assets:** Powered by Spatie Laravel Media Library with automatic responsive thumbnail generation, drag-and-drop reordering, and private collections for bank receipts and minor consent waivers.
- **Compliance & Privacy:** Full compliance with the Personal Data Protection Act (PDPA 2010 Malaysia), including explicit waiver checkboxes and secure guardian consent handling.

## Brand Commitments

- **Tone & Voice:** Editorial, welcoming, refined, and athletic. A sanctuary for sport and social connection.
- **Brand Colors:** Obsidian olive green, warm parchment cream, and clay court terracotta.
- **Typography:** Classic luxury editorial serif (Playfair Display) paired with clean geometric clarity (Inter).

## Evidence on Hand

- Current website prototype and design tokens: [`resources/views/main.blade.php`](file:///d:/laragon-www/Laravel-Pickle-Garden/resources/views/main.blade.php)
- Detailed venue specifications and operational requirements: [`docs/PRD.md`](file:///d:/laragon-www/Laravel-Pickle-Garden/docs/PRD.md)
- Seeded database schema and models: [`app/Models`](file:///d:/laragon-www/Laravel-Pickle-Garden/app/Models)

## Product Principles

1. **Mobile Performance First:** Zero bloat on public routes; fast server-rendered HTML with immediate Open Graph unfurling for chat link sharing.
2. **Staff Autonomy:** Zero code required for venue operations; any schedule change or promotion update takes less than 3 minutes via Filament.
3. **Frictionless Trust:** Transparent pricing, accurate open/closed indicators, clear WhatsApp escalation, and secure handling of payment slips.
4. **Community Belonging:** Transform casual court renters into invested club members through recognized tiers and digital member privileges.

## Accessibility & Inclusion

- WCAG 2.1 AA compliance: Minimum 4.5:1 text contrast on light/dark surfaces.
- Touch target minimum: 44×44px for all mobile interactive elements with at least 8px spacing.
- Clear visual labels and inline validation on all membership and booking forms.
- Keyboard accessible dialogs, gallery lightboxes, and drawer navigation.
