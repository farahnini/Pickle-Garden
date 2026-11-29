{{-- A pickleball court seen from above, used as the way into each part of the page. --}}
@php
  $zones = array_values(array_filter([
      ['area' => 'play', 'photo' => 'gallery/branding/branding-83.jpg', 'href' => '#courts', 'name' => 'Play', 'hint' => 'Hours and booking'],
      $events->isNotEmpty() ? ['area' => 'join', 'photo' => 'gallery/branding/branding-87.jpg', 'href' => '#programmes', 'name' => 'Programmes', 'hint' => 'Clinics and mixers'] : null,
      $hasCafe ? ['area' => 'kitchen', 'photo' => 'gallery/garden/garden-68.jpg', 'href' => '#cafe', 'name' => 'The kitchen', 'hint' => 'Our café'] : null,
      $galleryItems->isNotEmpty() ? ['area' => 'look', 'photo' => 'gallery/branding/branding-91.jpg', 'href' => '#gallery', 'name' => 'Look around', 'hint' => 'Photos'] : null,
      $membershipTiers->isNotEmpty() ? ['area' => 'belong', 'photo' => 'venue/paddle-box.jpg', 'href' => '#membership', 'name' => 'Membership', 'hint' => 'Become a regular'] : null,
      ['area' => 'visit', 'photo' => 'venue/entrance.jpg', 'href' => '#visit', 'name' => 'Find us', 'hint' => 'Map and directions'],
  ]));
@endphp

<section id="court-map" aria-labelledby="court-map-title">
  <div class="wrap">
    <div class="section-head reveal">
      <span class="eyebrow">Step onto the court</span>
      <h2 id="court-map-title">In pickleball, the zone by the net is called the kitchen.</h2>
      <p class="lede">Ours has coffee in it. Pick a spot on the court to go there.</p>
    </div>
    <nav class="court reveal" aria-label="Court map">
      @foreach($zones as $zone)
        <a class="zone zone-{{ $zone['area'] }}" href="{{ $zone['href'] }}">
          <img src="{{ asset((str_starts_with($zone['photo'], 'venue/') ? 'assets/' : 'assets/web/') . $zone['photo']) }}" alt="" loading="lazy">
          <strong>{{ $zone['name'] }}</strong>
          <span>{{ $zone['hint'] }}</span>
        </a>
      @endforeach
    </nav>
  </div>
</section>
