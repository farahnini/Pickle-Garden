@extends('admin.layout')

@section('title', 'Admin Dashboard — Pickle Garden')

@section('content')
<div class="admin-page-header">
    <div>
        <span style="font-size: 0.82rem; color: var(--ink-soft); font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em;">Overview</span>
        <h1>Dashboard</h1>
        <p class="page-sub">Members, events and promotions at a glance.</p>
    </div>
    <div style="display: flex; gap: 12px; align-items: center;">
        <a href="{{ route('admin.members') }}" class="btn btn-primary">Members</a>
        <a href="{{ route('admin.events') }}" class="btn btn-clay">+ New event</a>
    </div>
</div>

@if ($pendingMembers)
    <a href="{{ route('admin.members', ['status' => 'pending']) }}" class="msg success" style="display: block;">
        {{ $pendingMembers }} {{ \Illuminate\Support\Str::plural('registration', $pendingMembers) }} waiting for your approval. Review now →
    </a>
@endif

<!-- Key Metrics Cards -->
<div class="stats">
    <a href="{{ route('admin.members') }}" class="stat" style="text-decoration: none; color: inherit;">
        <div class="stat-content">
            <span class="label">Members</span>
            <div class="value">{{ $stats['members'] }}</div>
        </div>
        <div class="stat-icon">
            <svg viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
        </div>
    </a>

    <a href="{{ route('admin.events') }}" class="stat" style="text-decoration: none; color: inherit;">
        <div class="stat-content">
            <span class="label">Published events</span>
            <div class="value">{{ $stats['events'] }}</div>
        </div>
        <div class="stat-icon">
            <svg viewBox="0 0 24 24"><path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V9h14v11zM7 11h5v5H7z"/></svg>
        </div>
    </a>

    <a href="{{ route('admin.promotions') }}" class="stat" style="text-decoration: none; color: inherit;">
        <div class="stat-content">
            <span class="label">Active promotions</span>
            <div class="value">{{ $stats['promotions'] }}</div>
        </div>
        <div class="stat-icon">
            <svg viewBox="0 0 24 24"><path d="M21.41 11.58l-9-9C12.05 2.22 11.55 2 11 2H4c-1.1 0-2 .9-2 2v7c0 .55.22 1.05.59 1.42l9 9c.36.36.86.58 1.41.58.55 0 1.05-.22 1.41-.59l7-7c.37-.36.59-.86.59-1.41 0-.55-.23-1.06-.59-1.42zM5.5 7C4.67 7 4 6.33 4 5.5S4.67 4 5.5 4 7 4.67 7 5.5 6.33 7 5.5 7z"/></svg>
        </div>
    </a>

    <a href="{{ route('admin.gallery') }}" class="stat" style="text-decoration: none; color: inherit;">
        <div class="stat-content">
            <span class="label">Gallery photos</span>
            <div class="value">{{ $stats['gallery'] }}</div>
        </div>
        <div class="stat-icon">
            <svg viewBox="0 0 24 24"><path d="M22 16V4c0-1.1-.9-2-2-2H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2zm-11-4l2.03 2.71L16 11l4 5H4l7-9z"/></svg>
        </div>
    </a>
</div>

<div class="grid">
    <!-- Recent Members -->
    <div class="card">
        <h2>
            <span>Recent Members</span>
            <a href="{{ route('admin.members') }}" style="font-size: 0.88rem; font-weight: 500; color: var(--terracotta); text-decoration: none;">View All ({{ $stats['members'] }}) →</a>
        </h2>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Tier</th>
                        <th>Joined</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentMembers as $member)
                        <tr>
                            <td>
                                <div style="font-weight: 600;">{{ $member->name }}</div>
                                <div style="font-size: 0.8rem; color: var(--ink-soft);">{{ $member->email }}</div>
                            </td>
                            <td>
                                <span class="badge {{ ($member->tier?->slug ?? '') === 'vip-patron' ? 'badge-vip' : 'badge-success' }}">
                                    {{ $member->tier?->name ?? 'Standard' }}
                                </span>
                            </td>
                            <td style="font-size: 0.82rem; color: var(--ink-soft);">{{ $member->created_at?->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" style="text-align: center; color: var(--ink-soft);">No members yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Upcoming Events & Socials -->
    <div class="card">
        <h2>
            <span>Upcoming Events</span>
            <a href="{{ route('admin.events') }}" style="font-size: 0.88rem; font-weight: 500; color: var(--terracotta); text-decoration: none;">Manage Events →</a>
        </h2>
        <div>
            @forelse ($upcomingEvents as $event)
                <div style="display: flex; gap: 16px; align-items: center; padding: 14px 0; border-bottom: 1px solid var(--border-light);">
                    <div style="width: 50px; height: 50px; border-radius: 8px; background: rgba(196, 154, 69, 0.1); display: flex; flex-direction: column; align-items: center; justify-content: center; font-weight: 700; color: var(--terracotta); flex-shrink: 0;">
                        <span style="font-size: 0.75rem; text-transform: uppercase;">{{ $event->nextDate()?->format('M') ?? '—' }}</span>
                        <span style="font-size: 1.15rem; line-height: 1;">{{ $event->nextDate()?->format('d') ?? '—' }}</span>
                    </div>
                    <div style="flex: 1;">
                        <div style="font-weight: 600; font-size: 0.98rem; color: var(--ink);">{{ $event->title }}</div>
                        <div style="font-size: 0.82rem; color: var(--ink-soft);">{{ $event->scheduleLabel() }}</div>
                    </div>
                    <span class="badge badge-success">Published</span>
                </div>
            @empty
                <p style="color: var(--ink-soft); padding: 24px 0; text-align: center;">No upcoming events scheduled.</p>
            @endforelse
        </div>
    </div>
</div>

<!-- Quick Navigation Banner -->
<div class="card" style="background: linear-gradient(135deg, #0e160d 0%, #1a2718 100%); color: #ffffff;">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
        <div>
            <h3 style="font-family: var(--font-display); font-size: 1.4rem; color: #ffffff; margin-bottom: 6px;">Need to adjust court or café hours?</h3>
            <p style="font-size: 0.92rem; color: rgba(255, 255, 255, 0.7);">Change court and café opening times for any day of the week.</p>
        </div>
        <a href="{{ route('admin.hours') }}" class="btn btn-clay">Edit opening hours</a>
    </div>
</div>
@endsection
