<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'location_id',
        'member_no',
        'name',
        'email',
        'phone',
        'ic_number',
        'date_of_birth',
        'gender',
        'skill_level',
        'emergency_contact_name',
        'emergency_contact_phone',
        'preferred_times',
        'tier_id',
        'join_date',
        'expiry_date',
        'status',
        'notes',
        'consent_waiver',
        'consent_pdpa',
        'qr_code_token',
    ];

    protected function casts(): array
    {
        return [
            'preferred_times' => 'array',
            'tier_id' => 'integer',
            'join_date' => 'date',
            'expiry_date' => 'date',
            'date_of_birth' => 'date',
            'consent_waiver' => 'boolean',
            'consent_pdpa' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function tier(): BelongsTo
    {
        return $this->belongsTo(MembershipTier::class, 'tier_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(EventRegistration::class);
    }
}
