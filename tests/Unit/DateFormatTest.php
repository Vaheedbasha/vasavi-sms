<?php

namespace Tests\Unit;

use App\Support\DateFormat;
use Carbon\Carbon;
use Tests\TestCase;

class DateFormatTest extends TestCase
{
    public function test_it_formats_dates_as_dd_mmm_yyyy(): void
    {
        $this->assertSame('04-Dec-2026', DateFormat::format(Carbon::parse('2026-12-04 06:00:00')));
    }

    public function test_it_converts_to_the_application_timezone(): void
    {
        // 20:00 UTC on 31 December is 01:30 IST on 1 January.
        $newYearUtc = Carbon::parse('2026-12-31 20:00:00', 'UTC');

        $this->assertSame('01-Jan-2027', DateFormat::format($newYearUtc));
    }

    public function test_it_returns_null_for_empty_values(): void
    {
        $this->assertNull(DateFormat::format(null));
        $this->assertNull(DateFormat::format(''));
    }

    public function test_unsupported_token_falls_back_to_the_approved_format(): void
    {
        $this->assertSame('04-Dec-2026', DateFormat::format('2026-12-04 06:00:00', 'nonsense'));
    }
}
