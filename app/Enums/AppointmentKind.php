<?php

declare(strict_types=1);

namespace App\Enums;

enum AppointmentKind: string
{
    case Consulta = 'C';
    case Practica = 'P';

    public function label(): string
    {
        return match ($this) {
            self::Consulta => 'Consulta',
            self::Practica => 'Práctica',
        };
    }
}
