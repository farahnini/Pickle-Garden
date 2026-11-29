{{-- Open or closed right now, and one button to book. --}}
@php
  $toMinutes = fn ($t) => \Carbon\Carbon::parse($t)->hour * 60 + \Carbon\Carbon::parse($t)->minute;
  $short = fn (int $m) => \Carbon\Carbon::createFromTime(intdiv($m, 60) % 24, $m % 60)->format($m % 60 ? 'g.ia' : 'ga');

  // Opening and closing minutes for one date. A close at or before opening runs past midnight.
  $span = function ($date) use ($courtHours, $toMinutes) {
      $row = $courtHours->firstWhere('day_of_week', $date->format('l'));
      if (! $row || $row->is_closed || ! $row->open_time || ! $row->close_time) {
          return null;
      }
      $open = $toMinutes($row->open_time);
      $close = $toMinutes($row->close_time);

      return [$open, $close <= $open ? $close + 1440 : $close];
  };

  $minute = $now->hour * 60 + $now->minute;
  $session = null;

  // Just after midnight the venue may still be on yesterday's opening hours.
  foreach ([[$now->copy()->subDay(), $minute + 1440], [$now->copy(), $minute]] as [$date, $at]) {
      $hours = $span($date);
      if ($hours && $at >= $hours[0] && $at < $hours[1]) {
          $session = ['close' => $hours[1]];
          break;
      }
  }

  $opensNext = null;
  if (! $session) {
      foreach (range(0, 7) as $ahead) {
          $date = $now->copy()->addDays($ahead);
          $hours = $span($date);
          if ($hours && ($ahead > 0 || $minute < $hours[0])) {
              $day = match ($ahead) { 0 => 'today', 1 => 'tomorrow', default => 'on ' . $date->format('l') };
              $opensNext = 'Opens ' . $short($hours[0]) . ' ' . $day;
              break;
          }
      }
  }
@endphp

<div class="open-now">
  @if($session)
    <p class="open-now-state">Open now</p>
    <p>Courts until {{ $short($session['close']) }}</p>
  @else
    <p class="open-now-state">Closed now</p>
    @if($opensNext)<p>{{ $opensNext }}</p>@endif
  @endif
  @foreach(\App\Models\SpecialRate::upcoming()->get()->filter->isOn() as $special)
    <p><span class="rate-flag">{{ $special->flag }} today: {{ $special->title }}</span></p>
  @endforeach
  @if($bookingUrl)<a class="btn btn-primary" href="{{ $bookingUrl }}" target="_blank" rel="noopener">{{ $bookingLabel }}</a>@endif
</div>
