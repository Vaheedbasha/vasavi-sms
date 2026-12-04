<?php

namespace Tests\Feature;

use App\Models\ApplicationSetting;
use App\Services\SettingsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingsServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_documented_defaults_apply_when_nothing_is_stored(): void
    {
        $settings = app(SettingsService::class);

        $this->assertSame('4', $settings->get('financial_year_start_month'));
        $this->assertSame('dd-MMM-yyyy', $settings->get('date_format'));
        $this->assertSame('Asia/Kolkata', $settings->get('timezone'));
        $this->assertSame('', $settings->get('reorder_recipients'));
        $this->assertSame(4, $settings->financialYearStartMonth());
    }

    public function test_values_persist_and_override_defaults(): void
    {
        $settings = app(SettingsService::class);
        $settings->set('date_format', 'dd/mm/yyyy');

        $this->assertDatabaseHas('application_settings', [
            'setting_key' => 'date_format',
            'setting_value' => 'dd/mm/yyyy',
        ]);

        $this->assertSame('dd/mm/yyyy', app(SettingsService::class)->get('date_format'));
    }

    public function test_settings_are_seeded_with_the_approved_baseline(): void
    {
        $this->seed();

        $this->assertSame(4, ApplicationSetting::query()->count());
        $this->assertSame('4', ApplicationSetting::query()->where('setting_key', 'financial_year_start_month')->value('setting_value'));
    }
}
