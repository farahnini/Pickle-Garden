@extends('admin.layout')

@section('title', 'Events — Pickle Garden Admin')

@section('content')
@php
    $weekdays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
    $type = old('schedule_type', 'once');
@endphp

<div class="admin-page-header">
    <div>
        <span>Programmes</span>
        <h1>Events</h1>
        <p class="page-sub">One-off events happen on a single date. Weekly events repeat on the days you pick until you end them.</p>
    </div>
</div>

<div class="grid" style="grid-template-columns: minmax(0, 0.9fr) minmax(0, 1.1fr);">
    <!-- New event -->
    <div class="card">
        <h2>New event</h2>

        @if ($errors->any())
            <div class="msg error">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data" id="event-form">
            @csrf
            <div class="form-group">
                <label for="title">Title *</label>
                <input type="text" id="title" name="title" value="{{ old('title') }}" placeholder="e.g. Beginner clinic" required>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="3" placeholder="What players can expect, what to bring">{{ old('description') }}</textarea>
            </div>

            <div class="form-group">
                <label>How often?</label>
                <div class="segmented">
                    <label><input type="radio" name="schedule_type" value="once" {{ $type === 'once' ? 'checked' : '' }}><span>One-off</span></label>
                    <label><input type="radio" name="schedule_type" value="weekly" {{ $type === 'weekly' ? 'checked' : '' }}><span>Weekly</span></label>
                </div>
            </div>

            <!-- One-off: a single date -->
            <div class="form-group" data-show="once">
                <label for="event_date">Date *</label>
                <input type="date" id="event_date" name="event_date" value="{{ old('event_date') }}">
            </div>

            <!-- Weekly: days plus an optional start and end date -->
            <div data-show="weekly">
                <div class="form-group">
                    <label>Repeats every *</label>
                    <div class="day-picker">
                        @foreach ($weekdays as $day)
                            <label>
                                <input type="checkbox" name="recurrence_days[]" value="{{ $day }}" {{ in_array($day, old('recurrence_days', [])) ? 'checked' : '' }}>
                                <span>{{ \Illuminate\Support\Str::substr($day, 0, 3) }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="starts_on">Starts on</label>
                        <input type="date" id="starts_on" name="starts_on" value="{{ old('starts_on') }}">
                    </div>
                    <div class="form-group">
                        <label for="ends_on">Ends on</label>
                        <input type="date" id="ends_on" name="ends_on" value="{{ old('ends_on') }}">
                    </div>
                </div>
                <p class="panel-hint" style="margin: -8px 0 18px;">Leave "Ends on" empty to keep it running until you hide it.</p>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="start_time">Starts at *</label>
                    <input type="time" id="start_time" name="start_time" value="{{ old('start_time') }}" required>
                </div>
                <div class="form-group">
                    <label for="end_time">Ends at</label>
                    <input type="time" id="end_time" name="end_time" value="{{ old('end_time') }}">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="location">Courts</label>
                    <input type="text" id="location" name="location" value="{{ old('location') }}" placeholder="e.g. Courts 1 & 2">
                </div>
                <div class="form-group">
                    <label for="audience">Who is it for?</label>
                    <select id="audience" name="audience">
                        @foreach (['all' => 'Everyone', 'beginners' => 'Beginners', 'kids' => 'Kids', 'adults' => 'Adults', 'ladies' => 'Ladies'] as $value => $label)
                            <option value="{{ $value }}" {{ old('audience', 'all') === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="image">Poster</label>
                <input type="file" id="image" name="image" accept="image/*">
                <p class="panel-hint" style="margin-top: 6px;">JPG, PNG or WebP, up to 2 MB.</p>
            </div>

            <button class="btn btn-clay" type="submit" style="width: 100%;">Publish event</button>
        </form>
    </div>

    <!-- Event list -->
    <div class="card">
        <h2>
            <span>All events</span>
            <span class="panel-hint">{{ $events->count() }} total</span>
        </h2>

        @forelse ($events as $event)
            @php $next = $event->nextDate(); @endphp
            <div class="item-list-row {{ $event->status !== 'published' ? 'is-hidden' : '' }}">
                @if ($event->image_url)
                    <img src="{{ $event->image_url }}" alt="{{ $event->title }}">
                @else
                    <div class="thumb-empty">No poster</div>
                @endif

                <div class="item-list-details">
                    <div class="row-head">
                        <h4>{{ $event->title }}</h4>
                        <span class="badge {{ $event->is_recurring ? 'badge-vip' : 'badge-success' }}">{{ $event->is_recurring ? 'Weekly' : 'One-off' }}</span>
                    </div>
                    <p class="schedule">{{ $event->scheduleLabel() }}</p>
                    <p class="meta">
                        {{ $event->location ?: 'Courts not set' }}
                        @if ($next) · Next: {{ $next->isToday() ? 'today' : $next->format('D, j M') }}
                        @elseif (! $event->is_recurring) · Past event
                        @endif
                    </p>

                    <div class="row-actions">
                        <form action="{{ route('admin.events.toggle', $event->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-ghost btn-sm" type="submit">{{ $event->status === 'published' ? 'Hide from website' : 'Show on website' }}</button>
                        </form>
                        <form action="{{ route('admin.events.destroy', $event->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-ghost btn-sm btn-danger" type="submit" onclick="return confirm('Delete this event? This cannot be undone.')">Delete</button>
                        </form>
                        @if ($event->status !== 'published')
                            <span class="badge badge-warning">Hidden</span>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="empty-block">
                <strong>No events yet.</strong>
                <span>Use the form to add a clinic, social or tournament.</span>
            </div>
        @endforelse
    </div>
</div>

<script>
    // Show the date field for one-off events, and the day picker for weekly events.
    (function () {
        var form = document.getElementById('event-form');
        function sync() {
            var type = form.querySelector('input[name="schedule_type"]:checked').value;
            form.querySelectorAll('[data-show]').forEach(function (el) {
                el.hidden = el.getAttribute('data-show') !== type;
            });
        }
        form.querySelectorAll('input[name="schedule_type"]').forEach(function (r) { r.addEventListener('change', sync); });
        sync();
    })();
</script>
@endsection
