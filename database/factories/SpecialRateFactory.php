<?php

namespace Database\Factories;

use App\CourtRates;
use App\Models\SpecialRate;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<SpecialRate> */
class SpecialRateFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'flag' => 'Special rate',
            'title' => fake()->words(3, true),
            'starts_on' => CourtRates::today()->toDateString(),
            'ends_on' => CourtRates::today()->toDateString(),
            'prices' => '8am – 1am = RM 50',
        ];
    }
}
