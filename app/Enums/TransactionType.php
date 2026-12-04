<?php

namespace App\Enums;

/**
 * Stock transaction types (Database Design §3.7).
 *
 * Values are the persisted strings; they are also the {TYPE} token used by
 * document numbering (U-10) until the short-code question is answered.
 */
enum TransactionType: string
{
    case Opening = 'OPENING';
    case Inward = 'INWARD';
    case Outward = 'OUTWARD';
    case DeptReturn = 'DEPT_RETURN';
    case SupplierReturn = 'SUPPLIER_RETURN';
    case Adjustment = 'ADJUSTMENT';
    case Reversal = 'REVERSAL';

    public function label(): string
    {
        return match ($this) {
            self::Opening => 'Opening Stock',
            self::Inward => 'Inward',
            self::Outward => 'Outward',
            self::DeptReturn => 'Department Return',
            self::SupplierReturn => 'Supplier Return',
            self::Adjustment => 'Adjustment',
            self::Reversal => 'Reversal',
        };
    }

    /**
     * Types whose posted lines increase stock. Used by the ledger and by
     * reporting; adjustments may increase or decrease and are handled separately.
     */
    public function isInbound(): bool
    {
        return match ($this) {
            self::Opening, self::Inward, self::DeptReturn => true,
            default => false,
        };
    }
}
