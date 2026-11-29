@extends('admin.layout')

@section('title', 'Members — Pickle Garden Admin')

@section('content')
<div class="admin-page-header">
    <div>
        <span>Club</span>
        <h1>Members</h1>
        <p class="page-sub">{{ $members->count() }} {{ \Illuminate\Support\Str::plural('member', $members->count()) }} registered. Search, filter or add a new member.</p>
    </div>
    <a href="{{ route('admin.members.export') }}" class="btn btn-ghost" style="margin-left: auto;">Export CSV</a>
    <button type="button" class="btn btn-clay" onclick="document.getElementById('add-member').toggleAttribute('open'); document.getElementById('add-member').scrollIntoView({ behavior: 'smooth', block: 'start' });">+ Add member</button>
</div>

<!-- Add member: opens automatically when the form comes back with errors -->
<details class="card panel" id="add-member" {{ $errors->any() ? 'open' : '' }}>
    <summary>
        <span>Register a new member</span>
        <span class="panel-hint">Name, contact and membership tier</span>
    </summary>

    @if ($errors->any())
        <div class="msg error" style="margin-top: 18px;">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('admin.members.store') }}" method="POST" class="form-grid">
        @csrf
        <div class="form-group">
            <label for="name">Full name *</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
        </div>
        <div class="form-group">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        </div>
        <div class="form-group">
            <label for="phone">Phone *</label>
            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" placeholder="+60 12-345 6789" required>
        </div>
        <div class="form-group">
            <label for="tier_id">Membership tier</label>
            <select id="tier_id" name="tier_id">
                <option value="">No tier yet</option>
                @foreach ($tiers as $tier)
                    <option value="{{ $tier->id }}" {{ old('tier_id') == $tier->id ? 'selected' : '' }}>{{ $tier->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="skill_level">Skill level *</label>
            <select id="skill_level" name="skill_level" required>
                @foreach (['beginner' => 'Beginner', 'intermediate' => 'Intermediate', 'advanced' => 'Advanced'] as $value => $label)
                    <option value="{{ $value }}" {{ old('skill_level', 'beginner') === $value ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="status">Status *</label>
            <select id="status" name="status" required>
                <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active (paid)</option>
                <option value="pending" {{ old('status') === 'pending' ? 'selected' : '' }}>Pending payment</option>
            </select>
        </div>
        <div class="form-group span-all">
            <label for="notes">Notes</label>
            <textarea id="notes" name="notes" rows="2" placeholder="Optional, e.g. paid by bank transfer">{{ old('notes') }}</textarea>
        </div>
        <label class="check span-all">
            <input type="checkbox" name="consent" value="1" {{ old('consent') ? 'checked' : '' }} required>
            The member has agreed to the club terms and the PDPA notice.
        </label>
        <div class="span-all form-actions">
            <button type="submit" class="btn btn-primary">Register member</button>
            <span class="panel-hint">A member number is created automatically. Membership runs for one year from today.</span>
        </div>
    </form>
</details>

<!-- Search & filter -->
<form action="{{ route('admin.members') }}" method="GET" class="filter-row">
    <div class="search-input">
        <input type="search" name="search" value="{{ request('search') }}" placeholder="Search by name, email, phone or member number">
    </div>
    <div class="filter-select">
        <select name="status" onchange="this.form.submit()" aria-label="Filter by status">
            <option value="">All statuses</option>
            @foreach (['pending' => 'Waiting for approval', 'active' => 'Active', 'expired' => 'Expired', 'suspended' => 'Suspended'] as $value => $label)
                <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="filter-select">
        <select name="tier_id" onchange="this.form.submit()">
            <option value="">All tiers</option>
            @foreach ($tiers as $tier)
                <option value="{{ $tier->id }}" {{ request('tier_id') == $tier->id ? 'selected' : '' }}>{{ $tier->name }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn btn-ghost">Search</button>
    @if (request()->hasAny(['search', 'status', 'tier_id']))
        <a href="{{ route('admin.members') }}" class="btn btn-ghost">Clear</a>
    @endif
</form>

<!-- Members table -->
<div class="card" style="padding: 0; overflow: hidden;">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Member</th>
                    <th>Member no.</th>
                    <th>Tier</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th>Joined</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($members as $member)
                    <tr>
                        <td>
                            <div class="person">
                                <span class="avatar">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($member->name, 0, 1)) }}</span>
                                <div>
                                    <div class="person-name">{{ $member->name }}</div>
                                    <div class="person-sub">{{ $member->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="mono">{{ $member->member_no ?? ('PG-' . str_pad($member->id, 4, '0', STR_PAD_LEFT)) }}</td>
                        <td>
                            @if ($member->tier)
                                <span class="badge {{ $member->tier->slug === 'founding-vip' ? 'badge-vip' : 'badge-success' }}">{{ $member->tier->name }}</span>
                            @else
                                <span class="muted">No tier</span>
                            @endif
                        </td>
                        <td class="nowrap">{{ $member->phone ?? '—' }}</td>
                        <td>
                            <!-- Changing the status saves straight away -->
                            <form action="{{ route('admin.members.status', $member->id) }}" method="POST" class="status-form">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="status-select status-{{ $member->status ?? 'active' }}" onchange="this.form.submit()" aria-label="Status for {{ $member->name }}">
                                    @foreach (['active' => 'Active', 'pending' => 'Pending payment', 'expired' => 'Expired', 'suspended' => 'Suspended'] as $value => $label)
                                        <option value="{{ $value }}" {{ ($member->status ?? 'active') === $value ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td class="nowrap muted">{{ ($member->join_date ?? $member->created_at)?->format('j M Y') ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">
                            <strong>No members found.</strong>
                            <span>Try a different search, or add a member above.</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
