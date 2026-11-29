@extends('admin.layout')

@section('title', 'Gallery Media Studio — Pickle Garden Admin')

@section('content')
<div class="admin-page-header">
    <div>
        <span style="font-size: 0.82rem; color: var(--ink-soft); font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em;">Media &amp; Visuals</span>
        <h1>Venue Gallery Media Studio</h1>
        <p class="page-sub">Manage high-resolution photography displayed on the public landing page.</p>
    </div>
</div>

<!-- Upload Photo Card -->
<div class="card" style="max-width: 800px;">
    <h2>Upload New Gallery Photo</h2>
    <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid" style="grid-template-columns: 1.5fr 1fr; gap: 20px; margin-bottom: 0;">
            <div class="form-group">
                <label>Photo Caption / Title</label>
                <input type="text" name="caption" placeholder="e.g. Center Court Rally at Dusk">
            </div>
            <div class="form-group">
                <label>Display Order Priority</label>
                <input type="number" name="display_order" placeholder="0" value="0">
            </div>
        </div>

        <div class="form-group">
            <label>Select High-Resolution Photo *</label>
            <input type="file" name="image" accept="image/*" required>
            <small style="color: var(--ink-soft); font-size: 0.8rem; display: block; margin-top: 4px;">Supports JPG, PNG, and WebP up to 4MB.</small>
        </div>

        <button class="btn btn-clay" type="submit" style="padding: 12px 28px;">
            Upload Photo →
        </button>
    </form>
</div>

<!-- Photo Collection Grid -->
<div class="card">
    <h2>
        <span>Current Gallery Collection</span>
        <span style="font-size: 0.85rem; font-weight: normal; color: var(--ink-soft);">{{ $galleryItems->count() }} Photos Total</span>
    </h2>

    <div class="gallery-grid">
        @forelse ($galleryItems as $item)
            <div class="gallery-grid-card">
                <img src="{{ $item->image_url }}" alt="{{ $item->caption ?? 'Gallery Photo' }}">


                <div class="gallery-grid-body">
                    <div>
                        <div style="font-weight: 600; font-size: 0.95rem; color: var(--ink); margin-bottom: 4px;">
                            {{ $item->caption ?? 'Untitled Photo' }}
                        </div>
                        <div style="font-size: 0.78rem; color: var(--ink-soft);">
                            Order Priority: <strong>#{{ $item->display_order }}</strong>
                        </div>
                    </div>

                    <details>
                        <summary class="btn btn-ghost" style="padding: 4px 10px; font-size: 0.75rem; cursor: pointer;">Edit Photo</summary>
                        <form action="{{ route('admin.gallery.update', $item->id) }}" method="POST" enctype="multipart/form-data" style="margin: 10px 0 0;">
                            @csrf
                            @method('PUT')
                            <div class="form-group">
                                <label>Caption / Title</label>
                                <input type="text" name="caption" maxlength="255" value="{{ $item->caption }}">
                            </div>
                            <div class="form-group">
                                <label>Display Order Priority</label>
                                <input type="number" name="display_order" value="{{ $item->display_order }}">
                            </div>
                            <div class="form-group">
                                <label>Replace Photo (optional)</label>
                                <input type="file" name="image" accept="image/*" style="max-width: 100%;">
                            </div>
                            <button class="btn btn-clay" type="submit" style="padding: 6px 14px; font-size: 0.8rem;">Save Changes</button>
                        </form>
                    </details>

                    <div style="margin-top: 14px; padding-top: 10px; border-top: 1px solid var(--border-light); display: flex; justify-content: flex-end;">
                        <form action="{{ route('admin.gallery.destroy', $item->id) }}" method="POST" style="margin: 0;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-ghost" type="submit" onclick="return confirm('Delete this gallery photo?')" style="padding: 4px 10px; font-size: 0.75rem; color: #c62828;">
                                Delete Photo
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 48px 0; color: var(--ink-soft);">
                <p style="font-size: 1.05rem; font-weight: 500;">No photos in the gallery yet.</p>
                <p style="font-size: 0.85rem; margin-top: 4px;">Upload photos using the form above.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
