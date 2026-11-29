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

  // Lay out only the zones that exist, so a missing one leaves no empty column.
  $has = array_column($zones, 'area', 'area');
  $columns = array_values(array_filter(array_map(
      fn ($column) => array_values(array_filter($column[1], fn ($area) => isset($has[$area]))) ?: null,
      [['15fr', ['play', 'visit']], ['7fr', ['kitchen']], ['7fr', ['look']], ['15fr', ['join', 'belong']]],
  )));
  $widths = implode(' ', array_map(fn ($c) => array_intersect($c, ['kitchen', 'look']) ? '7fr' : '15fr', $columns));
  $row = fn ($i) => '"' . implode(' ', array_map(fn ($c) => $c[$i] ?? $c[0], $columns)) . '"';
  // Phones: two per row, and an odd last one takes the whole row.
  $phoneRows = implode(' ', array_map(
      fn ($pair) => '"' . $pair[0] . ' ' . ($pair[1] ?? $pair[0]) . '"',
      array_chunk(array_values(array_intersect(['play', 'visit', 'kitchen', 'look', 'join', 'belong'], $has)), 2),
  ));
@endphp

<section id="court-map" aria-labelledby="court-map-title">
  <div class="wrap">
    <div class="section-head reveal">
      <span class="eyebrow">Step onto the court</span>
      <h2 id="court-map-title">In pickleball, the zone by the net is called the kitchen.</h2>
      <p class="lede">Ours has coffee in it. Pick a spot on the court to go there.</p>
    </div>
    <nav class="court reveal" aria-label="Court map" style="--court-cols: {{ $widths }}; --court-areas: {{ $row(0) . ' ' . $row(1) }}; --court-areas-sm: {{ $phoneRows }}">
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
