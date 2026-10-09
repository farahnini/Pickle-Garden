<?php

namespace App\Models\Concerns;

/**
 * Resolves the stored `image` value to a public URL.
 *
 * Seeded photos live in public/assets (some in assets/gallery/...), while
 * photos uploaded from the admin panel are saved to public/uploads.
 */
trait HasImageUrl
{
    public function getImageUrlAttribute(): ?string
    {
        $path = $this->image;

        if (! $path) {
            return null;
        }
        if (str_starts_with($path, 'http')) {
            return $path;
        }
        if (str_starts_with($path, 'assets/')) {
            return asset($path);
        }
        if (file_exists(public_path('assets/' . $path))) {
            return asset('assets/' . $path);
        }
        if (file_exists(public_path('assets/gallery/' . $path))) {
            return asset('assets/gallery/' . $path);
        }

        return asset('uploads/' . $path);
    }
}
