<?php

namespace Database\Seeders;

use App\Models\Location;
use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class MenuItemSeeder extends Seeder
{
    /**
     * Café menu for Pickle Garden PJ.
     *
     * No official menu was found online, so this list is empty on purpose.
     * Fill it from the venue's real menu, one entry per item, for example:
     *
     *     ['category' => 'Coffee', 'name' => 'Latte', 'description' => 'Double shot with steamed milk', 'price' => null],
     *
     * Leave 'price' as null to hide it on the website. Re-run with:
     *     php artisan db:seed --class=MenuItemSeeder
     */
    private array $items = [
    ];

    public function run(): void
    {
        $pjLocation = Location::where('slug', 'petaling-jaya')->first();

        foreach ($this->items as $order => $item) {
            MenuItem::updateOrCreate(
                ['location_id' => $pjLocation?->id, 'category' => $item['category'], 'name' => $item['name']],
                [
                    'description' => $item['description'] ?? null,
                    'price' => $item['price'] ?? null,
                    'image' => $item['image'] ?? null,
                    'is_available' => $item['is_available'] ?? true,
                    'display_order' => $order,
                ]
            );
        }
    }
}
