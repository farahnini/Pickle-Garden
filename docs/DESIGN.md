---
name: Pickle Garden Design System
description: The Sanctuary Club — Editorial luxury athletic design system
colors:
  obsidian: "#0e160d"
  obsidian-card: "#141f13"
  cream: "#f7f4ec"
  cream-dark: "#eae2d1"
  terracotta: "#d96b43"
  terracotta-dark: "#b8522b"
  pickle-lime: "#c2d84c"
  border-dark: "rgba(255, 255, 255, 0.12)"
  border-light: "rgba(14, 22, 13, 0.12)"
typography:
  display:
    fontFamily: "Playfair Display, Georgia, serif"
    fontSize: "clamp(2.5rem, 5vw, 4.25rem)"
    fontWeight: 700
    lineHeight: 1.15
    letterSpacing: "-0.02em"
  headline:
    fontFamily: "Playfair Display, Georgia, serif"
    fontSize: "clamp(1.75rem, 3.5vw, 2.5rem)"
    fontWeight: 600
    lineHeight: 1.25
  title:
    fontFamily: "Inter, -apple-system, BlinkMacSystemFont, sans-serif"
    fontSize: "1.25rem"
    fontWeight: 600
    lineHeight: 1.4
  body:
    fontFamily: "Inter, -apple-system, BlinkMacSystemFont, sans-serif"
    fontSize: "1rem"
    fontWeight: 400
    lineHeight: 1.6
  label:
    fontFamily: "Inter, -apple-system, BlinkMacSystemFont, sans-serif"
    fontSize: "0.75rem"
    fontWeight: 600
    lineHeight: 1.3
    letterSpacing: "0.08em"
rounded:
  sm: "4px"
  md: "8px"
  lg: "16px"
  full: "9999px"
spacing:
  xs: "4px"
  sm: "8px"
  md: "16px"
  lg: "24px"
  xl: "32px"
  2xl: "48px"
  3xl: "64px"
components:
  button-primary:
    backgroundColor: "{colors.terracotta}"
    textColor: "{colors.cream}"
    rounded: "{rounded.full}"
    padding: "14px 28px"
  button-primary-hover:
    backgroundColor: "{colors.terracotta-dark}"
  button-secondary:
    backgroundColor: "transparent"
    textColor: "{colors.cream}"
    rounded: "{rounded.full}"
    padding: "12px 24px"
  card-dark:
    backgroundColor: "{colors.obsidian-card}"
    rounded: "{rounded.lg}"
    padding: "24px"
  badge-status:
    backgroundColor: "{colors.pickle-lime}"
    textColor: "{colors.obsidian}"
    rounded: "{rounded.full}"
    padding: "4px 12px"
---

# Design System: Pickle Garden

## Overview

The creative North Star for Pickle Garden is **"The Sanctuary Club"** — an editorial, luxury social club atmosphere designed around the mantra *"Built for the rally after the rally."* 

It combines the timeless elegance of classic country clubs and modern specialty coffee culture with the energetic pace of contemporary indoor pickleball. The aesthetic deliberately rejects generic high-saturation "neon sports app" tropes in favor of deep organic tones: crisp obsidian olive, warm parchment cream, and clay court terracotta.

- **Primary Mode (Public):** *Persuade & Experience* — Engaging visitors with high-impact editorial photography, seamless rate clarity, real-time court availability status, and smooth registration flows.
- **Secondary Mode (Admin):** *Operate* — Dense, highly structured back-office management via Filament v3, prioritizing data scanability, quick batch actions, and effortless schedule maintenance.

---

## Colors

The palette is anchored by organic court and cafe tones:

| Token | Value | Semantic Role |
| :--- | :--- | :--- |
| `obsidian` | `#0E160D` | Primary public background, rich deep olive-black. |
| `obsidian-card` | `#141F13` | Elevated surface for cards, navigation bars, and feature panels. |
| `cream` | `#F7F4EC` | Primary text color on dark surfaces; background for light panels. |
| `cream-dark` | `#EAE2D1` | Secondary muted text, subtle dividers, and warm borders. |
| `terracotta` | `#D96B43` | Primary action accent (buttons, highlighted rates, active tabs). |
| `terracotta-dark`| `#B8522B` | Hover and active pressed states for primary actions. |
| `pickle-lime` | `#C2D84C` | "Open Now" status pills, member perk highlights, and badge callouts. |
| `border-dark` | `rgba(255, 255, 255, 0.12)` | Subtle glass-like borders on dark cards. |

