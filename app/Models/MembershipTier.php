<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MembershipTier extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'price',
        'court_discount_percent',
        'duration_type',
        'benefits',
        'max_members',
        'is_active',
        'display_order',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'court_discount_percent' => 'integer',
            'benefits' => 'array',
            'max_members' => 'integer',
            'is_active' => 'boolean',
            'display_order' => 'integer',
        ];
    }

    public function members(): HasMany
    {
        return $this->hasMany(Member::class, 'tier_id');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(MembershipApplication::class, 'tier_id');
    }
}
