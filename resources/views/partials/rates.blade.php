@php
  $promoUntil = \Carbon\Carbon::parse(config('rates.promo_until'), 'Asia/Kuala_Lumpur')->endOfDay();
  $isPromo = \Carbon\Carbon::now('Asia/Kuala_Lumpur')->lessThanOrEqualTo($promoUntil);
@endphp

<h3>Court rates per hour</h3>
@if($isPromo)
  <p class="note" style="margin:0 0 12px;">Promo prices until {{ $promoUntil->format('j F Y') }}.</p>
@endif
@foreach(config($isPromo ? 'rates.promo' : 'rates.normal') as $days => $slots)
  <p class="rate-days">{{ $days }}</p>
  <ul class="hours">
    @foreach($slots as $time => $price)
      <li><span>{{ $time }}</span><span>{{ $price }}</span></li>
    @endforeach
  </ul>
@endforeach
