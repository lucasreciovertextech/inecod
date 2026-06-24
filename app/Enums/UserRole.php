<?php

declare(strict_types=1);

namespace App\Enums;

enum UserRole: int
{
    case Admin = 1;
    case Secretary = 3;
    case Doctor = 4;

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrador',
            self::Secretary => 'Secretaría',
            self::Doctor => 'Médico',
        };
    }
}
