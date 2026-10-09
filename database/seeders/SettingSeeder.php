<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'site_name', 'value' => 'Pickle Garden', 'group' => 'general'],
            ['key' => 'tagline', 'value' => 'Courts, coffee, and people worth knowing.', 'group' => 'general'],
            ['key' => 'announcement_banner_enabled', 'value' => 'true', 'group' => 'announcement'],
            ['key' => 'announcement_banner_text', 'value' => 'Welcome to Pickle Garden PJ! Open daily 8:00 AM – 1:00 AM (Wednesdays till 2:00 AM). Reserve your courts on Courtsite.', 'group' => 'announcement'],
            ['key' => 'contact_email', 'value' => 'hello@picklegarden.my', 'group' => 'contact'],
            ['key' => 'contact_phone', 'value' => '+60 12-802 7222', 'group' => 'contact'],
            ['key' => 'default_currency', 'value' => 'MYR', 'group' => 'general'],
            ['key' => 'courtsite_url', 'value' => 'https://www.courtsite.my/centre/Pickle%20Garden/cmnvc2i570jub07fe2io2ibb1', 'group' => 'booking'],
            ['key' => 'instagram_handle', 'value' => '@picklegarden_', 'group' => 'social'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
