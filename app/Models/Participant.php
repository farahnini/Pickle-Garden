<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Participant extends Model
{
    use HasFactory;

    protected $fillable = [
        'guardian_user_id',
        'child_name',
        'child_age',
        'emergency_contact_name',
        'emergency_contact_phone',
        'consent_waiver',
        'consent_pdpa',
        'medical_notes',
    ];

    protected function casts(): array
    {
        return [
            'child_age' => 'integer',
            'consent_waiver' => 'boolean',
            'consent_pdpa' => 'boolean',
        ];
    }

    public function guardian(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guardian_user_id');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(EventRegistration::class);
    }
}
