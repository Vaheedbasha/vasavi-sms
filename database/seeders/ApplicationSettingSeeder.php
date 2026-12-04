<?php

namespace Database\Seeders;

use App\Services\SettingsService;
use Illuminate\Database\Seeder;

class ApplicationSettingSeeder extends Seeder
{
    public function run(SettingsService $settings): void
    {
        foreach (SettingsService::DEFAULTS as $key => $value) {
            $settings->set($key, $value);
        }
    }
}
