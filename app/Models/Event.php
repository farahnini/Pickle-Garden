<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Event extends Model
{
    use HasFactory, HasImageUrl;

    protected $fillable = [
        'location_id',
        'title',
        'slug',
        'description',
        'image',
        'gallery_images',
        'event_date',
        'start_time',
        'end_time',
        'location',
        'is_recurring',
        'recurrence_rule',
        'recurrence_days',
        'audience',
        'age_range',
        'skill_level',
        'coach',
        'venue_court',
        'fee',
        'member_fee',
        'capacity',
        'registration_type',
        'registration_link',
        'status',
        'active',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'datetime',
            'start_time' => 'datetime',
            'end_time' => 'datetime',
            'is_recurring' => 'boolean',
            'recurrence_rule' => 'array',
            'recurrence_days' => 'array',
            'gallery_images' => 'array',
            'fee' => 'decimal:2',
            'member_fee' => 'decimal:2',
            'capacity' => 'integer',
            'active' => 'boolean',
        ];
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'location_id');
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(EventSession::class);
    }

    public function prices(): HasMany
    {
        return $this->hasMany(EventPrice::class);
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(EventRegistration::class);
    }

    public function album(): HasOne
    {
        return $this->hasOne(GalleryAlbum::class);
    }

    /**
     * Events that should still be shown: weekly events that have not ended,
     * and one-off events dated today or later.
     */
    public function scopeUpcoming(Builder $query): Builder
    {
        $today = Carbon::today()->toDateString();

        return $query->where(function (Builder $q) use ($today) {
            $q->where(function (Builder $weekly) use ($today) {
                $weekly->where('is_recurring', true)
                    ->where(function (Builder $until) use ($today) {
                        $until->whereNull('recurrence_rule->until')
                            ->orWhere('recurrence_rule->until', '>=', $today);
                    });
            })->orWhere(function (Builder $once) use ($today) {
                $once->where('is_recurring', false)->whereDate('event_date', '>=', $today);
            });
        });
    }

    /** How the event repeats: once, weekly, monthly or custom (a list of dates). */
    public function frequency(): string
    {
        return $this->is_recurring ? ($this->recurrence_rule['freq'] ?? 'weekly') : 'once';
    }

    /**
     * The next date this event happens: the event date for one-off events,
     * otherwise the next date from today that the repeat pattern lands on.
     */
    public function nextDate(): ?Carbon
    {
        if (! $this->is_recurring) {
            return $this->event_date?->copy()->startOfDay();
        }

        if ($this->frequency() === 'custom') {
            $today = Carbon::today()->toDateString();
            $next = collect($this->recurrence_rule['dates'] ?? [])->sort()->first(fn ($date) => $date >= $today);

            return $next ? Carbon::parse($next) : null;
        }

        if ($this->frequency() === 'monthly') {
            if (! $this->event_date) {
                return null;
            }

            // Same day each month; a short month uses its last day.
            $start = $this->event_date->copy()->startOfDay();
            $until = isset($this->recurrence_rule['until']) ? Carbon::parse($this->recurrence_rule['until']) : null;
            $date = $start->copy();
            for ($i = 1; $date->isBefore(Carbon::today()); $i++) {
                $date = $start->copy()->addMonthsNoOverflow($i);
            }

            return ($until && $date->isAfter($until)) ? null : $date;
        }

        $days = $this->recurrence_days ?? [];
        if (! $days) {
            return null;
        }

        $from = Carbon::today();
        if ($this->event_date && $this->event_date->isAfter($from)) {
            $from = $this->event_date->copy()->startOfDay();
        }
        $until = isset($this->recurrence_rule['until']) ? Carbon::parse($this->recurrence_rule['until']) : null;

        for ($i = 0; $i < 7; $i++) {
            $date = $from->copy()->addDays($i);
            if (in_array($date->format('l'), $days, true)) {
                return ($until && $date->isAfter($until)) ? null : $date;
            }
        }

        return null;
    }

    /** "Every Saturday · 10am – 11.30am" or "6 Nov 2026 · 9am – 6pm". */
    public function scheduleLabel(): string
    {
        $short = fn ($t) => $t ? ($t->minute ? $t->format('g.ia') : $t->format('ga')) : null;
        $time = $short($this->start_time) . ($this->end_time ? ' – ' . $short($this->end_time) : '');

        return trim($this->whenLabel() . ($time ? ' · ' . $time : ''));
    }

    /** The date part alone: "Every Saturday", "Monthly on the 5th" or "6 Nov, 20 Nov 2026". */
    public function whenLabel(): string
    {
        $date = $this->event_date?->format('j M Y') ?? 'Date to be confirmed';
        $custom = collect($this->recurrence_rule['dates'] ?? [])->map(fn ($d) => Carbon::parse($d)->format('j M Y'));

        return match ($this->frequency()) {
            'weekly' => 'Every ' . implode(', ', $this->recurrence_days ?? []),
            'monthly' => $this->event_date ? 'Monthly on the ' . $this->event_date->format('jS') : $date,
            'custom' => $custom->implode(', '),
            default => $date,
        };
    }
}
