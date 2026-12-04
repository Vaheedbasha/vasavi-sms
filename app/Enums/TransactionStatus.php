<?php

namespace App\Enums;

/**
 * Header statuses for V1.
 *
 * Deliberately excludes DRAFT (decision U-06 is still open) and the
 * PENDING_INSPECTION / PARTIALLY_ACCEPTED states that no V1 workflow produces
 * (review finding C-02: inspection happens at entry, partial acceptance is
 * recorded on the line).
 */
enum TransactionStatus: string
{
    case Posted = 'POSTED';
    case Reversed = 'REVERSED';

    public function label(): string
    {
        return match ($this) {
            self::Posted => 'Posted',
            self::Reversed => 'Reversed',
        };
    }
}
