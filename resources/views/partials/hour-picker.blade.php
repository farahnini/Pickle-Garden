{{-- "Pick your hour": choose a day and time to see what is open and what is on. --}}
@php
  $toMinutes = fn ($t) => $t ? (int) \Carbon\Carbon::parse($t)->format('G') * 60 + (int) \Carbon\Carbon::parse($t)->format('i') : null;

  // Opening and closing minutes for one weekday. A close at or before opening runs past midnight.
  $span = function ($row) use ($toMinutes) {
      if (! $row || $row->is_closed || ! $row->open_time || ! $row->close_time) {
          return [null, null];
      }
      $open = $toMinutes($row->open_time);
      $close = $toMinutes($row->close_time);

      return [$open, $close <= $open ? $close + 1440 : $close];
  };

  // Court rate slots for one date, from the Courtsite prices in config/rates.php.
  $ratesFor = function ($date) {
      $table = config($date->toDateString() <= config('rates.promo_until') ? 'rates.promo' : 'rates.normal');
      $slots = $table[$date->isWeekend() ? 'Saturday and Sunday' : 'Monday to Friday'];

      return collect($slots)->map(function ($price, $range) {
          [$from, $to] = array_map(function ($time) {
              $at = \Carbon\Carbon::parse($time);

              return $at->hour * 60 + $at->minute;
          }, explode(' – ', $range));

          return ['from' => $from, 'to' => $to <= $from ? $to + 1440 : $to, 'price' => $price];
      })->values();
  };

  $today = $now->copy()->startOfDay();
  $minuteNow = $now->hour * 60 + $now->minute;
  [, $lastClose] = $span($courtHours->firstWhere('day_of_week', $now->copy()->subDay()->format('l')));
  $stillLastNight = $lastClose !== null && $minuteNow + 1440 < $lastClose;

  $pickerDays = collect(range($stillLastNight ? -1 : 0, 6))->map(function ($offset) use ($today, $courtHours, $cafeHours, $events, $span, $toMinutes, $ratesFor) {
      $date = $today->copy()->addDays($offset);
      $weekday = $date->format('l');
      [$open, $close] = $span($courtHours->firstWhere('day_of_week', $weekday));
      [$cafeOpen, $cafeClose] = $span($cafeHours->firstWhere('day_of_week', $weekday) ?? $cafeHours->first());

      $onToday = $events->filter(function ($event) use ($date, $weekday) {
          if (! $event->is_recurring) {
              return $event->event_date?->toDateString() === $date->toDateString();
          }
          $until = $event->recurrence_rule['until'] ?? null;

          return in_array($weekday, $event->recurrence_days ?? [], true)
              && (! $event->event_date || $event->event_date->toDateString() <= $date->toDateString())
              && (! $until || $until >= $date->toDateString());
      })->map(function ($event) use ($toMinutes) {
          $start = $toMinutes($event->start_time);
          $end = $toMinutes($event->end_time);

          return ['title' => $event->title, 'start' => $start, 'end' => ($end !== null && $end <= $start) ? $end + 1440 : $end];
      })->sortBy('start')->values();

      return [
          'label' => match ($offset) { -1 => 'Tonight', 0 => 'Today', 1 => 'Tomorrow', default => $date->format('D j') },
          'name' => $date->format('l j M'),
          'open' => $open,
          'close' => $close,
          'cafeOpen' => $cafeOpen,
          'cafeClose' => $cafeClose,
          'events' => $onToday,
          'rates' => $ratesFor($date),
      ];
  })->values();

  $firstOpen = $pickerDays->pluck('open')->filter(fn ($v) => $v !== null)->min();
  $lastOpen = $pickerDays->pluck('close')->filter()->max();

  if ($stillLastNight) {
      $startMinute = $minuteNow + 1440;
  } else {
      $startMinute = max($minuteNow, $pickerDays->first()['open'] ?? $firstOpen);
  }
  $isLive = $stillLastNight || $startMinute === $minuteNow;
@endphp

