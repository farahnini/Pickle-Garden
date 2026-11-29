<?php

namespace App\Models;

use App\CourtRates;
use Database\Factories\SpecialRateFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/** A price for certain dates only, flagged on the website. */
class SpecialRate extends Model
{
    /** @use HasFactory<SpecialRateFactory> */
    use HasFactory;

    protected $fillable = ['flag', 'title', 'starts_on', 'ends_on', 'prices'];

    protected function casts(): array
    {
        return [
            'starts_on' => 'date',
            'ends_on' => 'date',
        ];
    }

    /** Rates that are running or still to come, soonest first. */
    public function scopeUpcoming(Builder $query): void
    {
        $query->whereDate('ends_on', '>=', CourtRates::today()->toDateString())
            ->orderBy('starts_on')
            ->orderBy('id');
    }

    public function isOn(): bool
    {
        $today = CourtRates::today()->toDateString();

        return $this->starts_on->toDateString() <= $today && $this->ends_on->toDateString() >= $today;
    }

    public function hasEnded(): bool
    {
        return $this->ends_on->toDateString() < CourtRates::today()->toDateString();
    }

    public function dateLabel(): string
    {
        if ($this->starts_on->isSameDay($this->ends_on)) {
            return $this->starts_on->format('D, j M Y');
        }

        return $this->starts_on->format('j M').' – '.$this->ends_on->format('j M Y');
    }
}
