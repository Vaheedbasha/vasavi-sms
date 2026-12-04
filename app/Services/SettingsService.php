<?php

namespace App\Services;

use App\Models\ApplicationSetting;
use App\Models\User;

/**
 * Reads and writes key/value application settings.
 *
 * Defaults mirror the approved baseline: financial year starts in April (D-04),
 * dates display as dd-MMM-yyyy in Asia/Kolkata (U-16). Reorder recipients stay
 * empty until decision U-13 is answered.
 */
class SettingsService
{
    /** @var array<string, string> */
    public const DEFAULTS = [
        'financial_year_start_month' => '4',
        'date_format' => 'dd-MMM-yyyy',
        'timezone' => 'Asia/Kolkata',
        'reorder_recipients' => '',
    ];

    /** @var array<string, string>|null */
    private ?array $loaded = null;

    /**
     * @return array<string, string>
     */
    public function all(): array
    {
        if ($this->loaded !== null) {
            return $this->loaded;
        }

        $stored = ApplicationSetting::query()
            ->pluck('setting_value', 'setting_key')
            ->map(fn ($value) => (string) $value)
            ->all();

        return $this->loaded = array_merge(self::DEFAULTS, $stored);
    }

    public function get(string $key, ?string $default = null): ?string
    {
        return $this->all()[$key] ?? $default ?? self::DEFAULTS[$key] ?? null;
    }

    public function set(string $key, ?string $value, ?User $actor = null): ApplicationSetting
    {
        $setting = ApplicationSetting::query()->updateOrCreate(
            ['setting_key' => $key],
            ['setting_value' => $value, 'updated_by' => $actor?->id],
        );

        $this->loaded = null;

        return $setting;
    }

    public function financialYearStartMonth(): int
    {
        return (int) $this->get('financial_year_start_month', '4');
    }
}
