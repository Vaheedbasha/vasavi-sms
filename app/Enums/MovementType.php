<?php

namespace App\Enums;

/**
 * Stock ledger movement types (Database Design §3.9).
 *
 * Mirrors TransactionType values but is declared separately because it is a
 * distinct persisted column and may diverge once reversals post their own rows.
 */
enum MovementType: string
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
}
