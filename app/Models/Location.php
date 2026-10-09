<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'address',
        'city',
        'state',
        'postal_code',
        'latitude',
        'longitude',
        'phone',
        'whatsapp_number',
        'whatsapp_default_message',
        'booking_url',
        'booking_button_label',
        'booking_enabled',
        'google_maps_url',
        'court_count',
        'amenities',
        'status',
        'is_primary',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'court_count' => 'integer',
            'booking_enabled' => 'boolean',
            'is_primary' => 'boolean',
            'amenities' => 'array',
        ];
    }

    public function facilities(): HasMany
    {
        return $this->hasMany(Facility::class);
    }

    public function operatingHours(): HasMany
    {
        return $this->hasMany(OperatingHour::class);
    }

    public function hoursExceptions(): HasMany
    {
        return $this->hasMany(HoursException::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    public function promotions(): HasMany
    {
        return $this->hasMany(Promotion::class);
    }

    public function galleryAlbums(): HasMany
    {
        return $this->hasMany(GalleryAlbum::class);
    }

    public function members(): HasMany
    {
        return $this->hasMany(Member::class);
    }

    public function socialLinks(): HasMany
    {
        return $this->hasMany(SocialLink::class);
    }

    public function bookingClicks(): HasMany
    {
        return $this->hasMany(BookingClick::class);
    }
}