### Color Rules:
1. **High Contrast Compliance:** Body copy on obsidian surfaces must never fall below `rgba(247, 244, 236, 0.85)` (ensuring a contrast ratio well above WCAG AA 4.5:1).
2. **Clay Accents:** Reserve terracotta strictly for interactive cues, primary CTAs, and active price tiers.
3. **Status Signals:** Use `pickle-lime` exclusively for positive real-time indicators (e.g., "Courts Open Now", "Slots Available").

---

## Typography

The type system creates an unmistakable editorial identity through a classic luxury pairing:

- **Display & Headings:** `Playfair Display` (Serif). Used for heroic statements, section titles, and narrative pull quotes. Conveys prestige, hospitality, and club heritage.
- **Body & Controls:** `Inter` (Sans-Serif). High-legibility grotesque sans-serif with tall x-height, optimized for mobile screens, dense schedules, rate tables, and form inputs.
- **Tabular & Operational Data:** `Inter` with tabular numerals (`font-feature-settings: 'tnum'`) for match times, court numbers, and pricing figures.

---

## Layout

- **Mobile-First Foundation:** Designed natively for 375px viewport widths, scaling gracefully across tablet (768px), desktop (1024px), and wide displays (1440px).
- **Hero-Centric Structure:** Full-bleed hero with immediate value proposition, direct Courtsite booking CTA, and sticky floating navigation.
- **Rhythm & Grid:** 8-point spatial system (`8px`, `16px`, `24px`, `32px`, `48px`, `64px`). Large content sections maintain `48px` to `64px` vertical breathing room.
- **Multi-Location Hierarchy:** Location details, facility schedules, and contact data are structured in tabbed, scan-friendly grids rather than run-on paragraphs.

---

## Elevation & Depth

Pickle Garden favors **tonal layering** and subtle glass borders over heavy artificial drop shadows:

- **Level 0 (Base Canvas):** Solid `var(--obsidian)` background.
- **Level 1 (Elevated Cards):** Solid `var(--dark-card)` with `1px solid var(--border-dark)` perimeter.
- **Level 2 (Modals & Lightboxes):** Deep backdrop blur (`backdrop-filter: blur(12px)`) with `rgba(14, 22, 13, 0.85)` overlay and gentle ambient shadow (`box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4)`).

---

## Shapes

- **Pill Geometry for Actions:** Buttons, badge indicators, and navigation pills use fully rounded borders (`rounded-full` / `9999px`) creating an approachable, tactile feel.
- **Architectural Cards:** Content panels and event cards use subtle rounded corners (`rounded-lg` / `16px`) mimicking physical club plaques.
- **Form Fields:** Inputs and select elements use gentle radii (`rounded-md` / `8px`) with high-contrast active focus rings (`2px solid var(--terracotta)`).

---

## Components

### 1. Primary Button (`button-primary`)
- Pill-shaped container (`rounded-full`), `padding: 14px 28px`.
- Fill: `var(--terracotta)`, text: `var(--cream)`, weight: 600.
- Transition: `180ms ease-out` with subtle scale lift on hover (`transform: translateY(-1px)`).

### 2. Status Indicator Badge (`badge-status`)
- Pill container (`rounded-full`), `padding: 4px 12px`, text size: `12px`.
- Fill: `rgba(194, 216, 76, 0.15)`, text: `var(--pickle-lime)`, border: `1px solid rgba(194, 216, 76, 0.3)`.
- Features an animated pulse dot for real-time venue status ("Courts Open").

### 3. Event & Promotion Card (`card-dark`)
- Background: `var(--dark-card)` with `1px solid var(--border-dark)`.
- Includes Spatie Media poster with `16:9` ratio, category tag pill, session date badge, and dual-pricing row (Public vs. Member).

### 4. Interactive Gallery Lightbox
- Fullscreen backdrop with swipe gestures on mobile and keyboard arrow support on desktop.
- Displays media metadata, collection album name, and custom captions.

---

## Do's and Don'ts

### Do's:
- **Do** preserve the luxury editorial voice across all public pages; copy should feel hospitable and community-centered.
- **Do** maintain 44×44px minimum tap target sizes on all mobile links, buttons, and filter toggles.
- **Do** show member prices prominently beside public prices to continually reinforce membership value.
- **Do** use vector SVG icons (Heroicons/Lucide); never use emojis as interface icons.

### Don'ts:
- **Don't** use generic stark white backgrounds or neon lime gradients that degrade into "AI-generated" or tech-startup cliches.
- **Don't** hide operating hour exceptions or public holiday closures behind buried submenus.
- **Don't** trigger disruptive full-page reloads for gallery filtering, modal openings, or step navigation.
- **Don't** rely on color alone to communicate state; pair colors with explicit icons and descriptive labels.