@if($firstOpen !== null && $lastOpen !== null)
  <div class="picker" x-cloak
       x-data="hourPicker(@js([
           'days' => $pickerDays,
           'start' => intdiv(min($startMinute, $lastOpen), 30) * 30,
           'live' => $isLive,
           'whatsapp' => $waNumber,
           'siteName' => $siteName,
       ]))">
    <p class="picker-title">Pick your hour</p>

    <div class="picker-days" role="group" aria-label="Day">
      <template x-for="(d, index) in days" :key="index">
        <button type="button" x-text="d.label" :aria-pressed="day === index" @click="day = index; touched = true"></button>
      </template>
    </div>

    <p class="picker-time"><span x-text="clock(minute)"></span> <small x-show="isNow">right now</small></p>
    <input type="range" min="{{ intdiv($firstOpen, 30) * 30 }}" max="{{ $lastOpen }}" step="30"
           x-model.number="minute" @input="touched = true"
           :aria-valuetext="clock(minute)" aria-label="Time of day">

    <dl class="picker-status" aria-live="polite">
      <div>
        <dt>Courts</dt>
        <dd :class="courtsOpen ? 'on' : ''" x-text="courtsOpen ? 'Open till ' + clock(current.close) : 'Closed'"></dd>
      </div>
      <div x-show="courtsOpen && rate">
        <dt>Court rate</dt>
        <dd class="on" x-text="rate + ' per hour'"></dd>
      </div>
      <div>
        <dt>Café</dt>
        <dd :class="cafeOpen ? 'on' : ''" x-text="cafeOpen ? 'Open till ' + clock(current.cafeClose) : 'Closed'"></dd>
      </div>
      <template x-for="event in current.events" :key="event.title">
        <div>
          <dt x-text="isOn(event) ? 'On now' : 'Also today'"></dt>
          <dd :class="isOn(event) ? 'on' : ''">
            <a href="#programmes" x-text="event.title + (event.start === null ? '' : ', ' + clock(event.start))"></a>
          </dd>
        </div>
      </template>
    </dl>

    <p class="picker-hint" x-show="courtsOpen">On Courtsite, choose <strong x-text="current.name + ', ' + clock(minute)"></strong>. It cannot be filled in for you. Public holiday rates differ.</p>

    <div class="picker-actions">
      @if($bookingUrl)<a class="btn btn-primary" href="{{ $bookingUrl }}" target="_blank" rel="noopener">{{ $bookingLabel }}</a>@endif
      @if($waNumber)<a class="btn btn-ghost" :href="planLink" target="_blank" rel="noopener">Send this plan</a>@endif
    </div>
  </div>

  <noscript>
    @php $todayRow = $pickerDays->firstWhere('label', 'Today'); @endphp
    <p class="picker-fallback">See today's opening hours in the <a href="#courts">courts section</a>@if($todayRow['open'] === null) (courts are closed today)@endif.</p>
  </noscript>

  <script>
    function hourPicker(config) {
      return {
        days: config.days,
        day: 0,
        minute: config.start,
        touched: false,
        get current() { return this.days[this.day]; },
        get isNow() { return config.live && !this.touched; },
        get courtsOpen() { return this.within(this.current.open, this.current.close); },
        get cafeOpen() { return this.within(this.current.cafeOpen, this.current.cafeClose); },
        get planLink() {
          var text = 'Hi ' + config.siteName + ', I am thinking of coming on ' + this.current.name + ' around ' + this.clock(this.minute) + '.';
          return 'https://wa.me/' + config.whatsapp + '?text=' + encodeURIComponent(text);
        },
        get rate() {
          var slot = this.current.rates.find((r) => this.minute >= r.from && this.minute < r.to);
          return slot ? slot.price : '';
        },
        within(open, close) { return open !== null && this.minute >= open && this.minute < close; },
        isOn(event) { return event.start !== null && this.within(event.start, event.end === null ? event.start + 60 : event.end); },
        clock(total) {
          if (total === null) return '';
          var m = total % 1440, h = Math.floor(m / 60), min = m % 60;
          return ((h % 12) || 12) + (min ? '.' + String(min).padStart(2, '0') : '') + (h < 12 ? 'am' : 'pm');
        },
      };
    }
  </script>
@endif
