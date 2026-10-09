<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventPrice extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'label',
        'amount',
        'applies_to',
        'sessions_count',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'sessions_count' => 'integer',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}
