<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // General
            ['key' => 'site_name',    'value' => 'East Africa Mineral Consultancy', 'group' => 'general'],
            ['key' => 'site_tagline', 'value' => 'Your Trusted Mineral Partner',    'group' => 'general'],
            ['key' => 'site_email',   'value' => '',                                'group' => 'general'],

            // Contact
            ['key' => 'contact_email',   'value' => '', 'group' => 'contact'],
            ['key' => 'contact_phone',   'value' => '', 'group' => 'contact'],
            ['key' => 'whatsapp_number', 'value' => '', 'group' => 'contact'],
            ['key' => 'contact_address', 'value' => '', 'group' => 'contact'],

            // Social
            ['key' => 'facebook_url',  'value' => '', 'group' => 'social'],
            ['key' => 'twitter_url',   'value' => '', 'group' => 'social'],
            ['key' => 'linkedin_url',  'value' => '', 'group' => 'social'],
            ['key' => 'instagram_url', 'value' => '', 'group' => 'social'],
            ['key' => 'youtube_url',   'value' => '', 'group' => 'social'],

            // Hours
            ['key' => 'hours_weekdays', 'value' => 'Mon – Fri: 8:00 AM – 6:00 PM', 'group' => 'hours'],
            ['key' => 'hours_saturday', 'value' => 'Sat: 9:00 AM – 2:00 PM',       'group' => 'hours'],
            ['key' => 'hours_sunday',   'value' => 'Sun: Closed',                   'group' => 'hours'],
        ];

        foreach ($settings as $s) {
            Setting::updateOrCreate(['key' => $s['key']], ['value' => $s['value'], 'group' => $s['group']]);
        }
    }
}
