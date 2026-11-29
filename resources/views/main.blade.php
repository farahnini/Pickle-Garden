<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  @php
    $siteName = 'Pickle Garden';
    $address = trim(implode(', ', array_filter([$location?->address, $location?->city, $location?->postal_code, $location?->state])));
    $bookingUrl = $location?->booking_url;
    $bookingLabel = $location?->booking_button_label ?: 'Book a court';
    $phone = $location?->phone;
    $waNumber = preg_replace('/\D/', '', (string) ($location?->whatsapp_number ?? ''));
    $waMessage = $location?->whatsapp_default_message ?: 'Hi Pickle Garden, I would like to enquire.';
    $waLink = $waNumber ? 'https://wa.me/' . $waNumber . '?text=' . rawurlencode($waMessage) : null;
    $mapUrl = $location?->google_maps_url ?: 'https://maps.google.com/?q=' . rawurlencode($siteName . ' Petaling Jaya');
    $tz = 'Asia/Kuala_Lumpur';
    $now = \Carbon\Carbon::now($tz);
    $todayName = $now->format('l');

    // Prefer the web-sized copy in assets/web; the original stays as the fallback.
    $small = fn ($p) => asset(file_exists(public_path('assets/web/' . $p)) ? 'assets/web/' . $p : 'assets/' . $p);
    $resolveImg = function ($path) use ($small) {
        if (! $path) return null;
        if (str_starts_with($path, 'http')) return $path;
        if (str_starts_with($path, 'assets/')) return $small(substr($path, 7));
        if (file_exists(public_path('assets/' . $path))) return $small($path);
        if (file_exists(public_path('assets/gallery/' . $path))) return $small('gallery/' . $path);
        return asset('uploads/' . $path);
    };
    // Pick a specific gallery photo for a full-bleed background, falling back to the first photo.
    $photo = fn ($name) => $resolveImg(optional($galleryItems->firstWhere('image', $name))->image ?? optional($galleryItems->first())->image);
    // Venue photos from public/assets, used for the hero, court showcase and entrance sections.
    $asset = fn ($p) => file_exists(public_path('assets/' . $p)) ? $small($p) : null;
    // Full-width spots only use a photo that is sharp enough, so a small upload never looks blurry.
    $hd = fn ($p) => file_exists(public_path('assets/' . $p)) && getimagesize(public_path('assets/' . $p))[0] >= 1200 ? asset('assets/' . $p) : null;
    $heroImg = $hd('venue/courts-hall.webp') ?: $asset('gallery/branding/branding-85.jpg');
    $courtWide = $asset('gallery/branding/branding-83.jpg');
    $courtA = $asset('gallery/branding/branding-86.jpg');
    $courtB = $asset('gallery/branding/branding-84.jpg');
    $entranceImg = $asset('venue/entrance.jpg');
    $courtyardImg = $asset('gallery/garden/garden-63.jpg');
    $loungeImg = $asset('gallery/branding/branding-91.jpg');
    $cafeLatte = $asset('gallery/garden/garden-68.jpg');
    $cafeFriends = $asset('gallery/garden/garden-73.jpg');
    $cafeDrinks = $asset('gallery/action/action-29.jpg');
    $menuItems = $menuItems ?? collect();
    $progImg = $asset('gallery/branding/branding-87.jpg');
    $memberImg = $hd('venue/flatlay.jpg') ?: $asset('gallery/courts/courts-03.jpg');
    $visitImg = $asset('gallery/cafe/cafe-50.jpg');
    $afterPlay = array_filter([
        'The changing room' => $asset('gallery/facilities/facilities-36.jpg'),
        'The player lounge' => $asset('gallery/gear/gear-17.jpg'),
        'Drinks' => $asset('gallery/action/action-30.jpg'),
        'Paddles and balls' => $asset('venue/paddle-box.jpg'),
    ]);
    $announcement = \App\Models\Setting::get('announcement_banner_enabled') === 'true'
        ? \App\Models\Setting::get('announcement_banner_text') : null;
    $fmtTime = fn ($t) => $t ? \Carbon\Carbon::parse($t)->format('g:i A') : null;
    $todayCafe = $cafeHours->firstWhere('day_of_week', $todayName);
  @endphp

  <title>{{ $siteName }} — Premium Pickleball Club &amp; Café | {{ $location?->city ?? 'Petaling Jaya' }}</title>
  <meta name="description" content="{{ $siteName }} is a premium pickleball club and café in Seksyen 51A, Petaling Jaya. Beautifully designed courts, a café worth lingering in, and a community worth joining.">
  <meta property="og:title" content="{{ $siteName }} — Courts, coffee, and people worth knowing.">
  <meta property="og:description" content="A premium pickleball club and café in Seksyen 51A, Petaling Jaya.">
  <meta property="og:type" content="website">
  <meta property="og:url" content="{{ url('/') }}">
  <link rel="canonical" href="{{ url('/') }}">
  @php
    // Venue details in the format search engines read, from the same data the page shows.
    $business = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'SportsActivityLocation',
        'name' => $siteName,
        'url' => url('/'),
        'image' => $heroImg,
        'telephone' => $phone,
        'address' => $location ? array_filter([
            '@type' => 'PostalAddress',
            'streetAddress' => $location->address,
            'addressLocality' => $location->city,
            'addressRegion' => $location->state,
            'postalCode' => $location->postal_code,
            'addressCountry' => 'MY',
        ]) : null,
        'geo' => $location?->latitude ? ['@type' => 'GeoCoordinates', 'latitude' => (float) $location->latitude, 'longitude' => (float) $location->longitude] : null,
        'openingHoursSpecification' => $courtHours->filter(fn ($h) => ! $h->is_closed && $h->open_time && $h->close_time)
            ->map(fn ($h) => [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => $h->day_of_week,
                'opens' => \Carbon\Carbon::parse($h->open_time)->format('H:i'),
                'closes' => \Carbon\Carbon::parse($h->close_time)->format('H:i'),
            ])->values()->all(),
        'sameAs' => $socialLinks->where('platform', '!=', 'whatsapp')->pluck('url')->values()->all(),
    ]);
  @endphp
  <script type="application/ld+json">{!! json_encode($business, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
  @if($heroImg)<meta property="og:image" content="{{ $heroImg }}">@endif
  <link rel="icon" href="{{ asset('assets/logo.jpg') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
  <script>document.documentElement.classList.add('js');</script>
  <style>
    :root {
      --green-950: #07140d;
      --green-900: #0b1f14;
      --green-800: #12301f;
      --green-700: #1d4a2f;
      --lime: #d8b26a;
      --clay: #c49a45;
      --clay-dark: #9c7a32;
      --paper: #f4efe3;
      --paper-2: #e9e1cf;
      --white: #ffffff;
      --ink: #14201a;
      --ink-soft: #55604f;
      --line: rgba(20, 32, 26, 0.12);
      --radius: 14px;
      --radius-btn: 10px;
      --radius-chip: 6px;
      --font-display: "Fraunces", Georgia, serif;
      --font-body: "Outfit", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
      --shadow: 0 14px 34px rgba(7, 20, 13, 0.14);
      --ease: cubic-bezier(0.16, 1, 0.3, 1);
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }
    body { background: var(--paper); color: var(--ink); font-family: var(--font-body); line-height: 1.6; -webkit-font-smoothing: antialiased; overflow-x: hidden; }
    img { max-width: 100%; display: block; }
    a { color: inherit; }
    [x-cloak] { display: none !important; }

    .wrap { max-width: 1180px; margin: 0 auto; padding: 0 20px; position: relative; z-index: 1; }
    .eyebrow { display: inline-block; font-size: 0.76rem; font-weight: 600; letter-spacing: 0.16em; text-transform: uppercase; color: var(--clay-dark); margin-bottom: 14px; }
    h1, h2, h3 { font-family: var(--font-display); font-weight: 600; letter-spacing: -0.01em; line-height: 1.12; }
    h2 { font-size: clamp(2rem, 4.2vw, 3rem); margin-bottom: 14px; }
    .lede { color: var(--ink-soft); font-size: 1.05rem; max-width: 620px; }
    section { padding: 64px 0; position: relative; }
    .section-head { margin-bottom: 28px; }

    /* Full-bleed photo backgrounds with an overlay */
    .bg-photo { color: #fff; background-color: var(--green-900); isolation: isolate; overflow: hidden; }
    .bg-photo::before { content: ""; position: absolute; inset: 0; background-image: var(--bg); background-size: cover; background-position: center; z-index: -2; transform: scale(1.08); animation: drift 22s ease-in-out infinite alternate; }
    .bg-photo::after { content: ""; position: absolute; inset: 0; background: linear-gradient(180deg, rgba(7, 20, 13, 0.80) 0%, rgba(7, 20, 13, 0.62) 55%, rgba(7, 20, 13, 0.90) 100%); z-index: -1; }
    .bg-photo .eyebrow { color: var(--lime); }
    .bg-photo .lede { color: rgba(255, 255, 255, 0.82); }

    @keyframes drift { from { transform: scale(1.08) translate3d(0, 0, 0); } to { transform: scale(1.14) translate3d(-1.5%, -1%, 0); } }
    @keyframes rise { from { opacity: 0; transform: translateY(26px); } to { opacity: 1; transform: none; } }
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

    .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 24px; border-radius: var(--radius-btn); font-weight: 600; font-size: 0.95rem; text-decoration: none; border: 1.5px solid transparent; cursor: pointer; transition: transform .3s var(--ease), background .3s ease, box-shadow .3s ease, color .3s ease; }
    .btn:hover { transform: translateY(-2px); }
    .btn-primary { background: linear-gradient(135deg, #e2c27e 0%, #c49a45 55%, #a87f34 100%); color: var(--green-950); box-shadow: 0 8px 22px rgba(196, 154, 69, 0.22); letter-spacing: 0.02em; }
    .btn-primary:hover { background: linear-gradient(135deg, #ead09a 0%, #cfa755 55%, #b28838 100%); box-shadow: 0 12px 28px rgba(196, 154, 69, 0.32); }
    .btn-ghost { border-color: rgba(255, 255, 255, 0.55); color: #fff; background: transparent; }
    .btn-ghost:hover { border-color: #fff; background: rgba(255, 255, 255, 0.08); }
    .btn-dark { border-color: var(--green-900); color: var(--green-900); background: transparent; }
    .btn-dark:hover { background: var(--green-900); color: #fff; }
    .btn-light { background: var(--lime); color: var(--green-900); }

    /* Chips: small, squared corners */
    .chip { display: inline-block; align-self: flex-start; font-size: 0.72rem; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; padding: 6px 10px; border-radius: var(--radius-chip); background: var(--paper-2); color: var(--green-700); }
    .chip-lime { background: rgba(216, 178, 106, 0.16); color: var(--lime); border: 1px solid rgba(216, 178, 106, 0.35); }

    /* Header */
    .topbar { position: fixed; top: 0; left: 0; right: 0; z-index: 50; transition: background .4s ease, box-shadow .4s ease; color: #fff; }
    .topbar.scrolled { background: rgba(7, 20, 13, 0.94); backdrop-filter: blur(12px); box-shadow: 0 1px 0 rgba(255, 255, 255, 0.06); }
    .topbar .wrap { display: flex; align-items: center; justify-content: space-between; height: 72px; gap: 16px; }
    .brand { font-family: var(--font-display); font-size: 1.5rem; font-weight: 600; text-decoration: none; }
    .brand span { color: var(--lime); font-style: italic; font-weight: 500; }
    .nav-links { display: flex; gap: clamp(14px, 2vw, 28px); list-style: none; white-space: nowrap; }
    .nav-links a { text-decoration: none; font-size: 0.92rem; opacity: 0.82; position: relative; }
    .nav-links a:hover { opacity: 1; }
    .topbar .btn { padding: 10px 18px; font-size: 0.88rem; }
    .menu-toggle { display: none; background: none; border: 0; color: #fff; font-size: 1.6rem; cursor: pointer; }

    /* Hero */
    .hero { min-height: 100vh; min-height: 100svh; display: flex; align-items: center; color: #fff; background-color: var(--green-950); position: relative; overflow: hidden; isolation: isolate; padding: 120px 0 80px; }
    .hero-bg { position: absolute; inset: 0; z-index: -2; }
    .hero-bg img { width: 100%; height: 100%; object-fit: cover; transform-origin: 60% 40%; animation: kenburns 18s var(--ease) infinite alternate; }
    .hero::after { content: ""; position: absolute; inset: 0; z-index: -1; background: linear-gradient(90deg, rgba(7, 20, 13, 0.92) 0%, rgba(7, 20, 13, 0.6) 55%, rgba(7, 20, 13, 0.35) 100%), linear-gradient(0deg, rgba(7, 20, 13, 0.85) 0%, transparent 40%); }
    @keyframes kenburns { from { transform: scale(1.02); } to { transform: scale(1.12) translate3d(-1.5%, -1%, 0); } }
    .hero h1 { font-size: clamp(2.8rem, 6.4vw, 5rem); margin-bottom: 22px; line-height: 1.04; }
    .hero h1 em { color: var(--lime); font-style: italic; font-weight: 500; }
    .hero-text > * { animation: rise 1s var(--ease) both; }
    .hero-text > *:nth-child(1) { animation-delay: .05s; }
    .hero-text > *:nth-child(2) { animation-delay: .15s; }
    .hero-text > *:nth-child(3) { animation-delay: .25s; }
    .hero-text > *:nth-child(4) { animation-delay: .35s; }
    .hero-text > *:nth-child(5) { animation-delay: .45s; }

    /* Cards */
    .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; }
    .grid-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 22px; }
    .card { background: var(--white); border: 1px solid var(--line); border-radius: var(--radius); padding: 28px; box-shadow: var(--shadow); transition: transform .45s var(--ease), box-shadow .45s var(--ease); color: var(--ink); }
    .card:hover { transform: translateY(-6px); box-shadow: 0 22px 44px rgba(7, 20, 13, 0.20); }
    .card h3 { font-size: 1.35rem; margin-bottom: 8px; }
    .card p { color: var(--ink-soft); font-size: 0.97rem; }

    /* Courts & rates */
    .rates { width: 100%; border-collapse: separate; border-spacing: 0; background: var(--white); border-radius: var(--radius); overflow: hidden; border: 1px solid var(--line); box-shadow: var(--shadow); }
    .rates th, .rates td { padding: 16px 20px; text-align: left; border-bottom: 1px solid var(--line); font-size: 0.95rem; }
    .rates th { background: var(--paper-2); font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--ink-soft); }
    .rates tr:last-child td { border-bottom: 0; }
    .rates tbody tr { transition: background .3s ease; }
    .rates tbody tr:hover { background: var(--paper); }
    .rates td.price { font-family: var(--font-display); font-size: 1.2rem; font-weight: 600; }
    .rates td.price small { font-family: var(--font-body); font-size: 0.8rem; color: var(--ink-soft); font-weight: 400; }
    .note { font-size: 0.85rem; color: var(--ink-soft); margin-top: 14px; }

    /* Hours */
    .hours { list-style: none; display: grid; }
    .hours li { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid var(--line); font-size: 0.95rem; }
    .hours li.today { font-weight: 700; color: var(--clay-dark); }
    .hours li:last-child { border-bottom: 0; }

    /* Programmes */
    .prog { overflow: hidden; display: flex; flex-direction: column; padding: 0; }
    .prog img { width: 100%; height: 200px; object-fit: cover; transition: transform .8s var(--ease); }
    .prog:hover img { transform: scale(1.06); }
    .prog-body { padding: 24px; display: flex; flex-direction: column; gap: 10px; flex: 1; }
    /* Fixed text heights so every programme card lines up */
    .prog h3 { font-size: 1.28rem; line-height: 1.25; min-height: calc(1.25em * 2); display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .prog p { color: var(--ink-soft); font-size: 0.95rem; line-height: 1.6; min-height: calc(1.6em * 3); display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    .prog-meta { margin-top: auto; padding-top: 16px; border-top: 1px solid var(--line); display: grid; gap: 8px; font-size: 0.9rem; }
    .prog-meta div { display: grid; grid-template-columns: 64px 1fr; gap: 12px; }
    .prog-meta dt { font-size: 0.7rem; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; color: var(--clay-dark); padding-top: 3px; }
    .prog-meta dd { color: var(--ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .prog-price { display: flex; align-items: baseline; justify-content: space-between; margin-top: auto; padding-top: 14px; border-top: 1px solid var(--line); }
    .prog-price strong { font-family: var(--font-display); font-size: 1.3rem; }
    .prog-price span { font-size: 0.82rem; color: var(--ink-soft); }
    .prog .btn { width: 100%; margin-top: 18px; }
    .prog-photo { overflow: hidden; height: 200px; background: var(--paper-2); }

    /* Promotions */
    .promo { display: grid; grid-template-columns: 1fr; overflow: hidden; padding: 0; }
    .promo img { width: 100%; height: 190px; object-fit: cover; transition: transform .8s var(--ease); }
    .promo:hover img { transform: scale(1.05); }
    .promo-body { padding: 24px; }
    .promo small { display: block; margin-top: 10px; font-size: 0.8rem; color: var(--ink-soft); }

    /* Membership */
    .tier { display: flex; flex-direction: column; }
    .tier.featured { background: var(--green-900); color: #fff; border-color: rgba(216, 178, 106, 0.35); }
    .tier.featured p, .tier.featured li { color: rgba(255, 255, 255, 0.8); }
    .tier .price { font-family: var(--font-display); font-size: 2.8rem; font-weight: 600; margin: 14px 0 4px; }
    .tier .price small { font-family: var(--font-body); font-size: 0.95rem; font-weight: 400; opacity: 0.7; }
    .tier ul { list-style: none; margin: 18px 0 26px; display: grid; gap: 10px; }
    .tier li { font-size: 0.95rem; padding-left: 26px; position: relative; color: var(--ink-soft); }
    .tier li::before { content: "✓"; position: absolute; left: 0; color: var(--clay); font-weight: 700; }
    .tier.featured li::before { color: var(--lime); }
    .tier .btn { margin-top: auto; }

    /* Gallery */
    .gallery { display: grid; grid-template-columns: repeat(4, 1fr); grid-auto-rows: 180px; gap: 10px; }
    .gallery button { border: 0; padding: 0; background: none; cursor: pointer; border-radius: var(--radius); overflow: hidden; position: relative; }
    .gallery button:first-child { grid-column: span 2; grid-row: span 2; aspect-ratio: auto; }
    .gallery img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; transition: transform .9s var(--ease), filter .6s ease; }
    .gallery button:hover img { transform: scale(1.07); filter: brightness(1.05); }
    .lightbox { position: fixed; inset: 0; background: rgba(4, 10, 7, 0.95); display: grid; place-items: center; padding: 24px; z-index: 100; animation: fadeIn .3s ease; }
    .lightbox img { max-height: 80vh; max-width: 100%; border-radius: 12px; animation: rise .5s var(--ease); }
    .lightbox-close { position: absolute; top: 18px; right: 22px; background: none; border: 0; color: #fff; font-size: 2.2rem; cursor: pointer; }
    .lightbox p { color: #fff; text-align: center; margin-top: 14px; font-family: var(--font-display); font-size: 1.1rem; }

    /* Visit */
    .loc { display: grid; grid-template-columns: 1fr 1fr; gap: 44px; align-items: start; }
    .contact-list { list-style: none; display: grid; gap: 18px; margin: 28px 0; }
    .contact-list li { display: flex; gap: 14px; align-items: flex-start; }
    .contact-list .ico { width: 40px; height: 40px; flex-shrink: 0; border-radius: var(--radius-chip); background: rgba(216, 178, 106, 0.14); border: 1px solid rgba(216, 178, 106, 0.3); display: grid; place-items: center; color: var(--lime); font-weight: 700; font-size: 0.8rem; }
    .contact-list strong { display: block; font-size: 0.76rem; text-transform: uppercase; letter-spacing: 0.12em; color: rgba(255, 255, 255, 0.6); font-weight: 600; }
    .amenities { display: flex; flex-wrap: wrap; gap: 8px; }
    .amenities span { background: var(--paper); border: 1px solid var(--line); padding: 7px 12px; border-radius: var(--radius-chip); font-size: 0.86rem; color: var(--ink); }

    /* Offers: text-only tiles in a hairline grid, all the same size */
    .offers { display: grid; grid-template-columns: repeat(3, 1fr); border-top: 1px solid rgba(216, 178, 106, 0.3); border-left: 1px solid rgba(216, 178, 106, 0.3); }
    .offer { display: flex; flex-direction: column; padding: 34px 30px 26px; border-right: 1px solid rgba(216, 178, 106, 0.3); border-bottom: 1px solid rgba(216, 178, 106, 0.3); transition: background .5s var(--ease); min-height: 300px; }
    .offer:hover { background: rgba(216, 178, 106, 0.06); }
    .offer-no { font-family: var(--font-display); font-style: italic; font-size: 1rem; color: var(--lime); margin-bottom: 18px; }
    .offer h3 { font-size: 1.45rem; line-height: 1.2; color: #fff; margin-bottom: 12px; min-height: calc(1.2em * 2); display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .offer > p { font-size: 0.93rem; line-height: 1.65; color: rgba(255, 255, 255, 0.66); display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    .offer-foot { margin-top: auto; padding-top: 22px; display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; }
    .offer-foot > a { font-size: 0.74rem; font-weight: 600; letter-spacing: 0.16em; text-transform: uppercase; color: var(--lime); text-decoration: none; border-bottom: 1px solid rgba(216, 178, 106, 0.5); padding-bottom: 3px; }
    .offer-foot details { background: none; border: 0; padding: 0; margin: 0; box-shadow: none; text-align: right; }
    .offer-foot summary { display: inline; font-size: 0.74rem; font-weight: 500; letter-spacing: 0.16em; text-transform: uppercase; color: rgba(255, 255, 255, 0.55); }
    .offer-foot summary::after { content: none; }
    .offer-foot details p { margin-top: 10px; font-size: 0.8rem; line-height: 1.5; color: rgba(255, 255, 255, 0.55); text-align: left; }
    /* Stretch the last tile so the final row has no empty cell */
    .offer:last-child:nth-child(3n + 1) { grid-column: span 3; }
    .offer:last-child:nth-child(3n + 2) { grid-column: span 2; }
    @media (max-width: 960px) {
      .offers { grid-template-columns: 1fr 1fr; }
      .offer:last-child:nth-child(3n + 1), .offer:last-child:nth-child(3n + 2) { grid-column: auto; }
      .offer:last-child:nth-child(odd) { grid-column: span 2; }
    }
    @media (max-width: 640px) { .offers { grid-template-columns: 1fr; } .offer { min-height: 0; } .offers .offer:last-child { grid-column: auto; } }

    /* Hero copy: plain-spoken, one hand-drawn underline, one action */
    .hero { align-items: center; min-height: 82vh; min-height: 82svh; padding: 130px 0 110px; }
    .hero-human { width: 100%; }
    .hero-where { font-size: 0.95rem; color: rgba(255, 255, 255, 0.72); margin-bottom: 18px; }
    .hero h1 { font-size: clamp(3rem, 7.4vw, 6.2rem); line-height: 0.98; letter-spacing: -0.025em; font-weight: 600; max-width: 11.5ch; margin-bottom: 0; }
    .hero-foot { display: flex; align-items: flex-end; gap: 56px; flex-wrap: wrap; margin-top: 36px; }
    .hero-note { max-width: 400px; font-size: 1.05rem; line-height: 1.65; color: rgba(255, 255, 255, 0.82); margin: 0; }
    .hero-book { color: #fff; text-decoration: none; font-weight: 600; font-size: 1.05rem; padding-bottom: 6px; border-bottom: 2px solid var(--lime); transition: color .3s ease, padding .3s var(--ease); }
    .hero-book:hover { color: var(--lime); padding-bottom: 10px; }
    @media (max-width: 640px) {
      .hero { padding-bottom: 96px; }
      .hero-foot { margin-top: 28px; gap: 24px; }
    }


    /* 3D tilt toward the pointer, added by script on mouse devices only */
    .tilt { transition: transform .5s var(--ease); transform-style: preserve-3d; will-change: transform; }

    /* Visit: label/value rows and checklists */
    .info-rows { margin: 28px 0 32px; border-top: 1px solid rgba(216, 178, 106, 0.3); }
    .info-rows div { display: grid; grid-template-columns: 110px 1fr; gap: 16px; padding: 16px 0; border-bottom: 1px solid rgba(216, 178, 106, 0.3); }
    .info-rows dt { font-size: 0.72rem; font-weight: 600; letter-spacing: 0.14em; text-transform: uppercase; color: var(--lime); padding-top: 3px; }
    .info-rows dd { color: rgba(255, 255, 255, 0.92); }
    .info-rows a { text-decoration: none; border-bottom: 1px solid rgba(216, 178, 106, 0.5); }
    .info-rows a:hover { color: var(--lime); }
    .btn-row { display: flex; gap: 12px; flex-wrap: wrap; }
    .info-card h3 { font-size: 1.3rem; margin-bottom: 16px; }
    .info-card h3 + .check-list { margin-bottom: 30px; }
    .info-card .check-list:last-child { margin-bottom: 0; }
    .check-list { list-style: none; display: grid; grid-template-columns: 1fr 1fr; gap: 12px 24px; }
    .check-list.single { grid-template-columns: 1fr; }
    .check-list li { position: relative; padding-left: 26px; font-size: 0.95rem; color: var(--ink); line-height: 1.45; }
    .check-list li::before { content: ""; position: absolute; left: 0; top: 4px; width: 14px; height: 14px; border-radius: 50%; border: 1px solid var(--clay); background: radial-gradient(circle, var(--clay) 0 3px, transparent 3.5px); }

    /* FAQ */
    details { background: var(--white); border: 1px solid var(--line); border-radius: var(--radius); padding: 18px 22px; margin-bottom: 12px; transition: box-shadow .3s ease; }
    details[open] { box-shadow: var(--shadow); }
    summary { cursor: pointer; font-weight: 600; list-style: none; display: flex; justify-content: space-between; gap: 12px; }
    summary::-webkit-details-marker { display: none; }
    summary::after { content: "+"; font-size: 1.3rem; color: var(--clay); transition: transform .3s ease; }
    details[open] summary::after { transform: rotate(45deg); }
    details p { margin-top: 12px; color: var(--ink-soft); }

    /* Footer */
    footer { background: var(--green-950); color: #fff; padding: 72px 0 28px; }
    footer .grid-3 { gap: 40px; }
    footer h4 { font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.14em; color: var(--lime); margin-bottom: 14px; font-family: var(--font-body); font-weight: 600; }
    footer ul { list-style: none; display: grid; gap: 10px; font-size: 0.95rem; }
    footer a { text-decoration: none; opacity: 0.85; transition: opacity .2s ease, color .2s ease; }
    footer a:hover { opacity: 1; color: var(--lime); }
    .legal { margin-top: 48px; padding-top: 22px; border-top: 1px solid rgba(255, 255, 255, 0.12); font-size: 0.85rem; opacity: 0.7; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 10px; }

    /* Court showcase: one large photo and two stacked */
    .showcase { display: grid; grid-template-columns: 1.5fr 1fr; grid-template-rows: 1fr 1fr; gap: 14px; height: clamp(380px, 56vh, 560px); }
    .showcase figure { position: relative; overflow: hidden; border-radius: var(--radius); margin: 0; background: var(--green-900); }
    .showcase figure:first-child { grid-row: span 2; }
    .showcase img { width: 100%; height: 100%; object-fit: cover; object-position: center 45%; transition: transform 1.2s var(--ease); }
    .showcase figure:hover img { transform: scale(1.06); }
    .showcase figcaption { position: absolute; left: 0; right: 0; bottom: 0; padding: 22px 24px; background: linear-gradient(0deg, rgba(7, 20, 13, 0.85), transparent); color: #fff; }
    .showcase figcaption span { display: block; font-size: 0.72rem; letter-spacing: 0.18em; text-transform: uppercase; color: var(--lime); margin-bottom: 4px; }
    .showcase figcaption strong { font-family: var(--font-display); font-size: 1.25rem; font-weight: 500; }

    /* Entrance: tall photo next to text and a second photo */
    .entrance { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; align-items: center; }
    .entrance-photo { position: relative; border-radius: var(--radius); overflow: hidden; aspect-ratio: 1 / 1; box-shadow: var(--shadow); }
    .entrance-photo img { width: 100%; height: 100%; object-fit: cover; transition: transform 1.2s var(--ease); }
    .entrance-photo:hover img { transform: scale(1.05); }
    .entrance-duo { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-top: 30px; }
    .entrance-duo div { border-radius: var(--radius); overflow: hidden; aspect-ratio: 1 / 1; }
    .entrance-duo img { width: 100%; height: 100%; object-fit: cover; transition: transform 1s var(--ease); }
    .entrance-duo div:hover img { transform: scale(1.06); }

    /* Café: text and hours beside a photo mosaic */
    .cafe { display: grid; grid-template-columns: 1fr 1.1fr; gap: 40px; align-items: center; }
    .cafe-mosaic { display: grid; grid-template-columns: 1.2fr 1fr; grid-template-rows: 1fr 1fr; gap: 14px; height: clamp(360px, 50vh, 500px); }
    .cafe-mosaic div { position: relative; overflow: hidden; border-radius: var(--radius); }
    .cafe-mosaic div:first-child { grid-row: span 2; }
    .cafe-mosaic img { width: 100%; height: 100%; object-fit: cover; transition: transform 1.2s var(--ease); }
    .cafe-mosaic div:hover img { transform: scale(1.06); }
    .cafe-hours { display: flex; gap: 28px; flex-wrap: wrap; margin: 26px 0; padding: 18px 0; border-top: 1px solid rgba(216, 178, 106, 0.3); border-bottom: 1px solid rgba(216, 178, 106, 0.3); }
    .cafe-hours strong { display: block; font-size: 0.72rem; letter-spacing: 0.16em; text-transform: uppercase; color: var(--lime); font-weight: 600; margin-bottom: 4px; }
    .menu-cat { margin-top: 22px; }
    .menu-cat h4 { font-family: var(--font-display); font-weight: 500; font-size: 1.15rem; color: var(--lime); margin-bottom: 8px; }
    .menu-row { display: flex; align-items: baseline; gap: 10px; padding: 8px 0; font-size: 0.95rem; }
    .menu-row small { display: block; color: rgba(255, 255, 255, 0.6); font-size: 0.84rem; }

    @media (max-width: 960px) {
      .cafe { grid-template-columns: 1fr; gap: 36px; }
      .entrance { grid-template-columns: 1fr; gap: 36px; }
      .showcase { grid-template-columns: 1fr 1fr; grid-template-rows: auto auto; height: auto; }
      .showcase figure:first-child { grid-column: span 2; grid-row: auto; aspect-ratio: 16 / 10; }
      .showcase figure { aspect-ratio: 4 / 5; }
    }

    /* Scroll reveal: content is visible without JS, animates in when JS is on */
    .js .reveal { opacity: 0; transform: translateY(30px); transition: opacity .9s var(--ease), transform .9s var(--ease); transition-delay: var(--d, 0s); }
    .js .reveal.in { opacity: 1; transform: none; }

    /* Floating WhatsApp */
    .wa-float { position: fixed; right: 18px; bottom: 18px; z-index: 60; background: var(--green-900); color: var(--lime); border: 1px solid rgba(216, 178, 106, 0.55); padding: 13px 18px; border-radius: var(--radius-btn); text-decoration: none; font-weight: 600; box-shadow: 0 12px 26px rgba(0, 0, 0, 0.3); transition: transform .3s var(--ease); }
    .wa-float:hover { transform: translateY(-3px) scale(1.03); }

    /* Responsive */
    @media (max-width: 960px) {
      .loc { grid-template-columns: 1fr; }
      .grid-3 { grid-template-columns: 1fr 1fr; }
      .nav-links { display: none; }
      .menu-toggle { display: block; }
    }
    @media (max-width: 640px) {
      section { padding: 48px 0; }
      .grid-3, .grid-2 { grid-template-columns: 1fr; }
      .gallery { grid-template-columns: 1fr 1fr; }
      .gallery { grid-auto-rows: 140px; }
      .check-list { grid-template-columns: 1fr; }
      .info-rows div { grid-template-columns: 90px 1fr; }
      .gallery button:first-child { grid-column: span 2; grid-row: span 2; }
      .topbar .btn-primary { display: none; }
      .rates th, .rates td { padding: 12px; font-size: 0.88rem; }
      .hero { padding: 110px 0 64px; min-height: auto; }
      .wa-float { right: 12px; bottom: 12px; padding: 12px 15px; }
    }
    @media (prefers-reduced-motion: reduce) {
      html { scroll-behavior: auto; }
      *, *::before, *::after { animation: none !important; transition: none !important; }
      .js .reveal { opacity: 1; transform: none; }
    }
    /* No lines: rows and blocks are separated by space and soft fills */
    .info-rows, .info-rows div, .cafe-hours, .hours li, .rates th, .rates td, .rates, .legal, .prog-meta, .offers, .offer, details, .card { border: 0; }
    .hero-book { border: 0; text-decoration: none; }
    .info-rows a, .offer-foot > a { border: 0; }
    .rates tbody tr:nth-child(even) { background: var(--paper); }
    .offers { gap: 14px; }
    .offer { background: rgba(255, 255, 255, 0.05); border-radius: var(--radius); }
    .menu-row { justify-content: space-between; }

    /* Hero: copy beside the open-now box */
    .hero-grid { display: grid; grid-template-columns: minmax(0, 1fr) 300px; gap: 40px; align-items: center; width: 100%; }
    .hero h1 { font-size: clamp(3rem, 6vw, 5.2rem); }
    .hero-foot { flex-direction: column; align-items: flex-start; gap: 24px; }

    /* Court map: a 44ft court seen from above, drawn as colour blocks, kitchen by the net */
    .court { display: grid; grid-template-columns: var(--court-cols); grid-template-rows: 1fr 1fr; grid-template-areas: var(--court-areas); gap: 8px; aspect-ratio: 44 / 20; position: relative; }
    .zone { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 4px; padding: 12px; text-align: center; text-decoration: none; border-radius: var(--radius); background: var(--green-800); color: #fff; transition: background .3s ease, color .3s ease; }
    .zone strong { font-family: var(--font-display); font-size: clamp(1.05rem, 2.2vw, 1.7rem); font-weight: 600; line-height: 1.15; }
    .zone span { font-size: 0.85rem; opacity: .75; }
    .zone:hover, .zone:focus-visible { background: var(--lime); color: var(--green-950); }
    .zone-play { grid-area: play; } .zone-visit { grid-area: visit; } .zone-join { grid-area: join; } .zone-belong { grid-area: belong; }
    .zone-kitchen { grid-area: kitchen; background: #7a4a30; }
    .zone-look { grid-area: look; background: #7a4a30; }

    /* Mobile menu and bottom action bar */
    .mobile-menu { display: none; }
    .action-bar { display: none; }
    section[id] { scroll-margin-top: 72px; }

    @media (max-width: 960px) {
      .hero-grid { grid-template-columns: 1fr; }
      .mobile-menu { display: grid; padding: 4px 20px 16px; max-height: calc(100vh - 72px); overflow-y: auto; }
      .mobile-menu a { padding: 12px 0; text-decoration: none; }
    }
    @media (min-width: 961px) { .mobile-menu { display: none !important; } }
    @media (max-width: 640px) {
      .court { grid-template-columns: 1fr 1fr; grid-template-rows: none; grid-template-areas: var(--court-areas-sm); grid-auto-rows: 120px; aspect-ratio: auto; }
      .wa-float { display: none; }
      .action-bar { display: flex; gap: 10px; position: fixed; left: 0; right: 0; bottom: 0; z-index: 60; padding: 10px 12px calc(10px + env(safe-area-inset-bottom)); background: rgba(7, 20, 13, 0.96); }
      .action-bar .btn { flex: 1; padding: 12px; }
      footer { padding-bottom: 104px; }
    }
    .brand { display: inline-flex; align-items: center; gap: 10px; }
    .brand img { border-radius: 50%; }
    .notice { position: absolute; top: 72px; left: 0; right: 0; z-index: 5; background: var(--lime); color: var(--green-950); text-align: center; padding: 8px 16px; font-size: 0.88rem; font-weight: 500; }
    .notice + .hero { padding-top: 170px; }
    .entrance-photo { aspect-ratio: 4 / 5; }
    .after-play { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; }
    .after-play figure { border-radius: var(--radius); overflow: hidden; position: relative; aspect-ratio: 3 / 4; }
    .after-play img { width: 100%; height: 100%; object-fit: cover; }
    .after-play figcaption { position: absolute; left: 12px; bottom: 12px; background: rgba(7, 20, 13, 0.85); color: #fff; padding: 6px 12px; border-radius: var(--radius-chip); font-size: 0.86rem; }
    @media (max-width: 760px) { .after-play { grid-template-columns: 1fr 1fr; } .brand { font-size: 1.25rem; } }
    .rate-days { font-weight: 600; margin: 14px 0 0; }
    .card p.rate-days { color: var(--ink); }
    .cafe-points { list-style: none; display: grid; gap: 12px; margin: 18px 0 24px; color: rgba(255,255,255,.78); font-size: .95rem; }
    .cafe-points strong { display: block; color: #fff; }
    .team-card { background: var(--green-950); color: #fff; border-radius: var(--radius); padding: clamp(28px, 5vw, 56px); display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 300px), 1fr)); gap: 32px; align-items: center; }
    .team-card h2 { color: #fff; }
    .team-card p, .team-card li { color: rgba(255,255,255,.82); }
    .team-card ul { margin: 18px 0 0 18px; display: grid; gap: 8px; }
    .team-cta { text-align: center; display: grid; gap: 18px; justify-items: center; }
    .team-card .team-quote { font-family: var(--font-display); font-style: italic; font-size: 1.35rem; color: var(--lime); }
    .special-rate { background: rgba(196, 154, 69, 0.14); border-radius: var(--radius); padding: 14px 16px; margin-bottom: 16px; }
    .card .special-rate p { color: var(--ink); margin: 0; }
    .card .special-rate p.special-rate-dates { font-size: 0.85rem; color: var(--ink-soft); margin-top: 4px; }
    .rate-flag { display: inline-block; background: var(--lime); color: var(--green-950); border-radius: 6px; padding: 2px 8px; font-size: 0.78rem; font-weight: 600; }
    .zone { position: relative; overflow: hidden; isolation: isolate; justify-content: flex-end; }
    .zone img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; z-index: -2; transition: transform .8s var(--ease); }
    .zone::after { content: ""; position: absolute; inset: 0; z-index: -1; background: linear-gradient(0deg, rgba(7, 20, 13, 0.88) 0%, rgba(7, 20, 13, 0.25) 55%, transparent 100%); }
    .zone:hover, .zone:focus-visible { color: #fff; }
    .zone:hover img, .zone:focus-visible img { transform: scale(1.06); }
    .zone:focus-visible { outline: 3px solid var(--clay); outline-offset: 3px; }
    .zone span { opacity: .9; }
    @media (min-width: 641px) { .court { aspect-ratio: 44 / 24; } }
    .floor { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; max-width: 560px; margin: 0 auto; padding: 20px; background: var(--paper-2); border-radius: var(--radius); }
    .floor div { display: grid; place-items: center; align-content: center; min-height: 92px; border-radius: var(--radius-chip); font-weight: 600; text-align: center; }
    .floor-court { grid-column: span 2; margin: 0 18%; background: var(--green-800); color: #fff; }
    .floor-room { background: #fff; margin-top: 20px; }
    .floor-room small { display: block; font-weight: 400; color: var(--ink-soft); }
    .entrance-photo { aspect-ratio: 3 / 2; }
    .hero-bg img { object-position: center 45%; }
    .hero::after { background: linear-gradient(90deg, rgba(7, 20, 13, 0.86) 0%, rgba(7, 20, 13, 0.42) 55%, rgba(7, 20, 13, 0.15) 100%), linear-gradient(0deg, rgba(7, 20, 13, 0.45) 0%, transparent 35%); }
    .open-now { background: rgba(7, 20, 13, 0.86); backdrop-filter: blur(14px); border-radius: var(--radius); padding: 24px; display: grid; gap: 8px; animation: rise 1s var(--ease) .4s both; }
    .open-now-state { font-family: var(--font-display); font-size: 1.8rem; line-height: 1.15; color: var(--lime); }
    .open-now .btn { margin-top: 12px; }
    @media (max-width: 960px) { .open-now { max-width: 460px; } }
  </style>
</head>
<body>

  <header class="topbar" x-data="{ open: false, scrolled: false }" x-init="window.addEventListener('scroll', () => scrolled = window.scrollY > 40)" :class="{ scrolled: scrolled || open }" @keydown.escape.window="open = false">
    <div class="wrap">
      <a href="#top" class="brand"><img src="{{ asset('assets/logo.jpg') }}" alt="" width="46" height="46">Pickle<span>Garden</span></a>
      <ul class="nav-links">
        <li><a href="#courts">Courts</a></li>
        <li><a href="#cafe">Café</a></li>
        <li><a href="#team-events">Team events</a></li>
        @if($events->isNotEmpty())<li><a href="#programmes">Programmes</a></li>@endif
        @if($membershipTiers->isNotEmpty())<li><a href="#membership">Membership</a></li>@endif
        @if($galleryItems->isNotEmpty())<li><a href="#gallery">Gallery</a></li>@endif
        <li><a href="#visit">Visit</a></li>
      </ul>
      <div style="display:flex;gap:10px;align-items:center;">
        @if($bookingUrl)
          <a href="{{ $bookingUrl }}" target="_blank" rel="noopener" class="btn btn-primary">{{ $bookingLabel }}</a>
        @endif
        <button type="button" class="menu-toggle" aria-label="Menu" aria-controls="mobile-menu" :aria-expanded="open" @click="open = !open" x-text="open ? '×' : '☰'">☰</button>
      </div>
    </div>
    <nav id="mobile-menu" class="mobile-menu" x-show="open" x-cloak @click="open = false" aria-label="Mobile">
      <a href="#courts">Courts</a>
      <a href="#cafe">Café</a>
      <a href="#team-events">Team events</a>
      @if($events->isNotEmpty())<a href="#programmes">Programmes</a>@endif
      @if($membershipTiers->isNotEmpty())<a href="#membership">Membership</a>@endif
      @if($galleryItems->isNotEmpty())<a href="#gallery">Gallery</a>@endif
      <a href="#visit">Visit</a>
    </nav>
  </header>

  @if($announcement)
    <p class="notice">{{ $announcement }}</p>
  @endif

  <!-- Hero: full-bleed photo -->
  <section id="top" class="hero">
    @if($heroImg)
      <div class="hero-bg" aria-hidden="true"><img src="{{ $heroImg }}" alt="" @if(str_contains($heroImg, 'courts-hall')) style="object-position: center 88%" @endif></div>
    @endif
    <div class="wrap hero-grid">
      <div class="hero-human hero-text">
        <p class="hero-where">Seksyen 51A, Petaling Jaya</p>
        <h1>Courts, coffee, and <em>people worth knowing.</em></h1>
        <div class="hero-foot">
          <p class="hero-note">A premium pickleball club and café: beautifully designed courts, a café worth lingering in, and a game you'll pick up in an hour. Not your average sports hall.</p>
          @if($bookingUrl)
            <a class="hero-book" href="{{ $bookingUrl }}" target="_blank" rel="noopener">Book a court on Courtsite <span aria-hidden="true">↗</span></a>
          @endif
          <a class="hero-book" href="#team-events">Plan a team event</a>
        </div>
      </div>
      @include('partials.open-now')
    </div>
  </section>

  @include('partials.court-map', ['hasCafe' => $cafeLatte && $cafeFriends && $cafeDrinks])

  <!-- The courts: photo showcase -->
  @if($courtWide && $courtA && $courtB)
  <section id="the-courts" style="background: var(--green-950); color:#fff;">
    <div class="wrap">
      <div class="section-head reveal">
        <span class="eyebrow" style="color:var(--lime)">The courts</span>
        <h2 style="color:#fff">Three indoor courts under one roof.</h2>
        <p class="lede" style="color:rgba(255,255,255,.75)">Indoor courts with brick walls and a high roof.</p>
      </div>
      <div class="showcase">
        <figure class="reveal">
          <img src="{{ $courtWide }}" alt="Players on the indoor courts at Pickle Garden" loading="lazy">
        </figure>
        <figure class="reveal" style="--d:.12s">
          <img src="{{ $courtA }}" alt="A player lining up a shot on a Pickle Garden court" loading="lazy">
        </figure>
        <figure class="reveal" style="--d:.22s">
          <img src="{{ $courtB }}" alt="A player about to serve on a Pickle Garden court" loading="lazy">
        </figure>
      </div>
    </div>
  </section>
  @endif

  @include('partials.club')

  <!-- The entrance -->
  @if($entranceImg)
  <section id="arrival">
    <div class="wrap entrance">
      <div class="entrance-photo reveal">
        <img src="{{ $entranceImg }}" alt="The Pickle Garden entrance with its name sign and brick gate post" loading="lazy">
      </div>
      <div class="reveal" style="--d:.15s">
        <span class="eyebrow">Your arrival</span>
        <h2>Look for our sign.</h2>
                <p class="lede">This is our entrance. Inside are the courts, the counter and the lounge.</p>
        <div class="entrance-duo">
          @if($courtyardImg)<div><img src="{{ $courtyardImg }}" alt="The garden courtyard outside Pickle Garden" loading="lazy"></div>@endif
          @if($loungeImg)<div><img src="{{ $loungeImg }}" alt="The player lounge with the paddle display wall" loading="lazy"></div>@endif
        </div>
      </div>
    </div>
  </section>
  @endif

  @if($afterPlay)
  <section id="after-play">
    <div class="wrap">
      <div class="section-head reveal">
        <span class="eyebrow">After the game</span>
        <h2>Changing room and lounge.</h2>
        <p class="lede">Shower, change and sit down before you head home.</p>
      </div>
      <div class="after-play">
        @foreach($afterPlay as $label => $src)
          <figure class="reveal">
            <img src="{{ $src }}" alt="{{ $label }} at Pickle Garden" loading="lazy">
            <figcaption>{{ $label }}</figcaption>
          </figure>
        @endforeach
      </div>
    </div>
  </section>
  @endif

  <!-- The café -->
  @if($cafeLatte && $cafeFriends && $cafeDrinks)
  <section id="cafe" style="background: var(--green-900); color:#fff;">
    <div class="wrap cafe">
      <div class="reveal">
        <span class="eyebrow" style="color:var(--lime)">The Garden Café</span>
        <h2 style="color:#fff">The café alone is worth the visit.</h2>
        <p class="lede" style="color:rgba(255,255,255,.78)">That's the standard we're building to. If you never pick up a paddle, we still want Pickle Garden to be your favourite spot in the neighbourhood.</p>

        <ul class="cafe-points">
          <li><strong>Coffee taken seriously.</strong> A bar run by people who care about what's in the cup.</li>
          <li><strong>Food you'd come back for.</strong> Dine-in worthy, post-game friendly, good enough to be the plan itself.</li>
          <li><strong>Room to linger.</strong> Courtside seats for watching rallies, quiet corners for staying a while.</li>
          <li><strong>Designed like the rest of the club.</strong> Because the experience shouldn't end at the baseline.</li>
        </ul>

        @if($cafeHours->isNotEmpty())
          <div class="cafe-hours">
            <div><strong>Open daily</strong>{{ $fmtTime($cafeHours->first()->open_time) }} – {{ $fmtTime($cafeHours->first()->close_time) }}</div>
            @if($cafeHours->first()->notes)<div><strong>Kitchen</strong>{{ $cafeHours->first()->notes }}</div>@endif
          </div>
        @endif

        @if($menuItems->isNotEmpty())
          @foreach($menuItems as $category => $items)
            <div class="menu-cat">
              <h4>{{ $category }}</h4>
              @foreach($items as $item)
                <div class="menu-row">
                  <div>{{ $item->name }}@if($item->description)<small>{{ $item->description }}</small>@endif</div>
                  @if($item->price !== null)<span>RM {{ number_format($item->price, 2) }}</span>@endif
                </div>
              @endforeach
            </div>
          @endforeach
        @else
          <p style="color:rgba(255,255,255,.7);font-size:.95rem;">Ask at the counter for today's menu.</p>
        @endif
      </div>

      <div class="cafe-mosaic reveal" style="--d:.15s">
        <div><img src="{{ $cafeLatte }}" alt="A latte on the wooden café counter" loading="lazy"></div>
        <div><img src="{{ $cafeFriends }}" alt="Friends sharing drinks at the café table" loading="lazy"></div>
        <div><img src="{{ $cafeDrinks }}" alt="Drinks on a table in the player lounge" loading="lazy"></div>
      </div>
    </div>
  </section>
  @endif

  <!-- Courts & rates -->
  <section id="courts">
    <div class="wrap">
      <div class="section-head reveal">
        <span class="eyebrow">Courts &amp; rates</span>
        <h2>Rates and opening hours.</h2>
        <p class="lede">Book your court on Courtsite before you come.</p>
      </div>

      <div class="grid-2" style="align-items:start">
        <div class="reveal card" style="--d:.1s">
          @include('partials.rates')
          <h3 style="margin-top:26px">Book your court</h3>
          <p style="margin:12px 0 22px;">Choose your court and time slot on Courtsite, where live availability and the final price are shown.</p>
          @if($bookingUrl)
            <a href="{{ $bookingUrl }}" target="_blank" rel="noopener" class="btn btn-primary">{{ $bookingLabel }} →</a>
          @endif
        </div>

        <div class="card reveal" style="--d:.2s">
          <h3>Opening hours</h3>
          <p style="margin:12px 0;">Courts</p>
          <ul class="hours">
            @foreach($courtHours as $h)
              <li class="{{ $h->day_of_week === $todayName ? 'today' : '' }}">
                <span>{{ $h->day_of_week }}</span>
                <span>{{ $h->is_closed ? 'Closed' : $fmtTime($h->open_time) . ' – ' . $fmtTime($h->close_time) }}</span>
              </li>
            @endforeach
          </ul>
          @if($cafeHours->isNotEmpty())
            <p style="margin:24px 0 12px;">Café</p>
            @if($cafeHours->first()->notes)<p class="note" style="margin:0 0 8px;">{{ $cafeHours->first()->notes }}</p>@endif
            <ul class="hours">
              <li><span>Daily</span><span>{{ $fmtTime($cafeHours->first()->open_time) }} – {{ $fmtTime($cafeHours->first()->close_time) }}</span></li>
            </ul>
          @endif
        </div>
      </div>
    </div>
  </section>

  <!-- Floor plan, redrawn from the venue layout on Courtsite -->
  <section id="layout" style="padding-top:0">
    <div class="wrap">
      <div class="section-head reveal">
        <span class="eyebrow">Venue layout</span>
        <h2>Find your court.</h2>
        <p class="lede">Three courts, the counter and the washrooms.</p>
      </div>
      <div class="floor reveal" role="img" aria-label="Floor plan: courts 3, 2 and 1 from back to front, then the washrooms on the left and the counter on the right">
        <div class="floor-court">Court 3</div>
        <div class="floor-court">Court 2</div>
        <div class="floor-court">Court 1</div>
        <div class="floor-room">Washrooms<small>Women and men</small></div>
        <div class="floor-room floor-counter">Counter</div>
      </div>
    </div>
  </section>

  @include('partials.team-events')

  <!-- Programmes: full-bleed photo background -->
  @if($events->isNotEmpty())
  <section id="programmes" class="bg-photo" style="--bg: url('{{ $progImg }}');">
    <div class="wrap">
      <div class="section-head reveal">
        <span class="eyebrow">Programmes</span>
        <h2 style="color:#fff">What's on.</h2>
        <p class="lede">Press Register on an event to sign up.</p>
      </div>
      <div class="grid-3">
        @foreach($events as $idx => $event)
          @php
            $cta = $event->registration_link ?: ($waNumber ? 'https://wa.me/' . $waNumber . '?text=' . rawurlencode('Hi ' . $siteName . ', I would like to register for ' . $event->title . '.') : '#');
            $when = $event->event_date ? $event->whenLabel() : null;
            $time = $event->start_time ? $event->start_time->format('g:i A') . ($event->end_time ? ' – ' . $event->end_time->format('g:i A') : '') : null;
            $venue = $event->location ? trim(str_replace('Pickle Garden PJ —', '', $event->location)) : null;
          @endphp
          <article class="card prog reveal" style="--d: {{ $idx * 0.1 }}s">
            <div class="prog-photo">
              @if($event->image)<img src="{{ $resolveImg($event->image) }}" alt="{{ $event->title }}" loading="lazy">@endif
            </div>
            <div class="prog-body">
              <span class="chip">{{ $event->audience === 'kids' ? 'Kids' : (['weekly' => 'Weekly', 'monthly' => 'Monthly', 'custom' => 'Selected dates'][$event->frequency()] ?? 'Tournament') }}</span>
              <h3>{{ $event->title }}</h3>
              <p>{{ $event->description }}</p>
              <dl class="prog-meta">
                <div><dt>When</dt><dd>{{ $when ?? 'To be announced' }}</dd></div>
                <div><dt>Time</dt><dd>{{ $time ?? 'To be announced' }}</dd></div>
                <div><dt>Courts</dt><dd>{{ $venue ?: 'To be announced' }}</dd></div>
              </dl>
              <a href="{{ $cta }}" target="_blank" rel="noopener" class="btn btn-primary">Register</a>
            </div>
          </article>
        @endforeach
      </div>
    </div>
  </section>
  @endif

  <!-- Promotions -->
  @if($promotions->isNotEmpty())
  <section id="promotions" style="background: var(--green-950); color:#fff;">
    <div class="wrap">
      <div class="section-head reveal">
        <span class="eyebrow" style="color:var(--lime)">Offers</span>
        <h2 style="color:#fff">Current offers</h2>
      </div>
      <div class="offers">
        @foreach($promotions as $idx => $promo)
          <article class="offer reveal" style="--d: {{ ($idx % 3) * 0.1 }}s">
            <span class="offer-no">{{ sprintf('%02d', $idx + 1) }}</span>
            <h3>{{ $promo->title }}</h3>
            <p>{{ $promo->description }}</p>
            <div class="offer-foot">
              <a href="{{ $waNumber ? 'https://wa.me/' . $waNumber . '?text=' . rawurlencode('Hi ' . $siteName . ', I would like to ask about the ' . $promo->title . ' offer.') : '#' }}" target="_blank" rel="noopener">Enquire</a>
              @if($promo->terms_and_conditions)
                <details>
                  <summary>Terms</summary>
                  <p>{{ $promo->terms_and_conditions }}</p>
                </details>
              @endif
            </div>
          </article>
        @endforeach
      </div>
    </div>
  </section>
  @endif

  <!-- Membership: full-bleed photo background, single call to action -->
  @if($membershipTiers->isNotEmpty())
  <section id="membership" class="bg-photo" style="--bg: url('{{ $memberImg }}');">
    <div class="wrap">
      <div class="section-head reveal">
        <span class="eyebrow">Membership</span>
        <h2 style="color:#fff">Become a member.</h2>
        <p class="lede">Register online, or message us on WhatsApp with any questions.</p>
      </div>
      <div class="reveal" style="display:flex;gap:12px;flex-wrap:wrap;">
        <a href="{{ route('join') }}" class="btn btn-primary">Become a member</a>
        <a href="{{ $waNumber ? 'https://wa.me/' . $waNumber . '?text=' . rawurlencode('Hi ' . $siteName . ', I have a question about membership.') : '#' }}" target="_blank" rel="noopener" class="btn btn-ghost">WhatsApp us</a>
      </div>
    </div>
  </section>
  @endif

  <!-- Gallery -->
  @if($galleryItems->isNotEmpty())
  <section id="gallery" x-data="{ open: false, src: '', caption: '' }">
    <div class="wrap">
      <div class="section-head reveal">
        <span class="eyebrow">Gallery</span>
        <h2>Inside {{ $siteName }}</h2>
        <p class="lede">Photos of the venue.</p>
      </div>
      <div class="gallery">
        @foreach($galleryItems as $idx => $item)
          <button type="button" class="reveal" style="--d: {{ ($idx % 3) * 0.08 }}s" @click="open = true; src = '{{ $resolveImg($item->image) }}'; caption = @js($item->caption ?? $siteName)" aria-label="Open photo: {{ $item->caption ?? 'venue photo' }}">
            <img src="{{ $resolveImg($item->image) }}" alt="{{ $item->caption ?? $siteName . ' venue photo' }}" loading="lazy">
          </button>
        @endforeach
      </div>

      <div class="lightbox" x-show="open" x-cloak @click.self="open = false" @keydown.escape.window="open = false">
        <button class="lightbox-close" @click="open = false" aria-label="Close">×</button>
        <div style="text-align:center;">
          <img :src="src" :alt="caption">
          <p x-text="caption"></p>
        </div>
      </div>
    </div>
  </section>
  @endif

  <!-- Visit: full-bleed photo background -->
  <section id="visit" class="bg-photo" style="--bg: url('{{ $visitImg }}');">
    <div class="wrap loc">
      <div class="reveal">
        <span class="eyebrow">Visit us</span>
        <h2 style="color:#fff">Find {{ $siteName }}</h2>

        <dl class="info-rows">
          <div><dt>Address</dt><dd>{{ $address ?: 'To be confirmed' }}</dd></div>
          @if($phone)<div><dt>Phone</dt><dd><a href="tel:{{ preg_replace('/\s+/', '', $phone) }}">{{ $phone }}</a></dd></div>@endif
          @if($waLink)<div><dt>WhatsApp</dt><dd><a href="{{ $waLink }}" target="_blank" rel="noopener">Message the front desk</a></dd></div>@endif
                  </dl>

        <div class="btn-row">
          <a href="{{ $mapUrl }}" target="_blank" rel="noopener" class="btn btn-primary">Open in Google Maps</a>
          @if($bookingUrl)<a href="{{ $bookingUrl }}" target="_blank" rel="noopener" class="btn btn-ghost">{{ $bookingLabel }}</a>@endif
        </div>
      </div>

      <div class="reveal" style="--d:.15s">
        <div class="card info-card">
          <h3>Amenities</h3>
          <ul class="check-list">
            @foreach(($location?->amenities ?? []) as $amenity)
              <li>{{ $amenity }}</li>
            @endforeach
          </ul>
          <h3>Venue policy</h3>
          <ul class="check-list single">
            <li>No refund or carry forward of unused sessions.</li>
            <li>To change your booking time, give 48 hours' notice. One change only, subject to court availability.</li>
            <li>Do not leave valuables unattended. The venue is not responsible for theft.</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section id="faq">
    <div class="wrap" style="max-width:820px;">
      <div class="section-head reveal" style="text-align:center;">
        <span class="eyebrow">Questions</span>
        <h2>Frequently asked</h2>
      </div>
      <div class="reveal">
        <details>
          <summary>I've never played pickleball. Is this for me?</summary>
          <p>Especially for you. Pickleball is the easiest racquet sport to pick up, and most people are rallying within their first hour. We run beginner clinics and social sessions so you're never the odd one out. If you can hold a paddle, you can play.</p>
        </details>
        <details>
          <summary>What exactly is pickleball?</summary>
          <p>A paddle sport somewhere between tennis, badminton and table tennis, played on a smaller court with a perforated ball. It is lower impact than tennis or badminton, faster to learn than either, and very social.</p>
        </details>
        <details>
          <summary>Do I need my own equipment?</summary>
          <p>No. Paddles and balls are available at the club, so you can walk in with nothing and play.</p>
        </details>
        <details>
          <summary>Can my company book the space?</summary>
          <p>Yes. We take corporate and group enquiries for team bonding, client entertainment and wellness events. <a href="{{ route('contact') }}">Send us your question</a>.</p>
        </details>
        <details>
          <summary>How do I book a court?</summary>
          <p>Book on Courtsite: choose your date, time and court there.</p>
        </details>
        <details>
          <summary>Can I get a refund or change my time?</summary>
          <p>There are no refunds or carry forward. A booking time can be changed once, with 48 hours' notice and subject to court availability.</p>
        </details>
        <details>
          <summary>What are your opening hours?</summary>
          <p>Courts open daily from 8:00 AM. Courts close at 1:00 AM. See the hours section above for the full schedule.</p>
        </details>
      </div>
      <p style="text-align:center;margin-top:28px;"><a class="btn btn-dark" href="{{ route('contact') }}">Ask us a question</a></p>
    </div>
  </section>

  <footer>
    <div class="wrap">
      <div class="grid-3">
        <div>
          <img src="{{ asset('assets/venue/logo-light.jpg') }}" alt="Pickle Garden" width="220" height="123" style="border-radius:14px;">
          <p style="opacity:.75;margin-top:12px;max-width:340px;">Built for the rally after the rally.</p>
        </div>
        <div>
          <h4>Explore</h4>
          <ul>
            <li><a href="#courts">Courts &amp; rates</a></li>
            <li><a href="#team-events">Team events</a></li>
            @if($events->isNotEmpty())<li><a href="#programmes">Programmes</a></li>@endif
            @if($membershipTiers->isNotEmpty())<li><a href="#membership">Membership</a></li>@endif
            @if($galleryItems->isNotEmpty())<li><a href="#gallery">Gallery</a></li>@endif
            <li><a href="#visit">Visit us</a></li>
            <li><a href="{{ route('contact') }}">Ask a question</a></li>
          </ul>
        </div>
        <div>
          <h4>Contact</h4>
          <ul>
            @if($phone)<li><a href="tel:{{ preg_replace('/\s+/', '', $phone) }}">{{ $phone }}</a></li>@endif
            @php $contactEmail = \App\Models\Setting::where('key', 'contact_email')->value('value'); @endphp
            @if($contactEmail)<li><a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a></li>@endif
            @foreach($socialLinks as $link)
              <li><a href="{{ $link->url }}" target="_blank" rel="noopener">{{ $link->display_name ?? $link->platform }}</a></li>
            @endforeach
          </ul>
        </div>
      </div>
      <div class="legal">
        <span>© {{ date('Y') }} {{ $siteName }}. All rights reserved.</span>
        <span>{{ $address }}</span>
      </div>
    </div>
  </footer>

  @if($waLink)
    <a href="{{ $waLink }}" class="wa-float" target="_blank" rel="noopener">WhatsApp us</a>
  @endif

  <div class="action-bar">
    @if($bookingUrl)<a href="{{ $bookingUrl }}" class="btn btn-primary" target="_blank" rel="noopener">{{ $bookingLabel }}</a>@endif
    @if($waLink)<a href="{{ $waLink }}" class="btn btn-ghost" target="_blank" rel="noopener">WhatsApp</a>@endif
  </div>

  <script>
    // Reveals every .reveal element that is on screen or already scrolled past,
    // so a fast scroll or a jump from the menu never leaves a section blank.
    (function () {
      var pending = Array.prototype.slice.call(document.querySelectorAll('.reveal'));
      var ticking = false;
      function check() {
        ticking = false;
        var limit = window.innerHeight * 1.05;
        pending = pending.filter(function (el) {
          if (el.getBoundingClientRect().top < limit) { el.classList.add('in'); return false; }
          return true;
        });
        if (!pending.length) {
          window.removeEventListener('scroll', onScroll);
          window.removeEventListener('resize', onScroll);
        }
      }
      function onScroll() { if (!ticking) { ticking = true; requestAnimationFrame(check); } }
      window.addEventListener('scroll', onScroll, { passive: true });
      window.addEventListener('resize', onScroll);
      window.addEventListener('hashchange', onScroll);
      window.addEventListener('load', check);
      check();
    })();
  </script>
  <script>

    // 3D tilt: photos and cards lean toward the mouse. Mouse devices only.
    (function () {
      if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;
      if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
      document.querySelectorAll('.showcase figure, .entrance-photo, .cafe-mosaic div, .prog, .offer').forEach(function (el) {
        el.classList.add('tilt');
        el.addEventListener('pointermove', function (e) {
          var r = el.getBoundingClientRect();
          var x = (e.clientX - r.left) / r.width - 0.5, y = (e.clientY - r.top) / r.height - 0.5;
          el.style.transform = 'perspective(900px) rotateX(' + (-y * 6).toFixed(2) + 'deg) rotateY(' + (x * 6).toFixed(2) + 'deg)';
        });
        el.addEventListener('pointerleave', function () { el.style.transform = ''; });
      });
    })();
  </script>
</body>
</html>
