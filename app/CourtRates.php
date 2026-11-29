<?php

namespace App;

use App\Models\Setting;
use Carbon\Carbon;

/**
 * The court prices shown on the website. The admin's saved prices win over
 * the defaults in config/rates.php. Prices are typed one per line as "time = price".
 */
class CourtRates
{
    private const SETTING = 'court_rates';

    /** @return array{promo_until: string, promo: array<string, array<string, string>>, normal: array<string, array<string, string>>} */
    public static function all(): array
    {
        $saved = json_decode((string) Setting::get(self::SETTING), true);

        return is_array($saved) ? $saved : config('rates');
    }

    /** @param  array{promo_until: string, promo: array<string, array<string, string>>, normal: array<string, array<string, string>>}  $rates */
    public static function save(array $rates): void
    {
        Setting::set(self::SETTING, json_encode($rates, JSON_UNESCAPED_UNICODE), 'rates');
    }

    /** @return array<string, string> */
    public static function parse(?string $text): array
    {
        $rows = [];
        foreach (preg_split('/\R/', (string) $text) as $line) {
            [$time, $price] = array_map('trim', explode('=', $line, 2) + [1 => '']);
            if ($time !== '') {
                $rows[$time] = $price;
            }
        }

        return $rows;
    }

    /** @param  array<string, string>  $rows */
    public static function format(array $rows): string
    {
        return implode("\n", array_map(
            fn ($time, $price) => $price === '' ? $time : "$time = $price",
            array_keys($rows),
            $rows,
        ));
    }

    public static function today(): Carbon
    {
        return Carbon::now('Asia/Kuala_Lumpur')->startOfDay();
    }
}
