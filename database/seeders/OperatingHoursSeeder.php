<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\HoursException;
use App\Models\Location;
use App\Models\OperatingHour;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class OperatingHoursSeeder extends Seeder
{
    public function run(): void
    {
        $pjLocation = Location::where('slug', 'petaling-jaya')->first();
        $courtsFacility = Facility::where('location_id', $pjLocation?->id)->where('type', 'courts')->first();
        $cafeFacility = Facility::where('location_id', $pjLocation?->id)->where('type', 'cafe')->first();

        // 1. Courts Operating Hours (Daily 8:00 AM - 1:00 AM, Wednesday until 2:00 AM)
        $courtSchedule = [
            ['day_of_week' => 'Monday', 'open_time' => '08:00:00', 'close_time' => '01:00:00', 'is_closed' => false, 'notes' => 'Regular session'],
            ['day_of_week' => 'Tuesday', 'open_time' => '08:00:00', 'close_time' => '01:00:00', 'is_closed' => false, 'notes' => 'Regular session'],
            ['day_of_week' => 'Wednesday', 'open_time' => '08:00:00', 'close_time' => '02:00:00', 'is_closed' => false, 'notes' => 'Midnight Rally Session'],
            ['day_of_week' => 'Thursday', 'open_time' => '08:00:00', 'close_time' => '01:00:00', 'is_closed' => false, 'notes' => 'Regular session'],
            ['day_of_week' => 'Friday', 'open_time' => '08:00:00', 'close_time' => '01:00:00', 'is_closed' => false, 'notes' => 'Social Mixer Night'],
            ['day_of_week' => 'Saturday', 'open_time' => '08:00:00', 'close_time' => '01:00:00', 'is_closed' => false, 'notes' => 'Weekend Morning Clinics & Open Play'],
            ['day_of_week' => 'Sunday', 'open_time' => '08:00:00', 'close_time' => '01:00:00', 'is_closed' => false, 'notes' => 'Family Day & Social Rally'],
        ];

        foreach ($courtSchedule as $slot) {
            OperatingHour::updateOrCreate(
                [
                    'location_id' => $pjLocation?->id,
                    'facility_id' => $courtsFacility?->id,
                    'day_of_week' => $slot['day_of_week'],
                ],
                [
                    'open_time' => $slot['open_time'],
                    'close_time' => $slot['close_time'],
                    'is_closed' => $slot['is_closed'],
                    'notes' => $slot['notes'],
                ]
            );
        }

        // 2. Cafe Operating Hours (Daily 8:00 AM - 11:00 PM)
        if ($cafeFacility) {
            $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
            foreach ($days as $day) {
                OperatingHour::updateOrCreate(
                    [
                        'location_id' => $pjLocation?->id,
                        'facility_id' => $cafeFacility->id,
                        'day_of_week' => $day,
                    ],
                    [
                        'open_time' => '08:00:00',
                        'close_time' => '23:00:00',
                        'is_closed' => false,
                        'notes' => 'Kitchen closes at 10:30 PM',
                    ]
                );
            }
        }

    }
}
