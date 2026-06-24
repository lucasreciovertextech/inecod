<?php

declare(strict_types=1);

namespace App\Enums;

enum DayOfWeek: int
{
    case Monday = 1;
    case Tuesday = 2;
    case Wednesday = 3;
    case Thursday = 4;
    case Friday = 5;

    public function label(): string
    {
        return match ($this) {
            self::Monday => 'Lunes',
            self::Tuesday => 'Martes',
            self::Wednesday => 'Miércoles',
            self::Thursday => 'Jueves',
            self::Friday => 'Viernes',
        };
    }

    public static function fromCarbon(\Carbon\CarbonInterface $date): ?self
    {
        return self::tryFrom((int) $date->isoWeekday());
    }
}
