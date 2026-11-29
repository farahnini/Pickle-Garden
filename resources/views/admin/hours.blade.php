@extends('admin.layout')

@section('title', 'Opening Hours — Pickle Garden Admin')

@section('content')
<div class="admin-page-header">
    <div>
        <span>Venue</span>
        <h1>Opening hours</h1>
        <p class="page-sub">These times show on the website. A closing time earlier than the opening time means the venue closes after midnight.</p>
    </div>
</div>

<form action="{{ route('admin.announcement.update') }}" method="POST" class="card">
    @csrf
    @method('PUT')
    <h2><span>Website notice</span><span class="panel-hint">For holidays, closures and news</span></h2>
    <div class="form-group">
        <label for="announcement">Message at the top of the website</label>
        <input type="text" id="announcement" name="announcement" maxlength="200" value="{{ old('announcement', $announcement) }}">
    </div>
    <label class="check"><input type="checkbox" name="enabled" value="1" @checked($announcementOn)> Show this notice on the website</label>
    <button class="btn btn-primary" type="submit">Save notice</button>
</form>

<form action="{{ route('admin.hours.update') }}" method="POST">
    @csrf
    @method('PUT')

    @php $index = 0; @endphp
    <div class="grid">
        @foreach ($facilities as $facility)
            <div class="card">
                <h2>
                    <span>{{ $facility->type === 'courts' ? 'Courts' : ($facility->type === 'cafe' ? 'Café' : $facility->name) }}</span>
                    <span class="panel-hint">{{ $facility->name }}</span>
                </h2>
                <table class="hours-table">
                    <thead>
                        <tr>
                            <th>Day</th>
                            <th>Opens</th>
                            <th>Closes</th>
                            <th>Closed</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($facility->operatingHours as $hour)
                            <tr>
                                <td class="day">
                                    <input type="hidden" name="hours[{{ $index }}][id]" value="{{ $hour->id }}">
                                    {{ \Illuminate\Support\Str::substr($hour->day_of_week, 0, 3) }}
                                </td>
                                <td><input type="time" name="hours[{{ $index }}][open_time]" value="{{ $hour->open_time ? \Carbon\Carbon::parse($hour->open_time)->format('H:i') : '' }}" aria-label="{{ $hour->day_of_week }} opening time"></td>
                                <td><input type="time" name="hours[{{ $index }}][close_time]" value="{{ $hour->close_time ? \Carbon\Carbon::parse($hour->close_time)->format('H:i') : '' }}" aria-label="{{ $hour->day_of_week }} closing time"></td>
                                <td class="closed-cell"><input type="checkbox" name="hours[{{ $index }}][is_closed]" value="1" {{ $hour->is_closed ? 'checked' : '' }} aria-label="Closed on {{ $hour->day_of_week }}"></td>
                            </tr>
                            @php $index++; @endphp
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endforeach
    </div>

    <div class="form-actions" style="margin-top: 24px;">
        <button class="btn btn-primary" type="submit">Save opening hours</button>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-ghost">Cancel</a>
    </div>
</form>
@endsection
