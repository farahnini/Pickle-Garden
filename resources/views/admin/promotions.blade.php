@extends('admin.layout')

@section('title', 'Promotions & Offers — Pickle Garden Admin')

@section('content')
<div class="admin-page-header">
    <div>
        <span style="font-size: 0.82rem; color: var(--ink-soft); font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em;">Marketing &amp; Perks</span>
        <h1>Promotions &amp; Special Offers</h1>
        <p class="page-sub">Manage promotional banners, court deals, and café specials.</p>
    </div>
</div>

<div class="grid" style="grid-template-columns: 1fr 1.25fr; gap: 32px;">
    <!-- Add Promotion Form -->
    <div class="card">
        <h2>{{ $editing ? 'Edit Promotion' : 'Create New Promotion' }}</h2>
        @if ($errors->any())
            <div class="msg error">{{ $errors->first() }}</div>
        @endif
        <form action="{{ $editing ? route('admin.promotions.update', $editing->id) : route('admin.promotions.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if ($editing) @method('PUT') @endif
            <div class="form-group">
                <label>Promotion Title *</label>
                <input type="text" name="title" value="{{ old('title', $editing?->title) }}" placeholder="e.g. Early Bird Morning Tariff (RM 50/hr)" required>
            </div>

            <div class="form-group">
                <label>Offer Details &amp; Terms</label>
                <textarea name="description" placeholder="Specify eligible hours, terms, or how members redeem this offer..." rows="3">{{ old('description', $editing?->description) }}</textarea>
            </div>

            <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 0;">
                <div class="form-group">
                    <label>Valid From</label>
                    <input type="date" name="start_date" value="{{ old('start_date', $editing?->start_date?->format('Y-m-d')) }}">
                </div>
                <div class="form-group">
                    <label>Valid Until</label>
                    <input type="date" name="end_date" value="{{ old('end_date', $editing?->end_date?->format('Y-m-d')) }}">
                </div>
            </div>

            <div class="form-group">
                <label>Promo Graphic / Banner</label>
                <input type="file" name="image" accept="image/*">
                <small style="color: var(--ink-soft); font-size: 0.8rem; display: block; margin-top: 4px;">Recommended: Clean horizontal photo or graphic banner up to 2MB.</small>
            </div>

            <button class="btn btn-clay" type="submit" style="width: 100%; margin-top: 8px;">
                {{ $editing ? 'Save Changes' : 'Add Promotion →' }}
            </button>
            @if ($editing)
                <a class="btn btn-ghost" href="{{ route('admin.promotions') }}" style="width: 100%; margin-top: 8px;">Cancel</a>
            @endif
        </form>
    </div>

    <!-- Active Promotions List -->
    <div class="card">
        <h2>
            <span>Active &amp; Scheduled Offers</span>
            <span style="font-size: 0.85rem; font-weight: normal; color: var(--ink-soft);">{{ $promotions->count() }} Offers Total</span>
        </h2>
        
        <div>
            @forelse ($promotions as $promotion)
                <div class="item-list-row">
                    @if ($promotion->image)
                        <img src="{{ $promotion->image_url }}" alt="{{ $promotion->title }}">
                    @else
                        <div style="width: 90px; height: 90px; border-radius: 8px; background: rgba(14, 22, 13, 0.05); display: flex; align-items: center; justify-content: center; color: var(--ink-soft); font-size: 0.75rem; flex-shrink: 0; text-align: center; padding: 6px;">
                            No Banner
                        </div>
                    @endif

                    <div class="item-list-details">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 12px;">
                            <h4>{{ $promotion->title }}</h4>
                            <span class="badge badge-success">Active</span>
                        </div>

                        <p>{{ $promotion->description }}</p>

                        <div style="display: flex; justify-content: space-between; align-items: center; font-size: 0.82rem; color: var(--ink-soft); border-top: 1px solid rgba(14,22,13,0.06); padding-top: 10px; margin-top: 8px;">
                            <div>
                                <span>Period: </span>
                                <strong>{{ $promotion->start_date?->format('d M Y') ?? 'Ongoing' }} — {{ $promotion->end_date?->format('d M Y') ?? 'Ongoing' }}</strong>
                            </div>

                            <a class="btn btn-ghost" href="{{ route('admin.promotions', ['edit' => $promotion->id]) }}" style="padding: 4px 12px; font-size: 0.8rem; margin-left: auto;">Edit</a>
                            <form action="{{ route('admin.promotions.destroy', $promotion->id) }}" method="POST" style="margin: 0;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-ghost" type="submit" onclick="return confirm('Are you sure you want to remove this promotion?')" style="padding: 4px 12px; font-size: 0.8rem; color: #c62828;">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div style="text-align: center; padding: 48px 0; color: var(--ink-soft);">
                    <p style="font-size: 1.05rem; font-weight: 500;">No promotions created yet.</p>
                    <p style="font-size: 0.85rem; margin-top: 4px;">Use the form on the left to add a promotion or member discount.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
