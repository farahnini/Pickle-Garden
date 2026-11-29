@php
  $rates = \App\CourtRates::all();
  $promoUntil = \Carbon\Carbon::parse($rates['promo_until'], 'Asia/Kuala_Lumpur');
  $isPromo = \App\CourtRates::today()->lessThanOrEqualTo($promoUntil);
  $current = $rates[$isPromo ? 'promo' : 'normal'];
  $hasPrices = (bool) array_filter($current);
@endphp

<h3>Court rates per hour</h3>

@foreach(\App\Models\SpecialRate::upcoming()->get() as $special)
  <div class="special-rate">
    <p><span class="rate-flag">{{ $special->flag }}</span> <strong>{{ $special->title }}</strong></p>
    <p class="special-rate-dates">{{ $special->isOn() ? 'On now, ' : '' }}{{ $special->dateLabel() }}</p>
    @if($special->prices)
      <ul class="hours">
        @foreach(\App\CourtRates::parse($special->prices) as $time => $price)
          <li><span>{{ $time }}</span><span>{{ $price }}</span></li>
        @endforeach
      </ul>
    @else
      @include('partials.check-courtsite')
    @endif
  </div>
@endforeach

@if($hasPrices)
  @if($isPromo)
    <p class="note" style="margin:0 0 12px;">Promo prices until {{ $promoUntil->format('j F Y') }}.</p>
  @endif
  @foreach($current as $days => $slots)
    <p class="rate-days">{{ $days }}</p>
    @if($slots)
      <ul class="hours">
        @foreach($slots as $time => $price)
          <li><span>{{ $time }}</span><span>{{ $price }}</span></li>
        @endforeach
      </ul>
    @else
      @include('partials.check-courtsite')
    @endif
  @endforeach
@else
  @include('partials.check-courtsite')
@endif
