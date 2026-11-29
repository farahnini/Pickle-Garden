@extends('admin.layout')

@section('title', 'Court Rates — Pickle Garden Admin')

@section('content')
<div class="admin-page-header">
    <div>
        <span>Venue</span>
        <h1>Court rates</h1>
        <p class="page-sub">These prices only change what the website shows. Customers pay the price on Courtsite, so change it there too.</p>
    </div>
</div>

@if ($errors->any())
    <div class="msg error">{{ $errors->first() }}</div>
@endif

<div class="grid">
    <form class="card" action="{{ $editing ? route('admin.special-rates.update', $editing->id) : route('admin.special-rates.store') }}" method="POST">
        @csrf
        @if ($editing) @method('PUT') @endif
        <h2>{{ $editing ? 'Edit special rate' : 'Add a special rate' }}</h2>
        <div class="form-group">
            <label for="flag">Flag shown on the website</label>
            <input type="text" id="flag" name="flag" maxlength="40" list="flags" value="{{ old('flag', $editing?->flag ?? 'Special rate') }}" required>
            <datalist id="flags">
                <option value="Special rate"></option>
                <option value="Promotion"></option>
                <option value="Public holiday"></option>
            </datalist>
        </div>
        <div class="form-group">
            <label for="title">Name</label>
            <input type="text" id="title" name="title" maxlength="100" value="{{ old('title', $editing?->title) }}" placeholder="e.g. Chinese New Year" required>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="starts_on">From</label>
                <input type="date" id="starts_on" name="starts_on" value="{{ old('starts_on', $editing?->starts_on->format('Y-m-d')) }}" required>
            </div>
            <div class="form-group">
                <label for="ends_on">Until (empty = one day)</label>
                <input type="date" id="ends_on" name="ends_on" value="{{ old('ends_on', $editing?->ends_on->format('Y-m-d')) }}">
            </div>
        </div>
        <div class="form-group">
            <label for="prices">Prices, one per line as time = price (empty = see Courtsite)</label>
            <textarea id="prices" name="prices" rows="4" placeholder="8am – 6pm = RM 50">{{ old('prices', $editing?->prices) }}</textarea>
        </div>
        <div class="form-actions">
            <button class="btn btn-primary" type="submit">{{ $editing ? 'Save changes' : 'Add special rate' }}</button>
            @if ($editing) <a class="btn btn-ghost" href="{{ route('admin.rates') }}">Cancel</a> @endif
        </div>
    </form>

    <div class="card">
        <h2><span>Special rates</span><span class="panel-hint">Leaves the website after its last date</span></h2>
        @forelse ($specialRates as $special)
            <div class="item-list-row">
                <div class="item-list-details">
                    <h4>{{ $special->title }}</h4>
                    <p class="schedule">{{ $special->flag }}, {{ $special->dateLabel() }}</p>
                    <p style="white-space: pre-line;">{{ $special->prices }}</p>
                    <div class="row-actions">
                        <span class="badge {{ $special->isOn() ? 'badge-success' : 'badge-warning' }}">{{ $special->isOn() ? 'On now' : ($special->hasEnded() ? 'Ended' : 'Coming') }}</span>
                        <a class="btn btn-ghost btn-sm" href="{{ route('admin.rates', ['edit' => $special->id]) }}">Edit</a>
                        <form action="{{ route('admin.special-rates.destroy', $special->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-ghost btn-sm btn-danger" type="submit" onclick="return confirm('Remove this special rate?')">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="empty-block"><strong>No special rates yet</strong>Add one for a holiday or a promotion.</div>
        @endforelse
    </div>
</div>

<form class="card" action="{{ route('admin.rates.update') }}" method="POST" style="margin-top: 24px;">
    @csrf
    @method('PUT')
    <h2><span>Everyday rates</span><span class="panel-hint">Time = price on each line. Empty = see Courtsite</span></h2>
    <div class="form-group">
        <label for="promo_until">Show the promo prices until</label>
        <input type="date" id="promo_until" name="promo_until" value="{{ old('promo_until', $rates['promo_until']) }}" required style="width: auto;">
        <p class="muted">After this date the website switches to the normal prices by itself.</p>
    </div>
    @foreach (['promo' => 'Promo prices', 'normal' => 'Normal prices'] as $key => $heading)
        <h3 style="margin: 12px 0;">{{ $heading }}</h3>
        <div class="form-grid" style="margin-top: 0;">
            @foreach ($rates[$key] as $days => $slots)
                <div class="form-group">
                    <label for="{{ $key.$loop->index }}">{{ $days }}</label>
                    <textarea id="{{ $key.$loop->index }}" name="{{ $key }}[{{ $days }}]" rows="5">{{ old("$key.$days", \App\CourtRates::format($slots)) }}</textarea>
                </div>
            @endforeach
        </div>
    @endforeach
    <button class="btn btn-primary" type="submit">Save everyday rates</button>
</form>
@endsection
