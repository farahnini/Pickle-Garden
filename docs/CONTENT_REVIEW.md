# Pickle Garden PJ: Content Review

**Scope:** venue facts shown on `resources/views/main.blade.php`, `database/seeders/*`, and `docs/PRD.md`.
**Date:** 2026-10-09

## 1. What could be verified

| Source | Result |
| --- | --- |
| Pickleheads listing (`pickleheads.com/courts/my/selangor/petaling-jaya/pickle-garden`) | Blocked (HTTP 403). Search snippet only: address `8233, Jalan 51a/225, Seksyen 51a, 46100 Petaling Jaya`, 3 indoor hard courts, pay to play, restrooms, food, pro shop. No hours, rates or phone. |
| Courtsite booking page | Loads dynamically; no content could be read. Hours, rates and court count are unverified. |
| Other PJ venue listings | No listing mentions Pickle Garden's hours, rates, phone or ratings. |

**Bottom line:** only the venue name, the 3 indoor courts, and the Seksyen 51A location are corroborated, and only by one aggregator listing. Almost every other figure on the site is unverified. The PRD itself marks rates, hours, phone and logo as "Missing" or "To be provided".

## 2. Contradictions inside the project (must fix)

| # | Item | Where it conflicts | Suggested fix |
| --- | --- | --- | --- |
| 1 | **Street address** | `Lot 12, Jalan 51A/227` (LocationSeeder, main page x3, footer) vs `8233, Jalan 51a/225` (PRD, Pickleheads snippet) | Use the owner's official address. Until then, use the Pickleheads version and mark it "to confirm". |
| 2 | **Phone number** | `+60 12-802 7222` (main page, WhatsApp, footer) vs `+60 12-345 6789` (SettingSeeder, LocationSeeder). WhatsApp default in LocationSeeder is `60123456789`. | `12-345 6789` and `60123456789` are placeholder-style numbers. Use the owner's real number everywhere; keep one value in Settings/Location and read it from there. |
| 3 | **Booking URL** | `courtsite.my/centre/Pickle%20Garden/cmnvc2i570jub07fe2io2ibb1` (PRD, LocationSeeder, SettingSeeder) vs `go.courtsite.my/picklegarden` (about 10 links in main page) | Pick one, check it resolves, and use one constant everywhere. |
| 4 | **Parking** | "Ample Free Parking" (LocationSeeder amenities) vs "RM 1 for first 3 hours" (page, 4 places) | Remove "free". Confirm the actual parking arrangement. |
| 5 | **Court surface** | "3 indoor hard courts" (Pickleheads) vs "competition acrylic courts" (page) vs "cushioned" (seeder) | Acrylic is a hard-court surface, so this may be consistent. State it once, plainly, and confirm. |
| 6 | **Venue type** | "Lush outdoor evening garden walkway" (gallery intro) vs an indoor, climate-controlled venue everywhere else | Remove the outdoor reference unless it is real. |
| 7 | **Brand name** | "Pickle Garden", "Pickle Garden PJ", "The Sanctuary Club" (footer), "Club & Café" | Pick one brand name. "The Sanctuary Club" appears only once and is unexplained. |
| 8 | **Paddle rental price** | "RM 5 per set" (player guidance) vs "RM 5 per session" (FAQ, rate table) | Choose one unit. |
| 9 | **Check-in point** | "The Garden Café counter" (guidance) vs "front kiosk" (FAQ) vs "Pro Gear & Demo Kiosk" (seeder) | Confirm one location. |
| 10 | **Cafe seeded hours** | Seeder: 8:00 AM to 11:00 PM daily, kitchen last order 10:30 PM. Page shows the same. | Consistent, but unverified. Confirm. |

## 3. Probably fabricated or placeholder data (remove or replace)

These should not go live as facts. Showing a rating or review count that the venue did not earn is misleading to visitors.

