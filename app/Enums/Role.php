<?php

namespace App\Enums;

/**
 * V1 login roles (BRD §4, SRS §2). Employees are reference records, not users.
 */
enum Role: string
{
    case Admin = 'ADMIN';
    case StoresOperator = 'STORES_OPERATOR';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::StoresOperator => 'Stores Operator',
        };
    }
}
