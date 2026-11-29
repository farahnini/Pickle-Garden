<?php

namespace Tests\Feature;

use App\Models\OperatingHour;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class OpenNowTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, array{string, array<int, string>}> */
    public static function moments(): array
    {
        return [
            'open during the day' => ['2026-11-29 12:30', ['Open now', 'Courts until 1am']],
            'still open after midnight' => ['2026-12-01 00:30', ['Open now', 'Courts until 1am']],
            'before opening' => ['2026-11-30 03:00', ['Closed now', 'Opens 8am today']],
        ];
    }

    /** @param array<int, string> $expected */
    #[DataProvider('moments')]
    public function test_home_page_shows_the_state_for_the_current_time(string $moment, array $expected): void
    {
        foreach (['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $day) {
            OperatingHour::create(['day_of_week' => $day, 'open_time' => '08:00:00', 'close_time' => '01:00:00', 'is_closed' => false]);
        }
        $this->travelTo(Carbon::parse($moment, 'Asia/Kuala_Lumpur'));

        $this->get('/')->assertOk()->assertSeeInOrder($expected);
    }
}
