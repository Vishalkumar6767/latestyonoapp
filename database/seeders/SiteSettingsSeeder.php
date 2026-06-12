<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'telegram_channel_url' => 'https://t.me/latestyonoapp',
            'telegram_group_url'   => 'https://t.me/latestyonoappchat',
            'whatsapp_url'         => 'https://wa.me/910000000000',
            'support_email'        => 'support@latestyonoapp.com',
            'notification_text'    => '🎉 New apps added daily! Join our Telegram for instant updates.',
            'notification_enabled' => '1',
            'app_version'          => '1.0.0',
            'maintenance_mode'     => '0',
        ];

        foreach ($defaults as $key => $value) {
            SiteSetting::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