| Item | Location | Why it is a problem |
| --- | --- | --- |
| `google_rating => 4.90`, `google_review_count => 84` | LocationSeeder | No source. Should come from the Google Places API, or be hidden until it does. |
| `google_place_id => 'ChIJ_pickle_garden_pj'` | LocationSeeder | Not a valid Place ID format. The site will not fetch real reviews. |
| `google_review_url => g.page/r/PickleGardenPJ/review` | LocationSeeder | Unverified link. Confirm it opens the venue's review page. |
| `Merdeka Open Invitational Tournament (Extended Hours)` 14 days after seeding | OperatingHoursSeeder | Sample event that would appear on the public site as real. Delete. |
| "Pickle Garden Novice Invitational 2026" at "Championship Arena" | EventSeeder | The venue has 3 courts and no arena listed. Confirm the event exists. |
| Coach "Jason Tan" | EventSeeder | A named person attached to a real business. Confirm or use a placeholder. |
| `hello@picklegarden.my` and `og:url https://picklegarden.my` | SettingSeeder, main page | Domain ownership is unknown (the PRD asks about this). Confirm before publishing. |
| Latitude/longitude (3.0984120, 101.6289450) | LocationSeeder | No source. Check against the official address on a map. |

## 4. Unsupported marketing claims (confirm or remove)

**Prices (presented as fact; PRD says "to be provided"):**
- Court rates: RM 60 / RM 90 / RM 90 per hour (standard), with a Premium VIP tier at RM 48 / RM 72.
- Membership: Standard RM 180 per year; Premium VIP RM 450 per year, capped at 100 members.
- Session fee RM 45 (member RM 38); Friday mixer RM 25; paddle rental RM 5; parking RM 1 per 3 hours.

The arithmetic is internally consistent (10% and 20% discounts check out), but the base prices have no source. If these are real, the owner should confirm them. Otherwise they should be removed.

**Technical claims:** "USAPA-regulation run-offs", "500-lux LED", "glare-free", "multi-layered acrylic cushioning", "Franklin X-40 balls", "non-marking shoes required". Confirm each or remove.

**Superlatives and claims about play:** "Petaling Jaya's premier indoor pickleball club", "Ultra-Luxe Private Athletic Club Sanctuary", "Built for the rally after the rally", "most first-time players sustain rallies within 15 minutes". Replace with plain factual descriptions.

**Complimentary items:** "complimentary warm-up balls", "free guest paddle rentals", "waived Court 1 fees". Confirm.

**Programmes:** "Saturday Junior Clinics", "Friday Social Mixer", "Wednesday Midnight Rally". Consistent across the site and seeders, but the schedule and prices are unconfirmed.

## 5. Accuracy of the operating hours

Court hours (daily 8:00 AM to 1:00 AM, Wednesday to 2:00 AM) are consistent in the meta description, banner, FAQ and seeder. They match nothing I could read at a source. Confirm on Courtsite or with the venue.

## 6. Proposed corrected copy

Replace the points below. Use `[CONFIRM]` where the owner must supply the fact.

**Meta description:**
> Pickle Garden is an indoor pickleball venue with a café in Seksyen 51A, Petaling Jaya. Courts, hours and bookings are on the website and on Courtsite.

**Hero / short description:**
> Three indoor courts, a café, and showers in Seksyen 51A, Petaling Jaya. Open [CONFIRM hours].

**Address:** `[CONFIRM official address — Pickleheads lists 8233, Jalan 51A/225, Seksyen 51A, 46100 Petaling Jaya, Selangor]`

**Phone / WhatsApp:** `[CONFIRM]`

**Parking:** `[CONFIRM parking arrangement and cost]`

**Rates table:** keep the structure (peak/off-peak, member/public), but fill in each value from the owner. Mark every value `[CONFIRM]` until it is checked.

**Ratings:** hide the Google block until the Place ID is real and the Places API is connected.

**Remove:** the Merdeka event, the "Championship Arena" event, the outdoor-garden line, "Sanctuary Club", the placeholder coordinates, and the placeholder Google review URL.

## 7. Recommended next steps

1. Ask the owner for: official address, phone and WhatsApp, the correct Courtsite link, rates, membership tiers and prices, parking, the Google Place ID, and the domain.
2. Put every venue fact in one place (the Location and Setting records) and have the Blade templates read from there. Right now the same phone, address and URL are hard-coded in about 15 places, which is why they disagree.
3. Remove the seeded sample event and the fake Google rating before any public launch.
4. Re-check after the owner confirms. Only then tag the page as correct.

## 8. Not checked in detail

I did not review `PromotionSeeder`, `MemberSeeder`, `GalleryItemSeeder` captions, or the full events list beyond their titles and locations. Their content should get the same check.
