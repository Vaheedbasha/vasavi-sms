<?php

namespace App\Services;

use App\Enums\TransactionType;
use Carbon\CarbonInterface;

/**
 * Transaction numbering (decision U-10):
 * `{TYPE}/{FY}/{0001}`, sequence per transaction type, reset each financial year.
 *
 * Formatting is intentionally pure; allocating the next sequence is the
 * posting engine's job (Phase 3) and must be done under a lock.
 */
class DocumentNumberService
{
    public const SEQUENCE_WIDTH = 4;

    public const FINANCIAL_YEAR_START_MONTH = 4;

    public function format(TransactionType $type, int $sequence, CarbonInterface $date): string
    {
        return sprintf(
            '%s/%s/%s',
            $type->value,
            $this->financialYear($date),
            str_pad((string) $sequence, self::SEQUENCE_WIDTH, '0', STR_PAD_LEFT),
        );
    }

    /**
     * April 1 – March 31 label, e.g. 2026-04-01 .. 2027-03-31 => "2026-27" (D-04).
     */
    public function financialYear(CarbonInterface $date): string
    {
        $year = $date->month >= self::FINANCIAL_YEAR_START_MONTH
            ? $date->year
            : $date->year - 1;

        return sprintf('%d-%s', $year, substr((string) ($year + 1), -2));
    }
}
