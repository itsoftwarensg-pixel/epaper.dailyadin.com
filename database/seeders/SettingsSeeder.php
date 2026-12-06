<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            ['key' => 'site_name', 'value' => 'ePaper', 'type' => 'basic_settings'],
            ['key' => 'site_description', 'value' => '', 'type' => 'basic_settings'],
            ['key' => 'logo', 'value' => '', 'type' => 'basic_settings'],
            ['key' => 'watermark', 'value' => '', 'type' => 'basic_settings'],
            ['key' => 'favicon', 'value' => '', 'type' => 'basic_settings'],
            ['key' => 'meta_title', 'value' => 'ePaper', 'type' => 'social_settings'],
            ['key' => 'meta_description', 'value' => '', 'type' => 'social_settings'],
            ['key' => 'meta_keywords', 'value' => '', 'type' => 'social_settings'],
            ['key' => 'og_image', 'value' => '', 'type' => 'social_settings'],
            ['key' => 'ga4_id', 'value' => '', 'type' => 'service_settings'],
            ['key' => 'facebook_link', 'value' => '', 'type' => 'social_settings'],
            ['key' => 'twitter_link', 'value' => '', 'type' => 'social_settings'],
            ['key' => 'youtube_link', 'value' => '', 'type' => 'social_settings'],
            ['key' => 'instagram_link', 'value' => '', 'type' => 'social_settings'],
            ['key' => 'rss_link', 'value' => '', 'type' => 'social_settings'],
        ];

        foreach ($settings as $setting) {
            Setting::firstOrCreate(['key' => $setting['key']], $setting);
        }
    }
}
