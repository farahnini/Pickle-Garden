<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GalleryItem extends Model
{
    use HasFactory, HasImageUrl;

    protected $fillable = [
        'album_id',
        'location_id',
        'category',
        'image',
        'video_url',
        'caption',
        'alt_text',
        'is_featured_home',
        'is_featured_cafe',
        'is_private',
        'display_order',
    ];

    protected function casts(): array
    {
        return [
            'is_featured_home' => 'boolean',
            'is_featured_cafe' => 'boolean',
            'is_private' => 'boolean',
            'display_order' => 'integer',
        ];
    }

    public function album(): BelongsTo
    {
        return $this->belongsTo(GalleryAlbum::class, 'album_id');
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'location_id');
    }
}
