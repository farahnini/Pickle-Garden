# Pickle Garden Website – Product Requirements Document

**Version:** Draft v0.1\
**Status:** For review\
**Note:** Assumptions are marked **\[Assumption\]** and need confirmation. Social media content could not be accessed directly (login-walled), so section 3 is a template to fill in after your own review of their Instagram/Facebook.

## 1. Overview

Pickle Garden is a pickleball venue. This website will be the official online home of the venue: a public-facing site for visitors, a membership registration system for players, and an admin panel so staff can keep promotions, events and content up to date without a developer.

### Venue details

| Item | Detail | Status |
| --- | --- | --- |
| Name | Pickle Garden | Confirmed (Courtsite page and Instagram) |
| Type | Indoor pickleball venue with a cafe and a pro shop | Cafe confirmed by you; pro shop from public listing |
| Locations | One today; the system supports more later | Confirmed |
| Address | 8233, Jalan 51a/225, Seksyen 51a, 46100 Petaling Jaya, Selangor | From [Pickleheads listing](https://www.pickleheads.com/courts/my/selangor/petaling-jaya/pickle-garden); to confirm |
| Courts | 3 indoor hard courts, permanent lines and nets, pay to play | From the same listing; to confirm |
| Facilities | Restrooms, food and drinks (cafe), pro shop | From the same listing; to confirm |
| Booking | [Courtsite](https://www.courtsite.my/centre/Pickle%20Garden/cmnvc2i570jub07fe2io2ibb1) | Provided by you |
| Social media | Instagram [@picklegarden\_](https://www.instagram.com/picklegarden_/?hl=en); others to be added by the venue | Provided by you |
| Reviews | Google reviews, shown per location | Decided |
| Programmes | Recurring events including kids' classes, with prices | Confirmed; schedule and prices to be provided |
| Operating hours (courts and cafe) | To be provided, and editable by staff | Missing |
| Rates, phone, WhatsApp, email | To be provided | Missing |
| Logo and brand colours | To be provided | Missing |

### Problem

Promotions and events are currently announced mainly on social media, where posts get buried, there is no structured member list, and information (rates, hours, rules) is hard to find.

### Goals

1. Give visitors one reliable place to find rates, hours, location, events and promotions.
2. Let players register as members online and build a member database the venue owns.
3. Let staff publish and update promotions and events in minutes, with no technical skills.
4. Drive enquiries and bookings via WhatsApp / social channels.

### Non-goals (v1)

- Own court booking system (court booking is handled on Courtsite) **\[Assumption: Phase 2\]**
- Native mobile app (confirmed: no mobile app; the website is mobile-first and responsive, and member features are web-only)
- Leagues/ranking engine

## 2. Users and Roles

| Role | Description | Access |
| --- | --- | --- |
| General viewer | Anyone visiting, not logged in | Public pages only |
| Member | Registered player | Public pages + member profile, member-only promotions |
| Admin (Staff) | Venue staff | Content management, view/manage members |
| Super Admin (Owner) | Owner/manager | All of the above + manage admin accounts, settings |

## 3. Reference Study (Venue Nature, Similar Portals, Social Media)

**Nature of Pickle Garden.** Public listings describe an indoor venue in Seksyen 51a, Petaling Jaya, with 3 indoor hard courts, pay-to-play access, restrooms, food and drinks, and a pro shop ([Pickleheads listing](https://www.pickleheads.com/courts/my/selangor/petaling-jaya/pickle-garden)). You confirmed there is also a cafe and, for now, a single location. Treat this as a starting profile and correct it with the owner.

| Nature of the business | What the website must do |
| --- | --- |
| Indoor, weather-proof courts, pay per play | Clear hourly rates (peak/off-peak, weekday/weekend) and an easy way to enquire or book |
| Pro shop and equipment | Equipment rental and retail info page (catalogue only, no e-commerce in v1) |
| Cafe on site | Its own page, photos and operating hours, which may differ from court hours |
| Social, community play | Events, open play and promotions that staff update often |
| One location today, more later | Location as a first-class record from day one, not hard-coded |

**What similar portals do.**

| Pattern | Seen at | Applied here |
| --- | --- | --- |
| Booking handled on a third-party platform | Many Klang Valley venues use Courtsite; Pickle Social Club asks players to create an account on its own site ([Vulcan Post](https://vulcanpost.com/883329/pickleball-courts-online-booking-price-rental-malaysia-klang-valley-2025/)) | v1 links out or uses WhatsApp; own booking in Phase 3 |
| Detailed rate tables | Rates split by covered/uncovered, peak/off-peak, weekday/weekend; paddles included per booking, extras charged ([Kuala Lumpur City](https://kualalumpurcity.my/places-to-book-a-court-and-play-pickleball-in-klang-valley)) | Structured rate table with equipment rental |
| Member vs public pricing | A Johor venue lists lower member rates than walk-in ([TPGR](https://www.tpgr.com/recreations/pickleball)) | Show member price beside public price |
| Event listings with fee, confirmed count, waitlist | Community clubs on Reclub ([16S Club](https://reclub.co/clubs/@16s)) | Event spec with fee, capacity, waitlist, skill level |
| Rules and booking lead time stated | TPGR page (booking a day ahead, replies in 24-48 hours) | FAQ and rules page |
| Cafe and extras next to the courts | Some venues advertise a cafe ([CelcomDigi guide](https://discover.celcomdigi.com/blog/places-to-play-pickleball-in-klang-valley)) | Dedicated cafe section |

**Still to confirm from Pickle Garden's own Instagram/Facebook:**

- Brand: colours, logo, tone (casual/premium/community), language (BM / EN / mixed)
- Content types they post most: promotions, events, tournaments, coaching, photos/reels
- Promotion format: discount, package, free session, referral
- Event types: social play, round-robin, tournaments, ladies' night, beginner clinics
- How customers contact/book: WhatsApp, DM, call, Google Form
- Rates and court info they repeat often (these must appear on the site)
- Posting frequency (informs how easy admin updates must be)

## 4. Scope: Public Section (General Viewers)

| ID | Requirement | Priority |
| --- | --- | --- |
| P-01 | **Home page:** hero banner, current featured promotion, upcoming events, quick links, WhatsApp button | Must |
| P-02 | **About:** story, facility, number of courts, amenities | Must |
| P-03 | **Rates and Operating Hours:** peak/off-peak, weekday/weekend, public holidays | Must |
| P-04 | **Promotions:** list of active promotions with title, image, description, validity dates, T\&Cs; expired ones auto-hidden | Must |
| P-05 | **Events:** upcoming and past events, date, time, fee, slots, poster, registration/enquiry link | Must |
| P-06 | **Gallery:** now a Must, see section 4.3 | Should |
| P-07 | **Location and Contact:** map, address, parking info, phone, WhatsApp, social links | Must |
| P-08 | **Membership info:** tiers, benefits, pricing, Join Now button | Must |
| P-09 | **FAQ and Rules:** court etiquette, equipment rental, cancellation | Should |
| P-10 | Bilingual toggle (BM / EN) **\[Assumption\]** | Should |
| P-11 | SEO basics, Open Graph previews so links look good when shared on WhatsApp/Facebook | Must |
| P-12 | Mobile-first, responsive design (most traffic expected from phones) | Must |

### 4.1 Locations and Cafe (public)

| ID | Requirement | Priority |
| --- | --- | --- |
| L-01 | **Multi-location ready:** with one location the site shows no location picker; a picker appears automatically once a second location is active | Must |
| L-02 | **Location page** per location: address, map, number of courts, amenities, operating hours, contact, photos; URL by slug from day one | Must |
| L-03 | Rates, promotions and events can belong to one, several or all locations | Must |
| C-01 | **Cafe page:** intro, photo gallery, menu photo or highlights, operating hours, contact/WhatsApp | Must |
| C-02 | Cafe hours shown separately from court hours, with holiday and special-closure overrides | Must |
| C-03 | "Open now / Closed" indicator for courts and cafe, based on the hours set by admin | Should |
| C-04 | Cafe promotions or combos (for example food plus court session) | Could |

**Location structure:** each location holds one or more facilities, and a location can have courts, a cafe, or both. A cafe is optional per location. The location page shows only the facilities that location has, each with its own photos and operating hours.

### 4.2 Recurring Events and Programmes (public)

| ID | Requirement | Priority |
| --- | --- | --- |
| E-01 | **Recurring events** shown on the Events page as a programme (for example "Kids Pickleball Class, every Saturday 10am-11am") with the next upcoming dates listed | Must |
| E-02 | Each event shows **price**: per session, plus package or monthly price if offered; member price beside public price | Must |
| E-03 | **Audience label and age group** (Kids, Teens, Adults, Ladies, All levels) with skill level, and a filter by audience | Must |
| E-04 | Per-session details: coach, location and court, duration, slots left, what to bring | Should |
| E-05 | Sign-up or enquiry per programme: WhatsApp or form in v1; online registration and payment in Phase 2 | Must |
| E-06 | For kids' programmes: parent/guardian name and contact, child's name and age, emergency contact, consent and waiver | Must |
| E-07 | Cancelled or rescheduled sessions marked clearly without deleting the whole series | Should |

**Event images:** events can carry any images, stored with Spatie Media Library.

| ID | Requirement | Priority |
| --- | --- | --- |
| E-08 | Each event has a **poster or banner image** shown on the Events list, the event page and when the link is shared | Must |
| E-09 | Each event can have **many extra images** of any kind (photos, schedule, rules, price list, map, sponsors) shown in a gallery on the event page | Must |
| E-10 | Past events keep their images and appear as event albums in the Gallery (section 4.3) | Should |
| E-11 | Image formats JPG, PNG, WebP and GIF; large files resized automatically and shown with thumbnails | Must |

### 4.3 Gallery (public)

| ID | Requirement | Priority |
| --- | --- | --- |
| G-01 | **Gallery page** with a responsive photo grid and full-screen viewer (swipe on mobile, keyboard on desktop) | Must |
| G-02 | **Albums and categories:** Courts, Cafe, Events, Kids programmes, Tournaments, Promotions; filter by category and by location | Must |
| G-03 | Each album shows title, date and cover photo; each photo can have a caption | Should |
| G-04 | Video support: short clips uploaded or linked from Instagram, Facebook or YouTube | Should |
| G-05 | Event albums link back to the event, and the Cafe and Courts pages show a few featured photos from their albums | Should |
| G-06 | Fast loading: thumbnails, lazy loading and compressed images | Must |
| G-07 | Instagram feed or latest-posts strip on Home or Gallery **\[Assumption: optional, depends on API access\]** | Could |
| G-08 | Photos of children shown only with guardian consent; admin can mark a photo as private or remove it quickly | Must |

### 4.4 Google Reviews (public)

| ID | Requirement | Priority |
| --- | --- | --- |
| R-01 | Show the **Google rating and review count per location** on the Home page and on each location page | Must |
| R-02 | Show a selection of recent Google reviews (reviewer name, star rating, text, date) with Google attribution | Must |
| R-03 | **"Write a review on Google" button** per location, linking to that location's Google review page | Must |
| R-04 | "View all reviews on Google" link to the Google Maps listing | Must |
| R-05 | Reviews loaded from Google and cached on the server (refreshed on a schedule), so pages load fast and API usage stays low | Must |
| R-06 | If Google is unavailable, the section hides gracefully or shows the last cached rating | Should |
| R-07 | Reviews are per location only, not per facility: the courts and the cafe at a location share that location's rating and reviews | Should |

**Note:** reviews come from the Google Places API, which returns only a small selection of reviews per place and has display and caching rules. Confirm the current terms and pricing before build; the fallback is a manual "featured reviews" block that admin pastes in with a link to Google.

### 4.5 Booking and Social Media (public)

Court booking happens on Courtsite, so the website links to it rather than building its own booking. Pickle Garden's Courtsite page: [Book on Courtsite](https://www.courtsite.my/centre/Pickle%20Garden/cmnvc2i570jub07fe2io2ibb1). I could not read the page contents (it loads dynamically), so rates and availability must be confirmed with the venue.

| ID | Requirement | Priority |
| --- | --- | --- |
| B-01 | **"Book a court" button** in the header, Home, Rates and each location page, opening that location's Courtsite page in a new tab | Must |
| B-02 | Booking link stored per location; if a location has no link, the button falls back to WhatsApp enquiry | Must |
| B-03 | Rates and operating hours stay on the website; availability and payment are on Courtsite | Must |
| B-04 | Count clicks on the booking button (per location) so the venue can see how many visitors go to book | Should |
| S-01 | **Social media links** (Instagram, Facebook, TikTok, YouTube, WhatsApp) in the header or footer and on the Contact page | Must |
| S-02 | Social links set once for the whole brand, with optional different accounts per location | Should |
| S-03 | Share buttons on events and promotions (WhatsApp, Facebook, copy link) | Should |

**Social accounts known so far:** Instagram [@picklegarden\_](https://www.instagram.com/picklegarden_/?hl=en). Facebook, TikTok and YouTube links to be added by the venue in the admin panel.

## 5. Scope: Membership

### Registration

- M-01 Sign-up form: full name, email, phone (Malaysian format), date of birth, gender (optional), skill level (beginner/intermediate/advanced), emergency contact (optional)
- M-02 Choose membership tier (e.g. Standard / Premium) **\[Assumption: tiers TBD\]**
- M-03 Email or phone (OTP) verification
- M-04 Consent checkbox for terms, waiver and PDPA marketing consent
- M-05 Unique member ID / QR code generated after registration

### Membership lifecycle

- M-06 Status: Pending, Active, Expired, Suspended
- M-07 Payment: Phase 1 manual (bank transfer / DuitNow QR, with receipt upload, admin approves); Phase 2 online payment gateway (FPX, card, e-wallet) **\[Assumption\]**
- M-08 Expiry date, renewal reminder by email/WhatsApp
- M-09 Member login, profile edit, view membership status and expiry
- M-10 Member-only promotions and early access to event registration

## 6. Scope: Admin Section

| ID | Requirement | Priority |
| --- | --- | --- |
| A-01 | Secure login (email + password, optional 2FA), role-based access | Must |
| A-02 | **Dashboard:** new members, pending approvals, active promotions, upcoming events | Must |
| A-03 | **Promotions CRUD:** title, image, description, start/end date, audience (public/members), publish/unpublish/schedule, duplicate | Must |
| A-04 | **Events CRUD:** title, poster, date/time, venue/court, fee, max participants, registration type (on-site form / WhatsApp / external link), publish/schedule | Must |
| A-05 | **Members management:** search, filter, view, approve, edit, suspend, extend expiry, export CSV | Must |
| A-06 | **Event registrations:** view sign-ups per event, waitlist, export | Should |
| A-07 | **Page content editor:** edit rates, hours, FAQ, banners, gallery without code | Must |
| A-08 | **Announcement banner:** short site-wide notice (e.g. closed for public holiday, rain) | Should |
| A-09 | Admin user management (Super Admin only) | Must |
| A-10 | Activity log (who changed what, when) | Should |
| A-11 | Image upload with auto-resize/compression | Must |

### 6.1 Admin: Locations, Cafe and Operating Hours

| ID | Requirement | Priority |
| --- | --- | --- |
| A-12 | **Locations manager:** add or edit a location (name, slug, address, map pin, contact, courts, amenities, status Active / Coming soon) without a developer | Must |
| A-13 | **Operating hours editor** per location and per facility (courts, cafe, pro shop): weekly schedule, several time ranges per day, public-holiday and special-day overrides, temporary closure notice | Must |
| A-14 | **Cafe content:** upload, replace, reorder and delete photos; menu image or PDF; description and captions | Must |
| A-15 | Photo manager: auto-resize, alt text, assign each photo to a location or facility | Must |
| A-16 | Admin permissions scoped by location (staff manage only their own branch) | Should |
| A-17 | Preview before publish and activity log for hours and photo changes | Should |

### 6.2 Admin: Recurring Events and Pricing

| ID | Requirement | Priority |
| --- | --- | --- |
| A-18 | **Recurrence setup:** weekly or monthly pattern, days and times, start date, end date or number of sessions, location and court | Must |
| A-19 | Edit one session (cancel, reschedule, change coach) without changing the rest of the series; or edit the whole series | Must |
| A-20 | **Pricing:** per-session price, package price (for example 4 or 8 sessions), member vs public price, optional sibling or early-bird discount | Must |
| A-21 | Audience, age range, skill level and capacity per programme; waitlist when full | Must |
| A-22 | View sign-ups per programme and per session, with child and guardian details; export CSV; attendance marking | Should |

**Event media (admin):**

| ID | Requirement | Priority |
| --- | --- | --- |
| A-36 | Event form has two Spatie media collections: **poster** (one main image) and **images** (unlimited extra images), with drag-and-drop, bulk upload, reorder, captions and alt text | Must |
| A-37 | Replace or remove any image without deleting the event; duplicating an event or a recurring series copies its images | Should |
| A-38 | Maximum file size per image and accepted formats set in admin settings | Could |

### 6.3 Admin: Gallery

| ID | Requirement | Priority |
| --- | --- | --- |
| A-23 | Create, rename, reorder and delete albums; set cover photo, category, location and date | Must |
| A-24 | **Bulk upload** of many photos at once with auto-resize and thumbnail generation | Must |
| A-25 | Edit caption and alt text, reorder photos, set featured photos for Home, Cafe and Courts pages | Must |
| A-26 | Add video links; hide or unpublish a photo or album without deleting it | Should |
| A-27 | Link an album to an event or programme | Should |

### 6.4 Admin: Google Reviews

| ID | Requirement | Priority |
| --- | --- | --- |
| A-28 | Per location only: Google Place ID, Maps link and review link | Must |
| A-29 | Choose which reviews to feature, or show the latest automatically; hide a review from the site | Should |
| A-30 | Manual refresh button and last-synced time; Google API key stored in settings, not in code | Should |
| A-31 | Fallback: manually entered featured reviews and rating if the API is not used | Could |

### 6.5 Admin: Booking Link and Social Media

| ID | Requirement | Priority |
| --- | --- | --- |
| A-32 | **Booking link per location** (Courtsite URL), button label, on/off switch; staff change it themselves | Must |
| A-33 | **Social media manager:** add, edit, reorder and hide links (platform, URL, display name); brand-wide and per location | Must |
| A-34 | WhatsApp number and default message per location | Should |
| A-35 | Booking click report per location and date range | Should |

These are all editable from the admin panel, so staff never need a developer to change a link.

## 7. Key User Flows

1. **Visitor to member:** Home, Membership, Join Now, fill form, verify, pay or upload proof, admin approves, member receives confirmation.
2. **Admin publishes promotion:** Login, Promotions, New, upload poster and set dates, Preview, Publish (or schedule); appears on Home and Promotions page automatically.
3. **Admin creates event:** Login, Events, New, fill details, set registration method, Publish; the event expires from "Upcoming" automatically after the date.

## 8. Non-Functional Requirements

- **Performance:** page load under 3 s on 4G; compressed images
- **Security:** HTTPS, hashed passwords, rate-limited login, CSRF/XSS protection, role-based permissions
- **Privacy/Compliance:** PDPA 2010 (Malaysia): consent capture, privacy policy, data export and deletion on request
- **Reliability:** daily backups, 99% uptime target
- **Accessibility:** readable contrast, alt text, large tap targets
- **Browser support:** latest Chrome, Safari, Edge, Samsung Internet

**Technology & Frontend Architecture (Decided):**

- **Framework:** Laravel 12 on PHP 8.3+
- **Database:** MySQL / MariaDB
- **Public Site Frontend:**
  - **Blade Templates** with **Tailwind CSS v4** for server-rendered HTML, instant mobile paint (<3s on 4G), and guaranteed Open Graph preview tags for WhatsApp and social link sharing.
  - **Alpine.js** for lightweight client-side interactivity (mobile navigation drawer, gallery swipe/lightbox modal, category filtering, multi-step membership registration wizard, and bilingual toggling).
- **Admin Panel:**
  - **Filament PHP v3** (built on Livewire 3 + Alpine.js + Tailwind CSS) installed at `/admin`.
  - Scoped by roles (`Admin`, `Super Admin`) and venue locations.
  - Provides native data tables (search, filters, bulk actions, CSV export), form repeaters (operating hours slots, holiday exception rules, multi-tier pricing), and activity logs.
- **Media Handling:**
  - **Spatie Laravel Media Library** (`spatie/laravel-medialibrary`) integrated via the official Filament plugin (`filament/spatie-laravel-media-library-plugin`).
  - Supports drag-and-drop bulk uploads, thumbnail/WebP conversions, reordering, captions, alt text, and private collections for payment receipts and consent waivers.
- **Hosting & Bundling:**
  - Bundler: Vite 7 with `@tailwindcss/vite` and `laravel-vite-plugin`.
  - No Node SSR runtime required in production.

**Media handling (decided):** all uploads use Spatie Laravel Media Library with Filament plugin.

- Used for gallery photos and videos, cafe photos and menu image or PDF, promotion and event posters, location photos, and payment receipt uploads
- One media collection per purpose (for example gallery, cafe, posters, receipts), attached to the Location, Facility, Event, Promotion, Album or Payment record
- Automatic conversions: thumbnails and web-sized versions generated on upload; originals kept
- Alt text, caption and sort order stored as custom properties on each media item
- Private collection for receipts and children's consent documents, public collections for everything shown on the site
- Official Filament integration plugin (`filament/spatie-laravel-media-library-plugin`) used for seamless admin uploads and management

## 9. Data Model (High Level)

- **User:** id, name, email, phone, role, password hash, status
- **Member:** user\_id, member\_no, tier, skill level, DOB, join date, expiry date, status, consent flags
- **MembershipTier:** name, price, duration, benefits
- **Payment:** member\_id, amount, method, proof file, status, approved\_by
- **Promotion:** title, description, image, start, end, audience, status
- **Event:** title, description, poster, start/end, fee, capacity, registration type, status
- **EventRegistration:** event\_id, member\_id/guest details, status
- **Page/Setting:** rates, hours, banner, contact info, social links
- **AuditLog:** actor, action, entity, timestamp

**Additions for multi-location and cafe:**

- **Location:** name, slug, address, coordinates, contact, status
- **Facility:** location\_id, type (courts / cafe / pro shop), description
- **OperatingHours:** facility\_id, weekday, open time, close time (several rows per day allowed)
- **HoursException:** facility\_id, date, closed or special hours, note
- **Media:** handled by Spatie Media Library's media table, attached to a location, facility, event or album, with alt text and sort order as custom properties
- **location\_id** added to Rate, Promotion, Event, Member (home location) and Admin user (scope)

**Additions for recurring events:**

- **Event:** add recurrence rule, audience, age range, skill level, coach
- **EventSession:** event\_id, date, start and end time, status (scheduled / cancelled / rescheduled), slots
- **EventPrice:** event\_id, label (per session / package / monthly), amount, applies to (public / member)
- **Participant:** guardian user\_id, child name, child age, emergency contact, consent flag
- **EventRegistration:** extended to link a participant to a session or a package

**Additions for booking and social media:**

- **Location:** booking URL, booking button label, WhatsApp number and message
- **SocialLink:** platform, URL, display name, sort order, visible, location\_id (empty means brand-wide)
- **BookingClick:** location\_id, timestamp, page it came from

## 10. Success Metrics

- Members registered in first 3 months (target TBD)
- Share of promotions/events published by staff without developer help (target 100%)
- Monthly website visits and WhatsApp-click-throughs
- Time for staff to publish a promotion (target under 5 minutes)

## 11. Phasing

- **Phase 1 (MVP):** public pages, promotions and events management, membership registration with manual payment approval, admin dashboard
- **Phase 2:** online payment, event registration with payment, member QR check-in, WhatsApp/email reminders
- **Phase 3:** court booking calendar, leagues/ladder, loyalty points

## 12. Open Questions

1. Please confirm or correct the venue details table in section 1 (address, courts, facilities), and send the missing items.
2. What membership tiers, prices and benefits exist today?
3. Language: BM, English, or both?
4. Who will be admins and how many?
5. Payment method for membership in v1: manual or online gateway?
6. Does the venue already have a domain and hosting?
7. Court booking stays on Courtsite: should members get any benefit there (for example discount codes), and is a Courtsite link needed for every future location?
8. Is there an existing logo / brand guideline?
9. Hosting for the Laravel app (shared hosting, VPS or cloud), and does it support PHP 8.3+?

**Added questions (locations and cafe):**

- When is a second location expected, and will it have the same courts, rates and cafe?
- Is membership valid at all locations or per location?
- Do cafe hours differ from court hours, and who updates them?
- Does the cafe need an online menu with prices, or only photos?
- Is online food ordering ever wanted? (assumed out of scope)

**Added questions (recurring events):**

- Which programmes recur today (kids classes, ladies' night, open play) and on which days?
- Is kids' pricing per session, per package or monthly, and are there sibling or member discounts?
- Do parents register their child under their own account, or does the child need a separate member profile?
- Is a signed waiver or parental consent required before the first session?
- Is payment collected before the session (online or transfer) or on the day?
