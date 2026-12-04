<?php

namespace App\Support;

use Carbon\Carbon;
use DateTimeInterface;

/**
 * Date display per decision U-16: dd-MMM-yyyy in the application timezone.
 *
 * The settings row stores the human token; this class maps it to a PHP pattern.
 */
final class DateFormat
{
    public const DEFAULT_TOKEN = 'dd-MMM-yyyy';

    /** @var array<string, string> */
    public const TOKENS = [
        'dd-MMM-yyyy' => 'd-M-Y',
        'dd/mm/yyyy' => 'd/m/Y',
        'yyyy-mm-dd' => 'Y-m-d',
    ];

    public static function format(DateTimeInterface|string|null $value, ?string $token = null): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        $pattern = self::TOKENS[$token ?? self::DEFAULT_TOKEN] ?? self::TOKENS[self::DEFAULT_TOKEN];

        return Carbon::parse($value)
            ->setTimezone(config('app.timezone'))
            ->format($pattern);
    }

    public static function isSupported(string $token): bool
    {
        return array_key_exists($token, self::TOKENS);
    }
}
